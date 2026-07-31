<?php

namespace App\Http\Controllers;

use App\Models\AppointmentModel;
use App\Models\DischargeModel;
use App\Models\OpdReceiptModel;
use App\Models\OtScheduledModel;
use App\Models\PatientModel;
use App\Models\QueueManagement;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Session;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');
        $stats = $this->getHospitalDashboardStats($today);

        return view('hospital-dashboard', [
            'stats' => $stats,
            'queueLeanAssets' => true,
        ]);
    }

    private function getHospitalDashboardStats(string $today): array
    {
        $cacheKey = 'hospital_dashboard_stats_' . $today;

        return Cache::remember($cacheKey, cacheTtl('dashboard'), function () use ($today) {
            $monthStart = date('Y-m-01');
            $year = (int) date('Y', strtotime($today));

            $queueTotal = QueueManagement::where('InDate', $today)->count();
            $queueDone = QueueManagement::where('InDate', $today)->where('Checked', 1)->count();
            $queuePending = max(0, $queueTotal - $queueDone);

            $opdToday = DB::table('tbl_opd_receipts')
                ->where('Status', 1)
                ->where('CreatedDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(Amount),0) as amount')
                ->first();

            $opdPayments = DB::table('tbl_opd_receipts')
                ->where('Status', 1)
                ->where('CreatedDate', $today)
                ->selectRaw("
                    SUM(CASE WHEN PayMode = 'Cash' THEN 1 ELSE 0 END) as cash_cnt,
                    COALESCE(SUM(CASE WHEN PayMode = 'Cash' THEN Amount ELSE 0 END), 0) as cash_amount,
                    SUM(CASE WHEN PayMode = 'Mobile Payment' THEN 1 ELSE 0 END) as mobile_cnt,
                    COALESCE(SUM(CASE WHEN PayMode = 'Mobile Payment' THEN Amount ELSE 0 END), 0) as mobile_amount,
                    SUM(CASE WHEN PayMode = 'Coupon' THEN 1 ELSE 0 END) as coupon_cnt,
                    COALESCE(SUM(CASE WHEN PayMode = 'Coupon' THEN Amount ELSE 0 END), 0) as coupon_amount
                ")
                ->first();

            $ipdReceiptToday = DB::table('tbl_ipd_receipts')
                ->where('Status', 1)
                ->where('CreatedDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(Amount),0) as amount')
                ->first();

            $ipdBillToday = DB::table('tbl_bills')
                ->where('Status', 1)
                ->where('BillDate', $today)
                ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(SubTotal),0) as amount')
                ->first();

            $todayCollection = (float) ($opdToday->amount ?? 0)
                + (float) ($ipdReceiptToday->amount ?? 0);

            $monthOpd = (float) DB::table('tbl_opd_receipts')
                ->where('Status', 1)
                ->whereBetween('CreatedDate', [$monthStart, $today])
                ->sum('Amount');

            $monthIpd = (float) DB::table('tbl_ipd_receipts')
                ->where('Status', 1)
                ->whereBetween('CreatedDate', [$monthStart, $today])
                ->sum('Amount');

            return [
                'today' => $today,
                'todayFormatted' => date('d M Y, l'),
                'monthStart' => $monthStart,
                'queueTotal' => $queueTotal,
                'queueDone' => $queueDone,
                'queuePending' => $queuePending,
                'appointmentsToday' => AppointmentModel::where('AppDate', $today)->count(),
                'otScheduledToday' => OtScheduledModel::where('ScheduleDate', $today)->count(),
                'ipdAdmittedToday' => DischargeModel::where('AdmissionDate', $today)->where('Status', 1)->count(),
                'dischargeToday' => DischargeModel::where('DischargeDate', $today)->where('Status', 1)->count(),
                'activeIpd' => DischargeModel::where('Status', 1)
                    ->where(function ($q) {
                        $q->whereNull('DischargeDate')
                            ->orWhere('DischargeDate', '')
                            ->orWhere('DischargeDate', '0000-00-00');
                    })
                    ->count(),
                'totalPatients' => PatientModel::where('Status', 1)->count(),
                'totalDoctors' => DB::table('tbl_users')->where('Type', 'Consultant')->count(),
                'opdReceiptCount' => (int) ($opdToday->cnt ?? 0),
                'opdReceiptAmount' => (float) ($opdToday->amount ?? 0),
                'opdCashCount' => (int) ($opdPayments->cash_cnt ?? 0),
                'opdCashAmount' => (float) ($opdPayments->cash_amount ?? 0),
                'opdMobileCount' => (int) ($opdPayments->mobile_cnt ?? 0),
                'opdMobileAmount' => (float) ($opdPayments->mobile_amount ?? 0),
                'opdCouponCount' => (int) ($opdPayments->coupon_cnt ?? 0),
                'opdCouponAmount' => (float) ($opdPayments->coupon_amount ?? 0),
                'ipdReceiptCount' => (int) ($ipdReceiptToday->cnt ?? 0),
                'ipdReceiptAmount' => (float) ($ipdReceiptToday->amount ?? 0),
                'ipdBillCount' => (int) ($ipdBillToday->cnt ?? 0),
                'ipdBillAmount' => (float) ($ipdBillToday->amount ?? 0),
                'todayCollection' => $todayCollection,
                'monthOpd' => $monthOpd,
                'monthIpd' => $monthIpd,
                'monthlyVisitsChart' => $this->buildMonthlyVisitsChart($year, $today),
                'monthlyRevenueChart' => $this->buildMonthlyRevenueChart($year, $today),
                'todayQueue' => QueueManagement::where('InDate', $today)
                    ->orderBy('InTime')
                    ->limit(12)
                    ->get(['MrdNo', 'PatientName', 'ConsultantName', 'InTime', 'Checked', 'PatientType']),
                'todayAppointments' => AppointmentModel::where('AppDate', $today)
                    ->orderBy('AppTime')
                    ->limit(10)
                    ->get(['MrdNo', 'PatientName', 'Phone', 'AppTime', 'ReferFor', 'Consultant']),
                'todayOtSchedule' => OtScheduledModel::where('ScheduleDate', $today)
                    ->orderBy('id')
                    ->limit(10)
                    ->get(['MrdNo', 'PatientName', 'ScheduleDate', 'OperationPlanned']),
                'recentOpdReceipts' => OpdReceiptModel::where('Status', 1)
                    ->where('CreatedDate', $today)
                    ->orderByDesc('id')
                    ->limit(10)
                    ->get(['MrdNo', 'PatientName', 'Amount', 'PayMode', 'Procedures']),
                'userName' => Session::get('User_Name'),
            ];
        });
    }

    private function buildMonthlyVisitsChart(int $year, string $today): array
    {
        $rows = DB::table('tbl_queue_managements')
            ->selectRaw('MONTH(InDate) as month_num, COUNT(*) as visit_count')
            ->whereYear('InDate', $year)
            ->where('InDate', '<=', $today)
            ->groupBy(DB::raw('MONTH(InDate)'))
            ->get()
            ->keyBy('month_num');

        $labels = [];
        $counts = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = date('M', mktime(0, 0, 0, $m, 1, $year));
            $counts[] = (int) ($rows->get($m)->visit_count ?? 0);
        }

        return ['year' => $year, 'labels' => $labels, 'counts' => $counts];
    }

    private function buildMonthlyRevenueChart(int $year, string $today): array
    {
        $opdRows = DB::table('tbl_opd_receipts')
            ->selectRaw('MONTH(CreatedDate) as month_num, COALESCE(SUM(Amount),0) as amount')
            ->where('Status', 1)
            ->whereYear('CreatedDate', $year)
            ->where('CreatedDate', '<=', $today)
            ->groupBy(DB::raw('MONTH(CreatedDate)'))
            ->get()
            ->keyBy('month_num');

        $ipdRows = DB::table('tbl_ipd_receipts')
            ->selectRaw('MONTH(CreatedDate) as month_num, COALESCE(SUM(Amount),0) as amount')
            ->where('Status', 1)
            ->whereYear('CreatedDate', $year)
            ->where('CreatedDate', '<=', $today)
            ->groupBy(DB::raw('MONTH(CreatedDate)'))
            ->get()
            ->keyBy('month_num');

        $labels = [];
        $opd = [];
        $ipd = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = date('M', mktime(0, 0, 0, $m, 1, $year));
            $opd[] = round((float) ($opdRows->get($m)->amount ?? 0), 2);
            $ipd[] = round((float) ($ipdRows->get($m)->amount ?? 0), 2);
        }

        return [
            'year' => $year,
            'labels' => $labels,
            'opd' => $opd,
            'ipd' => $ipd,
        ];
    }
}
