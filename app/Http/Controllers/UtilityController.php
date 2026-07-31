<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\QueueManagement;
use App\Http\Controllers\SpecInstController;
use App\Models\VisitModel;
use App\Models\OptoModel;
use App\Models\PatientModel;
use App\Models\ConsultantModel;
use App\Models\TreatmentModel;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TreatmentController;
use App\Models\ConsultantTreatmentModel;
use App\Models\OTModel;
use App\Models\UserMaster;
use App\Models\SpecialityModel;
use App\Models\DischargeModel;
use App\Models\OpdReceiptModel;
use App\Models\IpdReceiptModel;
use App\Models\IpdMadamReceiptModel;
use App\Http\Controllers\QueueController;
use Session;
use Illuminate\Support\Facades\Log;

class UtilityController extends Controller
{
    /**
     * Utility: load patient and edit core demographics; syncs related tables.
     */
    public function updatePatientDetails()
    {
        return view('utility.update-patient-details');
    }

    public function voiceRecognitionTest()
    {
        return view('utility.voice-recognition-test');
    }

    /**
     * Update tbl_patients plus denormalized copies across all linked tables for this MRD.
     */
    public function saveUpdatePatientDetails(Request $req)
    {
        $mrd = trim((string) $req->input('MrdNo', ''));
        if ($mrd === '') {
            return response()->json(['status' => 0, 'message' => 'MRD number is required.']);
        }

        $patient = PatientModel::where('MrdNo', $mrd)->first();
        if (!$patient) {
            return response()->json(['status' => 0, 'message' => 'No patient found for this MRD number.']);
        }

        $suffix = trim((string) $req->input('Suffix', $patient->Suffix ?? ''));
        $fname = trim((string) $req->input('Fname', $patient->Fname ?? ''));
        $mname = trim((string) $req->input('Mname', $patient->Mname ?? ''));
        $lname = trim((string) $req->input('Lname', $patient->Lname ?? ''));
        $patientName = trim($suffix . ' ' . $fname . ' ' . $mname . ' ' . $lname);
        $patientName = preg_replace('/\s+/', ' ', $patientName);

        $age = $req->input('Age', $patient->Age);
        $gender = $req->input('Gender', $patient->Gender);
        $phone = $req->input('Phone', $patient->Phone);
        $address = $req->input('Address', $patient->Address);
        $city = $req->input('City', $patient->City);
        $state = $req->input('State', $patient->State);
        $phone2 = $req->input('Phone2', $patient->Phone2);
        $dob = $req->input('Dob', $patient->Dob);
        $modifiedBy = Session::get('UserId', 19);

        $ageGender = trim((string) $age) . '/' . trim((string) $gender);

        $syncValues = [
            'PatientName' => $patientName,
            'Suffix' => $suffix,
            'Fname' => $fname,
            'Mname' => $mname,
            'Lname' => $lname,
            'Age' => $age,
            'Gender' => $gender,
            'Phone' => $phone,
            'Phone2' => $phone2,
            'Mobile' => $phone,
            'Address' => $address,
            'City' => $city,
            'State' => $state,
            'AgeGender' => $ageGender,
            'ModifiedBy' => $modifiedBy,
        ];

        try {
            $updatedTables = DB::transaction(function () use (
                $mrd,
                $patient,
                $suffix,
                $fname,
                $mname,
                $lname,
                $patientName,
                $age,
                $gender,
                $phone,
                $address,
                $city,
                $state,
                $phone2,
                $dob,
                $modifiedBy,
                $syncValues
            ) {
                $patient->Suffix = $suffix;
                $patient->Fname = $fname;
                $patient->Mname = $mname;
                $patient->Lname = $lname;
                $patient->PatientName = $patientName;
                $patient->Age = $age;
                $patient->Gender = $gender;
                $patient->Phone = $phone;
                $patient->Phone2 = $phone2;
                $patient->Address = $address;
                $patient->City = $city;
                $patient->State = $state;
                if ($dob !== null && $dob !== '') {
                    $patient->Dob = $dob;
                }
                $patient->ModifiedBy = $modifiedBy;
                $patient->save();

                return $this->syncPatientDemographicsByMrd($mrd, $syncValues);
            });

            $this->refreshPatientStorageFiles($mrd, $patient->fresh());

            try {
                app(QueueController::class)->regeneratePatientFolder(
                    Request::create('/regeneratePatientFolder', 'POST', ['MRD_NO' => $mrd])
                );
            } catch (\Throwable $storageError) {
                Log::warning('saveUpdatePatientDetails storage sync: ' . $storageError->getMessage(), ['MrdNo' => $mrd]);
            }

            $tableCount = count($updatedTables);
            $recordCount = array_sum($updatedTables);

            return response()->json([
                'status' => 1,
                'message' => 'Patient details updated in master record and ' . $recordCount . ' linked row(s) across ' . $tableCount . ' table(s).',
                'updated' => $updatedTables,
            ]);
        } catch (\Throwable $e) {
            Log::error('saveUpdatePatientDetails: ' . $e->getMessage(), ['MrdNo' => $mrd, 'trace' => $e->getTraceAsString()]);

            return response()->json(['status' => 0, 'message' => 'Update failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * @return array<string, int> table name => rows updated
     */
    private function syncPatientDemographicsByMrd(string $mrd, array $values): array
    {
        $tableFields = [
            'tbl_queue_managements' => ['PatientName', 'Age', 'Gender', 'ModifiedBy'],
            'tbl_queue_managements_temp' => ['PatientName', 'Age', 'Gender', 'ModifiedBy'],
            'tbl_visits' => ['PatientName'],
            'tbl_optometrist' => ['PatientName', 'Age', 'Gender'],
            'tbl_consultants' => ['PatientName'],
            'tbl_bills' => ['PatientName', 'AgeGender'],
            'tbl_temp_bills' => ['PatientName', 'AgeGender'],
            'tbl_opd_receipts' => ['PatientName'],
            'tbl_ipd_receipts' => ['PatientName'],
            'tbl_ipd_madam_receipts' => ['PatientName'],
            'tbl_other_receipts' => ['PatientName'],
            'tbl_opd_expenses' => ['PatientName'],
            'tbl_dischargecards' => ['PatientName', 'Mobile', 'Address', 'AgeGender'],
            'tbl_dischargecards_other' => ['PatientName', 'Mobile', 'Address', 'AgeGender'],
            'tbl_otscheduled' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address'],
            'tbl_otscheduled_other' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address'],
            'tbl_ot_notes' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address'],
            'tbl_ot_notes_other' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address'],
            'tbl_opd_investigations' => ['PatientName', 'Phone'],
            'tbl_opd_appointments' => ['PatientName', 'Suffix', 'Fname', 'Mname', 'Lname', 'Age', 'Gender', 'Phone', 'Address', 'City', 'State'],
            'tbl_appointments' => ['PatientName', 'Phone', 'Address'],
            'tbl_counsellings' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address', 'City'],
            'tbl_consultation_charges' => ['PatientName'],
            'tbl_ipd' => ['PatientName', 'Age', 'Gender', 'Address'],
            'tbl_lense_ledger' => ['PatientName', 'Age', 'Gender', 'Phone', 'Address'],
            'tbl_medical_certificate' => ['PatientName', 'Age'],
            'tbl_optical_receipts' => ['PatientName'],
            'tbl_sale_bills' => ['PatientName', 'AgeGender', 'Address'],
            'tbl_patient_balance' => ['PatientName'],
            'tbl_opto_send_assign' => ['PatientName', 'Age', 'Gender', 'Phone'],
            'tbl_whatsapp_details' => ['PatientName', 'Phone'],
        ];

        $updated = [];

        foreach ($tableFields as $table => $fields) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'MrdNo')) {
                continue;
            }

            $payload = [];
            foreach ($fields as $field) {
                if (!Schema::hasColumn($table, $field) || !array_key_exists($field, $values)) {
                    continue;
                }
                $payload[$field] = $values[$field];
            }

            if ($payload === []) {
                continue;
            }

            $count = DB::table($table)->where('MrdNo', $mrd)->update($payload);
            if ($count > 0) {
                $updated[$table] = $count;
            }
        }

        return $updated;
    }

    private function refreshPatientStorageFiles(string $mrd, ?PatientModel $patient): void
    {
        if (!$patient) {
            return;
        }

        $disk = Storage::disk('local');
        $path = $mrd . '/patient_details.txt';
        if ($disk->exists($path)) {
            $disk->put($path, json_encode(['items' => $patient]));
        }
    }

    function Cashless(){
        //$result = DB::table('tbl_ot_notes')->get();
        return view('/utility/view-cashless');
    }

    function viewCashlessPatients(Request $req){
        if(!empty($req->FromDate))
            {   
                $result = DB::table('tbl_ot_notes')->where('Category','Cashless')->whereBetween('CreatedDate', array($req->FromDate, $req->ToDate))->get();
                
            }
            else{
                $result = DB::table('tbl_ot_notes')->where('Category','Cashless')->get();
            }
            //return $result;
        return view('/utility/inc-cashless-patient-lists',['data'=>$result]);
    }

    function AvgPtStay(){
        return view('/utility/view-average-patient-stay');
    }

    function viewAvgPatients(Request $req){
        if(!empty($req->FromDate))
            {   
                $sql = "SELECT MrdNo,PatientName,Age,Gender,InDate,OutTime,InTime,TIME_FORMAT(TIMEDIFF(OutTime,InTime),'%H:%i:%s') AS AvgTime FROM tbl_queue_managements WHERE Checked=1 AND InDate>='$req->FromDate' AND InDate<='$req->ToDate'";
                $result = DB::select($sql);
                
            }
        return view('/utility/inc-average-patient-lists',['data'=>$result]);
    }

    function SpecInstReport(){
        $pomspecinstList = (new SpecInstController)->SpecInstList('PlanOfMang');
        $remarkspecinstList = (new SpecInstController)->SpecInstList('Remark');
        return view('/utility/view-spec-inst-report',['remarkspecinstList'=>$remarkspecinstList,'pomspecinstList'=>$pomspecinstList]);
    }

    function viewSpecInstReport(Request $req){
        if(!empty($req->FromDate))
            {   
                $sql = "SELECT tc.*,tp.Phone,tp.Address FROM tbl_consultants tc LEFT JOIN tbl_patients tp ON tp.MrdNo=tc.MrdNo WHERE tc.VisitDate>='$req->FromDate' AND tc.VisitDate<='$req->ToDate'";
                if($req->CmbPlanOfMang!=''){
                    $sql.= " AND tc.CmbPlanOfMang='".$req->CmbPlanOfMang."'";
                }
                if($req->CmbRemark!=''){
                    $sql.= " AND tc.CmbRemark='".$req->CmbRemark."'";
                }
                //return $sql;
                $result = DB::select($sql);
                
            }
        return view('/utility/inc-spec-inst-report-lists',['data'=>$result]);
    }

    function ProjectReport(){
        $projectList = DB::select("SELECT DISTINCT(Project) AS Project FROM tbl_ot_notes WHERE Project!=''");
        return view('/utility/view-project-report',['projectList'=>$projectList]);
    }

    function viewProjectReport(Request $req){
        if(!empty($req->FromDate))
            {   
                $sql = "SELECT tc.*,tp.Name AS OptoName FROM tbl_ot_notes tc LEFT JOIN tbl_users tp ON tp.id=tc.ConfirmOpto WHERE tc.CreatedDate>='$req->FromDate' AND tc.CreatedDate<='$req->ToDate' AND tc.Project!=''";
                if($req->Project!=''){
                    $sql.= " AND tc.Project='".$req->Project."'";
                }
                //return $sql;
                $result = DB::select($sql);
                
            }
        return view('/utility/inc-project-report-lists',['data'=>$result]);
    }

    function calAvgTime(Request $req){
        if(!empty($req->FromDate))
            {   
                $sql = "SELECT SEC_TO_TIME( SUM( TIME_TO_SEC( AvgTime) ) ) AS AvgTime FROM (SELECT TIME_FORMAT(TIMEDIFF(OutTime,InTime),'%H:%i:%s') AS AvgTime FROM `tbl_queue_managements` WHERE Checked=1 AND InDate>='$req->FromDate' AND InDate<='$req->ToDate') as a;";
                $result = DB::select($sql);
                
                $count = DB::table('tbl_queue_managements')->where('Checked','1')->whereBetween('InDate', array($req->FromDate, $req->ToDate))->count();
               
            }
            $time = $result[0]->AvgTime;
            $time = explode(':', $time);
            $avgtime = ($time[0]*60) + ($time[1]) + ($time[2]/60);
            return round($avgtime/$count);
    }

    
    function SpeedTest(){
        $totalPatient = (new QueueController)->totalPatient();
        $totalCheckPatient = (new QueueController)->totalCheckPatient();
        //$queuelist = $this->queuelist();
        $consultantList = (new MasterController)->consultantList();
        $cityList = (new MasterController)->cityList();
        $stateList = (new MasterController)->stateList();
        $patientList = (new MasterController)->patientList();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $NewMrdNo = (new QueueController)->maxMrdNo();
        return view('opd/speedqueuemanagement', [
            'NewMrdNo' => $NewMrdNo,
            'patientList' => $patientList,
            'stateList' => $stateList,
            'cityList' => $cityList,
            'consultantList' => $consultantList,
            'totalPatient' => $totalPatient,
            'totalCheckPatient' => $totalCheckPatient,
            'totalUncheckPatient' => $totalUncheckPatient,
            'queueLeanAssets' => true,
            'canEditOpdQueueFees' => (new QueueController)->canEditOpdQueueFees(),
        ]);
    }


    function viewSpeedQueueList(Request $request){
        $CurrDate = date('Y-m-d');
        if(!empty($request->FromDate))
            {
                $result =  DB::table('tbl_queue_managements as tq')
                ->leftJoin('tbl_users as tu', 'tu.id', '=', 'tq.Consultant')
                ->leftJoin('tbl_patients as tp', 'tp.MrdNo', '=', 'tq.MrdNo')
                ->leftJoin('tbl_users as tu2', 'tu2.id', '=', 'tq.ConfirmConsult')
                ->leftJoin('tbl_users as tu3', 'tu3.id', '=', 'tq.ConfirmOpto')
                ->leftJoin('tbl_optometrist as op', function ($j) {
                    $j->on('op.MrdNo', '=', 'tq.MrdNo')
                        ->on('op.VisitDate', '=', 'tq.InDate')
                        ->on('op.VisitNo', '=', 'tq.VisitNo');
                })
                ->leftJoin('tbl_consultants as cs', function ($j) {
                    $j->on('cs.MrdNo', '=', 'tq.MrdNo')
                        ->on('cs.VisitDate', '=', 'tq.InDate')
                        ->on('cs.VisitNo', '=', 'tq.VisitNo');
                })
                ->where('tq.InDate', $request->FromDate)
                ->select('tq.*','tp.Phone','tu2.Name As Consultant','tu3.Name As Opto', DB::raw("UPPER(TRIM(COALESCE(op.DiaEye, cs.ConsDiaEye, ''))) as DilationEye"))
                ->orderBy('tq.InTime','asc')->get();
            }
            else{
        $result = DB::select("SELECT tq.*,tp.Phone,tu2.Name As Consultant,tu3.Name As Opto, 
                    UPPER(TRIM(COALESCE(op.DiaEye, cs.ConsDiaEye, ''))) AS DilationEye
                    FROM tbl_queue_managements tq 
                    LEFT JOIN tbl_users tu ON tq.Consultant=tu.id 
                    LEFT JOIN tbl_patients tp ON tp.MrdNo=tq.MrdNo 
                    LEFT JOIN tbl_users tu2 ON tq.ConfirmConsult=tu2.id 
                    LEFT JOIN tbl_users tu3 ON tq.ConfirmOpto=tu3.id 
                    LEFT JOIN tbl_optometrist op ON op.MrdNo = tq.MrdNo AND op.VisitDate = tq.InDate AND op.VisitNo = tq.VisitNo
                    LEFT JOIN tbl_consultants cs ON cs.MrdNo = tq.MrdNo AND cs.VisitDate = tq.InDate AND cs.VisitNo = tq.VisitNo
                    WHERE tq.Checked=0 AND tq.InDate=? ORDER BY tq.InTime", [$CurrDate]);
            }
        //return $result;
       
        return view('opd/viewspeedqueuelists',['data'=>$result]);
    }

    function speedoptoform($mrdno,$date,$visitno){
        $ptdata = PatientModel::select()->where(['MrdNo'=>$mrdno])->get();
        $PatientName = $ptdata[0]->PatientName;
        //return $ptdata;exit();
        
        $maxid = VisitModel::select()->where(['MrdNo'=>$mrdno])->max('VisitNo');
         //$VisitNo = $maxid+1;
        $VisitNo = $visitno;
        $rncnt = VisitModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo])->count();
        if($rncnt > 0){}
        else{
          $Visit = new VisitModel;
          $Visit->MrdNo = $mrdno;
          $Visit->PatientName = $PatientName;
          $Visit->VisitDate = $date;
          $Visit->VisitNo = $VisitNo;
          $Visit->save();
        }

        $result4 = VisitModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo])->first();
        $findvisitno = $result4->VisitNo;
        //$rncnt2 = VisitModel::select()->where(['MrdNo'=>$mrdno])->count();
        
        
        $compDays = (new MasterController)->compDays();
        $cnt = OptoModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo])->count();
        if($cnt > 0){}
        else{
            $OptoModel = new OptoModel;
            $OptoModel->MrdNo = $mrdno; $OptoModel->VisitNo = $VisitNo;
            $OptoModel->VisitDate = $date; $OptoModel->PatientName = $PatientName;
            $OptoModel->AllergyHistory = 'No history of allergy';
            $OptoModel->CreatedBy = 19;
            $OptoModel->ModifiedBy = 19;
            $OptoModel->save();
            //QueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$date,'Checked'=>0])->update(['VisitNo'=>$VisitNo]);
        }

        $cnt2 = ConsultantModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo])->count();
        if($cnt2 > 0){}
        else{
            $ConsultantModel = new ConsultantModel;
            $ConsultantModel->MrdNo = $mrdno; $ConsultantModel->VisitNo = $VisitNo;
            $ConsultantModel->VisitDate = $date; $ConsultantModel->PatientName = $PatientName;
            $ConsultantModel->CreatedBy = 19;
            $ConsultantModel->ModifiedBy = 19;
            $ConsultantModel->save();
            $PostId = $ConsultantModel->id;
    }

    $cnt3 = ConsultantTreatmentModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo])->count();
        if($cnt3 > 0){}
        else{
            $ConsultantTreatmentModel = new ConsultantTreatmentModel;
            //$ConsultantTreatmentModel->PostId = $PostId;
            $ConsultantTreatmentModel->MrdNo = $mrdno; $ConsultantTreatmentModel->VisitNo = $VisitNo;
            $ConsultantTreatmentModel->VisitDate = $date;
            $ConsultantTreatmentModel->save();
            
        }
        $data4 = QueueManagement::select('Amount')->where(['MrdNo'=>$mrdno,'InDate'=>$date,'VisitNo'=>$VisitNo])->get();
        $cntrow4 = $data4->count();   
        if($cntrow4 > 0){
        $fees = $data4[0]->Amount;
        }
        else{
        $data5 =  QueueManagement::select('Amount')->where(['MrdNo'=>$mrdno,'InDate'=>$date])->get();
        $cntrow5 = $data5->count(); 
        if($cntrow5 > 0){
            $fees = $data5[0]->Amount;
        }  
        else{
            $fees = 0;   
        }
       
        }
        $PtBal = (new QueueController)->getPatientBal($mrdno);
        $totalPatient = (new QueueController)->totalPatient();
        $totalCheckPatient = (new QueueController)->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $visitList = (new MasterController)->getPatientVisit($mrdno);

        return view('opd/speededitoptoform',['visitList'=>$visitList,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient,'PtBal'=>$PtBal,'fees'=>$fees,'ptdata'=>$ptdata,'MrdNo'=>$mrdno,'VisitDate'=>$date,'VisitNo'=>$VisitNo]); 
      
        
       
    }

    function SendBrochures(){
        $brochurelist = (new MasterController)->getBrochures();
        return view('/utility/send-brochures',['brochurelist'=>$brochurelist]);
    }

    function dbBackup()
    {
        return view('utility.db-backup');
    }

    function runDbBackup(Request $req)
    {
        try {
            $result = createDatabaseBackup();

            return response()->json([
                'status' => 1,
                'message' => 'Database backup completed successfully.',
                'filename' => $result['filename'],
                'size' => $result['size'],
                'size_label' => number_format((float) ($result['size'] / 1024 / 1024), 2) . ' MB',
                'saved_at' => storage_path('app/backup'),
            ]);
        } catch (\Throwable $e) {
            Log::error('runDbBackup: ' . $e->getMessage());

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    function SaveBrochure(Request $req){
        $BrochureId = $req->BrochureId;
        $result = DB::select("SELECT * FROM tbl_brochures WHERE id='$BrochureId'");
        $filename = $result[0]->File;
        $url = $result[0]->Url;
        //return $url;
        $sms_text = strip_tags($req->Message);
        $api_url = "https://cloud.connectsdigital.in/api/send?number=91".$req->Phone."&type=media&message=".$sms_text."&media_url=".$url."&filename=".$filename."&instance_id=68021AF2A3673&access_token=680116d0733f1";
        //return $api_url;
        $response = file_get_contents($api_url);
        return 1;
        // $character = json_decode($response,true);
        // $status = $character['status'];
        // if($status == 'success'){
        //     return 1;
        // }
        // else{
        //     return 0;
        // }
    }
}
