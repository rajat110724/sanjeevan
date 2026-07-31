<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\VisitModel;
use App\Models\OptoModel;
use App\Models\PatientModel;
use App\Models\ConsultantModel;
use App\Models\TreatmentModel;
use App\Models\QueueManagement;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\SpecInstController;
use App\Http\Controllers\TreatmentController;
use App\Models\ConsultantTreatmentModel;
use App\Models\OTModel;
use App\Models\UserMaster;
use App\Models\SpecialityModel;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\TempQueueManagement;
use App\Models\RefDocModel;
use App\Models\OptoSendAssignModel;
use App\Models\AutorefMasterModel;
use App\Models\VisitDocumentModel;
use Illuminate\Support\Facades\File;
use Session;
class OptoController extends Controller
{
    function optoform($mrdno,$date,$visitno){
        $FolderName = $mrdno;
        $FolderName2 = $date;
        $disk = Storage::disk('local');

        $ptdata = $this->loadPatientStorageJson(
            $FolderName.'/patient_details.txt',
            PatientModel::where('MrdNo', $mrdno)->first()
        );
        $queuedata = $this->loadPatientStorageJson(
            $FolderName.'/'.$FolderName2.'/queue.txt',
            QueueManagement::where(['MrdNo' => $mrdno, 'InDate' => $date, 'VisitNo' => $visitno])->first()
                ?: QueueManagement::where(['MrdNo' => $mrdno, 'InDate' => $date])->first()
        );
        $optodata = $this->resolveOptoStorageData($mrdno, $date, $visitno);
        $optoRecord = $this->findOrCreateOptoRecord($mrdno, $visitno, $date);
        $opto_data = ['items' => $optoRecord->toArray()];
        $OptoId = $optoRecord->id;
        $consultdata = $this->resolveConsultantStorageData($mrdno, $date, $visitno);
        $consultRecord = $this->findOrCreateConsultantRecord($mrdno, $visitno, $date);
        $consult_data = ['items' => $consultRecord->toArray()];
        $consult_treatdata = $this->resolveConsultantTreatmentStorageData($mrdno, $date, $visitno);
        $consultTreatRecord = $this->findOrCreateConsultantTreatmentRecord($mrdno, $visitno, $date);
        $consult_treat_data = ['items' => $consultTreatRecord->toArray()];
        $visitList = (new MasterController)->getPatientVisit($mrdno);
        $visitlist = json_encode(array('items' => $visitList));

        //$PtBal = (new QueueController)->getPatientBal($mrdno);
        //$totalPatient = (new QueueController)->totalPatient();
        //$totalCheckPatient = (new QueueController)->totalCheckPatient();
        //$totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $PtBal = 0;
        $totalPatient = 0;
        $totalCheckPatient = 0;
        $totalUncheckPatient = 0;
        //$refbylist = OptoModel::select('RefBy')->distinct()->get();
        $consultantList = (new MasterController)->consultantList();
        $optometristList = (new MasterController)->optometristList();
        $optometristList2 = (new MasterController)->optometristList2();
        $sendToUserList = (new MasterController)->optoSendToUserList();
        $defaultSendToUserId = (new MasterController)->defaultOptoSendToUserId();
        $pomspecinstList = (new SpecInstController)->SpecInstList('PlanOfMang');
        $remarkspecinstList = (new SpecInstController)->SpecInstList('Remark');

        $consult_data = json_decode($consultdata,true);
        $clinicname = $consult_data['items']['ClinicName'] ?? '';
        $clinicnameList = (new SpecialityController)->getSpecClinicName();
        $clinicdocnameList = (new SpecialityController)->getSpecConsultant2($clinicname);
        $youtubelinkList = (new YoutubeController)->getNoteName();
        $refdoclist = RefDocModel::all();
        $autorefmasterlist = Schema::hasTable('tbl_autoref_master')
            ? AutorefMasterModel::where('Status', 1)->orderBy('Name')->get()
            : collect([]);
        $referAssignId = (int) request()->query('referAssignId', 0);
        $referAssignRow = null;
        if ($referAssignId > 0) {
            $referAssignRow = OptoSendAssignModel::find($referAssignId);
        }
        if (!$referAssignRow) {
            $referAssignRow = OptoSendAssignModel::where('MrdNo', $mrdno)
                ->where('VisitNo', $visitno)
                ->where('VisitDate', $date)
                ->where(function ($query) {
                    $query->whereNull('OutStatus')->orWhere('OutStatus', 0);
                })
                ->orderByDesc('AssignDateTime')
                ->first();
        }
        if ($referAssignRow && (int) ($referAssignRow->OutStatus ?? 0) === 1) {
            $referAssignId = 0;
            $referAssignRow = null;
        } elseif ($referAssignRow) {
            $referAssignId = (int) $referAssignRow->id;
        } else {
            $referAssignId = 0;
        }
        //$compDays = (new MasterController)->compDays();
        //$files = Storage::disk('local')->files();
        $visitDocuments = Schema::hasTable('tbl_visit_documents')
            ? VisitDocumentModel::where('MrdNo', $mrdno)
                ->where('VisitNo', $visitno)
                ->where('VisitDate', $date)
                ->orderByDesc('id')
                ->get()
            : collect([]);
        return view('opd/editoptoform',['refdoclist'=>$refdoclist,'autorefmasterlist'=>$autorefmasterlist,'youtubelinkList'=>$youtubelinkList,'remarkspecinstList'=>$remarkspecinstList,'pomspecinstList'=>$pomspecinstList,'clinicdocnameList'=>$clinicdocnameList,'clinicnameList'=>$clinicnameList,'optometristList'=>$optometristList,'optometristList2'=>$optometristList2,'sendToUserList'=>$sendToUserList,'consultantList'=>$consultantList,'visitlist'=>$visitlist,'optodata'=>$optodata,'opto_data'=>$opto_data,'consultdata'=>$consultdata,'consult_data'=>$consult_data,'consult_treatdata'=>$consult_treatdata,'consult_treat_data'=>$consult_treat_data
                    ,'MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$visitno,'OptoId'=>$OptoId,'ptdata'=>$ptdata,'PtBal'=>$PtBal,'queuedata'=>$queuedata
                    ,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient
                    ,'referAssignId'=>$referAssignId,'referAssignRow'=>$referAssignRow,'defaultSendToUserId'=>$defaultSendToUserId
                    ,'visitDocuments'=>$visitDocuments]); 
      
        
       
    }

    function saveOpto(Request $req){
       $backDateError = assertCanSaveVisitDate($req->VisitDate);
       if ($backDateError !== null) {
           return response()->json(['message' => $backDateError], 403);
       }

       if($req->action == 'Save'){
        $OptoModel = new OptoModel;
        $ConsultantModel = new ConsultantModel;
        }
        else{
        $OptoModel = !empty($req->id) ? OptoModel::find($req->id) : null;
        if (!$OptoModel
            || (string) ($OptoModel->MrdNo ?? '') !== (string) $req->MrdNo
            || (string) ($OptoModel->VisitDate ?? '') !== (string) $req->VisitDate
            || (int) ($OptoModel->VisitNo ?? 0) !== (int) $req->VisitNo) {
            $OptoModel = $this->findOrCreateOptoRecord($req->MrdNo, $req->VisitNo, $req->VisitDate);
        }
        }
       $OptoModel->MrdNo = $req->MrdNo; $OptoModel->VisitNo = $req->VisitNo;
       $OptoModel->VisitDate = $req->VisitDate; $OptoModel->PatientName = $req->PatientName;
       $OptoModel->Age = $req->Age; $OptoModel->Gender = $req->Gender;
       $OptoModel->Complaint1 = $req->Complaint1; $OptoModel->Complaint2 = $req->Complaint2;
       $OptoModel->Complaint3 = $req->Complaint3; $OptoModel->CompDays1 = $req->CompDays1;
       $OptoModel->CompDays2 = $req->CompDays2;$OptoModel->CompDays3 = $req->CompDays3;
       $OptoModel->CompEyes1 = $req->CompEyes1;$OptoModel->CompEyes2 = $req->CompEyes2;
       $OptoModel->CompEyes3 = $req->CompEyes3;$OptoModel->PastHistory = $req->PastHistory;
       $OptoModel->ChkDm = $req->ChkDm;$OptoModel->ChkHt = $req->ChkHt;
       $OptoModel->ChkCad = $req->ChkCad;$OptoModel->ChkProst = $req->ChkProst;
       $OptoModel->ChkCopd = $req->ChkCopd;$OptoModel->ChkOther = $req->ChkOther;
       $OptoModel->TxtOther = $req->TxtOther;$OptoModel->DmFrom = $req->DmFrom;
       $OptoModel->HtFrom = $req->HtFrom;$OptoModel->CadFrom = $req->CadFrom;
       $OptoModel->ProstFrom = $req->ProstFrom;$OptoModel->CopdFrom = $req->CopdFrom;
       $OptoModel->OtherFrom = $req->OtherFrom;$OptoModel->DmPeriod = $req->DmPeriod;
       $OptoModel->HtPeriod = $req->HtPeriod;$OptoModel->CadPeriod = $req->CadPeriod;
       $OptoModel->ProstPeriod = $req->ProstPeriod;$OptoModel->CopdPeriod = $req->CopdPeriod;
       $OptoModel->OtherPeriod = $req->OtherPeriod;$OptoModel->AllergyHistory = $req->AllergyHistory;
       $OptoModel->MedicalHistory = $req->MedicalHistory;$OptoModel->Addictions = $req->Addictions;
       $OptoModel->VaRe = $req->VaRe;$OptoModel->VaPhRe = $req->VaPhRe;
       $OptoModel->OgRe = $req->OgRe;$OptoModel->VaLe = $req->VaLe;
       $OptoModel->VaPhLe = $req->VaPhLe;$OptoModel->OgLe = $req->OgLe;
       $OptoModel->PgSphRe = $req->PgSphRe;$OptoModel->PgCylRe = $req->PgCylRe;
       $OptoModel->PgAxisRe = $req->PgAxisRe;$OptoModel->PgNearAddRe = $req->PgNearAddRe;
       $OptoModel->PgSphLe = $req->PgSphLe;$OptoModel->PgCylLe = $req->PgCylLe;
       $OptoModel->PgAxisLe = $req->PgAxisLe;$OptoModel->PgNearAddLe = $req->PgNearAddLe;
       $OptoModel->RetHorzRe = $req->RetHorzRe;$OptoModel->RetHorzReAxis = $req->RetHorzReAxis;
       $OptoModel->RetVertRe = $req->RetVertRe;$OptoModel->RetVertReAxis = $req->RetVertReAxis;
       $OptoModel->RetHorzLe = $req->RetHorzLe;$OptoModel->RetHorzLeAxis = $req->RetHorzLeAxis;
       $OptoModel->RetVertLe = $req->RetVertLe;$OptoModel->RetVertLeAxis = $req->RetVertLeAxis;
       $OptoModel->SrSphRe = $req->SrSphRe;$OptoModel->SrCylRe = $req->SrCylRe;
       $OptoModel->SrAxisRe = $req->SrAxisRe;$OptoModel->SrNearAddRe = $req->SrNearAddRe;
       $OptoModel->SrVaGlassRe = $req->SrVaGlassRe;$OptoModel->SrNvRe = $req->SrNvRe;
       $OptoModel->SrSphLe = $req->SrSphLe;$OptoModel->SrCylLe = $req->SrCylLe;
       $OptoModel->SrAxisLe = $req->SrAxisLe;$OptoModel->SrNearAddLe = $req->SrNearAddLe;
       $OptoModel->SrVaGlassLe = $req->SrVaGlassLe;$OptoModel->SrNvLe = $req->SrNvLe;
       $OptoModel->GlassType = $req->GlassType;$OptoModel->Uses = $req->Uses;
    //    if($req->GlassType == ''){
    //     $OptoModel->GlassType = '';
    //    }
    //    else{
    //     $OptoModel->GlassType = implode(",",$req->GlassType);
    //    }
    //    if($req->GlassType == ''){
    //     $OptoModel->Uses = '';
    //    }
    //    else{
    //     $OptoModel->Uses = implode(",",$req->Uses);
    //    }
       
       $OptoModel->Remarks = $req->Remarks;$OptoModel->ChkDilate = $req->ChkDilate;
       $OptoModel->SlRe = $req->SlRe;$OptoModel->SlLe = $req->SlLe;
       $OptoModel->PresentIllness = $req->PresentIllness;$OptoModel->OptNotes = $req->OptNotes;

       $OptoModel->RefBy = $req->RefBy;$OptoModel->Category = $req->Category;
       $OptoModel->Dialated = $req->Dialated;$OptoModel->DiaEye = $req->DiaEye;
       $OptoModel->OtPatient = $req->OtPatient;$OptoModel->ColorVision = $req->ColorVision;
       $OptoModel->IopNctRe = $req->IopNctRe;$OptoModel->IopNctLe = $req->IopNctLe;
       $OptoModel->IopAtRe = $req->IopAtRe;$OptoModel->IopAtLe = $req->IopAtLe;

       $OptoModel->RefSphRe = $req->RefSphRe;$OptoModel->RefCylRe = $req->RefCylRe;
       $OptoModel->RefAxisRe = $req->RefAxisRe;$OptoModel->RefK1Re = $req->RefK1Re;
       $OptoModel->RefK1AxisRe = $req->RefK1AxisRe;$OptoModel->RefK2Re = $req->RefK2Re;
       $OptoModel->RefK2AxisRe = $req->RefK2AxisRe;$OptoModel->RefDiffRe = $req->RefDiffRe;
       $OptoModel->RefSphLe = $req->RefSphLe;$OptoModel->RefCylLe = $req->RefCylLe;
       $OptoModel->RefAxisLe = $req->RefAxisLe;$OptoModel->RefK1Le = $req->RefK1Le;
       $OptoModel->RefK1AxisLe = $req->RefK1AxisLe;$OptoModel->RefK2Le = $req->RefK2Le;
       $OptoModel->RefK2AxisLe = $req->RefK2AxisLe;$OptoModel->RefDiffLe = $req->RefDiffLe;

       if (Schema::hasColumn('tbl_optometrist', 'AutorefId')) {
           $OptoModel->AutorefId = $req->AutorefId ?: null;
           $OptoModel->AutorefSphRe = $req->AutorefSphRe;
           $OptoModel->AutorefCylRe = $req->AutorefCylRe;
           $OptoModel->AutorefAxisRe = $req->AutorefAxisRe;
           $OptoModel->AutorefSphLe = $req->AutorefSphLe;
           $OptoModel->AutorefCylLe = $req->AutorefCylLe;
           $OptoModel->AutorefAxisLe = $req->AutorefAxisLe;
       }

       $OptoModel->VaLeNear = $req->VaLeNear;$OptoModel->VaReNear = $req->VaReNear;
       $OptoModel->ConfirmConsult = $req->ConfirmConsult;
       $OptoModel->PrintGls = $req->PrintGls;
       $OptoModel->CrSrSphRe = $req->CrSrSphRe; $OptoModel->CrSrCylRe = $req->CrSrCylRe;
       $OptoModel->CrSrAxisRe = $req->CrSrAxisRe; $OptoModel->CrSrNearAddRe = $req->CrSrNearAddRe;
       $OptoModel->CrSrVaGlassRe = $req->CrSrVaGlassRe; $OptoModel->CrSrNvRe = $req->CrSrNvRe;
       $OptoModel->CrSrSphLe = $req->CrSrSphLe; $OptoModel->CrSrCylLe = $req->CrSrCylLe;
       $OptoModel->CrSrAxisLe = $req->CrSrAxisLe; $OptoModel->CrSrNearAddLe = $req->CrSrNearAddLe;
       $OptoModel->CrSrVaGlassLe = $req->CrSrVaGlassLe; $OptoModel->CrSrNvLe = $req->CrSrNvLe;
       $OptoModel->PrintCrRef = $req->PrintCrRef;

       $OptoModel->IopReTime = $req->IopReTime;
       $OptoModel->IopLeTime = $req->IopLeTime;
       $OptoModel->ConfirmOpto = $req->ConfirmOpto;
       $OptoModel->IopAtRe2 = $req->IopAtRe2;
       $OptoModel->IopAtLe2 = $req->IopAtLe2;

       
    //    if($req->ConfirmOpto == ''){
    //         $OptoModel->ConfirmOpto = '';
    //         }
    //         else{
    //          $OptoModel->ConfirmOpto = implode(",",$req->ConfirmOpto);
    //         }
           

       $OptoModel->CreatedBy = 19;
       $OptoModel->ModifiedBy = 19;
       $OptoModel->save();
       if($req->ConfirmOpto == 0){
        $OptoName = "None";
       }
       else{
        $result = UserMaster::select('Name')->where('id',$req->ConfirmOpto)->first();
        $OptoName = $result ? $result->Name : 'None';
       }

       if(empty($req->ConfirmConsult) || $req->ConfirmConsult == 0){
        $ConsultName = "None";
       }
       else{
        $result2 = UserMaster::select('Name')->where('id',$req->ConfirmConsult)->first();
        $ConsultName = $result2 ? $result2->Name : 'None';
       }

        
        QueueManagement::where(['MrdNo'=>$req->MrdNo,'InDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])
                        ->update(['OptoId'=>$req->ConfirmOpto,'ConfirmOpto'=>$OptoName,'Consultant'=>$req->ConfirmConsult,'ConsultantName'=>$ConsultName]);
        TempQueueManagement::where(['MrdNo'=>$req->MrdNo,'InDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])
                        ->update(['OptoId'=>$req->ConfirmOpto,'ConfirmOpto'=>$OptoName,'Consultant'=>$req->ConfirmConsult,'ConsultantName'=>$ConsultName]);

       if($req->Dialated == 1){
        QueueController::applyQueueDilatedState($req->MrdNo, $req->VisitDate, $req->VisitNo, true);
        ConsultantModel::where(['MrdNo'=>$req->MrdNo,'VisitDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])->update(['ConsDialated'=>1,'ConsDiaEye'=>$req->DiaEye]);
       }
       else{
        QueueController::applyQueueDilatedState($req->MrdNo, $req->VisitDate, $req->VisitNo, false);
        ConsultantModel::where(['MrdNo'=>$req->MrdNo,'VisitDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])->update(['ConsDialated'=>0,'ConsDiaEye'=>$req->DiaEye]);
       }

       if($req->action == 'Save'){
       $ConsultantModel->PatientName = $req->PatientName;      
       $ConsultantModel->MrdNo = $req->MrdNo; 
       $ConsultantModel->VisitNo = $req->VisitNo;
       $ConsultantModel->VisitDate = $req->VisitDate;
       $ConsultantModel->CreatedBy = 19;
       $ConsultantModel->ModifiedBy = 19;
       $ConsultantModel->save();
       }

       $FolderName = $req->MrdNo;
       $FolderName2 = $req->VisitDate;
       $opto = "opto.txt";
       $consultant = "consultant.txt";

       $opto_result = OptoModel::select()->where(['id'=>$OptoModel->id])->first();    
       $opto_data = json_encode(array('items' => $opto_result));

       $consult_result = ConsultantModel::select()->where(['MrdNo'=>$req->MrdNo,'VisitDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])->first();
       $consult_data = json_encode(array('items' => $consult_result));
       
       $queue_result = QueueManagement::select()->where(['MrdNo'=>$req->MrdNo,'InDate'=>$req->VisitDate,'VisitNo'=>$req->VisitNo])->first();
       $queue_data = json_encode(array('items' => $queue_result));
       Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
       Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
       Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
       return 1;
       //return redirect('/optoform/'.$req->MrdNo.'/'.$req->VisitDate.'/'.$req->VisitNo.'?page=tab1');
    }
    
    function corneaPrint($mrdno,$visitno,$visitdate){
        $FolderName = $mrdno;
        $FolderName2 = $visitdate;
        $ptdata = Storage::disk('local')->get($FolderName."/patient_details.txt");
        $queuedata = Storage::disk('local')->get($FolderName."/".$FolderName2."/queue.txt");
        $optodata = Storage::disk('local')->get($FolderName."/".$FolderName2."/opto.txt");
        $consultdata = Storage::disk('local')->get($FolderName."/".$FolderName2."/consultant.txt");
        $pt_data = json_decode($ptdata,true);
        $queue_data = json_decode($queuedata,true);
        $opto_data = json_decode($optodata,true);
        $consult_data = json_decode($consultdata,true);
        return view('/opd/cornea-print',['queue_data'=>$queue_data,'pt_data'=>$pt_data,'opto_data'=>$opto_data,'consult_data'=>$consult_data]);
    }
    
    function opdDetailPrint($mrdno,$visitno,$visitdate){
        // $ptsummary =  DB::table('tbl_queue_managements as tq')
        // ->join('tbl_patients as tp', 'tp.MrdNo', '=', 'tq.MrdNo')
        // ->join('tbl_optometrist as topt',function($join){
        //     $join->on("topt.MrdNo","=","tq.MrdNo")
        //         ->on("topt.VisitNo","=","tq.VisitNo");
        // })
        // ->join('tbl_consultants as tc',function($join){
        //     $join->on("tc.MrdNo","=","tq.MrdNo")
        //         ->on("tc.VisitNo","=","tq.VisitNo");
        // })
        // ->where(['topt.MrdNo'=>$mrdno,'topt.VisitNo'=>$visitno])
        // ->select('tq.*','tp.City','tp.Age','tp.Gender','tp.Phone','tp.Address','topt.*','tc.*')
        // ->groupBy('tq.InDate')
        // ->get();

        // $ptsummary =  DB::table('tbl_optometrist as topt')
        //             ->join('tbl_patients as tp', 'tp.MrdNo', '=', 'topt.MrdNo')
        //             ->leftjoin('tbl_users as tu', 'tu.id', '=', 'topt.ConfirmConsult')
        //             ->join('tbl_consultants as tc',function($join){
        //                     $join->on("topt.MrdNo","=","tc.MrdNo")
        //                     ->on("topt.VisitDate","=","tc.VisitDate")
        //                         ->on("topt.VisitNo","=","tc.VisitNo");
        //                 })
        //             ->join('tbl_consultant_treatments as tct',function($join){
        //                     $join->on("topt.MrdNo","=","tct.MrdNo")
        //                     ->on("topt.VisitDate","=","tct.VisitDate")
        //                         ->on("topt.VisitNo","=","tct.VisitNo");
        //                 })
        //             ->where(['topt.MrdNo'=>$mrdno,'topt.VisitNo'=>$visitno,'topt.VisitDate'=>$visitdate])
        //  ->select('tu.Name As DocName','tp.City','tp.Age as ptage','tp.Gender as ptgender','tp.Phone','tp.Address','tp.PatientName as ptPatientName','topt.PrintGls as Print_Gls','topt.*','tc.*','tct.*')
        //  ->get();
        //return $ptsummary;exit();
        //$Treat_Name1 = $this->convertMarathi('TAB',1,'O.D.','X 5 DAYS');
        // $TreatType1 = $ptsummary[0]->TreatType1;
        // $TreatDose1 = $ptsummary[0]->TreatDose1;
        // $TreatFreq1 = $ptsummary[0]->TreatFreq1;
        // $TreatDur1 = $ptsummary[0]->TreatDur1;
        $FolderName = $mrdno;
        $FolderName2 = $visitdate;
        $ptdata = Storage::disk('local')->get($FolderName."/patient_details.txt");
        $queuedata = Storage::disk('local')->get($FolderName."/".$FolderName2."/queue.txt");
        $optodata = Storage::disk('local')->get($FolderName."/".$FolderName2."/opto.txt");
        $consultdata = Storage::disk('local')->get($FolderName."/".$FolderName2."/consultant.txt");
        $consult_treatdata = Storage::disk('local')->get($FolderName."/".$FolderName2."/consultant_treatment.txt");
        
       
        $pt_data = json_decode($ptdata,true);
        $queue_data = json_decode($queuedata,true);
        $opto_data = json_decode($optodata,true);
        $consult_data = json_decode($consultdata,true);
        $consult_treat_data = json_decode($consult_treatdata,true);

        $ConfirmConsult = $opto_data['items']['ConfirmConsult'];
        $docSign = consultantPrintSignFromUserId($ConfirmConsult);
        $DocName = $docSign['DocName'];
        $DocSign = $docSign['DocSign'];
        $DocSignWidth = $docSign['DocSignWidth'];
        $DocSignHeight = $docSign['DocSignHeight'];
        
        $Treat_Name1 = $this->convertMarathi($consult_treat_data['items']['TreatType1'],$consult_treat_data['items']['TreatDose1'],
                                            $consult_treat_data['items']['TreatFreq1'],$consult_treat_data['items']['TreatDur1'],$consult_treat_data['items']['TreatEye1']);
        $Treat_Name2 = $this->convertMarathi($consult_treat_data['items']['TreatType2'],$consult_treat_data['items']['TreatDose2'],
                                            $consult_treat_data['items']['TreatFreq2'],$consult_treat_data['items']['TreatDur2'],$consult_treat_data['items']['TreatEye2']);
        $Treat_Name3 = $this->convertMarathi($consult_treat_data['items']['TreatType3'],$consult_treat_data['items']['TreatDose3'],
                                            $consult_treat_data['items']['TreatFreq3'],$consult_treat_data['items']['TreatDur3'],$consult_treat_data['items']['TreatEye3']);
        $Treat_Name4 = $this->convertMarathi($consult_treat_data['items']['TreatType4'],$consult_treat_data['items']['TreatDose4'],
                                            $consult_treat_data['items']['TreatFreq4'],$consult_treat_data['items']['TreatDur4'],$consult_treat_data['items']['TreatEye4']);
        $Treat_Name5 = $this->convertMarathi($consult_treat_data['items']['TreatType5'],$consult_treat_data['items']['TreatDose5'],
                                            $consult_treat_data['items']['TreatFreq5'],$consult_treat_data['items']['TreatDur5'],$consult_treat_data['items']['TreatEye5']);
        $Treat_Name6 = $this->convertMarathi($consult_treat_data['items']['TreatType6'],$consult_treat_data['items']['TreatDose6'],
                                            $consult_treat_data['items']['TreatFreq6'],$consult_treat_data['items']['TreatDur6'],$consult_treat_data['items']['TreatEye6']);
        $Treat_Name7 = $this->convertMarathi($consult_treat_data['items']['TreatType7'],$consult_treat_data['items']['TreatDose7'],
                                            $consult_treat_data['items']['TreatFreq7'],$consult_treat_data['items']['TreatDur7'],$consult_treat_data['items']['TreatEye7']);
        $Treat_Name8 = $this->convertMarathi($consult_treat_data['items']['TreatType8'],$consult_treat_data['items']['TreatDose8'],
                                            $consult_treat_data['items']['TreatFreq8'],$consult_treat_data['items']['TreatDur8'],$consult_treat_data['items']['TreatEye8']);
        $Treat_Name9 = $this->convertMarathi($consult_treat_data['items']['TreatType9'],$consult_treat_data['items']['TreatDose9'],
                                            $consult_treat_data['items']['TreatFreq9'],$consult_treat_data['items']['TreatDur9'],$consult_treat_data['items']['TreatEye9']);
        $Treat_Name10 = $this->convertMarathi($consult_treat_data['items']['TreatType10'],$consult_treat_data['items']['TreatDose10'],
                                            $consult_treat_data['items']['TreatFreq10'],$consult_treat_data['items']['TreatDur10'],$consult_treat_data['items']['TreatEye10']);
                                                                         
                                                                            
        return view('/opd/opd-details-print',['DocName'=>$DocName,'DocSign'=>$DocSign,'DocSignWidth'=>$DocSignWidth,'DocSignHeight'=>$DocSignHeight,
        'queue_data'=>$queue_data,'pt_data'=>$pt_data,'opto_data'=>$opto_data,'consult_data'=>$consult_data,
        'consult_treat_data'=>$consult_treat_data,'TreatName1'=>$Treat_Name1
        ,'TreatName2'=>$Treat_Name2,'TreatName3'=>$Treat_Name3,'TreatName4'=>$Treat_Name4
        ,'TreatName5'=>$Treat_Name5,'TreatName6'=>$Treat_Name6,'TreatName7'=>$Treat_Name7
        ,'TreatName8'=>$Treat_Name8,'TreatName9'=>$Treat_Name9,'TreatName10'=>$Treat_Name10]);
    }
    

    function convertMarathi($Type,$Dose,$Freq,$Dur,$Eye)
    {
       
        $result = DB::table('tbl_codepresc')->select()->where('Code',$Dose)->get();
        $cnt = $result->count();
        if($cnt > 0){
        $MarDose = $result[0]->Marathi;
        }
        else{
            $MarDose = " ";
        }

        $result2 = DB::table('tbl_codepresc')->select('Marathi')->where('Code',$Type)->get();
        $cnt2 = $result2->count();
        if($cnt2 > 0){
        $MarType = $result2[0]->Marathi;
        }
        else{
            $MarType = " ";
        }
       

        $result3 = DB::table('tbl_codepresc')->select('Marathi')->where('Code',$Freq)->get();
        $cnt3 = $result3->count();

        if($cnt3 > 0){
        $MarFreq = $result3[0]->Marathi;
        }
        else{
            $MarFreq = " ";
        }
     

        $result4 = DB::table('tbl_codepresc')->select('Marathi')->where('Code',$Dur)->get();
        $cnt4 = $result4->count();
        if($cnt4 > 0){
        $MarDur = $result4[0]->Marathi;
        }
        else{
            $MarDur = " ";
        }
        
        $result5 = DB::table('tbl_codepresc')->select('Marathi')->where('Code',$Eye)->get();
        $cnt5 = $result5->count();
        if($cnt5 > 0){
        $MarEye = $result5[0]->Marathi;
        }
        else{
            $MarEye = " ";
        }
        $TranslateMarathi = $MarDose." ".$MarType." ".$MarFreq." ".$MarDur." ".$MarEye;
        return $TranslateMarathi;
    }
    
    function patientCheck(Request $req){
        $mrdno = $req->mrdno;
        $visitno = $req->visitno;
        $OutTime = date('H:i:s');
        ConsultantModel::where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno])->update(['Checked'=>1]);
        //VisitModel::where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno])->update(['Checked'=>1]);
        OptoModel::where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno])->update(['Checked'=>1]);
        QueueManagement::where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno])->update(['Checked'=>1,'OutTime'=>$OutTime,'chkstatus'=>1]);
        TempQueueManagement::where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno])->update(['Checked'=>1,'OutTime'=>$OutTime,'chkstatus'=>1]);
        return 1;
    }

    function getMaxVisitNo(Request $req){
        $mrdno = $req->mrdno;
        $visitdate = $req->visitdate;
        $qid = (int) $req->qid;
        QueueController::recordRefractionTimeIfOptometrist($qid);
        $checkstatus = QueueManagement::select('Checked','VisitNo','InDate','PatientName')->where('id',$qid)->first();
        $PatientName = $checkstatus->PatientName;
        $check_status = $checkstatus->Checked;
        $visit_no = $checkstatus->VisitNo;
        //return $visit_no;
        if($visit_no == 0){
            // $result = OptoModel::select('VisitNo')->where(['MrdNo'=>$mrdno,'VisitDate'=>$visitdate])->get();
            // $ctn22 = $result->count();
            // if($ctn22 > 0){
            //     $VisitNo =  $result[0]->VisitNo;
            // //QueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->update(['VisitNo'=>$VisitNo]);
            // QueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
            // }
            // else{
            // $maxid = OptoModel::select()->where(['MrdNo'=>$mrdno])->max('VisitNo');
            // $VisitNo = $maxid+1;
            // QueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
            // }
            $maxid = OptoModel::select()->where(['MrdNo'=>$mrdno])->max('VisitNo');
            $VisitNo = $maxid+1;
            QueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
            TempQueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
        }
        else if($visit_no != 0){
            $VisitNo = $checkstatus->VisitNo;
        }
        else{
        $result = OptoModel::select()->where(['MrdNo'=>$mrdno,'Checked'=>0,'VisitDate'=>$visitdate])->get();
        $cnt = $result->count();
        if($cnt > 0){
            $VisitNo = $result[0]->VisitNo;
        }
        else{
            $maxid = OptoModel::select()->where(['MrdNo'=>$mrdno])->max('VisitNo');
            $VisitNo = $maxid+1;
            QueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
            TempQueueManagement::where(['id'=>$qid])->update(['VisitNo'=>$VisitNo]);
        }
    }

    
            // $CurrDate = $visitdate;
            // $FolderName = $mrdno;
            // $FolderName2 = $CurrDate;
            // $opto = "opto.txt";
            // $consultant = "consultant.txt";
            // $consultant_treatment = "consultant_treatment.txt";
            // if(Storage::disk('local')->exists($FolderName."/".$FolderName2)) {
            //     //echo "exit";
            // // if(Storage::disk('local')->exists($FolderName."/".$FolderName2."/opto.txt")){}
            // // else{
            // // $opto_result = OptoModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$visitdate])->first();    
            // // $opto_data = json_encode(array('items' => $opto_result));
            // // Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
            // // }

            // // if(Storage::disk('local')->exists($FolderName."/".$FolderName2."/consultant.txt")){}
            // // else{
            // //     $consult_result = ConsultantModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$visitdate])->first();
            // //     $consult_data = json_encode(array('items' => $consult_result));
            // //     Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
            // // }

            // // if(Storage::disk('local')->exists($FolderName."/".$FolderName2."/consultant_treatment.txt")){}
            // // else{
            // //     $consulttreat_result = ConsultantTreatmentModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$visitdate])->first();
            // // $consulttreat_data = json_encode(array('items' => $consulttreat_result));
            // // Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant_treatment, $consulttreat_data);
            // // }
            
            // // if(Storage::disk('local')->exists($FolderName."/".$FolderName2."/queue.txt")){}
            // // else{
            // //     $queue_result = QueueManagement::select()->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->first();
            // //     $queue_data = json_encode(array('items' => $queue_result));
            // //     Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
            // // }
            
            // // $visitList = (new MasterController)->getPatientVisit($mrdno);
            // // $visitdate_data = json_encode(array('items' => $visitList));
            // // Storage::disk('local')->put($FolderName."/visitlist.txt", $visitdate_data);
            // }
            // else{
            
            // $Visit = new VisitModel;
            // $Visit->MrdNo = $mrdno;
            // $Visit->PatientName = $PatientName;
            // $Visit->VisitDate = $visitdate;
            // $Visit->VisitNo = $VisitNo;
            // $Visit->save();
            // $VisitPostId = $Visit->id;

            // $OptoModel = new OptoModel;
            // $OptoModel->MrdNo = $mrdno; $OptoModel->VisitNo = $VisitNo;
            // $OptoModel->VisitDate = $visitdate; $OptoModel->PatientName = $PatientName;
            // $OptoModel->AllergyHistory = 'No history of allergy';
            // $OptoModel->CreatedBy = 19;
            // $OptoModel->ModifiedBy = 19;
            // $OptoModel->save();
            // $OptoPostId = $OptoModel->id;

            // $ConsultantModel = new ConsultantModel;
            // $ConsultantModel->MrdNo = $mrdno; $ConsultantModel->VisitNo = $VisitNo;
            // $ConsultantModel->VisitDate = $visitdate; $ConsultantModel->PatientName = $PatientName;
            // $ConsultantModel->CreatedBy = 19;
            // $ConsultantModel->ModifiedBy = 19;
            // $ConsultantModel->save();
            // $ConsultantPostId = $ConsultantModel->id;

            // $ConsultantTreatmentModel = new ConsultantTreatmentModel;
            // $ConsultantTreatmentModel->MrdNo = $mrdno; $ConsultantTreatmentModel->VisitNo = $VisitNo;
            // $ConsultantTreatmentModel->VisitDate = $visitdate;
            // $ConsultantTreatmentModel->save();
            // $ConsultantTreatmentPostId = $ConsultantTreatmentModel->id;
            
            // $opto_result = OptoModel::select()->where(['id'=>$OptoPostId])->first();    
            // $opto_data = json_encode(array('items' => $opto_result));

            // $consult_result = ConsultantModel::select()->where(['id'=>$ConsultantPostId])->first();
            // $consult_data = json_encode(array('items' => $consult_result));
            
            // $consulttreat_result = ConsultantTreatmentModel::select()->where(['id'=>$ConsultantTreatmentPostId])->first();
            // $consulttreat_data = json_encode(array('items' => $consulttreat_result));

            // $queue_result = QueueManagement::select()->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->first();
            // $queue_data = json_encode(array('items' => $queue_result));
            // Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
            // Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
            // Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
            // Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant_treatment, $consulttreat_data);

            // $visitList = (new MasterController)->getPatientVisit($mrdno);
            // $visitdate_data = json_encode(array('items' => $visitList));
            // Storage::disk('local')->put($FolderName."/visitlist.txt", $visitdate_data);
            // }

            // $patient_result = PatientModel::select()->where(['MrdNo'=>$mrdno])->first();
            // $patient_data = json_encode(array('items' => $patient_result));
            // Storage::disk('local')->put($FolderName."/patient_details.txt", $patient_data);
            
            //return $visitList;
            
        return $VisitNo;
    }
    function getVisitNoDate(Request $req){
        $val = $req->val;
        $seperate = explode(" / ", $val);
        $VisitDate = $seperate[0];
        $VisionNo = $seperate[1];
        return json_encode(array('VisitDate'=>$VisitDate,'VisionNo'=>$VisionNo));
    }

    function copyRecord(Request $req){
        $req->session()->put('MrdNo',$req->MrdNo);
        $req->session()->put('VisitNo',$req->VisitNo);
        $req->session()->put('VisitDate',$req->VisitDate);
    }
    function pasteRecord(Request $req){
        $CopyMrdno = Session::get('MrdNo');
        $CopyVisitNo = Session::get('VisitNo');
        $CopyVisitDate = Session::get('VisitDate');

        $result = OptoModel::select()->where(['MrdNo'=>$CopyMrdno,'VisitNo'=>$CopyVisitNo,'VisitDate'=>$CopyVisitDate])->first();
        //$newTask = $result->replicate();
        session()->pull('MrdNo');
        session()->pull('VisitNo');
        session()->pull('VisitDate');
        return json_encode(array('result'=>$result));
     
       
    }

    function opdShortDetailPrint($mrdno,$visitno,$visitdate){
        // $ptsummary =  DB::table('tbl_optometrist as topt')
        //             ->join('tbl_patients as tp', 'tp.MrdNo', '=', 'topt.MrdNo')
        //             ->leftjoin('tbl_users as tu', 'tu.id', '=', 'topt.ConfirmConsult')
                    
        //             ->join('tbl_consultants as tc',function($join){
        //                     $join->on("topt.MrdNo","=","tc.MrdNo")
        //                     ->on("topt.VisitDate","=","tc.VisitDate")
        //                         ->on("topt.VisitNo","=","tc.VisitNo");
        //                 })
        //             ->join('tbl_consultant_treatments as tct',function($join){
        //                     $join->on("topt.MrdNo","=","tct.MrdNo")
        //                     ->on("topt.VisitDate","=","tct.VisitDate")
        //                         ->on("topt.VisitNo","=","tct.VisitNo");
        //                 })
        //             ->where(['topt.MrdNo'=>$mrdno,'topt.VisitNo'=>$visitno,'topt.VisitDate'=>$visitdate])
        //  ->select('tu.Name As DocName','tp.City','tp.Age as ptage','tp.Gender as ptgender','tp.Phone','tp.Address','tp.PatientName as ptPatientName','topt.PrintGls as Print_Gls','topt.*','tc.*','tct.*')
        //  ->get();
        $FolderName = $mrdno;
        $FolderName2 = $visitdate;
        $ptdata = Storage::disk('local')->get($FolderName."/patient_details.txt");
        $queuedata = Storage::disk('local')->get($FolderName."/".$FolderName2."/queue.txt");
        $optodata = Storage::disk('local')->get($FolderName."/".$FolderName2."/opto.txt");
        $consultdata = Storage::disk('local')->get($FolderName."/".$FolderName2."/consultant.txt");
        $consult_treatdata = Storage::disk('local')->get($FolderName."/".$FolderName2."/consultant_treatment.txt");
        
       
        $pt_data = json_decode($ptdata,true);
        $queue_data = json_decode($queuedata,true);
        $opto_data = json_decode($optodata,true);
        $consult_data = json_decode($consultdata,true);
        $consult_treat_data = json_decode($consult_treatdata,true);

        $ConfirmConsult = $opto_data['items']['ConfirmConsult'];
        $docSign = consultantPrintSignFromUserId($ConfirmConsult);
        $DocName = $docSign['DocName'];
        $DocSign = $docSign['DocSign'];
        $DocSignWidth = $docSign['DocSignWidth'];
        $DocSignHeight = $docSign['DocSignHeight'];

        $Treat_Name1 = $this->convertMarathi($consult_treat_data['items']['TreatType1'],$consult_treat_data['items']['TreatDose1'],
        $consult_treat_data['items']['TreatFreq1'],$consult_treat_data['items']['TreatDur1'],$consult_treat_data['items']['TreatEye1']);
        $Treat_Name2 = $this->convertMarathi($consult_treat_data['items']['TreatType2'],$consult_treat_data['items']['TreatDose2'],
            $consult_treat_data['items']['TreatFreq2'],$consult_treat_data['items']['TreatDur2'],$consult_treat_data['items']['TreatEye2']);
        $Treat_Name3 = $this->convertMarathi($consult_treat_data['items']['TreatType3'],$consult_treat_data['items']['TreatDose3'],
            $consult_treat_data['items']['TreatFreq3'],$consult_treat_data['items']['TreatDur3'],$consult_treat_data['items']['TreatEye3']);
        $Treat_Name4 = $this->convertMarathi($consult_treat_data['items']['TreatType4'],$consult_treat_data['items']['TreatDose4'],
            $consult_treat_data['items']['TreatFreq4'],$consult_treat_data['items']['TreatDur4'],$consult_treat_data['items']['TreatEye4']);
        $Treat_Name5 = $this->convertMarathi($consult_treat_data['items']['TreatType5'],$consult_treat_data['items']['TreatDose5'],
            $consult_treat_data['items']['TreatFreq5'],$consult_treat_data['items']['TreatDur5'],$consult_treat_data['items']['TreatEye5']);
        $Treat_Name6 = $this->convertMarathi($consult_treat_data['items']['TreatType6'],$consult_treat_data['items']['TreatDose6'],
            $consult_treat_data['items']['TreatFreq6'],$consult_treat_data['items']['TreatDur6'],$consult_treat_data['items']['TreatEye6']);
        $Treat_Name7 = $this->convertMarathi($consult_treat_data['items']['TreatType7'],$consult_treat_data['items']['TreatDose7'],
            $consult_treat_data['items']['TreatFreq7'],$consult_treat_data['items']['TreatDur7'],$consult_treat_data['items']['TreatEye7']);
        $Treat_Name8 = $this->convertMarathi($consult_treat_data['items']['TreatType8'],$consult_treat_data['items']['TreatDose8'],
            $consult_treat_data['items']['TreatFreq8'],$consult_treat_data['items']['TreatDur8'],$consult_treat_data['items']['TreatEye8']);
        $Treat_Name9 = $this->convertMarathi($consult_treat_data['items']['TreatType9'],$consult_treat_data['items']['TreatDose9'],
            $consult_treat_data['items']['TreatFreq9'],$consult_treat_data['items']['TreatDur9'],$consult_treat_data['items']['TreatEye9']);
        $Treat_Name10 = $this->convertMarathi($consult_treat_data['items']['TreatType10'],$consult_treat_data['items']['TreatDose10'],
            $consult_treat_data['items']['TreatFreq10'],$consult_treat_data['items']['TreatDur10'],$consult_treat_data['items']['TreatEye10']);
                                        
                                            
        return view('/opd/short-opd-print',['DocName'=>$DocName,'DocSign'=>$DocSign,'DocSignWidth'=>$DocSignWidth,'DocSignHeight'=>$DocSignHeight,
    'queue_data'=>$queue_data,'pt_data'=>$pt_data,'opto_data'=>$opto_data,'consult_data'=>$consult_data,
    'consult_treat_data'=>$consult_treat_data,'TreatName1'=>$Treat_Name1
    ,'TreatName2'=>$Treat_Name2,'TreatName3'=>$Treat_Name3,'TreatName4'=>$Treat_Name4
    ,'TreatName5'=>$Treat_Name5,'TreatName6'=>$Treat_Name6,'TreatName7'=>$Treat_Name7
    ,'TreatName8'=>$Treat_Name8,'TreatName9'=>$Treat_Name9,'TreatName10'=>$Treat_Name10]); 
    }

    function getVisitDetails(Request $req){
        $mrdno = $req->mrdno;
        $visitno = $req->visitno;
        $visitdate = $req->visitdate;
        $FolderName = $mrdno;
        $FolderName2 = $visitdate;
        $optodata = Storage::disk('local')->get($FolderName."/".$FolderName2."/opto.txt");
        $result = json_decode($optodata,true);
        //$result = OptoModel::select()->where(['MrdNo'=>$mrdno,'VisitNo'=>$visitno,'VisitDate'=>$visitdate])->first();
        return $result;
    }

    function fetchData(Request $request){
     if($request->get('query'))
     {
      $query = $request->get('query');
      $result = DB::table('tbl_treatments')->select('Treatment')->where('Treatment', 'LIKE', "{$query}%")->distinct()->orderBy('Treatment','asc')->limit(5)->get();
      if($result->count() > 0){
      return view('/masters/fetch-data',['data'=>$result]);
      }
      else{

      }
      
     }
    }

    function fetchData2(Request $request){
        if($request->get('query'))
        {
         $query = $request->get('query');
         $srno = $request->get('srno');
         $result = DB::table('tbl_drugs')->where('Name', 'LIKE', "%{$query}%")->limit(5)->get();
         if($result->count() > 0){
         return view('/masters/fetch-data2',['data'=>$result,'srno'=>$srno]);
         }
         else{
           
         }
         
        }
       }

    function saveOptoSendAssign(Request $req)
    {
        $optoId = (int) $req->input('OptoId', 0);
        if ($optoId <= 0) {
            return response()->json(['status' => 0, 'message' => 'Please select optometrist.']);
        }

        $optoUser = UserMaster::find($optoId);
        if (!$optoUser) {
            return response()->json(['status' => 0, 'message' => 'Invalid optometrist selected.']);
        }

        $uid = (int) Session::get('UserId', 0);
        $now = date('Y-m-d H:i:s');
        $saveAndOut = (int) $req->input('SaveAndOut', 0) === 1;
        $referAssignId = (int) $req->input('ReferAssignId', 0);
        $mrdno = $req->input('MrdNo');
        $visitno = $req->input('VisitNo');

        if ($referAssignId > 0) {
            $row = OptoSendAssignModel::find($referAssignId);
            if (!$row) {
                return response()->json(['status' => 0, 'message' => 'Referred assignment not found.']);
            }

            if ((int) ($row->OutStatus ?? 0) === 1) {
                return response()->json(['status' => 0, 'message' => 'Patient is already out from referred queue.']);
            }

            $row->OptoId = $optoId;
            $row->OptoName = $optoUser->Name ?? '';
            $row->Remark = $req->input('Remark');
            $row->AssignDateTime = $now;

            if ($saveAndOut) {
                $row->OutStatus = 1;
                $row->OutDateTime = $now;
            }

            $row->save();

            return response()->json([
                'status' => 1,
                'saveAndOut' => $saveAndOut ? 1 : 0,
                'referredOut' => $saveAndOut ? 1 : 0,
                'message' => $saveAndOut
                    ? 'Patient sent to ' . ($optoUser->Name ?? 'user') . ' and out from referred queue successfully.'
                    : 'Patient sent to ' . ($optoUser->Name ?? 'optometrist') . ' successfully.',
            ]);
        }

        OptoSendAssignModel::create([
            'MrdNo' => $mrdno,
            'PatientName' => $req->input('PatientName'),
            'Age' => $req->input('Age'),
            'Gender' => $req->input('Gender'),
            'Phone' => $req->input('Phone'),
            'VisitNo' => $visitno,
            'VisitDate' => $req->input('VisitDate'),
            'OptoId' => $optoId,
            'OptoName' => $optoUser->Name ?? '',
            'Remark' => $req->input('Remark'),
            'AssignDateTime' => $now,
            'OutStatus' => 0,
            'OutDateTime' => null,
            'CreatedBy' => $uid,
            'CreatedDate' => date('Y-m-d'),
        ]);

        if ($saveAndOut) {
            $outTime = date('H:i:s');
            ConsultantModel::where(['MrdNo' => $mrdno, 'VisitNo' => $visitno])->update(['Checked' => 1]);
            OptoModel::where(['MrdNo' => $mrdno, 'VisitNo' => $visitno])->update(['Checked' => 1]);
            QueueManagement::where(['MrdNo' => $mrdno, 'VisitNo' => $visitno])->update(['Checked' => 1, 'OutTime' => $outTime, 'chkstatus' => 1]);
            TempQueueManagement::where(['MrdNo' => $mrdno, 'VisitNo' => $visitno])->update(['Checked' => 1, 'OutTime' => $outTime, 'chkstatus' => 1]);
        }

        return response()->json([
            'status' => 1,
            'saveAndOut' => $saveAndOut ? 1 : 0,
            'message' => $saveAndOut
                ? 'Patient sent to referred list and marked out from queue successfully.'
                : 'Patient sent to ' . ($optoUser->Name ?? 'optometrist') . ' successfully.',
        ]);
    }

    private function loadPatientStorageJson(string $path, $fallbackRecord = null): string
    {
        $disk = Storage::disk('local');
        if ($disk->exists($path)) {
            $decoded = json_decode($disk->get($path), true);
            if (!empty($decoded['items'])) {
                return $disk->get($path);
            }
        }

        return json_encode(['items' => $fallbackRecord]);
    }

    private function storageItemsMatchVisit(?array $items, $mrdno, $date, $visitno): bool
    {
        if (empty($items['id'])) {
            return false;
        }

        return (string) ($items['MrdNo'] ?? '') === (string) $mrdno
            && (string) ($items['VisitDate'] ?? '') === (string) $date
            && (int) ($items['VisitNo'] ?? 0) === (int) $visitno;
    }

    private function findOrCreateOptoRecord($mrdno, $visitno, $visitdate)
    {
        $opto = OptoModel::where([
            'MrdNo' => $mrdno,
            'VisitDate' => $visitdate,
            'VisitNo' => $visitno,
        ])->first();

        if (!$opto) {
            $patient = PatientModel::where('MrdNo', $mrdno)->first();
            $opto = new OptoModel;
            $opto->MrdNo = $mrdno;
            $opto->VisitNo = $visitno;
            $opto->VisitDate = $visitdate;
            $opto->PatientName = $patient->PatientName ?? '';
            $opto->AllergyHistory = 'No history of allergy';
            $opto->CreatedBy = Session::get('UserId', 19);
            $opto->ModifiedBy = Session::get('UserId', 19);
            $opto->save();
        }

        return $opto;
    }

    private function resolveOptoStorageData($mrdno, $date, $visitno): string
    {
        $path = $mrdno.'/'.$date.'/opto.txt';
        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            $decoded = json_decode($disk->get($path), true);
            if ($this->storageItemsMatchVisit($decoded['items'] ?? null, $mrdno, $date, $visitno)) {
                return $disk->get($path);
            }
        }

        $opto = $this->findOrCreateOptoRecord($mrdno, $visitno, $date);

        $optodata = json_encode(['items' => $opto]);
        $disk->put($path, $optodata);

        return $optodata;
    }

    private function findOrCreateConsultantRecord($mrdno, $visitno, $visitdate)
    {
        $consult = ConsultantModel::where([
            'MrdNo' => $mrdno,
            'VisitDate' => $visitdate,
            'VisitNo' => $visitno,
        ])->first();

        if (!$consult) {
            $patient = PatientModel::where('MrdNo', $mrdno)->first();
            $consult = new ConsultantModel;
            $consult->MrdNo = $mrdno;
            $consult->VisitNo = $visitno;
            $consult->VisitDate = $visitdate;
            $consult->PatientName = $patient->PatientName ?? '';
            $consult->CreatedBy = Session::get('UserId', 19);
            $consult->ModifiedBy = Session::get('UserId', 19);
            $consult->save();
        }

        return $consult;
    }

    private function findOrCreateConsultantTreatmentRecord($mrdno, $visitno, $visitdate)
    {
        $treat = ConsultantTreatmentModel::where([
            'MrdNo' => $mrdno,
            'VisitDate' => $visitdate,
            'VisitNo' => $visitno,
        ])->first();

        if (!$treat) {
            $treat = new ConsultantTreatmentModel;
            $treat->MrdNo = $mrdno;
            $treat->VisitNo = $visitno;
            $treat->VisitDate = $visitdate;
            $treat->save();
        }

        return $treat;
    }

    private function resolveConsultantStorageData($mrdno, $date, $visitno): string
    {
        $path = $mrdno.'/'.$date.'/consultant.txt';
        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            $decoded = json_decode($disk->get($path), true);
            if ($this->storageItemsMatchVisit($decoded['items'] ?? null, $mrdno, $date, $visitno)) {
                return $disk->get($path);
            }
        }

        $consult = $this->findOrCreateConsultantRecord($mrdno, $visitno, $date);

        $consultdata = json_encode(['items' => $consult]);
        $disk->put($path, $consultdata);

        return $consultdata;
    }

    private function resolveConsultantTreatmentStorageData($mrdno, $date, $visitno): string
    {
        $path = $mrdno.'/'.$date.'/consultant_treatment.txt';
        $disk = Storage::disk('local');

        if ($disk->exists($path)) {
            $decoded = json_decode($disk->get($path), true);
            if ($this->storageItemsMatchVisit($decoded['items'] ?? null, $mrdno, $date, $visitno)) {
                return $disk->get($path);
            }
        }

        $treat = $this->findOrCreateConsultantTreatmentRecord($mrdno, $visitno, $date);

        $consulttreatdata = json_encode(['items' => $treat]);
        $disk->put($path, $consulttreatdata);

        return $consulttreatdata;
    }

    private const VISIT_DOC_ALLOWED = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx'];

    function getVisitDocuments(Request $req)
    {
        if (!Schema::hasTable('tbl_visit_documents')) {
            return response()->json(['items' => []]);
        }

        $docs = VisitDocumentModel::where('MrdNo', $req->mrdno)
            ->where('VisitNo', $req->visitno)
            ->where('VisitDate', $req->visitdate)
            ->orderByDesc('id')
            ->get();

        return response()->json(['items' => $docs]);
    }

    function uploadVisitDocument(Request $req)
    {
        if (!Schema::hasTable('tbl_visit_documents')) {
            return response()->json(['status' => 0, 'message' => 'Document storage is not configured. Please run migrations.']);
        }

        $req->validate([
            'MrdNo' => 'required',
            'VisitNo' => 'required',
            'VisitDate' => 'required|date',
            'documents' => 'required',
            'documents.*' => 'file',
        ]);

        $files = $req->file('documents');
        if (!is_array($files)) {
            $files = [$files];
        }

        $uploadDir = public_path('uploads/visit-documents/' . $req->MrdNo . '/' . $req->VisitDate);
        if (!is_dir($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $uid = (int) Session::get('UserId', 0);
        $now = date('Y-m-d H:i:s');
        $saved = [];

        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, self::VISIT_DOC_ALLOWED, true)) {
                return response()->json([
                    'status' => 0,
                    'message' => 'File type not allowed: ' . $file->getClientOriginalName(),
                ]);
            }

            $originalName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $storedName = time() . '_' . uniqid() . '.' . $extension;
            $file->move($uploadDir, $storedName);

            $doc = new VisitDocumentModel();
            $doc->MrdNo = $req->MrdNo;
            $doc->VisitNo = $req->VisitNo;
            $doc->VisitDate = $req->VisitDate;
            $doc->OriginalName = $originalName;
            $doc->StoredName = $storedName;
            $doc->FileType = $extension;
            $doc->FileSize = $fileSize;
            $doc->Remarks = $req->Remarks ?? '';
            $doc->CreatedBy = $uid;
            $doc->CreatedDateTime = $now;
            $doc->save();

            $saved[] = $doc;
        }

        if (empty($saved)) {
            return response()->json(['status' => 0, 'message' => 'No valid files were uploaded.']);
        }

        return response()->json([
            'status' => 1,
            'message' => count($saved) . ' file(s) uploaded successfully.',
            'items' => $saved,
        ]);
    }

    function deleteVisitDocument(Request $req)
    {
        if (!Schema::hasTable('tbl_visit_documents')) {
            return response()->json(['status' => 0, 'message' => 'Document storage is not configured.']);
        }

        $doc = VisitDocumentModel::find($req->id);
        if (!$doc) {
            return response()->json(['status' => 0, 'message' => 'Document not found.']);
        }

        $filePath = public_path('uploads/visit-documents/' . $doc->MrdNo . '/' . $doc->VisitDate . '/' . $doc->StoredName);
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        $visitDir = public_path('uploads/visit-documents/' . $doc->MrdNo . '/' . $doc->VisitDate);
        if (is_dir($visitDir) && count(scandir($visitDir)) <= 2) {
            @rmdir($visitDir);
        }

        $mrdDir = public_path('uploads/visit-documents/' . $doc->MrdNo);
        if (is_dir($mrdDir) && count(scandir($mrdDir)) <= 2) {
            @rmdir($mrdDir);
        }

        $doc->delete();

        return response()->json(['status' => 1, 'message' => 'Document deleted.']);
    }

    function viewVisitDocument($id)
    {
        $doc = VisitDocumentModel::find($id);
        if (!$doc) {
            abort(404);
        }

        $filePath = public_path('uploads/visit-documents/' . $doc->MrdNo . '/' . $doc->VisitDate . '/' . $doc->StoredName);
        if (!is_file($filePath)) {
            abort(404);
        }

        $mimeTypes = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
            'gif' => 'image/gif', 'webp' => 'image/webp', 'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $ext = strtolower($doc->FileType ?? '');
        $mime = $mimeTypes[$ext] ?? 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $doc->OriginalName . '"',
        ]);
    }

    function downloadVisitDocument($id)
    {
        $doc = VisitDocumentModel::find($id);
        if (!$doc) {
            abort(404);
        }

        $filePath = public_path('uploads/visit-documents/' . $doc->MrdNo . '/' . $doc->VisitDate . '/' . $doc->StoredName);
        if (!is_file($filePath)) {
            abort(404);
        }

        return response()->download($filePath, $doc->OriginalName);
    }

}