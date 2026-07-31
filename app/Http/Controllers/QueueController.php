<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\QueueManagement;
use App\Models\PatientModel;
use App\Models\VisitModel;
use App\Models\OptoModel;
use App\Models\OTModel;
use App\Models\ConsultantModel;
use App\Models\UserMaster;
use App\Models\PatientBalanceModel;
use App\Models\ConsultantTreatmentModel;
use Session;
use DataTables;
use App\Http\Controllers\MasterController;
use Illuminate\Support\Facades\Storage;
use App\Models\TempQueueManagement;
use App\Models\OptoSendAssignModel;
use App\Models\UserGridPreferenceModel;
use App\Models\Admin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
class QueueController extends Controller
{
    private const QUEUE_GRID_KEY = 'queuemanagement';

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

    public function canEditOpdQueueFees(): bool
    {
        return $this->isOpdQueueFeeEditAllowed();
    }

    private function queueGridDefaultOrder(): array
    {
        return ['idx', 'mrd', 'action', 'name', 'gen', 'cashless', 'time', 'refraction', 'type', 'amt', 'opto', 'cons', 'inv', 'dil', 'sort'];
    }

    private function queueGridDefaultWidths(): array
    {
        return [
            'idx' => 36,
            'mrd' => 62,
            'action' => 96,
            'name' => 155,
            'gen' => 56,
            'cashless' => 68,
            'time' => 66,
            'refraction' => 68,
            'type' => 46,
            'amt' => 84,
            'opto' => 50,
            'cons' => 76,
            'inv' => 96,
            'dil' => 108,
            'sort' => 1,
        ];
    }

    private function getUserGridPrefs(string $gridKey): array
    {
        $uid = (int) Session::get('UserId', 0);
        $defaults = [
            'order' => $this->queueGridDefaultOrder(),
            'widths' => $this->queueGridDefaultWidths(),
        ];

        if ($uid <= 0) {
            return $defaults;
        }

        $row = UserGridPreferenceModel::query()
            ->where('UserId', $uid)
            ->where('GridKey', $gridKey)
            ->first();

        if (!$row) {
            return $defaults;
        }

        $order = json_decode((string) $row->ColumnOrder, true);
        $widths = json_decode((string) $row->ColumnWidths, true);

        if (!is_array($order) || empty($order)) {
            $order = $defaults['order'];
        }
        if (!is_array($widths)) {
            $widths = $defaults['widths'];
        }

        $allowed = $defaults['order'];
        $order = array_values(array_unique(array_merge(
            array_values(array_intersect($order, $allowed)),
            array_values(array_diff($allowed, $order))
        )));

        return [
            'order' => $order,
            'widths' => !empty($widths) ? $widths : $defaults['widths'],
        ];
    }

    public function getQueueColumnPrefs()
    {
        return response()->json([
            'Status' => 1,
            'ColumnOrder' => $this->getUserGridPrefs(self::QUEUE_GRID_KEY)['order'],
            'ColumnWidths' => $this->getUserGridPrefs(self::QUEUE_GRID_KEY)['widths'],
        ]);
    }

    public function saveQueueColumnPrefs(Request $req)
    {
        $uid = (int) Session::get('UserId', 0);
        if ($uid <= 0) {
            return response()->json(['Status' => 0, 'Message' => 'User not logged in.']);
        }

        $order = json_decode((string) $req->input('ColumnOrder', '[]'), true);
        $widths = json_decode((string) $req->input('ColumnWidths', '{}'), true);
        $allowed = $this->queueGridDefaultOrder();

        if (!is_array($order)) {
            return response()->json(['Status' => 0, 'Message' => 'Invalid column order.']);
        }

        $order = array_values(array_unique(array_merge(
            array_values(array_intersect($order, $allowed)),
            array_values(array_diff($allowed, $order))
        )));

        if (!is_array($widths)) {
            $widths = [];
        }

        $cleanWidths = [];
        foreach ($widths as $key => $width) {
            if (!in_array($key, $allowed, true)) {
                continue;
            }
            $w = (int) $width;
            if ($w > 0) {
                $cleanWidths[$key] = min(max($w, 30), 600);
            }
        }

        UserGridPreferenceModel::updateOrInsert(
            ['UserId' => $uid, 'GridKey' => self::QUEUE_GRID_KEY],
            [
                'ColumnOrder' => json_encode($order),
                'ColumnWidths' => json_encode($cleanWidths),
                'UpdatedAt' => date('Y-m-d H:i:s'),
            ]
        );

        return response()->json(['Status' => 1, 'Message' => 'Column layout saved.']);
    }

    private function escapeLikeTerm(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    private function applyPatientSearchTerm($query, string $term): void
    {
        $term = trim($term);
        $like = '%' . $this->escapeLikeTerm($term) . '%';

        $query->where(function ($q) use ($like, $term) {
            $q->where('Fname', 'LIKE', $like)
                ->orWhere('Mname', 'LIKE', $like)
                ->orWhere('Lname', 'LIKE', $like)
                ->orWhere('PatientName', 'LIKE', $like)
                ->orWhere('MrdNo', 'LIKE', $like)
                ->orWhere('Phone', 'LIKE', $like)
                ->orWhere('Address', 'LIKE', $like)
                ->orWhere('City', 'LIKE', $like);

            $tokens = preg_split('/\s+/u', $term, -1, PREG_SPLIT_NO_EMPTY);
            if (count($tokens) >= 2) {
                $q->orWhere(function ($sub) use ($tokens) {
                    foreach ($tokens as $token) {
                        $tokenLike = '%' . $this->escapeLikeTerm($token) . '%';
                        $sub->where(function ($inner) use ($tokenLike) {
                            $inner->where('PatientName', 'LIKE', $tokenLike)
                                ->orWhere('Fname', 'LIKE', $tokenLike)
                                ->orWhere('Mname', 'LIKE', $tokenLike)
                                ->orWhere('Lname', 'LIKE', $tokenLike);
                        });
                    }
                });

                $first = $this->escapeLikeTerm($tokens[0]);
                $last = $this->escapeLikeTerm($tokens[count($tokens) - 1]);
                $q->orWhere(function ($sub) use ($first, $last) {
                    $sub->where('Fname', 'LIKE', $first . '%')
                        ->where('Lname', 'LIKE', '%' . $last . '%');
                });

                $sequenceLike = '%' . implode('%', array_map([$this, 'escapeLikeTerm'], $tokens)) . '%';
                $q->orWhere('PatientName', 'LIKE', $sequenceLike);
            }
        });
    }

    private function normalizePatientLanguage($input): string
    {
        $allowed = ['English', 'Marathi', 'Hindi'];
        $v = trim((string) $input);
        return in_array($v, $allowed, true) ? $v : 'English';
    }

    private function normalizeCashless($input): string
    {
        $v = trim((string) $input);
        if ($v === 'Cashless' || $v === 'Yes' || strcasecmp($v, 'cashless') === 0) {
            return 'Cashless';
        }
        if ($v === 'Routine' || $v === 'No' || strcasecmp($v, 'routine') === 0) {
            return 'Routine';
        }

        return 'Routine';
    }

    /**
     * Set dilated state on main + temp queue rows. When turning on, preserves
     * DilatedAt if the row was already dilated; otherwise sets DilatedAt to now.
     */
    public static function applyQueueDilatedState($mrdNo, $inDate, $visitNo, $isDilated)
    {
        $key = ['MrdNo' => $mrdNo, 'InDate' => $inDate, 'VisitNo' => $visitNo];
        $hasDilatedAt = Schema::hasColumn('tbl_queue_managements', 'DilatedAt');

        if ($isDilated) {
            $updates = ['Dilated' => 1];
            if ($hasDilatedAt) {
                $existing = QueueManagement::where($key)->first();
                $dilatedAt = now();
                if ($existing
                    && (int) ($existing->Dilated ?? 0) === 1
                    && !empty($existing->DilatedAt)
                ) {
                    $dilatedAt = $existing->DilatedAt;
                }
                $updates['DilatedAt'] = $dilatedAt;
            }
            QueueManagement::where($key)->update($updates);
            TempQueueManagement::where($key)->update($updates);
        } else {
            $updates = ['Dilated' => 0];
            if ($hasDilatedAt) {
                $updates['DilatedAt'] = null;
            }
            QueueManagement::where($key)->update($updates);
            TempQueueManagement::where($key)->update($updates);
        }
    }

    /**
     * Record refraction start time once when an Optometrist opens a patient from queue.
     */
    public static function recordRefractionTimeIfOptometrist(int $queueId): void
    {
        if ((string) Session::get('UserType', '') !== 'Optometrist') {
            return;
        }

        $existing = QueueManagement::select('RefractionTime')->where('id', $queueId)->first();
        if (!$existing || !empty($existing->RefractionTime)) {
            return;
        }

        $refractionTime = now()->format('Y-m-d H:i:s');
        QueueManagement::where('id', $queueId)->update(['RefractionTime' => $refractionTime]);
        TempQueueManagement::where('id', $queueId)->update(['RefractionTime' => $refractionTime]);
    }

    private function sanitizeQueueDateTimeValue($value)
    {
        if ($value === null || $value === '' || $value === '0' || $value === 0) {
            return null;
        }
        if (is_string($value) && strpos($value, '0000-00-00') === 0) {
            return null;
        }

        return $value;
    }

    private function copyQueueToTempTable(int $qid): void
    {
        $source = QueueManagement::find($qid);
        if (!$source) {
            return;
        }

        $attrs = $source->getAttributes();
        foreach (['RefractionTime', 'DilatedAt', 'created_at', 'updated_at'] as $field) {
            $attrs[$field] = $this->sanitizeQueueDateTimeValue($attrs[$field] ?? null);
        }

        TempQueueManagement::query()->where('id', $qid)->delete();
        TempQueueManagement::query()->insert($attrs);
    }

    function maxMrdNo(){
        $result = PatientModel::max('MrdNo');
        if($result == 0){
            $NewMrdNo = 1;
        }
        else{
            $NewMrdNo = $result + 1;
        }
        return $NewMrdNo;
    }
    function queuemanagement(){
        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        //$queuelist = $this->queuelist();
        $consultantList = (new MasterController)->consultantList();
        $cityList = (new MasterController)->cityList();
        $stateList = (new MasterController)->stateList();
        $patientList = (new MasterController)->patientList();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $NewMrdNo = $this->maxMrdNo();
        $totalReferredPatient = $this->totalReferredPatient();
        return view('opd/queuemanagement', [
            'NewMrdNo' => $NewMrdNo,
            'patientList' => $patientList,
            'stateList' => $stateList,
            'cityList' => $cityList,
            'consultantList' => $consultantList,
            'totalPatient' => $totalPatient,
            'totalCheckPatient' => $totalCheckPatient,
            'totalUncheckPatient' => $totalUncheckPatient,
            'totalReferredPatient' => $totalReferredPatient,
            'queueLeanAssets' => true,
            'queueGridPrefs' => $this->getUserGridPrefs(self::QUEUE_GRID_KEY),
            'canEditOpdQueueFees' => $this->isOpdQueueFeeEditAllowed(),
        ]);
    }

    public function getPatientList(Request $req)
    {
        $term = trim((string) $req->input('Patient_Name', ''));
        if (mb_strlen($term) < 2) {
            return view('opd/viewoldptlists', ['data' => collect([]), 'limited' => false]);
        }

        $limit = 50;
        $query = PatientModel::query()
            ->select('MrdNo', 'PatientName', 'Address', 'Phone')
            ->where('Status', '1');
        $this->applyPatientSearchTerm($query, $term);
        $query = $query->orderByDesc('MrdNo')
            ->limit($limit)
            ->get();

        return view('opd/viewoldptlists', [
            'data' => $query,
            'limited' => $query->count() >= $limit,
        ]);
    }
    function viewQueueList(Request $request){
        $CurrDate = date('Y-m-d');
        if(!empty($request->FromDate))
            {
                $result =  DB::table('tbl_queue_managements_temp as tq')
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
                    FROM tbl_queue_managements_temp tq 
                    LEFT JOIN tbl_users tu ON tq.Consultant=tu.id 
                    LEFT JOIN tbl_patients tp ON tp.MrdNo=tq.MrdNo 
                    LEFT JOIN tbl_users tu2 ON tq.ConfirmConsult=tu2.id 
                    LEFT JOIN tbl_users tu3 ON tq.ConfirmOpto=tu3.id 
                    LEFT JOIN tbl_optometrist op ON op.MrdNo = tq.MrdNo AND op.VisitDate = tq.InDate AND op.VisitNo = tq.VisitNo
                    LEFT JOIN tbl_consultants cs ON cs.MrdNo = tq.MrdNo AND cs.VisitDate = tq.InDate AND cs.VisitNo = tq.VisitNo
                    WHERE tq.Checked=0 AND tq.InDate=? ORDER BY tq.InTime", [$CurrDate]);
            }
        //return $result;
       
        return view('opd/viewqueuelists',['data'=>$result]);
    }
    function checkOtPatient($mrdno){
        //return $mrdno;
        // $result =   DB::select("SELECT CreatedDate FROM tbl_ot_notes WHERE MrdNo='$mrdno' ORDER BY id DESC LIMIT 1");
        // $CreatedDate = $result[0]->CreatedDate;
        // if($CreatedDate == ''){
        //     $otdate = "";
        // }
        // else{
        //     $dt = strtotime($result[0]->CreatedDate);
        //     $otdate = date('Y-m-d', strtotime('+2 month', $dt));
        //     //return $result[0]->CreatedDate;
        // }
        // return $otdate;
        $result = OTModel::select('CreatedDate')->where('MrdNo',$mrdno)->orderBy('id','DESC')->limit(1)->get();

        $cnt = $result->count();
            if($cnt > 0){
                $dt = strtotime($result[0]->CreatedDate);
                $otdate = date('Y-m-d', strtotime('+2 month', $dt));
            }
            else{
                $otdate = "";
            }
            return $otdate;
    }

    function checkOtOpto($mrdno){
        //$result =  DB::select("SELECT tp.Name AS OptoName FROM tbl_ot_notes tc LEFT JOIN tbl_users tp ON tp.id=tc.ConfirmOpto WHERE tc.MrdNo='$mrdno' ORDER BY tc.id DESC LIMIT 1");
        $result =  DB::table('tbl_ot_notes as tc')
        ->leftJoin('tbl_users as tu', 'tu.id', '=', 'tc.ConfirmOpto')
        ->where('tc.MrdNo', '=', $mrdno)
        ->select('tu.Name AS OptoName')
        ->orderBy('tc.id','desc')
        ->limit(1)
        ->get();
        $cnt = $result->count();
        if($cnt > 0){
            $OptoName = $result[0]->OptoName;
        }
        else{
            $OptoName = "N/A";
        }
        return $OptoName;
    }
    function checkOtStudyPatient($mrdno){
        // $result =   DB::select("SELECT StudyPatient FROM tbl_ot_notes WHERE MrdNo='$mrdno' ORDER BY id DESC LIMIT 1");
        // $StudyPatient = $result[0]->StudyPatient;
        // if($StudyPatient == ""){
        //     $study = "";
        // }
        // else{
        //     $study = $result[0]->StudyPatient;
        // }
        // return $study;
        $result = OTModel::select('StudyPatient')->where('MrdNo',$mrdno)->orderBy('id','DESC')->limit(1)->get();
        $cnt = $result->count();
            if($cnt > 0){
                $study = $result[0]->StudyPatient;
            }
            else{
                $study = 0;
            }
            return $study;
    }
    function queuelist(Request $request){
        $CurrDate = date('Y-m-d');
        //$query = QueueManagement::select()->where(['InDate'=>$CurrDate])->get();
        //$query = DB::select("SELECT tq.*,tu.Name AS Consultant_Name FROM tbl_queue_managements tq LEFT JOIN tbl_users tu ON tq.Consultant=tu.id WHERE Checked is null AND tq.InDate='$CurrDate'");
        //return $query;
        if ($request->ajax()) {
            if(!empty($request->FromDate))
            {
                $data =  DB::table('tbl_queue_managements as tq')
                ->leftJoin('tbl_users as tu', 'tu.id', '=', 'tq.Consultant')
                ->whereBetween('InDate', array($request->FromDate, $request->ToDate))
                 ->select('tq.id','tq.MrdNo','tq.PatientName','tq.Gender','tq.PatientType','tq.PatientType','tu.Name AS Consultant_Name','tq.InTime','tq.Age','tq.Amount')
                 ->orderBy('tq.InDate','desc')->get();
                // $data = PatientModel::select('id','MrdNo','PatientName','Gender','ConsultantName','Age','Fees')
                // ->whereBetween('created_at', array($request->InDate, $request->InDate))->get();   
            }
            else{
            $data = DB::select("SELECT tq.id,tq.MrdNo,tq.PatientName,tq.Gender,tq.PatientType,tq.PatientType,tu.Name AS Consultant_Name,tq.InTime,tq.Age,tq.Amount FROM tbl_queue_managements tq LEFT JOIN tbl_users tu ON tq.Consultant=tu.id WHERE Checked is null AND tq.InDate='$CurrDate'");
            }
            //$data = PatientModel::select('id','MrdNo','PatientName','Gender','ConsultantName','Age','Fees')->limit(10000)->get();
            return Datatables::of($data)
         
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
     
                           $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                            return $btn;
                    })
                    ->addColumn('srno')
                    ->rawColumns(['action','srno'])
                    ->make(true);
        }
        return view('opd/queuemanagement');
    }

    function totalPatient(){
        $CurrDate = date('Y-m-d');
        $count = TempQueueManagement::select()->where(['InDate'=>$CurrDate])->count();
        return $count;
    }
    function totalCheckPatient(){
        $CurrDate = date('Y-m-d');
        $count = TempQueueManagement::select()->where(['InDate'=>$CurrDate,'Checked'=>'1'])->count();
        return $count;
    }

    function saveQueue(Request $req){
        $Patient = new PatientModel;   
        $Patient->srno = 0;
        $Patient->Suffix = $req->Suffix;
        $Patient->Fname = $req->Fname;
        $Patient->Mname = $req->Mname;
        $Patient->Lname = $req->Lname;
        $Patient->Gender = $req->Gender;
        $Patient->Dob = $req->Dob;
        $Patient->Age = $req->Age;
        $Patient->Phone = $req->Phone;
        $Patient->Phone2 = $req->Phone2;
        $Patient->City = $req->City;
        $Patient->State = $req->State;
        $Patient->Address = $req->Address;
        $Patient->Consultant = $req->Consultant;
        //$result = UserMaster::select('Name')->where('id',$req->Consultant)->first();
        //$ConsultantName = $result->Name;
        $Patient->ConsultantName = null;
        $Patient->Fees = $req->Fees;
        $Patient->PayMode = $req->PayMode;
        $Patient->RefBy = $req->RefBy;
        $Patient->Language = $this->normalizePatientLanguage($req->input('Language'));
        $Patient->Cashless = $this->normalizeCashless($req->input('Cashless'));
        $Patient->Status = 1;
        $Patient->CreatedBy = 19;
        $Patient->ModifiedBy = 19;
        $Patient->CreatedDate = date('Y-m-d');
        $Patient->PatientName = $req->Suffix." ".$req->Fname." ".$req->Mname." ".$req->Lname;
        $PatientName = $req->Suffix." ".$req->Fname." ".$req->Mname." ".$req->Lname;
        $cnt = PatientModel::where('PatientName',$PatientName)->count();
        if($cnt > 0){
        return json_encode(array('Status'=>0));
        }
        else{
        try {
        DB::beginTransaction();
        $Patient->save();
        $MrdNo = $Patient->id;
        PatientModel::where('id',$MrdNo)->update(array('MrdNo'=>$MrdNo,'srno'=>$MrdNo)); 

        

        $QueueManagement = new QueueManagement;
        $QueueManagement->MrdNo = $MrdNo;
        $QueueManagement->PatientName = $req->Suffix." ".$req->Fname." ".$req->Mname." ".$req->Lname;
        $QueueManagement->PatientType = 'New';
        $QueueManagement->Age = $req->Age;
        $QueueManagement->Gender = $req->Gender;
        $QueueManagement->Cashless = $this->normalizeCashless($req->input('Cashless'));
        $QueueManagement->Language = $this->normalizePatientLanguage($req->input('Language'));
        $QueueManagement->InDate = date('Y-m-d');
        $QueueManagement->InTime = date('H:i:s');
        $QueueManagement->Consultant = $req->Consultant;
        //$result = UserMaster::select('Name')->where('id',$req->Consultant)->first();
        //$ConsultantName = $result->Name;
        $QueueManagement->ConsultantName = null;
        $QueueManagement->Amount = $req->Fees;
        $QueueManagement->PayMode = $req->PayMode;
        $QueueManagement->OpdType = $req->OpdType;
        if ((int) $req->OpdType === 2) {
            $QueueManagement->Appointment = 1;
        }
        $QueueManagement->Status = 1;
        $QueueManagement->CreatedBy = 19;
        $QueueManagement->ModifiedBy = 19;
        $QueueManagement->RefractionTime = null;
        $QueueManagement->DilatedAt = null;
        //$details = $this->getVisitDetails($MrdNo);
        // if(!$details->isEmpty()){
        //     $ConfirmConsult = $details[0]->ConfirmConsult;
        //     $ConfirmOpto = $details[0]->ConfirmOpto;
        //     $InvStName = $details[0]->InvStName;
           
        // }
        // else{
        //     $ConfirmConsult = 0;
        //     $ConfirmOpto = 0;
        //     $InvStName = 0;
        // }
        // $QueueManagement->ConfirmConsult = $ConfirmConsult;
        // $QueueManagement->ConfirmOpto = $ConfirmOpto;
        // $QueueManagement->InvStName = $InvStName;
        $QueueManagement->save();
        $qid = $QueueManagement->id;
        $this->copyQueueToTempTable($qid);
        DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('saveQueue failed', ['error' => $e->getMessage()]);
            return json_encode([
                'Status' => -1,
                'message' => 'Failed to save patient. Please try again.',
            ]);
        }

        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $NewMrdNo = $this->maxMrdNo();

        $FolderName = $MrdNo;
        $patient_result = PatientModel::select()->where(['MrdNo'=>$MrdNo])->first();
        $patient_data = json_encode(array('items' => $patient_result));
        Storage::disk('local')->put($FolderName."/patient_details.txt", $patient_data);

        $mrdno = $MrdNo;
        $visitdate = date('Y-m-d');
        $checkstatus = QueueManagement::select('Checked','VisitNo','InDate','PatientName')->where('id',$qid)->first();
        $PatientName = $checkstatus->PatientName;
        $check_status = $checkstatus->Checked;
        $visit_no = $checkstatus->VisitNo;
        //return $visit_no;
        if($visit_no == 0){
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

        $CurrDate = date('Y-m-d');
        $FolderName = $MrdNo;
        $FolderName2 = $CurrDate;
        $opto = "opto.txt";
        $consultant = "consultant.txt";
        $consultant_treatment = "consultant_treatment.txt";
        if(Storage::disk('local')->exists($FolderName."/".$FolderName2)) {}
        else{
            $Visit = new VisitModel;
            $Visit->MrdNo = $mrdno;
            $Visit->PatientName = $PatientName;
            $Visit->VisitDate = $visitdate;
            $Visit->VisitNo = $VisitNo;
            $Visit->save();
            $VisitPostId = $Visit->id;

            $OptoModel = new OptoModel;
            $OptoModel->MrdNo = $mrdno; $OptoModel->VisitNo = $VisitNo;
            $OptoModel->VisitDate = $visitdate; $OptoModel->PatientName = $PatientName;
            $OptoModel->AllergyHistory = 'No history of allergy';
            $OptoModel->CreatedBy = 19;
            $OptoModel->ModifiedBy = 19;
            $OptoModel->save();
            $OptoPostId = $OptoModel->id;

            $ConsultantModel = new ConsultantModel;
            $ConsultantModel->MrdNo = $mrdno; $ConsultantModel->VisitNo = $VisitNo;
            $ConsultantModel->VisitDate = $visitdate; $ConsultantModel->PatientName = $PatientName;
            $ConsultantModel->CreatedBy = 19;
            $ConsultantModel->ModifiedBy = 19;
            $ConsultantModel->save();
            $ConsultantPostId = $ConsultantModel->id;

            $ConsultantTreatmentModel = new ConsultantTreatmentModel;
            $ConsultantTreatmentModel->MrdNo = $mrdno; $ConsultantTreatmentModel->VisitNo = $VisitNo;
            $ConsultantTreatmentModel->VisitDate = $visitdate;
            $ConsultantTreatmentModel->save();
            $ConsultantTreatmentPostId = $ConsultantTreatmentModel->id;
            
            $opto_result = OptoModel::select()->where(['id'=>$OptoPostId])->first();    
            $opto_data = json_encode(array('items' => $opto_result));

            $consult_result = ConsultantModel::select()->where(['id'=>$ConsultantPostId])->first();
            $consult_data = json_encode(array('items' => $consult_result));
            
            $consulttreat_result = ConsultantTreatmentModel::select()->where(['id'=>$ConsultantTreatmentPostId])->first();
            $consulttreat_data = json_encode(array('items' => $consulttreat_result));

            $queue_result = QueueManagement::select()->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->first();
            $queue_data = json_encode(array('items' => $queue_result));
            Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
            Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
            Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
            Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant_treatment, $consulttreat_data);

            $visitList = (new MasterController)->getPatientVisit($mrdno);
            $visitdate_data = json_encode(array('items' => $visitList));
            Storage::disk('local')->put($FolderName."/visitlist.txt", $visitdate_data);
            }
        
        return json_encode(array('MrdNo'=>$MrdNo,'NewMrdNo'=>$NewMrdNo,'Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient));  
        }
    }

function EditQueue(Request $req){
    $Patient = PatientModel::firstWhere(['MrdNo'=>$req->Mrd_No]);
    $Patient->Suffix = $req->Suffix;
    $Patient->Fname = $req->Fname;
    $Patient->Mname = $req->Mname;
    $Patient->Lname = $req->Lname;
    $Patient->Gender = $req->Gender;
    $Patient->Dob = $req->Dob;
    $Patient->Age = $req->Age;
    $Patient->Phone = $req->Phone;
    $Patient->Phone2 = $req->Phone2;
    $Patient->City = $req->City;
    $Patient->State = $req->State;
    $Patient->Address = $req->Address;
    $Patient->Consultant = $req->Consultant;
    //$result = UserMaster::select('Name')->where('id',$req->Consultant)->first();
    //$ConsultantName = $result->Name;
    //$Patient->ConsultantName = $ConsultantName;
    $Patient->Fees = $req->Fees;
    $Patient->PayMode = $req->PayMode;
    $Patient->RefBy = $req->RefBy;
    $Patient->Language = $this->normalizePatientLanguage($req->input('Language'));
    $Patient->Cashless = $this->normalizeCashless($req->input('Cashless'));
    $Patient->Status = 1;
    $Patient->CreatedBy = 19;
    $Patient->ModifiedBy = 19;
    $Patient->CreatedDate = date('Y-m-d');
    $Patient->PatientName = $req->Suffix." ".$req->Fname." ".$req->Mname." ".$req->Lname;
    $Patient->save();
    $PatientName = $req->Suffix." ".$req->Fname." ".$req->Mname." ".$req->Lname;
    $ModifiedBy = 19;
    $queueDemographics = [
        'PatientName' => $PatientName,
        'Age' => $req->Age,
        'Gender' => $req->Gender,
        'Language' => $this->normalizePatientLanguage($req->input('Language')),
        'Cashless' => $this->normalizeCashless($req->input('Cashless')),
        'ModifiedBy' => $ModifiedBy,
    ];
    DB::table('tbl_queue_managements')->where('MrdNo', $req->Mrd_No)->update($queueDemographics);
    DB::table('tbl_queue_managements_temp')->where('MrdNo', $req->Mrd_No)->update($queueDemographics);

    $visitList = (new MasterController)->getPatientVisit($req->Mrd_No);

    foreach($visitList as $visit){
        $FolderName = $req->Mrd_No;
        $FolderName2 = $visit->VisitDate;
        $queue_result = QueueManagement::select()->where(['MrdNo'=>$req->Mrd_No,'InDate'=>$visit->VisitDate])->first();
        $queue_data = json_encode(array('items' => $queue_result));
        Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);     
    }

    $FolderName = $req->Mrd_No;
    PatientModel::where(['MrdNo'=>$req->Mrd_No])->update([
        'Suffix' => $req->Suffix,
        'Mname' => $req->Mname,
        'Lname' => $req->Lname,
        'Fname' => $req->Fname,
        'Age' => $req->Age,
        'Gender' => $req->Gender,
        'Phone' => $req->Phone,
        'Phone2' => $req->Phone2,
        'City' => $req->City,
        'State' => $req->State,
        'Address' => $req->Address,
        'Language' => $this->normalizePatientLanguage($req->input('Language')),
        'Cashless' => $this->normalizeCashless($req->input('Cashless')),
    ]);
    $patient_result = PatientModel::select()->where(['MrdNo'=>$req->Mrd_No])->first();
    $patient_data = json_encode(array('items' => $patient_result));
    Storage::disk('local')->put($FolderName."/patient_details.txt", $patient_data);
    
    $totalPatient = $this->totalPatient();
    $totalCheckPatient = $this->totalCheckPatient();
    $totalUncheckPatient = $totalPatient - $totalCheckPatient;
    $NewMrdNo = $this->maxMrdNo();
    return json_encode(array('NewMrdNo'=>$NewMrdNo,'Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient)); 
    }

    function deletqueue(Request $req){
        $result = QueueManagement::select('MrdNo','InDate')->where(['id'=>$req->id])->get();
        $MrdNo = $result[0]->MrdNo;
        $VisitDate = $result[0]->InDate;
        $whereArray = array('MrdNo' => $MrdNo,'VisitDate' => $VisitDate);
        VisitModel::where($whereArray)->delete();
        ConsultantModel::where($whereArray)->delete();
        OptoModel::where($whereArray)->delete();
        QueueManagement::find($req->id)->delete();
        TempQueueManagement::find($req->id)->delete();
        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
            return json_encode(array('Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient));

    }

    function saveOldQueue(Request $req){
        $OutTime = date('H:i:s');
        QueueManagement::where(['MrdNo'=>$req->MRD_NO])->update(['Checked'=>1,'OutTime'=>$OutTime]);
        $CurrDate = date('Y-m-d');
        $QueueManagement = new QueueManagement;
        $QueueManagement->MrdNo = $req->MRD_NO;
        $QueueManagement->PatientName = $req->PatientName;
        $QueueManagement->PatientType = 'Old';
        $QueueManagement->Age = $req->PatientAge;
        $QueueManagement->Gender = $req->PatGender;
        $queueCashless = $this->normalizeCashless($req->input('Cashless'));
        $queueLanguage = $this->normalizePatientLanguage($req->input('Language'));
        $QueueManagement->Cashless = $queueCashless;
        $QueueManagement->Language = $queueLanguage;
        $QueueManagement->OpdType = $req->OpdType;
        if ((int) $req->OpdType === 2) {
            $QueueManagement->Appointment = 1;
        }
        $QueueManagement->InDate = date('Y-m-d');
        $QueueManagement->InTime = date('H:i:s');
        //$QueueManagement->Consultant = $req->Consultant;
        //$result = UserMaster::select('Name')->where('id',$req->Consultant)->first();
        //$ConsultantName = $result->Name;
        // $details = $this->getVisitDetails($req->MRD_NO);
        
        // if(!$details->isEmpty()){
        //     $ConfirmConsult = $details[0]->ConfirmConsult;
        //     $ConfirmOpto = $details[0]->ConfirmOpto;
        //     $InvStName = $details[0]->InvStName;
           
        // }
        // else{
        //     $ConfirmConsult = 0;
        //     $ConfirmOpto = 0;
        //     $InvStName = 0;
        // }
        // $QueueManagement->ConfirmConsult = $ConfirmConsult;
        // $QueueManagement->ConfirmOpto = $ConfirmOpto;
        // $QueueManagement->InvStName = $InvStName;
        $result = QueueManagement::select('ConsultantName')->where(['MrdNo'=>$req->MRD_NO,'Checked'=>1])->orderBy('InDate','desc')->first();
        $PrevConsultant2 = $result->ConsultantName;
        if($PrevConsultant2 == ""){
            $PrevConsultant = "none";
        }
        else{
            $PrevConsultant = $result->ConsultantName;
        }
        $QueueManagement->PrevConsultant = $PrevConsultant;
        $QueueManagement->ConsultantName = null;
        $QueueManagement->Amount = $req->Fees;
        $QueueManagement->PayMode = $req->PayMode;
        $QueueManagement->Status = 1;
        $QueueManagement->CreatedBy = 19;
        $QueueManagement->ModifiedBy = 19;
        $QueueManagement->RefractionTime = null;
        $QueueManagement->DilatedAt = null;
        // $maxid = OptoModel::select()->where(['MrdNo'=>$req->MRD_NO])->max('VisitNo');
        // $VisitNo = $maxid+1;
        // $QueueManagement->VisitNo = $VisitNo;
        //$exitrow = QueueManagement::where(['MrdNo'=>$req->MRD_NO,'InDate'=>$CurrDate,'Checked'=>'0'])->count();
        $exitrow = QueueManagement::where(['MrdNo'=>$req->MRD_NO,'InDate'=>$CurrDate])->count();
        if($exitrow > 0){
            return json_encode(array('Status'=>0));
        }
        else{
           
           
            $QueueManagement->save();
            $qid = $QueueManagement->id;

            $this->copyQueueToTempTable($qid);

            PatientModel::where(['MrdNo'=>$req->MRD_NO])->update([
                'Age' => $req->PatientAge,
                'Gender' => $req->PatGender,
                'Address' => $req->PatientAddress,
                'City' => $req->PatientCity,
                'Language' => $queueLanguage,
                'Cashless' => $queueCashless,
            ]);
            //return redirect('/queuemanagement');
    
            $FolderName = $req->MRD_NO;
            $patient_result = PatientModel::select()->where(['MrdNo'=>$req->MRD_NO])->first();
            $patient_data = json_encode(array('items' => $patient_result));
            Storage::disk('local')->put($FolderName."/patient_details.txt", $patient_data);
    
            $totalPatient = $this->totalPatient();
            $totalCheckPatient = $this->totalCheckPatient();
            $totalUncheckPatient = $totalPatient - $totalCheckPatient;
            $NewMrdNo = $this->maxMrdNo();
            $visitList = (new MasterController)->getPatientVisit($req->MRD_NO);
            //return $visitList;
            foreach($visitList as $visit){
            $FolderName = $req->MRD_NO;
            $FolderName2 = $visit->VisitDate;
            $opto = "opto.txt";
            $consultant = "consultant.txt";
            $consultant_treatment = "consultant_treatment.txt";
            if(Storage::disk('local')->exists($FolderName."/".$FolderName2)) {
                //echo "exit";
            }
            else{
            $queue_result = QueueManagement::select()->where(['MrdNo'=>$req->MRD_NO,'InDate'=>$visit->VisitDate])->first();
            //return $queue_result
            $opto_result = OptoModel::select()->where(['MrdNo'=>$req->MRD_NO,'VisitDate'=>$visit->VisitDate])->first();
            $consult_result = ConsultantModel::select()->where(['MrdNo'=>$req->MRD_NO,'VisitDate'=>$visit->VisitDate])->first();
            $consulttreat_result = ConsultantTreatmentModel::select()->where(['MrdNo'=>$req->MRD_NO,'VisitDate'=>$visit->VisitDate])->first();
            //echo $FolderName2;
            $queue_data = json_encode(array('items' => $queue_result));
            $opto_data = json_encode(array('items' => $opto_result));
            $consult_data = json_encode(array('items' => $consult_result));
            $consulttreat_data = json_encode(array('items' => $consulttreat_result));
            
             Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
             Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
             Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
             Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant_treatment, $consulttreat_data);
            }
            }
    
           
    
            $mrdno = $req->MRD_NO;
            $visitdate = date('Y-m-d');
            $checkstatus = QueueManagement::select('Checked','VisitNo','InDate','PatientName')->where('id',$qid)->first();
            $PatientName = $checkstatus->PatientName;
            $check_status = $checkstatus->Checked;
            $visit_no = $checkstatus->VisitNo;
            //return $visit_no;
            if($visit_no == 0){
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
    
            $CurrDate = date('Y-m-d');
            $FolderName = $req->MRD_NO;
            $FolderName2 = $CurrDate;
            $opto = "opto.txt";
            $consultant = "consultant.txt";
            $consultant_treatment = "consultant_treatment.txt";
            if(Storage::disk('local')->exists($FolderName."/".$FolderName2)) {}
            else{
                $Visit = new VisitModel;
                $Visit->MrdNo = $mrdno;
                $Visit->PatientName = $PatientName;
                $Visit->VisitDate = $visitdate;
                $Visit->VisitNo = $VisitNo;
                $Visit->save();
                $VisitPostId = $Visit->id;
    
                $OptoModel = new OptoModel;
                $OptoModel->MrdNo = $mrdno; $OptoModel->VisitNo = $VisitNo;
                $OptoModel->VisitDate = $visitdate; $OptoModel->PatientName = $PatientName;
                $OptoModel->AllergyHistory = 'No history of allergy';
                $OptoModel->CreatedBy = 19;
                $OptoModel->ModifiedBy = 19;
                $OptoModel->save();
                $OptoPostId = $OptoModel->id;
    
                $ConsultantModel = new ConsultantModel;
                $ConsultantModel->MrdNo = $mrdno; $ConsultantModel->VisitNo = $VisitNo;
                $ConsultantModel->VisitDate = $visitdate; $ConsultantModel->PatientName = $PatientName;
                $ConsultantModel->CreatedBy = 19;
                $ConsultantModel->ModifiedBy = 19;
                $ConsultantModel->save();
                $ConsultantPostId = $ConsultantModel->id;
    
                $ConsultantTreatmentModel = new ConsultantTreatmentModel;
                $ConsultantTreatmentModel->MrdNo = $mrdno; $ConsultantTreatmentModel->VisitNo = $VisitNo;
                $ConsultantTreatmentModel->VisitDate = $visitdate;
                $ConsultantTreatmentModel->save();
                $ConsultantTreatmentPostId = $ConsultantTreatmentModel->id;
                
                $opto_result = OptoModel::select()->where(['id'=>$OptoPostId])->first();    
                $opto_data = json_encode(array('items' => $opto_result));
    
                $consult_result = ConsultantModel::select()->where(['id'=>$ConsultantPostId])->first();
                $consult_data = json_encode(array('items' => $consult_result));
                
                $consulttreat_result = ConsultantTreatmentModel::select()->where(['id'=>$ConsultantTreatmentPostId])->first();
                $consulttreat_data = json_encode(array('items' => $consulttreat_result));
    
                $queue_result = QueueManagement::select()->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->first();
                $queue_data = json_encode(array('items' => $queue_result));
                Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);
                Storage::disk('local')->put($FolderName."/".$FolderName2."/".$opto, $opto_data);
                Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant, $consult_data);
                Storage::disk('local')->put($FolderName."/".$FolderName2."/".$consultant_treatment, $consulttreat_data);
    
                $visitList = (new MasterController)->getPatientVisit($mrdno);
                $visitdate_data = json_encode(array('items' => $visitList));
                Storage::disk('local')->put($FolderName."/visitlist.txt", $visitdate_data);
                }

      
        return json_encode(array('NewMrdNo'=>$NewMrdNo,'Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient));
        }
    }

    function newpatients(Request $request){
        if ($request->ajax()) {
            if(!empty($request->FromDate))
            {
                $data = PatientModel::select('id','MrdNo','PatientName','Gender','ConsultantName','Age','Fees')
                ->whereBetween('CreatedDate', array($request->FromDate, $request->ToDate))->get();   
            }
            else{
            $data = DB::select("CALL getPatients()");
            }
            //$data = PatientModel::select('id','MrdNo','PatientName','Gender','ConsultantName','Age','Fees')->limit(10000)->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
     
                           $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        //$result = PatientModel::select()->limit(10)->get();
        //return $result;
        return view('opd/newpatientlists');
    }

    function viewNewPatientList(Request $request){
        $CurrDate = date('Y-m-d');
        if(!empty($request->FromDate))
            {
                $result = PatientModel::select('id','MrdNo','PatientName','Gender','ConsultantName','Age','Fees')
                ->whereBetween('CreatedDate', array($request->FromDate, $request->ToDate))->get();  
            }
            else{
                $result = DB::select("CALL getPatients()");
            }
        //return $result;
        return view('opd/viewnewpatientlists',['data'=>$result]);
    }

    function fetchPatientDetails(Request $req){
        $result = PatientModel::select()->where(['MrdNo'=>$req->id])->first();
        return json_encode($result);
    }

    function fetchQueuePatientDetails(Request $req){
        $result = QueueManagement::select()->where(['id'=>$req->id])->first();
        return json_encode($result);
    }
    function newPatient(){
        $consultantList = (new MasterController)->consultantList();
        $cityList = (new MasterController)->cityList();
        $stateList = (new MasterController)->stateList();
        $patientList = (new MasterController)->patientList();
        return view('opd/newpatientlists',['patientList'=>$patientList,'stateList'=>$stateList,'cityList'=>$cityList,'consultantList'=>$consultantList]);

    }

    function deletPatient(Request $req){
        QueueManagement::where(['MrdNo'=>$req->id])->delete();
        TempQueueManagement::where(['MrdNo'=>$req->id])->delete();
        PatientModel::where(['MrdNo'=>$req->id])->delete();
        return 1;
    }

    function patientOut(Request $req){
        $id = $req->id;
        $mrdno = $req->mrdno;
        $indate = $req->indate;
        $OutTime = date('H:i:s');
        QueueManagement::where(['id'=>$id])->update(['Checked'=>1,'OutTime'=>$OutTime]);
        TempQueueManagement::where(['id'=>$id])->update(['Checked'=>1,'OutTime'=>$OutTime]);
        ConsultantModel::where(['MrdNo'=>$mrdno,'VisitDate'=>$indate])->update(['Checked'=>1]);
        VisitModel::where(['MrdNo'=>$mrdno,'VisitDate'=>$indate])->update(['Checked'=>1]);
        OptoModel::where(['MrdNo'=>$mrdno,'VisitDate'=>$indate])->update(['Checked'=>1]);
        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        return json_encode(array('Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient));
    }

    function updateQueueDetails(Request $req){
        $lang = $this->normalizePatientLanguage($req->input('Language2'));
        $cash = $this->normalizeCashless($req->input('Cashless2'));

        $QueueManagement = QueueManagement::find($req->id2);
        $QueueManagement->Age = $req->Age2;
        $QueueManagement->Gender = $req->Gender2;
        $QueueManagement->Consultant = $req->Consultant2;
        // $result = UserMaster::select('Name')->where('id',$req->Consultant2)->first();
        // $ConsultantName = $result->Name;
        // $QueueManagement->ConsultantName = $ConsultantName;
        $amount = $this->isOpdQueueFeeEditAllowed()
            ? $req->Amount2
            : $QueueManagement->Amount;
        $QueueManagement->Amount = $amount;
        $QueueManagement->PayMode = $req->PayMode2;
        $QueueManagement->Language = $lang;
        $QueueManagement->Cashless = $cash;
        $QueueManagement->save();

        $TempQueueManagement = TempQueueManagement::find($req->id2);
        $TempQueueManagement->Age = $req->Age2;
        $TempQueueManagement->Gender = $req->Gender2;
        $TempQueueManagement->Consultant = $req->Consultant2;
        $TempQueueManagement->Amount = $amount;
        $TempQueueManagement->PayMode = $req->PayMode2;
        $TempQueueManagement->Language = $lang;
        $TempQueueManagement->Cashless = $cash;
        $TempQueueManagement->save();
        
        $queue_result = QueueManagement::select()->where(['id'=>$req->id2])->first();
        $FolderName = $queue_result->MrdNo;
        $FolderName2 = $queue_result->InDate;
        $queue_data = json_encode(array('items' => $queue_result));
        Storage::disk('local')->put($FolderName."/".$FolderName2."/queue.txt", $queue_data);

        PatientModel::where(['MrdNo'=>$req->MrdNo2])->update([
            'Age' => $req->Age2,
            'Gender' => $req->Gender2,
            'Language' => $lang,
            'Cashless' => $cash,
        ]);
        $patient_result = PatientModel::select()->where(['MrdNo'=>$queue_result->MrdNo])->first();
        $patient_data = json_encode(array('items' => $patient_result));
        Storage::disk('local')->put($FolderName."/patient_details.txt", $patient_data);

        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        return json_encode(array('Status'=>1,'totalPatient'=>$totalPatient,'totalCheckPatient'=>$totalCheckPatient,'totalUncheckPatient'=>$totalUncheckPatient));
 
    }

    function changeFees(Request $req){
        if (!$this->isOpdQueueFeeEditAllowed()) {
            return 0;
        }
        $visitno = $req->visitno;
        $visitdate = $req->visitdate;
        $mrdno = $req->mrdno;
        $Fees = $req->Fees;
        
        $data4 = QueueManagement::select('Amount')->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate,'VisitNo'=>$visitno])->get();
        $cntrow4 = $data4->count();   
        if($cntrow4 > 0){
            QueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$visitdate,'VisitNo'=>$visitno])->update(['Amount'=>$Fees]);
            TempQueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$visitdate,'VisitNo'=>$visitno])->update(['Amount'=>$Fees]);
        }
        else{
        $data5 =  QueueManagement::select('Amount')->where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->get();
        $cntrow5 = $data5->count(); 
        if($cntrow5 > 0){
            QueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->update(['Amount'=>$Fees]);
            TempQueueManagement::where(['MrdNo'=>$mrdno,'InDate'=>$visitdate])->update(['Amount'=>$Fees]);
        }  
        else{
            
        }
       
        }

        
        return 1;
    }
  
    function refreshQueue(){
        $totalPatient = $this->totalPatient();
        $totalCheckPatient = $this->totalCheckPatient();
        $totalUncheckPatient = $totalPatient - $totalCheckPatient;
        $NewMrdNo = $this->maxMrdNo();
        $totalReferredPatient = $this->totalReferredPatient();
        return json_encode(array(
            'NewMrdNo' => $NewMrdNo,
            'totalPatient' => $totalPatient,
            'totalCheckPatient' => $totalCheckPatient,
            'totalUncheckPatient' => $totalUncheckPatient,
            'totalReferredPatient' => $totalReferredPatient,
        ));
    }

    private function optoSendAssignBaseQuery(?int $outStatus = 0)
    {
        $currDate = date('Y-m-d');
        $query = OptoSendAssignModel::query()->whereDate('AssignDateTime', $currDate);

        if ($outStatus === 0) {
            $query->where(function ($q) {
                $q->where('OutStatus', 0)->orWhereNull('OutStatus');
            });
        } elseif ($outStatus === 1) {
            $query->where('OutStatus', 1);
        }

        if ((string) Session::get('UserType', '') === 'Optometrist') {
            $query->where('OptoId', (int) Session::get('UserId', 0));
        }

        return $query;
    }

    private function attachQueueIdsToAssignRows($rows)
    {
        foreach ($rows as $row) {
            $queueQuery = TempQueueManagement::query()
                ->where('MrdNo', $row->MrdNo)
                ->where('InDate', $row->VisitDate);

            if (!empty($row->VisitNo)) {
                $queueQuery->where('VisitNo', $row->VisitNo);
            }

            $queue = $queueQuery->orderByDesc('id')->first();
            $row->QueueId = $queue->id ?? 0;
        }

        return $rows;
    }

    function totalReferredPatient()
    {
        return (int) $this->optoSendAssignBaseQuery(0)->count();
    }

    function optoSendAssignList()
    {
        $activeResult = $this->attachQueueIdsToAssignRows(
            $this->optoSendAssignBaseQuery(0)->orderByDesc('AssignDateTime')->get()
        );
        $outResult = $this->attachQueueIdsToAssignRows(
            $this->optoSendAssignBaseQuery(1)->orderByDesc('OutDateTime')->get()
        );

        $userType = (string) Session::get('UserType', '');
        $label = $userType === 'Optometrist'
            ? 'Referred Patient List (Assigned To Me)'
            : 'Referred Patient List';

        return view('opd/view-opto-refered-list', [
            'activeData' => $activeResult,
            'outData' => $outResult,
            'Label' => $label,
        ]);
    }

    function optoReferedOut(Request $req)
    {
        $respond = function (int $status, string $message) use ($req) {
            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'Status' => $status,
                    'Message' => $message,
                    'totalReferredPatient' => $status === 1 ? $this->totalReferredPatient() : null,
                ]);
            }

            return redirect('/optoSendAssignList')->with(
                $status === 1 ? 'success' : 'error',
                $message
            );
        };

        $id = (int) $req->input('id', 0);
        if ($id <= 0) {
            return $respond(0, 'Invalid record.');
        }

        $row = OptoSendAssignModel::find($id);
        if (!$row) {
            return $respond(0, 'Referred patient not found.');
        }

        if ((int) ($row->OutStatus ?? 0) === 1) {
            return $respond(0, 'Patient is already out from referred queue.');
        }

        if ((string) Session::get('UserType', '') === 'Optometrist'
            && (int) Session::get('UserId', 0) !== (int) $row->OptoId) {
            return $respond(0, 'You can only out patients assigned to you.');
        }

        $now = date('Y-m-d H:i:s');
        $updated = OptoSendAssignModel::where('id', $id)->update([
            'OutStatus' => 1,
            'OutDateTime' => $now,
        ]);

        if (!$updated) {
            return $respond(0, 'Unable to update referred patient status.');
        }

        return $respond(1, 'Patient out from referred queue successfully.');
    }

    /**
     * Ensure consultant + treatment rows exist for a visit before writing local files.
     */
    private function ensureVisitSupportRecords($mrdNo, $visitNo, $visitDate, $patientName)
    {
        $consult = ConsultantModel::where([
            'MrdNo' => $mrdNo,
            'VisitDate' => $visitDate,
            'VisitNo' => $visitNo,
        ])->first();

        if (!$consult) {
            $consult = new ConsultantModel;
            $consult->MrdNo = $mrdNo;
            $consult->VisitNo = $visitNo;
            $consult->VisitDate = $visitDate;
            $consult->PatientName = $patientName;
            $consult->CreatedBy = Session::get('UserId', 19);
            $consult->ModifiedBy = Session::get('UserId', 19);
            $consult->save();
        }

        $treat = ConsultantTreatmentModel::where([
            'MrdNo' => $mrdNo,
            'VisitDate' => $visitDate,
            'VisitNo' => $visitNo,
        ])->first();

        if (!$treat) {
            $treat = new ConsultantTreatmentModel;
            $treat->MrdNo = $mrdNo;
            $treat->VisitNo = $visitNo;
            $treat->VisitDate = $visitDate;
            $treat->save();
        }

        $opto = OptoModel::where([
            'MrdNo' => $mrdNo,
            'VisitDate' => $visitDate,
            'VisitNo' => $visitNo,
        ])->first();

        if (!$opto) {
            $opto = new OptoModel;
            $opto->MrdNo = $mrdNo;
            $opto->VisitNo = $visitNo;
            $opto->VisitDate = $visitDate;
            $opto->PatientName = $patientName;
            $opto->AllergyHistory = 'No history of allergy';
            $opto->CreatedBy = Session::get('UserId', 19);
            $opto->ModifiedBy = Session::get('UserId', 19);
            $opto->save();
        }

        return [$consult, $treat, $opto];
    }

    /**
     * Delete the patient's local storage folder (if any) and rebuild patient_details,
     * per-visit queue/opto/consultant files, and visitlist from the database.
     */
    private function syncPatientLocalStorage($mrdNo)
    {
        $disk = Storage::disk('local');
        $folderName = (string) $mrdNo;
        if ($disk->exists($folderName)) {
            $disk->deleteDirectory($folderName);
        }

        $patient_result = PatientModel::select()->where(['MrdNo' => $mrdNo])->first();
        if (!$patient_result) {
            return false;
        }

        $patient_data = json_encode(array('items' => $patient_result));
        $disk->put($folderName.'/patient_details.txt', $patient_data);

        $visitList = (new MasterController)->getPatientVisit($mrdNo);
        $opto = 'opto.txt';
        $consultant = 'consultant.txt';
        $consultant_treatment = 'consultant_treatment.txt';

        foreach ($visitList as $visit) {
            $visitDate = $visit->VisitDate;
            $visitNo = $visit->VisitNo;

            [$consult_result, $consulttreat_result, $opto_result] = $this->ensureVisitSupportRecords(
                $mrdNo,
                $visitNo,
                $visitDate,
                $patient_result->PatientName ?? ''
            );

            $queue_result = QueueManagement::select()->where([
                'MrdNo' => $mrdNo,
                'InDate' => $visitDate,
                'VisitNo' => $visitNo,
            ])->first();
            if (!$queue_result) {
                $queue_result = QueueManagement::select()->where([
                    'MrdNo' => $mrdNo,
                    'InDate' => $visitDate,
                ])->first();
            }

            $queue_data = json_encode(array('items' => $queue_result));
            $opto_data = json_encode(array('items' => $opto_result));
            $consult_data = json_encode(array('items' => $consult_result));
            $consulttreat_data = json_encode(array('items' => $consulttreat_result));

            $disk->put($folderName.'/'.$visitDate.'/queue.txt', $queue_data);
            $disk->put($folderName.'/'.$visitDate.'/'.$opto, $opto_data);
            $disk->put($folderName.'/'.$visitDate.'/'.$consultant, $consult_data);
            $disk->put($folderName.'/'.$visitDate.'/'.$consultant_treatment, $consulttreat_data);
        }

        $visitdate_data = json_encode(array('items' => $visitList));
        $disk->put($folderName.'/visitlist.txt', $visitdate_data);

        return true;
    }

    function regeneratePatientFolder(Request $req)
    {
        $mrdNo = $req->input('MRD_NO');
        if ($mrdNo === null || $mrdNo === '') {
            return json_encode(array('Status' => 0, 'Message' => 'MRD number required'));
        }
        if (!PatientModel::where('MrdNo', $mrdNo)->exists()) {
            return json_encode(array('Status' => 0, 'Message' => 'Patient not found'));
        }
        $ok = $this->syncPatientLocalStorage($mrdNo);
        return json_encode(array(
            'Status' => $ok ? 1 : 0,
            'Message' => $ok ? 'Local folder regenerated successfully.' : 'Could not regenerate folder.',
        ));
    }

    function dailyReport($fromdate){
        $result = QueueManagement::where("InDate",$fromdate)->get();
        $total = $result->count();
        $male = QueueManagement::where(['InDate'=>$fromdate,'Gender'=>'Male'])->count();
        $female = QueueManagement::where(['InDate'=>$fromdate,'Gender'=>'Female'])->count();
        $new = QueueManagement::where(['InDate'=>$fromdate,'PatientType'=>'New'])->count();
        $old = QueueManagement::where(['InDate'=>$fromdate,'PatientType'=>'Old'])->count();
        $free = QueueManagement::where(['InDate'=>$fromdate,'Amount'=>'0'])->count();
        $paid = QueueManagement::where(['InDate'=>$fromdate])->where('Amount', '>', '0')->count();
        $appointment = QueueManagement::where(['InDate'=>$fromdate,'Appointment'=>'1'])->count();
        $dialted = QueueManagement::where(['InDate'=>$fromdate,'Dilated'=>'1'])->count();
        return view('/opd/incqueuereport',['data'=>$result,'total'=>$total,'male'=>$male,'female'=>$female,
                    'new'=>$new,'old'=>$old,'free'=>$free,'paid'=>$paid,'appointment'=>$appointment,
                    'dialted'=>$dialted]);
    }

    function viewOpdQueue(Request $request){
        $CurrDate = date('Y-m-d');
        $result = DB::select("SELECT tq.* FROM tbl_queue_managements tq LEFT JOIN tbl_users tu ON tq.Consultant=tu.id WHERE Checked=0 AND tq.InDate='$CurrDate' ORDER BY tq.InTime");
        return view('opd/view-opd-queue-list',['data'=>$result,'Label'=>'Today OPD Queue']);
    }

    function patientPrevSummary(){
        $patientList = (new MasterController)->patientList();
        return view('/opd/view-patient-summary',['patientList'=>$patientList]);
    }

    function getLastVisit(Request $req){
        $mrdno = $req->mrdno;
        $maxvisitno = OptoModel::select()->where(['MrdNo'=>$mrdno,'Checked'=>1])->max('VisitNo');
        return $maxvisitno;
    }

    function getVisitDetails($mrdno){
    //    $result = DB::table('tbl_optometrist as topt')
    //             ->leftJoin('tbl_consultants as tc', 'tc.MrdNo', '=', 'topt.MrdNo')
    //             ->where(['topt.MrdNo'=>$mrdno])
    //             ->select('topt.ConfirmConsult','topt.ConfirmOpto','tc.InvStName')
    //             ->orderBy('topt.VisitNo','desc')->limit(1)->get();
    //     if($result->count() > 0){
    //         return $result;
    //     }
    //     else{
    //         return "";
    //     }

    $cnt = OptoModel::select('ConfirmConsult')->where(['MrdNo'=>$mrdno,'Checked'=>1])->count();
    if($cnt > 0){
        //$result = OptoModel::select('ConfirmConsult')->where(['MrdNo'=>$mrdno,'Checked'=>1])->first();
        // $result =  DB::table('tbl_optometrist as topt')
        //         ->leftJoin('tbl_users as tu2', 'tu2.id', '=', 'topt.ConfirmConsult')
        //         ->where(['topt.MrdNo'=>$mrdno,'topt.Checked'=>1])
        //         ->select('tu2.Name As Consultant')
        //         ->orderBy('topt.VisitNo','desc')->first();
        $result = QueueManagement::select('ConsultantName')->where(['MrdNo'=>$mrdno,'Checked'=>1])->orderBy('InDate','desc')->limit(1)->first();
        return $result->ConsultantName;
    }
    else{
        return "";
    }
    
       

    }

    function BringBackToQueue(){
        return view('/opd/bring-back-to-queue');
    }

    function getLastQueueDetails(Request $req){
        $MrdNo = $req->MrdNo;
        $VisitDate = $req->VisitDate;
        $result =  QueueManagement::where(['MrdNo'=>$MrdNo,'InDate'=>$VisitDate])->first();
        return json_encode($result);
    }
    function backToQueue(Request $req){
        $MrdNo = $req->MrdNo;
        $VisitDate = $req->VisitDate;
        TempQueueManagement::where(['MrdNo'=>$MrdNo,'InDate'=>$VisitDate])->update(['Checked'=>0]);
        QueueManagement::where(['MrdNo'=>$MrdNo,'InDate'=>$VisitDate])->update(['Checked'=>0]);
        ConsultantModel::where(['MrdNo'=>$MrdNo,'VisitDate'=>$VisitDate])->update(['Checked'=>0]);
        VisitModel::where(['MrdNo'=>$MrdNo,'VisitDate'=>$VisitDate])->update(['Checked'=>0]);
        OptoModel::where(['MrdNo'=>$MrdNo,'VisitDate'=>$VisitDate])->update(['Checked'=>0]);
        return 1;
    }

    function getPatientBal($mrdno){
        $Amount2 = PatientBalanceModel::where(['MrdNo'=>$mrdno])->sum('Amount');
        if($Amount2 == ''){
            $Amount = 0;
        }
        else{
            $Amount = $Amount2;
        }
        return $Amount;
    }

    function stickerPrint($MrdNo){
        $result = array('items' => array(
            'MrdNo' => $MrdNo,
            'PatientName' => '',
            'Address' => '',
            'Age' => '',
            'Gender' => '',
            'Phone' => '',
        ));
        $path = $MrdNo.'/patient_details.txt';
        try {
            if (Storage::disk('local')->exists($path)) {
                $ptdata = Storage::disk('local')->get($path);
                $decoded = json_decode($ptdata, true);
                if (is_array($decoded) && isset($decoded['items']) && is_array($decoded['items'])) {
                    $result['items'] = array_merge($result['items'], $decoded['items']);
                }
            }
        } catch (\Throwable $e) {
        }
        $result['items']['MrdNo'] = $MrdNo;
        $patient = PatientModel::where('MrdNo', $MrdNo)->first();
        if ($patient) {
            $fill = array(
                'PatientName' => $patient->PatientName ?? '',
                'Address' => $patient->Address ?? '',
                'Age' => $patient->Age ?? '',
                'Gender' => $patient->Gender ?? '',
                'Phone' => $patient->Phone ?? '',
            );
            foreach ($fill as $key => $val) {
                if (($result['items'][$key] ?? '') === '' || $result['items'][$key] === null) {
                    $result['items'][$key] = $val;
                }
            }
        }
        return view('/opd/stricker-print', array('pt_data' => $result));
    }

    function todayPatientList($val){
        $CurrDate = date('Y-m-d');

            $sql = "SELECT tq.* FROM tbl_queue_managements_temp tq LEFT JOIN tbl_users tu ON tq.Consultant=tu.id WHERE tq.InDate='$CurrDate'";
            if($val == 1){
                $Label = "Total Patient Lists";
                $sql.=" AND tq.Checked IN (1,0)";
            }
            if($val == 2){
                $Label = "Checked Patient Lists";
                $sql.=" AND tq.Checked=1";
            }
            if($val == 3){
                $Label = "Unchecked Patient Lists";
                $sql.=" AND tq.Checked=0";
            }
            $sql.=" ORDER BY tq.InTime";
        $result = DB::select($sql);
        return view('opd/view-opd-queue-list',['data'=>$result,'Label'=>$Label]);
    }

    function sendSms($mrdno){
        $ptdata = Storage::disk('local')->get($mrdno."/patient_details.txt");
        $result = json_decode($ptdata,true);
        return view('/opd/send-whatsapp-sms',['pt_data'=>$result]);
     }
 
    //  function sendNewPatientSms(Request $req){
    //      $Language = $req->Language;
    //      $Phone = "91".$req->Phone;
    //      $PatientName = $req->PatientName;
    //      $msg = "";
    //      if($Language == 1){
    //         $msg.="व्यवहारे नेत्रालय तर्फे शुभेच्छा.\n";
    //         $msg.="आमच्या हॉस्पिटलला भेट दिल्याबद्दल धन्यवाद\n"; 
    //         $msg.="जाणून घेण्यासाठी महत्वाची माहिती:\n";
    //         $msg.="सामान्यतः नेत्र तपासणी पूर्ण करण्यासाठी साधारणतः ४५ मिनिटे ते १-१/२ तास लागतात.\n"; 
    //         $msg.="गरज भासल्यास डॉक्टर विस्तृत तपासणीचा सल्ला देऊ शकतात किंवा काही तपासणी सुचवू शकतात तर यास जास्त वेळ लागू शकतो\n";
    //         $msg.="कृपया त्याबद्दल रिसेप्शनशी मोकळेपणाने बोला\n"; 
    //         $msg.="सल्लागार वेळ\n"; 
    //         $msg.="(सोमवार ते शनिवार)\n\n";

    //         $msg.="डॉ नीता व्यवहारे\n";
    //         $msg.="सकाळी 10.30 ते दुपारी 4.30 च्या सुमारास\n"; 
    //         $msg.="डॉ प्रवीण व्यवहारे\n"; 
    //         $msg.="सकाळी 10.30 ते सायंकाळी 6 वा\n"; 
    //         $msg.="डॉ मोनिका लुंगे\n"; 
    //         $msg.="संध्याकाळी 6.30 ते 8.00 वा\n\n"; 

    //         $msg.="रविवार बंद\n\n"; 

    //         $msg.="कोणत्याही प्रश्नांसाठी आणि भेटीसाठी कृपया संपर्क साधा\n"; 
    //         $msg.="9370109617\n";
    //      }
    //      if($Language == 2){
    //         $msg.="व्यवहार नेत्रालय की ओर से शुभकामनाएँ।\n"; 
    //         $msg.="हमारे अस्पताल में आने के लिए धन्यवाद\n";  
    //         $msg.="जानने योग्य महत्वपूर्ण जानकारी:\n"; 
    //         $msg.="आमतौर पर आंखों की नियमित जांच पूरी करने में लगभग 45 मिनट से 1-1/2 घंटे का समय लगता है।\n";  
    //         $msg.="यदि आवश्यक हो तो डॉक्टर विस्तृत जांच की सलाह दे सकता है या कुछ जांच का सुझाव दे सकता है तो इसमें और भी अधिक समय लग सकता है\n"; 
    //         $msg.="कृपया इस संबंध में रिसेप्शन से निःसंकोच बात करें\n";  
    //         $msg.="सलाहकार समय\n";  
    //         $msg.="(सोमवार से शनिवार)\n\n"; 

    //         $msg.="डॉ नीता व्यवहारे\n"; 
    //         $msg.="सुबह 10.30 बजे से शाम 4.30 बजे तक\n";  
    //         $msg.="डॉ प्रवीण व्यवहारे\n";  
    //         $msg.="सुबह 10.30 बजे से शाम 6 बजे तक\n";  
    //         $msg.="डॉ मोनिका लुंगे\n";  
    //         $msg.="शाम 6.30 बजे से 8.00 बजे तक\n\n";  

    //         $msg.="रविवार बंद\n\n";  

    //         $msg.="किसी भी प्रश्न और अपॉइंटमेंट के लिए कृपया संपर्क करें\n";  
    //         $msg.="9370109617\n"; 
    //     }
    //      if($Language == 3){
    //      $msg.="Greetings from Sanjeevan Hospital.\n";
    //      $msg.="Thank you for visiting our hospital \n";
    //      $msg.="Important information to know :\n";
    //         $msg.="Normally it takes approx 45 min to 1-1/2 hour to complete  regular eye examination .\n"; 
    //         $msg.="If needed doctor can advice dilated examination or suggest some investigation then it can take even longer time\n";
    //         $msg.="Please free to speak with reception regarding same\n"; 
    //         $msg.="Consultant Timing\n"; 
    //         $msg.="(Monday to Saturday)\n\n";

    //         $msg.="Dr Neeta Vyawahare\n";
    //         $msg.="10.30 am to 4.30  pm around\n"; 
    //         $msg.="Dr Pravin Vyawahare\n"; 
    //         $msg.="10.30 am to 6 pm\n"; 
    //         $msg.="Dr Monika Lunge\n"; 
    //         $msg.="6.30 pm to 8.00 pm\n\n"; 

    //         $msg.="Sunday closed\n\n"; 

    //         $msg.="For any queries and for appointment please contact\n"; 
    //         $msg.="9370109617\n";

    //         $msg.="www.vyawaharenetralaya.in";
    //      }
    //      $sms_text = strip_tags($msg);
       
    //      $myURL = 'https://cloud.connectsdigital.in/api/send?';  
    //    $options = array("number"=>$Phone,"type"=>"media","message"=>$sms_text,"media_url"=>"https://tcopnagpur.com/nerkarhosp/vyavhare_logo.jpeg","instance_id"=>"68021AF2A3673","access_token"=>"680116d0733f1");
    //    $myURL .= http_build_query($options,'','&');
    //    $myData = file_get_contents($myURL) or die(print_r(error_get_last()));
    //    return 1;
    //  }

    public function sendNewPatientSms(Request $req)
{
    $Language     = $req->Language;
    $Phone        = $req->Phone; // sendMetaSms adds 91 if needed
    $PatientName  = $req->PatientName ?? '';

    $msg = "";
    $templateName = "";
    $imgurl = "https://app.smartexponent.in/waupload/20260224/2390/pKFUt/vyawahare.png";

    /* =========================
       MARATHI
    ==========================*/
    if ($Language == 1) {

        $templateName = "marathi_sms_for_new_patient";   // You said Hindi template


    }

    /* =========================
       HINDI
    ==========================*/
    elseif ($Language == 2) {

        $templateName = "hindi_sms_for_new_patient";


    }

    /* =========================
       ENGLISH
    ==========================*/
    elseif ($Language == 3) {

        $templateName = "english_sms_for_new_customer";


    } 
    else {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid Language Selected'
        ]);
    }

    $sms_text = strip_tags($msg);

    try {

        // Template Variables (Adjust as per Meta template placeholders)
        $field1 = $PatientName;
        $field2 = $sms_text;
        $field3 = '';
        $field4 = '';

        // Call Meta WhatsApp API
        $result = (new WhatsAppController)->sendMetaSms(
            $imgurl,
            $Phone,
            $templateName,
            $field1,
            $field2,
            $field3,
            $field4
        );

        Log::info('New Patient WhatsApp Sent', [
            'phone' => $Phone,
            'template' => $templateName,
            'response' => $result
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'WhatsApp message sent successfully',
            'data' => $result
        ]);

    } catch (\Exception $e) {

        Log::error('WhatsApp Sending Failed', [
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to send WhatsApp message',
            'error' => $e->getMessage()
        ]);
    }
    }

    public function getSearchPatientList(Request $req)
    {
        $Patient_Name = trim((string) $req->input('TopPatientName', ''));
        if ($Patient_Name === '') {
            return response()->json([]);
        }
        $data = PatientModel::query()
            ->where('Status', '1');
        $this->applyPatientSearchTerm($data, $Patient_Name);
        $data = $data->limit(10)
            ->get(['MrdNo', 'PatientName', 'Phone']);

        $result = $data->map(function ($item) {
            return [
                'MrdNo' => $item->MrdNo,
                'PatientNameFull' => $item->MrdNo . ' / ' . $item->PatientName
                    . (!empty($item->Phone) ? ' / ' . $item->Phone : ''),
            ];
        });

        return response()->json($result);
    }
}