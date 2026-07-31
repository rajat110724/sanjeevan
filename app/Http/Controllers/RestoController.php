<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\TempQueueManagement;
use App\Models\SaleBillModel;
use App\Models\OpticalReceiptModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Session;

class RestoController extends Controller
{
    function index()
    {
        if (session()->has('UserId')) {
            return redirect('/dashboard');
        }

        return view('login');
    }

    function dashboard()
    {
        // Performance: use logged-in user from session (was hardcoded id=19)
        $UserId = Session::get('UserId');
        $CurrDate = date('Y-m-d');

        // Temp queue cleanup moved to daily scheduler — avoids DELETE on every dashboard load
        $result = Admin::select('id', 'Name', 'Type', 'Username')->where('id', $UserId)->get();

        $opticalStats = null;
        $showFullDashboard = false;
        if (isOpticalUserType(Session::get('UserType'))) {
            $opticalStats = ['todayFormatted' => date('d M Y, l')];
        }

        return view('dashboard', [
            'UserData' => $result,
            'opticalStats' => $opticalStats,
            'showFullDashboard' => $showFullDashboard,
            'queueLeanAssets' => true, // Performance: skip flot/chart-am4/morris on dashboard
        ]);
    }

    function opticalDashboard()
    {
        if (!isOpticalUserType(Session::get('UserType'))) {
            return redirect('/dashboard');
        }

        $UserId = Session::get('UserId');
        $CurrDate = date('Y-m-d');
        $result = Admin::select('id', 'Name', 'Type', 'Username')->where('id', $UserId)->get();

        return view('dashboard', [
            'UserData' => $result,
            'opticalStats' => $this->getOpticalDashboardStats($CurrDate),
            'showFullDashboard' => true,
            'queueLeanAssets' => true,
        ]);
    }

    /**
     * Optical dashboard stats — cached + consolidated SQL (was 20+ separate queries).
     */
    private function getOpticalDashboardStats(string $today): array
    {
        $cacheKey = 'optical_dashboard_stats_' . $today;

        return Cache::remember($cacheKey, cacheTtl('dashboard'), function () use ($today) {
            $monthStart = date('Y-m-01');
            $year = (int) date('Y', strtotime($today));

            // Single query: today's sale aggregates
            $todaySale = DB::table('tbl_sale_bills')
                ->where('Status', 1)
                ->where('SaleDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(SubTotal),0) as amount, COALESCE(SUM(Advance),0) as advance')
                ->first();

            // Single query: today's receipt aggregates
            $todayReceipt = DB::table('tbl_optical_receipts')
                ->where('ReceiptDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(PaidAmount),0) as amount')
                ->first();

            $todayDelivery = DB::table('tbl_sale_bills')
                ->where('Status', 1)
                ->where('DeliveryDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(SubTotal),0) as amount')
                ->first();

            $todaySalePayments = DB::table('tbl_sale_bills')
                ->where('Status', 1)
                ->where('SaleDate', $today)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN PayMode = 'Cash' THEN Advance ELSE 0 END), 0) as cash_amount,
                    COALESCE(SUM(CASE WHEN PayMode IN ('Card', 'Mobile Payment') THEN Advance ELSE 0 END), 0) as online_amount,
                    COALESCE(SUM(CASE WHEN PayMode = 'Cash' THEN 1 ELSE 0 END), 0) as cash_count,
                    COALESCE(SUM(CASE WHEN PayMode IN ('Card', 'Mobile Payment') THEN 1 ELSE 0 END), 0) as online_count
                ")
                ->first();

            $todayReceiptPayments = DB::table('tbl_optical_receipts')
                ->where('ReceiptDate', $today)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN PayMode = 'Cash' THEN PaidAmount ELSE 0 END), 0) as cash_amount,
                    COALESCE(SUM(CASE WHEN PayMode IN ('Card', 'Mobile Payment') THEN PaidAmount ELSE 0 END), 0) as online_amount,
                    COALESCE(SUM(CASE WHEN PayMode = 'Cash' THEN 1 ELSE 0 END), 0) as cash_count,
                    COALESCE(SUM(CASE WHEN PayMode IN ('Card', 'Mobile Payment') THEN 1 ELSE 0 END), 0) as online_count
                ")
                ->first();

            // Single query: month sale + advance
            $monthSale = DB::table('tbl_sale_bills')
                ->where('Status', 1)
                ->whereBetween('SaleDate', [$monthStart, $today])
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(SubTotal),0) as amount, COALESCE(SUM(Advance),0) as advance')
                ->first();

            $monthReceiptAmount = (float) DB::table('tbl_optical_receipts')
                ->whereBetween('ReceiptDate', [$monthStart, $today])
                ->sum('PaidAmount');

            // Single query: outstanding count + amount (was 2 separate heavy queries)
            $outstanding = opticalOutstandingBillsQuery()
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(NetAmount),0) as amount')
                ->first();

            $pendingPaymentSubquery = function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('tbl_optical_receipts')
                    ->whereColumn('tbl_optical_receipts.BillNo', 'tbl_sale_bills.BillNo');
            };

            // Performance: whereNotExists instead of pluck(all BillNo) into PHP
            $pendingPaymentCount = SaleBillModel::where('Status', 1)
                ->whereIn('WorkComplete', [1, '1', 'on'])
                ->where('NetAmount', '>', 0)
                ->whereNotExists($pendingPaymentSubquery)
                ->count();

            $opticalDashFromDate = opticalDashboardFromDate();

            $opticalDashBillDateFilter = function ($query) use ($opticalDashFromDate, $today) {
                $query->where(function ($q) use ($opticalDashFromDate, $today) {
                    $q->where(function ($inner) use ($opticalDashFromDate, $today) {
                        $inner->whereBetween('SaleDate', [$opticalDashFromDate, $today]);
                    })->orWhere(function ($inner) use ($opticalDashFromDate, $today) {
                        $inner->whereBetween('DeliveryDate', [$opticalDashFromDate, $today]);
                    });
                });
            };

            $todayPendingMakeOrderCount = applyPendingMakeOrderScope(
                SaleBillModel::query()->where('Status', 1)
            )
                ->where($opticalDashBillDateFilter)
                ->count();

            $todayMakeOrderDoneCount = SaleBillModel::where('Status', 1)
                ->whereIn('MakeOrder', [2, '2'])
                ->where($opticalDashBillDateFilter)
                ->count();

            $todayPendingWorkCompletedCount = applyPendingWorkCompletedScope(
                SaleBillModel::query()->where('Status', 1)
            )
                ->where($opticalDashBillDateFilter)
                ->count();

            $workCompletedFromDate = applyWorkCompletedScope(
                SaleBillModel::query()->where('Status', 1)
            )
                ->where($opticalDashBillDateFilter)
                ->count();

            $monthlyChart = $this->buildMonthlySaleChartData($year, $today);

            return [
                'today' => $today,
                'monthStart' => $monthStart,
                'todayFormatted' => date('d M Y, l'),
                'todaySaleCount' => (int) ($todaySale->cnt ?? 0),
                'todaySaleAmount' => (float) ($todaySale->amount ?? 0),
                'todayAdvance' => (float) ($todaySale->advance ?? 0),
                'todayReceiptCount' => (int) ($todayReceipt->cnt ?? 0),
                'todayReceiptAmount' => (float) ($todayReceipt->amount ?? 0),
                'todayCollection' => (float) ($todaySale->advance ?? 0) + (float) ($todayReceipt->amount ?? 0),
                'todayOrderCount' => (int) ($todaySale->cnt ?? 0),
                'todayOrderAmount' => (float) ($todaySale->amount ?? 0),
                'todayDeliveryCount' => (int) ($todayDelivery->cnt ?? 0),
                'todayDeliveryAmount' => (float) ($todayDelivery->amount ?? 0),
                'todayCashPayment' => (float) ($todaySalePayments->cash_amount ?? 0) + (float) ($todayReceiptPayments->cash_amount ?? 0),
                'todayCashPaymentCount' => (int) ($todaySalePayments->cash_count ?? 0) + (int) ($todayReceiptPayments->cash_count ?? 0),
                'todayOnlinePayment' => (float) ($todaySalePayments->online_amount ?? 0) + (float) ($todayReceiptPayments->online_amount ?? 0),
                'todayOnlinePaymentCount' => (int) ($todaySalePayments->online_count ?? 0) + (int) ($todayReceiptPayments->online_count ?? 0),
                'monthSaleCount' => (int) ($monthSale->cnt ?? 0),
                'monthSaleAmount' => (float) ($monthSale->amount ?? 0),
                'monthCollection' => (float) ($monthSale->advance ?? 0) + $monthReceiptAmount,
                'totalOpticalBills' => SaleBillModel::where('Status', 1)->count(),
                'pendingMakeOrderCount' => applyPendingMakeOrderScope(
                    SaleBillModel::query()->where('Status', 1)
                )->count(),
                'todayPendingMakeOrderCount' => $todayPendingMakeOrderCount,
                'todayMakeOrderDoneCount' => $todayMakeOrderDoneCount,
                'todayPendingWorkCompletedCount' => $todayPendingWorkCompletedCount,
                'workCompletedFromDate' => $workCompletedFromDate,
                'opticalDashFromDate' => $opticalDashFromDate,
                'workCompletedToday' => SaleBillModel::where('Status', 1)
                    ->whereIn('WorkComplete', [1, '1', 'on'])
                    ->where(function ($q) use ($today) {
                        $q->where('SaleDate', $today)->orWhere('DeliveryDate', $today);
                    })
                    ->count(),
                'workCompletedTotal' => SaleBillModel::where('Status', 1)
                    ->whereIn('WorkComplete', [1, '1', 'on'])
                    ->count(),
                'outstandingCount' => (int) ($outstanding->cnt ?? 0),
                'outstandingAmount' => (float) ($outstanding->amount ?? 0),
                'pendingPaymentCount' => $pendingPaymentCount,
                'todaySales' => SaleBillModel::where('Status', 1)
                    ->where('SaleDate', $today)
                    ->orderByDesc('id')
                    ->limit(10)
                    ->get(['BillNo', 'SaleDate', 'PatientName', 'MobileNo', 'SubTotal', 'Advance', 'NetAmount', 'WorkComplete', 'MakeOrder']),
                'pendingMakeOrders' => applyPendingMakeOrderScope(
                    SaleBillModel::query()->where('Status', 1)
                )
                    ->orderBy('DeliveryDate')
                    ->limit(8)
                    ->get(['BillNo', 'SaleDate', 'DeliveryDate', 'PatientName', 'MobileNo', 'SubTotal']),
                'pendingPayments' => SaleBillModel::where('Status', 1)
                    ->whereIn('WorkComplete', [1, '1', 'on'])
                    ->where('NetAmount', '>', 0)
                    ->whereNotExists($pendingPaymentSubquery)
                    ->orderBy('DeliveryDate')
                    ->limit(8)
                    ->get(['BillNo', 'SaleDate', 'DeliveryDate', 'PatientName', 'MobileNo', 'SubTotal', 'NetAmount']),
                'todayReceipts' => OpticalReceiptModel::where('ReceiptDate', $today)
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get(['BillNo', 'ReceiptDate', 'PatientName', 'MobileNo', 'PaidAmount', 'PayMode']),
                'outstandingBills' => opticalOutstandingBillsQuery()
                    ->orderBy('DeliveryDate')
                    ->limit(8)
                    ->get(['BillNo', 'SaleDate', 'DeliveryDate', 'PatientName', 'MobileNo', 'SubTotal', 'Advance', 'NetAmount']),
                'monthlyChart' => $monthlyChart,
                // Performance: quarterly derived from monthly — one DB query instead of two
                'quarterlyChart' => $this->buildQuarterlyFromMonthly($monthlyChart),
            ];
        });
    }

    /** One grouped query for monthly chart data */
    private function buildMonthlySaleChartData(int $year, string $today): array
    {
        $rows = DB::table('tbl_sale_bills')
            ->selectRaw('MONTH(SaleDate) as month_num, SUM(SubTotal) as amount, COUNT(*) as bill_count')
            ->where('Status', 1)
            ->whereYear('SaleDate', $year)
            ->groupBy(DB::raw('MONTH(SaleDate)'))
            ->get()
            ->keyBy('month_num');

        $labels = [];
        $amounts = [];
        $counts = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = date('M', mktime(0, 0, 0, $m, 1, $year));
            $row = $rows->get($m);
            $amounts[] = round((float) ($row->amount ?? 0), 2);
            $counts[] = (int) ($row->bill_count ?? 0);
        }

        return [
            'year' => $year,
            'labels' => $labels,
            'amounts' => $amounts,
            'counts' => $counts,
        ];
    }

    /** Build quarterly chart from monthly data — no extra DB query */
    private function buildQuarterlyFromMonthly(array $monthlyChart): array
    {
        $quarters = [
            ['label' => 'Jan - Mar', 'months' => [0, 1, 2]],
            ['label' => 'Apr - Jun', 'months' => [3, 4, 5]],
            ['label' => 'Jul - Sep', 'months' => [6, 7, 8]],
            ['label' => 'Oct - Dec', 'months' => [9, 10, 11]],
        ];

        $labels = [];
        $amounts = [];
        $counts = [];
        foreach ($quarters as $quarter) {
            $labels[] = $quarter['label'];
            $amount = 0;
            $count = 0;
            foreach ($quarter['months'] as $idx) {
                $amount += (float) ($monthlyChart['amounts'][$idx] ?? 0);
                $count += (int) ($monthlyChart['counts'][$idx] ?? 0);
            }
            $amounts[] = round($amount, 2);
            $counts[] = $count;
        }

        return [
            'year' => $monthlyChart['year'],
            'labels' => $labels,
            'amounts' => $amounts,
            'counts' => $counts,
        ];
    }

    function login(Request $req)
    {
        $Username = $req->Username;
        $Password = $req->Password;
        $columns = ['id', 'Username', 'Password', 'Type', 'Name', 'MenuAccess'];
        if (Schema::hasColumn('tbl_users', 'OtScheduledApproval')) {
            $columns[] = 'OtScheduledApproval';
        }
        if (Schema::hasColumn('tbl_users', 'CanUpdateBackDate')) {
            $columns[] = 'CanUpdateBackDate';
        }
        $result = Admin::select($columns)->where(['Username' => $Username, 'Password' => $Password])->get();
        $rowcnt = $result->count();
        if ($rowcnt > 0) {
            $req->session()->put('UserId', $result[0]->id);
            $req->session()->put('UserType', $result[0]->Type);
            $req->session()->put('User_Name', $result[0]->Name);
            $req->session()->put('MenuAccess', $result[0]->MenuAccess);
            $req->session()->put('OtScheduledApproval', (int) ($result[0]->OtScheduledApproval ?? 0));
            $req->session()->put('CanUpdateBackDate', (int) ($result[0]->CanUpdateBackDate ?? 0));
            return 1;
        }

        if (session()->has('UserId')) {
            session()->pull('UserId');
        }
        return 'Invalid Username & Password';
    }
}
