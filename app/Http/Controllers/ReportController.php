<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Http\Controllers\MasterController;
use App\Models\QueueManagement;
use Illuminate\Support\Facades\DB;
use App\Models\OpdReceiptModel;
use App\Models\OpdExpenseModel;
use App\Models\IpdReceiptModel;
use App\Models\IpdMadamReceiptModel;
use App\Models\Admin;

class ReportController extends Controller
{
    private function isOpdQueueFeeEditAllowed(): bool
    {
        $userId = Session::get('UserId');
        if (empty($userId)) {
            return false;
        }
        $user = Admin::select('Username', 'Type')->where('id', $userId)->first();
        if ($user === null) {
            return false;
        }
        return in_array($user->Type, ['Admin', 'Superadmin'], true);
    }

    function queueReport(){
        $consultantList = (new MasterController)->consultantList();
        $optoList = (new MasterController)->optometristList();
        $canEditOpdQueueFees = $this->isOpdQueueFeeEditAllowed();
        return view('/opdreport/opdqueuereport',['optoList'=>$optoList,'consultantList'=>$consultantList,'canEditOpdQueueFees'=>$canEditOpdQueueFees]);
    }

    function viewDailyQueueReport(Request $req){
        $result = [];
        $sum = 0;
        if (!empty($req->FromDate)) {
                 $sql = "SELECT * FROM tbl_queue_managements tq
                             WHERE tq.InDate>='$req->FromDate' AND tq.InDate<='$req->ToDate'";
                 if($req->Consultant!='all'){
                    $sql.= " AND tq.Consultant='$req->Consultant'";
                 }
                 if($req->PayMode!='all'){
                    $sql.= " AND tq.PayMode='$req->PayMode'";
                 }
                 if($req->ConfirmOpto!='all'){
                    $sql.= " AND tq.OptoId='$req->ConfirmOpto'";
                 }
                 if($req->PatientType!='all'){
                    $sql.= " AND tq.PatientType='$req->PatientType'";
                 }
                 $result = DB::select($sql);

            $sql2 = "SELECT SUM(Amount) As Amount FROM tbl_queue_managements tq
                             WHERE tq.InDate>='$req->FromDate' AND tq.InDate<='$req->ToDate'";
                 if($req->Consultant!='all'){
                    $sql2.= " AND tq.Consultant='$req->Consultant'";
                 }
                 if($req->PayMode!='all'){
                    $sql2.= " AND tq.PayMode='$req->PayMode'";
                 }
                 if($req->ConfirmOpto!='all'){
                    $sql2.= " AND tq.OptoId='$req->ConfirmOpto'";
                 }
                 if($req->PatientType!='all'){
                    $sql2.= " AND tq.PatientType='$req->PatientType'";
                 }
                 $result2 = DB::select($sql2);
            $sum = $result2[0]->Amount ?? 0;
        }
        $canEditOpdQueueFees = $this->isOpdQueueFeeEditAllowed();
        return view('/opdreport/viewdailyqueuereport',[
            'data'=>$result,
            'sum'=>$sum,
            'canEditOpdQueueFees'=>$canEditOpdQueueFees,
        ]);
    }

    function updateOpdQueueFee(Request $req)
    {
        if (!$this->isOpdQueueFeeEditAllowed()) {
            return response()->json(['status' => 0, 'message' => 'Not authorized.'], 403);
        }
        $id = (int) $req->input('id', 0);
        $rawAmount = $req->input('amount');
        if ($id < 1) {
            return response()->json(['status' => 0, 'message' => 'Invalid record.']);
        }
        if (!is_numeric($rawAmount) || (float) $rawAmount < 0) {
            return response()->json(['status' => 0, 'message' => 'Invalid amount.']);
        }
        $amount = round((float) $rawAmount, 2);
        if (!QueueManagement::where('id', $id)->exists()) {
            return response()->json(['status' => 0, 'message' => 'Record not found.']);
        }
        QueueManagement::where('id', $id)->update(['Amount' => $amount]);
        return response()->json([
            'status' => 1,
            'amount' => $amount,
        ]);
    }

    function viewQueueSummaryReport(Request $req){
        if(!empty($req->FromDate))
            {
                // $result =  DB::table('tbl_queue_managements')
                // ->whereBetween('InDate', array($req->FromDate, $req->ToDate))
                // ->groupBy('InDate')
                // ->get();
                $result = DB::select("SELECT SUM(AMOUNT) AS Amount,InDate FROM `tbl_queue_managements` WHERE InDate>='$req->FromDate' AND InDate<='$req->ToDate' GROUP BY InDate");
                $totsum = DB::select("SELECT SUM(AMOUNT) AS TotAmount FROM `tbl_queue_managements` WHERE InDate>='$req->FromDate' AND InDate<='$req->ToDate'");
                $TotAmount = $totsum[0]->TotAmount;

                $fromdate = $req->FromDate;
                $todate = $req->ToDate;
                $total = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->count();
                $male = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['Gender'=>'Male'])->count();
                $female = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['Gender'=>'Female'])->count();
                $new = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['PatientType'=>'New'])->count();
                $old = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['PatientType'=>'Old'])->count();
                $free = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['Amount'=>'0'])->count();
                $paid = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['InDate'=>$fromdate])->where('Amount', '>', '0')->count();
                $appointment = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['Appointment'=>'1'])->count();
                $dialted = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where(['Dilated'=>'1'])->count();
                $feeCounts = DB::select("SELECT Amount, COUNT(*) AS FeeCount FROM tbl_queue_managements WHERE InDate>='$fromdate' AND InDate<='$todate' AND Amount > 0 GROUP BY Amount ORDER BY Amount ASC");
            }
            else {
                $result = [];
                $TotAmount = 0;
                $total = $male = $female = $new = $old = $free = $paid = $appointment = $dialted = 0;
                $feeCounts = [];
            }
            
            return view('/opdreport/view-queue-summary-report',['data'=>$result,'totsum'=>$TotAmount,'total'=>$total,'male'=>$male,'female'=>$female,
            'new'=>$new,'old'=>$old,'free'=>$free,'paid'=>$paid,'appointment'=>$appointment,
            'dialted'=>$dialted,'feeCounts'=>$feeCounts]);
    }


    function ipdBillReport(){
        $consultantList = (new MasterController)->consultantList();
        return view('/opdreport/ipd-bill-report',['consultantList'=>$consultantList]);
    }

    function viewIpdTempBillReport(Request $req){
        if(!empty($req->FromDate))
        {
            $result =  DB::table('tbl_temp_bills as ti')
                ->leftJoin('tbl_ipd as tip', 'tip.IpdNo', '=', 'ti.IpdNo')
                ->leftJoin('tbl_users as tc', 'tc.id', '=', 'ti.Consultant')
                ->whereBetween('ti.BillDate', array($req->FromDate, $req->ToDate))
                ->where(['ti.Status'=>'1','ti.Flag'=>0])
                ->select('ti.*','tc.Name As Department')->get();

        }
        if($req->Consultant!='all'){
            $result =  DB::table('tbl_temp_bills as ti')
                ->leftJoin('tbl_ipd as tip', 'tip.IpdNo', '=', 'ti.IpdNo')
                ->leftJoin('tbl_users as tc', 'tc.id', '=', 'ti.Consultant')
                ->whereBetween('ti.BillDate', array($req->FromDate, $req->ToDate))
                ->where('ti.Consultant',$req->Consultant)
                ->where(['ti.Status'=>'1','ti.Flag'=>0])
                ->select('ti.*','tc.Name As Department')->get();
        }
        $sum = $result->sum('PaidAmt');
        return view('/opdreport/view-ipd-temp-bill-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewIpdBillReport(Request $req){
        if(!empty($req->FromDate))
        {
            $result =  DB::table('tbl_bills as ti')
                ->leftJoin('tbl_ipd as tip', 'tip.IpdNo', '=', 'ti.IpdNo')
                ->leftJoin('tbl_users as tc', 'tc.id', '=', 'ti.Consultant')
                ->whereBetween('ti.BillDate', array($req->FromDate, $req->ToDate))
                ->where(['ti.Status'=>'1'])
                ->select('ti.*','tc.Name As Department')->get();

        }
        if($req->Consultant!='all'){
            $result =  DB::table('tbl_bills as ti')
                ->leftJoin('tbl_ipd as tip', 'tip.IpdNo', '=', 'ti.IpdNo')
                ->leftJoin('tbl_users as tc', 'tc.id', '=', 'ti.Consultant')
                ->whereBetween('ti.BillDate', array($req->FromDate, $req->ToDate))
                ->where('ti.Consultant',$req->Consultant)
                ->where(['ti.Status'=>'1'])
                ->select('ti.*','tc.Name As Department')->get();
        }
        $sum = $result->sum('PaidAmt');
        return view('/opdreport/view-ipd-bill-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewExpensesReport(Request $req){
        if(!empty($req->FromDate))
        {
            $result =  OpdExpenseModel::select()->whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->get();  

        }
        //return $result;
        $sum = $result->sum('Amount');
        return view('/opdreport/view-expenses-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewExpensesSummaryReport(Request $req){
        if(!empty($req->FromDate))
        {
            $result = DB::select("SELECT SUM(Amount) AS Amount,CreatedDate FROM tbl_opd_expenses WHERE CreatedDate>='$req->FromDate' AND CreatedDate<='$req->ToDate' GROUP BY CreatedDate");
            $totsum = DB::select("SELECT SUM(Amount) AS TotAmount FROM tbl_opd_expenses WHERE CreatedDate>='$req->FromDate' AND CreatedDate<='$req->ToDate'");
            $TotAmount = $totsum[0]->TotAmount;
            //return $TotAmount;
        }
        return view('/opdreport/view-expenses-summary-report',['data'=>$result,'totsum'=>$TotAmount]);
    }

    function allSummaryReport(Request $req){
        if(!empty($req->FromDate))
        {
            // $result = DB::select("SELECT PatientName As Narration,InDate As CreatedDate,Amount,PayMode FROM `tbl_queue_managements` 
            // WHERE InDate>='$req->FromDate' AND InDate<='$req->ToDate' UNION ALL
            // SELECT Narration,CreatedDate,Amount,PayMode FROM `tbl_opd_receipts` 
            // WHERE CreatedDate>='$req->FromDate' AND CreatedDate<='$req->ToDate'");
            // $totsum = DB::select("SELECT SUM(AMOUNT) AS TotAmount FROM `tbl_queue_managements` WHERE InDate>='$req->FromDate' AND InDate<='$req->ToDate'");
            // $TotAmount = $totsum[0]->TotAmount;
            // $totsum2 = DB::select("SELECT SUM(Amount) AS TotAmount FROM `tbl_opd_receipts` WHERE CreatedDate>='$req->FromDate' AND CreatedDate<='$req->ToDate'");
            // $TotAmount2 = $totsum2[0]->TotAmount;
            // $Balance = $TotAmount - $TotAmount2;
            $fromdate = $req->FromDate;
            $todate = $req->ToDate;
            $yestrday = date('Y-m-d', strtotime($fromdate . ' -1 day'));
            $opdcash = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where('PayMode','Cash')->sum('Amount');
            $opdmobile = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where('PayMode','Mobile Payment')->sum('Amount');
            $opdcoupon = QueueManagement::whereBetween('InDate', array($fromdate, $todate))->where('PayMode','Coupon')->sum('Amount');
            $opdcashreceipt = OpdReceiptModel::whereBetween('CreatedDate', array($fromdate, $todate))->where('PayMode','Cash')->sum('Amount');
            $opdonlinereceipt = OpdReceiptModel::whereBetween('CreatedDate', array($fromdate, $todate))->where('PayMode','Mobile Payment')->sum('Amount');
            $ipdonlinereceipt = IpdReceiptModel::whereBetween('CreatedDate', array($fromdate, $todate))->where('PayMode','Mobile Payment')->sum('Amount');
            $totalcashincome = $opdcash+$opdcashreceipt;
            $totalonlineincome = $opdmobile+$opdcoupon+$opdonlinereceipt+$ipdonlinereceipt;
            $opdcashexpense = OpdExpenseModel::whereBetween('CreatedDate', array($fromdate, $todate))->where('PayMode','Cash')->sum('Amount');
            $opdonlineexpense = OpdExpenseModel::whereBetween('CreatedDate', array($fromdate, $todate))->where('PayMode','!=','Cash')->sum('Amount');

            $eveningConsultantId = 38;
            $consultantIdMatch = [(string) $eveningConsultantId, $eveningConsultantId];
            $opdeveningcash = QueueManagement::where('InDate', $yestrday)
                ->where('PayMode', 'Cash')
                ->whereIn('Consultant', $consultantIdMatch)
                ->sum('Amount');

            $opdeveningmobile = QueueManagement::where('InDate', $yestrday)
                ->where('PayMode', 'Mobile Payment')
                ->whereIn('Consultant', $consultantIdMatch)
                ->sum('Amount');

           
        }
        
        return view('/opdreport/view-all-summary-report',['opdcashexpense'=>$opdcashexpense,'opdonlineexpense'=>$opdonlineexpense,
        'totalcashincome'=>$totalcashincome,
        'opdcashreceipt'=>$opdcashreceipt,'opdonlinereceipt'=>$opdonlinereceipt,'opdcash'=>$opdcash,
        'opdmobile'=>$opdmobile,'opdcoupon'=>$opdcoupon,'totalonlineincome'=>$totalonlineincome,'ipdonlinereceipt'=>$ipdonlinereceipt,'opdeveningcash'=>$opdeveningcash,'opdeveningmobile'=>$opdeveningmobile]);
    }

    function OpdReport(Request $req){

        if(!empty($req->FromDate))
            {
                if($req->val == 'Cash'){
                    $result =  DB::table('tbl_queue_managements as tq')
                    ->leftJoin('tbl_users as tu', 'tu.id', '=', 'tq.Consultant')
                    ->whereBetween('InDate', array($req->FromDate, $req->ToDate))
                    ->where('PayMode','Cash')
                    ->select('tq.*','tu.Name AS Consultant_Name')
                    ->orderBy('tq.InDate','desc')->get();
                }
                else{
                    $result =  DB::table('tbl_queue_managements as tq')
                    ->leftJoin('tbl_users as tu', 'tu.id', '=', 'tq.Consultant')
                    ->whereBetween('InDate', array($req->FromDate, $req->ToDate))
                    ->where('PayMode','!=','Cash')
                    ->select('tq.*','tu.Name AS Consultant_Name')
                    ->orderBy('tq.InDate','desc')->get();
                }
                
            }
           
            $sum = $result->sum('Amount');
        return view('/opdreport/viewdailyqueuereport2',['data'=>$result,'sum'=>$sum]);
    }

    function opdReceiptReport(Request $req){
        if(!empty($req->FromDate))
        {   
            if($req->val == 'Cash'){
            $result =  OpdReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode','Cash')->get();
            }
            else{
                $result =  OpdReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode','!=','Cash')->get();   
            }
        }
       
        $sum = $result->sum('Amount');
        return view('/opdreport/view-opd-receipt-report',['data'=>$result,'sum'=>$sum]);
    }

    function opdExpenseReport(Request $req){
        if(!empty($req->FromDate))
        {
            if($req->val == 'Cash'){
            $result =  OpdExpenseModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode','Cash')->get();
            }
            else{
                $result =  OpdExpenseModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode','!=','Cash')->get();   
            }

        }
        $sum = $result->sum('Amount');
        return view('/opdreport/view-opd-expense-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewReceiptReport(Request $req){
        if(!empty($req->FromDate))
        {   
            if($req->PayMode == 'all'){
            $result =  OpdReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->get();
            }
            else{
                $result =  OpdReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode',$req->PayMode)->get();
            }
        }
       
        $sum = $result->sum('Amount');
        return view('/opdreport/view-opd-receipt-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewIpd_ReceiptReport(Request $req){
        if(!empty($req->FromDate))
        {
            if($req->PayMode == 'all'){
                $result =  IpdReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->get();
                }
                else{
            $result =  IpdReceiptModel::select()->whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode',$req->PayMode)->get();
                }
        }
        //return $result;
        $sum = $result->sum('Amount');
        return view('/opdreport/view-ipd-receipt-report',['data'=>$result,'sum'=>$sum]);
    }

    function viewIpd_Madam_ReceiptReport(Request $req){
        if(!empty($req->FromDate))
        {
            if($req->PayMode == 'all'){
                $result =  IpdMadamReceiptModel::whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->get();
                }
                else{
            $result =  IpdMadamReceiptModel::select()->whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->where('PayMode',$req->PayMode)->get();
                }

           

        }
        //return $result;
        $sum = $result->sum('Amount');
        return view('/opdreport/view-ipd-madam-receipt-report',['data'=>$result,'sum'=>$sum]);
    }

    function getPatientLastVisitDate($MrdNo){
        $sql = "SELECT MAX(InDate) AS LastDate FROM tbl_queue_managements WHERE MrdNo='$MrdNo'";
        $result = DB::select($sql);
        return $result[0]->LastDate;
    }

    
    function ViewFollowDatePt(){
        return view('/opdreport/view-follow-patient-report');
    }
    function FollowDatePt(Request $req){
        if(!empty($req->FromDate))
        {   
            $sql = "SELECT tc.*,tp.Phone,tp.Age,tp.Gender FROM tbl_consultants tc INNER JOIN tbl_patients tp ON tp.MrdNo=tc.MrdNo WHERE tc.AppointDate>='$req->FromDate' AND tc.AppointDate<='$req->ToDate'";
            $result =  DB::select($sql);
        }
        return view('/opdreport/inc-follow-patient-list',['data'=>$result]);
    }


    function ViewPatientBirthday(){
        return view('/opdreport/view-patient-birthday-report');
    }
    function BirthdayPatient(Request $req){
        if(!empty($req->FromDate))
        {   
            $sql = "SELECT * FROM tbl_patients WHERE MONTH(Dob) = MONTH(CURRENT_DATE()) AND DAY(Dob) = DAY(CURRENT_DATE()) AND CreatedDate>='2024-11-01'";
            $result =  DB::select($sql);
        }
        return view('/opdreport/inc-birthday-patient-list',['data'=>$result]);
    }
    


}