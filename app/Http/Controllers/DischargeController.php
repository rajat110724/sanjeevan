<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\DischargeModel;
use App\Models\DischargetreatmentModel;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TreatmentController;
use App\Models\ConsultantTreatmentModel;
use App\Models\ConsultantModel;
use App\Http\Controllers\OptoController;
use App\Models\OTModel;
use App\Models\OtScheduledModel;
use App\Models\PatientModel;
use App\Models\YoutubeModel;
use Illuminate\Support\Facades\Log;
use Session;

class DischargeController extends Controller
{
    function dischargeCard()
    {
        return view('/ipd/view-dischargecard');
    }

    function ipdMaxNo()
    {
        $IpdNo = DischargeModel::select()->max('IpdNo');
        if ($IpdNo == '' || $IpdNo == 0 || $IpdNo == NULL) {
            $IpdNo = 1;
        } else {
            $IpdNo = $IpdNo + 1;
        }
        return $IpdNo;
    }
    function dischargePatientList()
    {
        $result = DischargeModel::select()->orderBy('id', 'desc')->get();
        return $result;
    }
    function addDischargeCard()
    {
        //$patientList = (new MasterController)->patientList();
        $patientList = $this->dischargePatientList();
        $treatments = (new TreatmentController)->getTreatmentList();
        $consultantList = (new MasterController)->consultantList();
        $drugList = (new MasterController)->drugList();
        $durationList = (new MasterController)->durationList();
        $pdf_file_list = DB::table('tbl_pdf_files')->where(['roll' => 'dischargcard'])->get();
        $youtubelinkList = YoutubeModel::select()->where('id','=','35')->distinct()->orderBy('Name', 'asc')->get();
        $IpdNo = $this->ipdMaxNo();
        return view('/ipd/add-dischargecard', ['patientList'=>$patientList,'youtubelinkList' => $youtubelinkList, 'pdf_file_list' => $pdf_file_list, 'durationList' => $durationList, 'drugList' => $drugList, 'consultantList' => $consultantList, 'IpdNo' => $IpdNo, 'treatments' => $treatments]);
    }

    function addDischargeCard2($mrdno, $otid)
    {
        //$patientList = (new MasterController)->patientList();
        $treatments = (new TreatmentController)->getTreatmentList();
        $consultantList = (new MasterController)->consultantList();
        $drugList = (new MasterController)->drugList();
        $IpdNo = $this->ipdMaxNo();
        $otdetails = $this->otDetails($otid);
        $durationList = (new MasterController)->durationList();
        $pdf_file_list = DB::table('tbl_pdf_files')->where(['roll' => 'dischargcard'])->get();
        $youtubelinkList = YoutubeModel::select()->where('id','=','35')->distinct()->orderBy('Name', 'asc')->get();
        return view('/ipd/add-dischargecard2', ['youtubelinkList' => $youtubelinkList, 'pdf_file_list' => $pdf_file_list, 'durationList' => $durationList, 'otdetails' => $otdetails, 'MrdNo' => $mrdno, 'drugList' => $drugList, 'consultantList' => $consultantList, 'IpdNo' => $IpdNo, 'treatments' => $treatments]);
    }

    function otDetails($id)
    {
        $otdetails = OTModel::select()->where('id', $id)->first();
        if (!$otdetails) {
            return $otdetails;
        }

        if (empty($otdetails->Eye) && !empty($otdetails->OtPatientId)) {
            $scheduled = OtScheduledModel::query()
                ->where('id', $otdetails->OtPatientId)
                ->value('Eye');
            if (!empty($scheduled)) {
                $otdetails->Eye = $scheduled;
            }
        }

        return $otdetails;
    }

    function editDischargeCard($id)
    {
        $patientList = (new MasterController)->patientList();
        $result = DischargeModel::select()->where(['id' => $id])->first();
        $treatments = (new TreatmentController)->getTreatmentList();
        $consultantList = (new MasterController)->consultantList();
        $drugList = (new MasterController)->drugList();
        $data3 = DischargetreatmentModel::select()->where(['PostId' => $id])->get();
        $pdf_file_list = DB::table('tbl_pdf_files')->where(['roll' => 'dischargcard'])->get();
        return view('/ipd/edit-dischargecard', ['pdf_file_list' => $pdf_file_list, 'drugList' => $drugList, 'data3' => $data3, 'patientList' => $patientList, 'consultantList' => $consultantList, 'treatments' => $treatments, 'data2' => $result]);
    }
    function viewDischargeCard(Request $req)
    {
        $CurrDate = date('Y-m-d');
        if (!empty($req->FromDate)) {
            $result =  DB::table('tbl_dischargecards as td')
                ->leftJoin('tbl_patients as tc', 'tc.MrdNo', '=', 'td.MrdNo')
                ->whereBetween('td.DischargeDate', array($req->FromDate, $req->ToDate))
                ->where(['td.Status' => '1'])
                ->select('td.*', 'tc.Address')->get();
        } else {
            $result =  DB::table('tbl_dischargecards as td')
                ->leftJoin('tbl_patients as tc', 'tc.MrdNo', '=', 'td.MrdNo')
                ->where(['td.Status' => '1'])
                ->select('td.*', 'tc.Address')->get();

            //$result = DischargeModel::select()->where(['Status'=>'1'])->get();
        }
        //return $result;exit();
        return view('ipd/incdischargecards', ['data' => $result]);
    }

    function saveDischargeCard(Request $req)
    {
        if ($req->actionvalue == 'Save') {
            $Discharge = new DischargeModel;
            $DischargetreatmentModel = new DischargetreatmentModel;
            $ipdNo = trim((string) ($req->IpdNo ?? ''));
            if ($ipdNo === '' || $ipdNo === '0') {
                $ipdNo = $this->ipdMaxNo();
            }
        } else {
            $Discharge = DischargeModel::find($req->saveid);
            if (!$Discharge) {
                return response()->json(['status' => 0, 'message' => 'Discharge card not found.'], 404);
            }
            $DischargetreatmentModel = DischargetreatmentModel::firstWhere(['PostId' => $req->saveid]);
            if (!$DischargetreatmentModel) {
                $DischargetreatmentModel = new DischargetreatmentModel;
            }
            $ipdNo = $req->IpdNo;
        }

        $mrdNo = trim((string) ($req->MrdNo ?? ''));
        if ($mrdNo === '') {
            return response()->json(['status' => 0, 'message' => 'MRD No is required.'], 422);
        }

        $Discharge->IpdNo = $ipdNo;
        $Discharge->MrdNo = $mrdNo;
        $Discharge->PatientName = $req->PatientName;
        $Discharge->AgeGender = $req->AgeGender;
        $Discharge->Mobile = $req->Mobile;
        $Discharge->Address = $req->Address;
        $Discharge->OperationDate = $req->OperationDate;
        $Discharge->OperationTime = $req->OperationTime;
        $Discharge->AdmissionDate = $req->AdmissionDate;
        $Discharge->AdmissionTime = $req->AdmissionTime;
        $Discharge->DischargeDate = $req->DischargeDate;
        $Discharge->DischargeTime = $req->DischargeTime;
        $Discharge->FollowUpDate1 = $req->FollowUpDate1;
        $Discharge->OtNotes = $req->OtNotes;
        $Discharge->OptEye = $req->OptEye;
        $Discharge->SurgeryPerformed = $req->SurgeryPerformed;
        $Discharge->Diagnosis = $req->Diagnosis;
        $Discharge->CondDischarge = $req->CondDischarge;
        $Discharge->cmbbsrandom = $req->cmbbsrandom;
        $Discharge->txtbsfasting = $req->txtbsfasting;
        $Discharge->cmbusrandom = $req->cmbusrandom;
        $Discharge->txtusfasting = $req->txtusfasting;
        $Discharge->cmbhbsag = $req->cmbhbsag;
        $Discharge->txtbp = $req->txtbp;
        $Discharge->cmbbspostmeal = $req->cmbbspostmeal;
        $Discharge->txtbspostmeal = $req->txtbspostmeal;
        $Discharge->cmbuspostmeal = $req->cmbuspostmeal;
        $Discharge->txtuspostmeal = $req->txtuspostmeal;
        $Discharge->cmbecg = $req->cmbecg;
        $Discharge->cmbhiv = $req->cmbhiv;
        $Discharge->CylToric = $req->CylToric;

        $Discharge->Multifocal = $req->Multifocal;
        $Discharge->txtfitnessby = $req->txtfitnessby;
        $Discharge->txtother = $req->txtother;
        $Discharge->IolPower = $req->IolPower;
        $Discharge->Axis = $req->Axis;
        $Discharge->Constant = $req->Constant;
        $Discharge->IopRe = $req->IopRe;
        $Discharge->IopLe = $req->IopLe;
        $Discharge->txtremark = $req->txtremark;
        $Discharge->OperationNotes = $req->OperationNotes;
        $Discharge->SlitLamp = $req->SlitLamp;
        $Discharge->IolPowerRe = $req->IolPowerRe;
        $Discharge->IolPowerLe = $req->IolPowerLe;
        $Discharge->Status = 1;
        $Discharge->CreatedBy = 19;
        $Discharge->ModifiedBy = 19;
        $Discharge->CreatedTime = $req->CreatedTime;
        if ($req->StickerPrint == 1) {
            $Discharge->StickerPrint = 1;
        } else {
            $Discharge->StickerPrint = 0;
        }

        // if ($req->PdfSend == 1) {
        //     $FileId = $req->FileId;
        //     $file_details = DB::table('tbl_pdf_files')->where(['id' => $FileId])->first();
        //     if (!$file_details) {
        //         return response()->json(['status' => 'error', 'message' => 'File details not found']);
        //     }

        //     $FileUrl = $file_details->url;
        //     $FileName = $file_details->filename;
        //     $name = $file_details->name;
        //     $msg = $req->txtmsg;
        //     $msg .= "\n\nFrom Sanjeevan Hospital Amravati. For Any Qurey please Call 9370109617,9552731024";
        //     $sms_text = strip_tags($msg);

        //     $myURL = 'https://cloud.connectsdigital.in/api/send?';
        //     $options = [
        //         "number" => "91" . $req->Mobile,
        //         "type" => "media",
        //         "message" => $sms_text,
        //         "media_url" => $FileUrl,
        //         "filename" => $FileName,
        //         "instance_id" => "65D870497B8DC",
        //         "access_token" => "65d73d72d1909"
        //     ];
        //     $myURL .= http_build_query($options, '', '&');

        //     // Log the API URL for debugging
        //     Log::info('Sending WhatsApp message:', ['url' => $myURL]);

        //     $myData = @file_get_contents($myURL);

        //     // if ($myData === false) {
        //     //     return response()->json(['status' => 'error', 'message' => 'API request failed', 'error' => error_get_last()]);
        //     // }

        //     // Log the API response
        //     Log::info('WhatsApp API Response:', ['response' => $myData]);
        //     //return $myData;
        // } else {
        //     //$Discharge->StickerPrint = 0;
        // }


        // $id = $req->YoutubeLink;
        //  $result = YoutubeModel::where('id',$id)->first();
        //  $youtubelink = $result->Details;
        //  $title = $result->Name;
        // $msg = "Dear " . $req->PatientName . "\nWe have sent you the YouTube link \n“Understanding ".$title." “ \n\n";
        // $msg .= "Please Watch Video. Click on Link\n*" . $youtubelink . "*\n\n";
        // $msg .= "Please save the contact or reply *hi* to this message to activate the  link \n\n";
        // $msg .= "Sanjeevan Hospital Amravati. For Any Qurey please Call 9370109617,9552731024 \n\n";
        // $msg .= "To visit website \nwww.vyawaharenetralaya.in\n";
        // $msg .= "Stay Connected:\n";
        // $msg .= "Subscribe to our YouTube channel for more informative videos.\n";
        // $msg .= "We value your feedback! Please share your thoughts by leaving a Google review here:\n";
        // $msg .= "*https://g.page/r/CS2b7FATyL0PEBE/review*\n\n";
        // $msg .= "Please subscribe to our you tube channel to watch such informative videos\n\n";


        // $sms_text = strip_tags($msg);
        // $myURL = 'https://cloud.connectsdigital.in/api/send?';
        // $options = [
        //     "number" => "91" . $req->Mobile,
        //     "type" => "media",
        //     "message" => $sms_text,
        //     "media_url" => "https://tcopnagpur.com/nerkarhosp/vyavhare_logo.jpeg",
        //     "instance_id" => "68021AF2A3673",
        //     "access_token" => "680116d0733f1"
        // ];
        // $myURL .= http_build_query($options, '', '&');
        // Log::info('Sending WhatsApp message:', ['url' => $myURL]);

        // $myData = @file_get_contents($myURL);
        // Log::info('WhatsApp API Response:', ['response' => $myData]);
            
        $Discharge->save();
        $PostId = $Discharge->id;

        $DischargetreatmentModel->PostId = $PostId;
        $DischargetreatmentModel->Eye = $req->OptEye;
        $DischargetreatmentModel->MrdNo = $req->MrdNo;
        $DischargetreatmentModel->Treatment = $req->Treatment;
        $DischargetreatmentModel->TreatChk1 = $req->TreatChk1;
        $DischargetreatmentModel->TreatType1 = $req->TreatType1;
        $DischargetreatmentModel->TreatName1 = $req->TreatName1;
        $DischargetreatmentModel->TreatDose1 = $req->TreatDose1;
        $DischargetreatmentModel->TreatFreq1 = $req->TreatFreq1;
        $DischargetreatmentModel->TreatDur1 = $req->TreatDur1;
        $DischargetreatmentModel->TreatEye1 = $req->TreatEye1;
        $DischargetreatmentModel->TreatDate1 = $req->TreatDate1;

        $DischargetreatmentModel->TreatChk2 = $req->TreatChk2;
        $DischargetreatmentModel->TreatType2 = $req->TreatType2;
        $DischargetreatmentModel->TreatName2 = $req->TreatName2;
        $DischargetreatmentModel->TreatDose2 = $req->TreatDose2;
        $DischargetreatmentModel->TreatFreq2 = $req->TreatFreq2;
        $DischargetreatmentModel->TreatDur2 = $req->TreatDur2;
        $DischargetreatmentModel->TreatEye2 = $req->TreatEye2;
        $DischargetreatmentModel->TreatDate2 = $req->TreatDate2;

        $DischargetreatmentModel->TreatChk3 = $req->TreatChk3;
        $DischargetreatmentModel->TreatType3 = $req->TreatType3;
        $DischargetreatmentModel->TreatName3 = $req->TreatName3;
        $DischargetreatmentModel->TreatDose3 = $req->TreatDose3;
        $DischargetreatmentModel->TreatFreq3 = $req->TreatFreq3;
        $DischargetreatmentModel->TreatDur3 = $req->TreatDur3;
        $DischargetreatmentModel->TreatEye3 = $req->TreatEye3;
        $DischargetreatmentModel->TreatDate3 = $req->TreatDate3;

        $DischargetreatmentModel->TreatChk4 = $req->TreatChk4;
        $DischargetreatmentModel->TreatType4 = $req->TreatType4;
        $DischargetreatmentModel->TreatName4 = $req->TreatName4;
        $DischargetreatmentModel->TreatDose4 = $req->TreatDose4;
        $DischargetreatmentModel->TreatFreq4 = $req->TreatFreq4;
        $DischargetreatmentModel->TreatDur4 = $req->TreatDur4;
        $DischargetreatmentModel->TreatEye4 = $req->TreatEye4;
        $DischargetreatmentModel->TreatDate4 = $req->TreatDate4;

        $DischargetreatmentModel->TreatChk5 = $req->TreatChk5;
        $DischargetreatmentModel->TreatType5 = $req->TreatType5;
        $DischargetreatmentModel->TreatName5 = $req->TreatName5;
        $DischargetreatmentModel->TreatDose5 = $req->TreatDose5;
        $DischargetreatmentModel->TreatFreq5 = $req->TreatFreq5;
        $DischargetreatmentModel->TreatDur5 = $req->TreatDur5;
        $DischargetreatmentModel->TreatEye5 = $req->TreatEye5;
        $DischargetreatmentModel->TreatDate5 = $req->TreatDate5;

        $DischargetreatmentModel->TreatChk6 = $req->TreatChk6;
        $DischargetreatmentModel->TreatType6 = $req->TreatType6;
        $DischargetreatmentModel->TreatName6 = $req->TreatName6;
        $DischargetreatmentModel->TreatDose6 = $req->TreatDose6;
        $DischargetreatmentModel->TreatFreq6 = $req->TreatFreq6;
        $DischargetreatmentModel->TreatDur6 = $req->TreatDur6;
        $DischargetreatmentModel->TreatEye6 = $req->TreatEye6;
        $DischargetreatmentModel->TreatDate6 = $req->TreatDate6;

        $DischargetreatmentModel->TreatChk7 = $req->TreatChk7;
        $DischargetreatmentModel->TreatType7 = $req->TreatType7;
        $DischargetreatmentModel->TreatName7 = $req->TreatName7;
        $DischargetreatmentModel->TreatDose7 = $req->TreatDose7;
        $DischargetreatmentModel->TreatFreq7 = $req->TreatFreq7;
        $DischargetreatmentModel->TreatDur7 = $req->TreatDur7;
        $DischargetreatmentModel->TreatEye7 = $req->TreatEye7;
        $DischargetreatmentModel->TreatDate7 = $req->TreatDate7;

        $DischargetreatmentModel->TreatChk8 = $req->TreatChk8;
        $DischargetreatmentModel->TreatType8 = $req->TreatType8;
        $DischargetreatmentModel->TreatName8 = $req->TreatName8;
        $DischargetreatmentModel->TreatDose8 = $req->TreatDose8;
        $DischargetreatmentModel->TreatFreq8 = $req->TreatFreq8;
        $DischargetreatmentModel->TreatDur8 = $req->TreatDur8;
        $DischargetreatmentModel->TreatEye8 = $req->TreatEye8;
        $DischargetreatmentModel->TreatDate8 = $req->TreatDate8;

        $DischargetreatmentModel->TreatChk9 = $req->TreatChk9;
        $DischargetreatmentModel->TreatType9 = $req->TreatType9;
        $DischargetreatmentModel->TreatName9 = $req->TreatName9;
        $DischargetreatmentModel->TreatDose9 = $req->TreatDose9;
        $DischargetreatmentModel->TreatFreq9 = $req->TreatFreq9;
        $DischargetreatmentModel->TreatDur9 = $req->TreatDur9;
        $DischargetreatmentModel->TreatEye9 = $req->TreatEye9;
        $DischargetreatmentModel->TreatDate9 = $req->TreatDate9;

        $DischargetreatmentModel->TreatChk10 = $req->TreatChk10;
        $DischargetreatmentModel->TreatType10 = $req->TreatType10;
        $DischargetreatmentModel->TreatName10 = $req->TreatName10;
        $DischargetreatmentModel->TreatDose10 = $req->TreatDose10;
        $DischargetreatmentModel->TreatFreq10 = $req->TreatFreq10;
        $DischargetreatmentModel->TreatDur10 = $req->TreatDur10;
        $DischargetreatmentModel->TreatEye10 = $req->TreatEye10;
        $DischargetreatmentModel->TreatDate10 = $req->TreatDate10;

        $DischargetreatmentModel->Tapchk1 = $req->Tapchk1;
        $DischargetreatmentModel->Tapchk2 = $req->Tapchk2;
        $DischargetreatmentModel->Tapchk3 = $req->Tapchk3;
        $DischargetreatmentModel->Tapchk4 = $req->Tapchk4;
        $DischargetreatmentModel->Tapchk5 = $req->Tapchk5;
        $DischargetreatmentModel->Tapchk6 = $req->Tapchk6;
        $DischargetreatmentModel->Tapchk7 = $req->Tapchk7;
        $DischargetreatmentModel->Tapchk8 = $req->Tapchk8;
        $DischargetreatmentModel->Tapchk9 = $req->Tapchk9;
        $DischargetreatmentModel->Tapchk10 = $req->Tapchk10;
        $DischargetreatmentModel->Tapchk11 = $req->Tapchk11;
        $DischargetreatmentModel->Tapchk12 = $req->Tapchk12;
        $DischargetreatmentModel->Tapchk13 = $req->Tapchk13;


        $DischargetreatmentModel->save();
        //return redirect('/editDischargeCard/'.$PostId);

        $id = $req->YoutubeLink;
        if (!empty($id) && !empty($req->Mobile)) {
            try {
                $youtube = YoutubeModel::where('id', $id)->first();
                if ($youtube) {
                    $youtubelink = $youtube->Details;
                    $title = $youtube->Name;
                    $field1 = $req->PatientName;
                    $field2 = $title;
                    $tempname = "aa_vh_new_opd_youtube_link";
                    $field3 = $youtubelink;
                    $field4 = "";
                    $Phone = $req->Mobile;
                    $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/P40L3DPMC8QSR82.png";
                    (new WhatsAppController)->sendMetaSms($imgurl, $Phone, $tempname, $field1, $field2, $field3, $field4);
                }
            } catch (\Throwable $e) {
                Log::warning('Discharge card WhatsApp failed: ' . $e->getMessage());
            }
        }

        return $PostId;
    }

    function deletDischargeCard(Request $req)
    {
        DischargeModel::find($req->id)->delete();
        DischargetreatmentModel::firstWhere(['PostId' => $req->id])->delete();
        return 1;
    }

    function getPatientTreatment(Request $req)
    {
        $id = $req->id;
        $visitno = ConsultantTreatmentModel::where('MrdNo', $id)->max('VisitNo');
        $result = ConsultantTreatmentModel::where(['VisitNo' => $visitno, 'MrdNo' => $id])->first();
        $result2 = ConsultantModel::select('Diagnosis')->where(['VisitNo' => $visitno, 'MrdNo' => $id])->first();
        return json_encode(array('data' => $result, 'Diagnosis' => $result2->Diagnosis ?? ''));
    }

    function getDischargePatientByMrd(Request $req)
    {
        $mrdNo = trim((string) $req->input('MrdNo', ''));
        if ($mrdNo === '') {
            return response()->json(['Status' => 0, 'message' => 'MRD No is required.']);
        }

        $patient = PatientModel::where('MrdNo', $mrdNo)->first();
        if (!$patient) {
            return response()->json(['Status' => 0, 'message' => 'Patient not found.']);
        }

        return response()->json([
            'Status' => 1,
            'patient' => $patient,
        ]);
    }

    function printDischargeCard($id)
    {
        $result = DischargeModel::find($id);
        //$result2 = DischargetreatmentModel::firstWhere(['PostId'=>$id])->toSql();
        $result2 = DischargetreatmentModel::where('PostId', $id)->get();
        //return $result2;
        $Treat_Name1 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType1,
            $result2[0]->TreatDose1,
            $result2[0]->TreatFreq1,
            $result2[0]->TreatDur1,
            $result2[0]->TreatEye1
        );
        $Treat_Name2 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType2,
            $result2[0]->TreatDose2,
            $result2[0]->TreatFreq2,
            $result2[0]->TreatDur2,
            $result2[0]->TreatEye2
        );
        $Treat_Name3 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType3,
            $result2[0]->TreatDose3,
            $result2[0]->TreatFreq3,
            $result2[0]->TreatDur3,
            $result2[0]->TreatEye3
        );
        $Treat_Name4 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType4,
            $result2[0]->TreatDose4,
            $result2[0]->TreatFreq4,
            $result2[0]->TreatDur4,
            $result2[0]->TreatEye4
        );
        $Treat_Name5 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType5,
            $result2[0]->TreatDose5,
            $result2[0]->TreatFreq5,
            $result2[0]->TreatDur5,
            $result2[0]->TreatEye5
        );
        $Treat_Name6 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType6,
            $result2[0]->TreatDose6,
            $result2[0]->TreatFreq6,
            $result2[0]->TreatDur6,
            $result2[0]->TreatEye6
        );
        $Treat_Name7 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType7,
            $result2[0]->TreatDose7,
            $result2[0]->TreatFreq7,
            $result2[0]->TreatDur7,
            $result2[0]->TreatEye7
        );
        $Treat_Name8 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType8,
            $result2[0]->TreatDose8,
            $result2[0]->TreatFreq8,
            $result2[0]->TreatDur8,
            $result2[0]->TreatEye8
        );
        $Treat_Name9 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType9,
            $result2[0]->TreatDose9,
            $result2[0]->TreatFreq9,
            $result2[0]->TreatDur9,
            $result2[0]->TreatEye9
        );
        $Treat_Name10 = (new OptoController)->convertMarathi(
            $result2[0]->TreatType10,
            $result2[0]->TreatDose10,
            $result2[0]->TreatFreq10,
            $result2[0]->TreatDur10,
            $result2[0]->TreatEye10
        );
        return view('/ipd/print-discharge-card', [
            'data' => $result,
            'data2' => $result2,
            'TreatName1' => $Treat_Name1,
            'TreatName2' => $Treat_Name2,
            'TreatName3' => $Treat_Name3,
            'TreatName4' => $Treat_Name4,
            'TreatName5' => $Treat_Name5,
            'TreatName6' => $Treat_Name6,
            'TreatName7' => $Treat_Name7,
            'TreatName8' => $Treat_Name8,
            'TreatName9' => $Treat_Name9,
            'TreatName10' => $Treat_Name10
        ]);
    }

    function checkDcPatient(Request $req)
    {
        $val = $req->id;
        $seperate = explode(" / ", $val);
        $mrdno = $seperate[0];
        $eye = $req->eye;
        $otid = $req->otid;
        $otdetails = $this->otDetails($otid);
        $result = DischargeModel::where(['MrdNo' => $mrdno, 'IpdNo' => $otid])->first();
        $cnt = DischargeModel::where(['MrdNo' => $mrdno, 'IpdNo' => $otid])->count();
        if ($cnt > 0) {
            return json_encode(array('Status' => 1, 'result' => $result));
        } else {

            return json_encode(array('Status' => 0, 'result' => $otdetails));
        }
    }

    function checkDcPatient2(Request $req)
    {
        $val = $req->id;
        $seperate = explode(" / ", $val);
        $dcid = $seperate[0];
        $eye = $req->eye;
        $otid = $req->otid;
        $otdetails = $this->otDetails($otid);
        $result = DischargeModel::where(['id' => $dcid])->first();
        $cnt = DischargeModel::where(['id' => $dcid])->count();
        if ($cnt > 0) {
            return json_encode(array('Status' => 1, 'result' => $result));
        } else {

            return json_encode(array('Status' => 0, 'result' => $otdetails));
        }
    }

    function getPatientTreatment2(Request $req)
    {
        $id = $req->id;
        $result = DischargetreatmentModel::where('PostId', $id)->first();

        return json_encode(array('data' => $result));
    }

    function getDischargePatientList(Request $req)
    {
        $Patient_Name = trim((string) $req->input('RefBy', ''));
        if ($Patient_Name === '') {
            return response()->json([]);
        }

        $escaped = addcslashes($Patient_Name, '%_\\');
        $like = '%' . $escaped . '%';

        $data = DischargeModel::query()
            ->where(function ($query) use ($like) {
                $query->where('id', 'LIKE', $like)
                    ->orWhere('MrdNo', 'LIKE', $like)
                    ->orWhere('PatientName', 'LIKE', $like)
                    ->orWhere('Mobile', 'LIKE', $like)
                    ->orWhere('IpdNo', 'LIKE', $like);
            })
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'MrdNo', 'PatientName', 'Mobile']);

        return response()->json($data->map(function ($item) {
            return [
                'PatientNameFull' => $this->buildDischargePatientNameFull($item),
            ];
        }));
    }

    function getDischargeModalRecent(Request $req)
    {
        $data = DischargeModel::query()
            ->orderByDesc('id')
            ->limit(50)
            ->get(['id', 'MrdNo', 'PatientName', 'Mobile', 'Address', 'AdmissionDate']);

        return response()->json($data->map(function ($item) {
            return $this->buildDischargeModalRow($item);
        }));
    }

    function searchDischargeModal(Request $req)
    {
        $Patient_Name = trim((string) $req->input('RefBy', ''));
        if ($Patient_Name === '') {
            return response()->json([]);
        }

        $escaped = addcslashes($Patient_Name, '%_\\');
        $like = '%' . $escaped . '%';

        $data = DischargeModel::query()
            ->where(function ($query) use ($like) {
                $query->where('id', 'LIKE', $like)
                    ->orWhere('MrdNo', 'LIKE', $like)
                    ->orWhere('PatientName', 'LIKE', $like)
                    ->orWhere('Mobile', 'LIKE', $like)
                    ->orWhere('Address', 'LIKE', $like)
                    ->orWhere('IpdNo', 'LIKE', $like);
            })
            ->orderByDesc('id')
            ->limit(200)
            ->get(['id', 'MrdNo', 'PatientName', 'Mobile', 'Address', 'AdmissionDate']);

        return response()->json($data->map(function ($item) {
            return $this->buildDischargeModalRow($item);
        }));
    }

    protected function buildDischargePatientNameFull($item): string
    {
        $parts = [
            (string) $item->id,
            (string) $item->MrdNo,
            (string) $item->PatientName,
        ];
        if (! empty($item->Mobile)) {
            $parts[] = (string) $item->Mobile;
        }

        return implode(' / ', $parts);
    }

    protected function buildDischargeModalRow($item): array
    {
        return [
            'id' => $item->id,
            'MrdNo' => $item->MrdNo,
            'PatientName' => $item->PatientName,
            'Mobile' => (string) ($item->Mobile ?? ''),
            'Address' => trim((string) ($item->Address ?? '')),
            'AdmissionDate' => (string) ($item->AdmissionDate ?? ''),
            'PatientNameFull' => $this->buildDischargePatientNameFull($item),
        ];
    }
}
