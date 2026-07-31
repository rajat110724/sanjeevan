<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UserMaster;
use App\Models\PatientModel;
use App\Models\VisitModel;
use App\Models\DescriptionModel;
use App\Models\TreatmentModel;
use App\Models\OptoModel;
use App\Models\DischargeModel;
use App\Models\SurgeryNoteModel;
use Session;

class MasterController extends Controller
{

    function cityList(){
        $query = DB::select("SELECT DISTINCT(City) AS City FROM tbl_patients");
        return $query;
    }

    function stateList(){
        $query = DB::select("SELECT DISTINCT(State) AS State FROM tbl_patients");
        return $query;
    }

    function consultantList(){
        $UserType = Session::get('UserType');
        $UserId = Session::get('UserId');
        if($UserType == 'Admin'){
            $result = DB::select("SELECT * FROM tbl_users WHERE Type='Consultant'");
        }
        else{
            $result = DB::select("SELECT * FROM tbl_users WHERE Type='Consultant' AND id='$UserId'");
        }
        
        return $result;
    }

    function optometristList(){
        $UserType = Session::get('UserType');
        $UserId = Session::get('UserId');
        if($UserType == 'Admin' || $UserType == 'Consultant'){
            $result = DB::select("SELECT * FROM tbl_users WHERE Type='Optometrist'");
        }
        else{
            $result = DB::select("SELECT * FROM tbl_users WHERE Type='Optometrist' AND id='$UserId'");
        }

        return $result;
    }

    function optometristList2(){
        $UserType = Session::get('UserType');
        $UserId = Session::get('UserId');
       
            $result = DB::select("SELECT * FROM tbl_users WHERE Type='Optometrist'");
       
        return $result;
    }

    /** Users flagged for Consultant → Send To Optometrist dropdown. */
    function optoSendToUserList(){
        return UserMaster::query()
            ->where('ShowInReferredUser', 1)
            ->whereRaw('LOWER(TRIM(Type)) NOT IN (?, ?, ?, ?)', [
                'admin',
                'superadmin',
                'optical',
                'optical admin',
            ])
            ->orderBy('Name')
            ->get();
    }

    /** Default user for Send To modal when Out is clicked. */
    function defaultOptoSendToUserId(): int
    {
        $id = UserMaster::query()
            ->where('SetAsDefaultSendToUser', 1)
            ->where('ShowInReferredUser', 1)
            ->whereRaw('LOWER(TRIM(Type)) NOT IN (?, ?, ?, ?)', [
                'admin',
                'superadmin',
                'optical',
                'optical admin',
            ])
            ->value('id');

        return $id ? (int) $id : 0;
    }
    
    function patientList(){
        $query = DB::select("SELECT MrdNo,PatientName,ConsultantName,Phone,Address,City FROM tbl_patients LIMIT 1");
        //$query = DB::select("CALL getPatients2()");
        return $query;
    }

    function ipdPatientList(){
        //$query = DB::select("SELECT MrdNo,PatientName,ConsultantName,Phone FROM tbl_patients");
        $query = DB::select("CALL getIpdPatients()");
        return $query;
    }

    function getPatientList(Request $req){
        $val = $req->val;
        $query = DB::table('tbl_patients')->where('Status','1')
                ->where('PatientName', 'LIKE', '%'.$val.'%')
                ->orWhere('Fname', 'LIKE', '%'.$val.'%')
                ->orWhere('Mname', 'LIKE', '%'.$val.'%')
                ->orWhere('Lname', 'LIKE', '%'.$val.'%')
                ->orWhere('MrdNo', 'LIKE', '%'.$val.'%')
                ->orWhere('Phone', 'LIKE', '%'.$val.'%')->get();
        $count = $query->count();
        if($count > 0){        
        $result = view('masters/patientlist',['query'=>$query]);
        }
        else{
            $result = 0;    
        }
        return $result;
    }

    function getPatientDetails(Request $req){
        $val = trim((string) $req->input('id', ''));
        $val = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $val);
        if ($val === '') {
            return json_encode(null);
        }
        $seperate = explode(" / ", $val);
        $MrdNo = trim($seperate[0]);
        $result = PatientModel::select()->where(['MrdNo' => $MrdNo])->first();
        return json_encode($result);
    }

    function getIpdPatientDetails(Request $req){
        $val = $req->id;
        $seperate = explode(" / ", $val);
        $ipdno = $seperate[1];
        $result = DischargeModel::select()->where(['IpdNo'=>$ipdno])->first();;
        return json_encode($result);
    }

    function getPatientVisit($mrdno){
        $data = DB::table('tbl_optometrist as topt')
            ->leftJoin('tbl_users as tu', 'tu.id', '=', 'topt.ConfirmConsult')
            ->leftJoin('tbl_users as tu2', 'tu2.id', '=', 'topt.ConfirmOpto')
            ->select(
                'topt.VisitNo',
                'topt.VisitDate',
                'tu.ShortName as ConsultantShortName',
                'tu2.ShortName as OptoShortName'
            )
            ->where('topt.MrdNo', $mrdno)
            ->orderBy('topt.VisitDate', 'desc')
            ->get();
        return $data;
    }


    function compDays(){
        $data = DB::table('tbl_comp_days')->get();
        return $data;     
    }

    function visitdate(){
        return 1;
    }

    function getDescList(Request $req){
        $ModalValue = $req->ModalValue;
        $srquery = $req->srquery;
        if($srquery != ''){
            $data = DB::table('tbl_decriptions')->where('Type',$ModalValue)
            ->where('Description', 'LIKE', '%'.$srquery.'%')->orderBy('id','desc')->get();   
        }
        else{
        $data = DB::table('tbl_decriptions')->where('Type',$ModalValue)->orderBy('id','desc')->get();
        }
       $result = view('masters/descriptionlist',['data'=>$data]);
       return $result;
    }

    /**
     * JSON list of tbl_decriptions rows for a Type (O.T. schedule dropdowns, etc.).
     */
    function getDescJson(Request $req)
    {
        $type = trim((string) $req->input('Type', ''));
        if ($type === '') {
            return response()->json([]);
        }
        $data = DB::table('tbl_decriptions')->where('Type', $type)->orderBy('id', 'desc')->get(['id', 'Description']);

        return response()->json($data);
    }

    function saveDesc(Request $req){
        if ($req->action === 'Edit' && !canManageDescriptionMaster()) {
            return response('0', 403);
        }
        $uid = (int) (Session::get('UserId') ?: 0);
        if($req->action == 'Save'){
            $Description = new DescriptionModel;
            $Description->CreatedBy = $uid;
            $Description->CreatedDate = date('Y-m-d');
        }
        else{
            $Description = DescriptionModel::find($req->id);
            if ($Description === null) {
                return response('0', 200);
            }
            $Description->ModifiedBy = $uid;
            $Description->ModifiedDate = date('Y-m-d');
        }
        $Description->Description = $req->Description;
        $Description->Type = $req->ModalValue;
        $Description->save();
        return 1;
    }

    function updateDesc(Request $req){
        if (!canManageDescriptionMaster()) {
            return response('0', 403);
        }
        $result = DescriptionModel::find($req->id);
        return json_encode($result);
    }

    function deleteDesc(Request $req){
        if (!canManageDescriptionMaster()) {
            return response('0', 403);
        }
        $data=DescriptionModel::find($req->id)->delete();
        return 1;

    }

    public static function getOptoDetails($mrdno,$visitdate){
        //$cnt = OptoModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>'2019-03-19'])->count();
        $result = DB::select("SELECT * FROM tbl_optometrist WHERE MrdNo='$mrdno' AND VisitDate='$visitdate'");
        return $result;
    }

    public static function getConsDetails($mrdno,$visitdate){
        $result = DB::select("SELECT * FROM tbl_consultants WHERE MrdNo='$mrdno' AND VisitDate='$visitdate'");
        return $result;
    }

    public static function getVisitDetails($mrdno,$visitdate){
        $result = DB::select("SELECT * FROM tbl_visits WHERE MrdNo='$mrdno' AND VisitDate='$visitdate'");
        //$result = VisitModel::select()->where(['MrdNo'=>$mrdno,'VisitDate'=>$visitdate])->get();
        return $result;
    }

    function newPatientDataList(){
        $result = DB::select("CALL getPatients2()");
        return view('masters/incpatientdatalist',['data'=>$result]);
    }

    function drugList(){
        $query = DB::select("SELECT Name FROM tbl_drugs");
        return $query;
    }

    function findCurrAge(Request $req){
        $CurrDate = date('Y-m-d');
        $mrdno = $req->mrdno;
        $result = PatientModel::select('Age','CreatedDate')->where(['MrdNo'=>$mrdno])->get();
        $cnt = $result->count();
        if($cnt > 0){
            $PrevAge = $result[0]->Age;
            $RegDate = $result[0]->CreatedDate;
            //$curryrs = \Carbon\Carbon::parse($RegDate)->diff(\Carbon\Carbon::now());
            $year = $curryrs->format('%y');
            $Age = $year + $PrevAge;
            return $Age;
        }
        else{
            return $result[0]->Age;
        }
    }

    function diagnosisList(){
        $result = DescriptionModel::where('Type','Diagnosis')->get();
        return $result;
    }

    function surgerynotesList(){
        $result = SurgeryNoteModel::select('Name')->distinct()->get();
        return $result;
    }

    function getSurgeryNotes(Request $req){
        $result = SurgeryNoteModel::where('Name',$req->type)->first();
        return json_encode($result);
    }

    function getDescList2(Request $req){
        $ModalValue = $req->ModalValue;
        $srquery = $req->srquery;
        if($srquery != ''){
            $data = DB::table('tbl_decriptions')->where('Type',$ModalValue)
            ->where('Description', 'LIKE', '%'.$srquery.'%')->orderBy('id','desc')->get();   
        }
        else{
        $data = DB::table('tbl_decriptions')->where('Type',$ModalValue)->orderBy('id','desc')->get();
        }
       $result = view('masters/descriptionlist2',['data'=>$data]);
       return $result;
    }

    function durationList(){
        $data = DB::table('tbl_duration')->get();
        return $data;     
    }

    function descriptionList($type){
        $query = DB::select("SELECT Description FROM tbl_decriptions WHERE Type='$type'");
        return $query;
    }

    function getBrochures(){
        $query = DB::select("SELECT * FROM tbl_brochures WHERE Status=1 ORDER BY Name");
        return $query;
    }
}