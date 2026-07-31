<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\UserMaster;
use Session;
class UserController extends Controller
{
    function usermaster(){
        $menuTypeDefaults = [];
        foreach (['Admin', 'Consultant', 'Optometrist', 'Reception', 'Optical', 'Optical Admin'] as $type) {
            $menuTypeDefaults[$type] = defaultMenuAccessForType($type);
        }

        return view('masters/usermaster', [
            'menuTypeDefaults' => $menuTypeDefaults,
            'canEditPassword' => canManageUserPassword(),
            'canEditUsername' => canManageUserPassword(),
        ]);
    }

    function usermasterlist(){
       //$query = DB::select("SELECT * FROM tbl_users");
       $query = UserMaster::all();
       $result = view('masters/usermasterlist',['users'=>$query]);
       return $result;
    }

    function usermastersave(Request $req){
        if($req->action == 'Save'){
        $UserMaster = new UserMaster;
        }
        else{
        $UserMaster = UserMaster::find($req->id);
        }
        $UserMaster->Name=$req->Name;
        $UserMaster->ShortName = trim((string) $req->input('ShortName', ''));
        if ($req->action === 'Save' || canManageUserPassword()) {
            $UserMaster->Username = $req->Username;
        }
        if ($req->action === 'Save' || canManageUserPassword()) {
            $UserMaster->Password = $req->Password;
        }
        $UserMaster->Type=$req->Type;
        $UserMaster->Phone=$req->Phone;
        $UserMaster->RegNo=$req->RegNo;
        $UserMaster->Fees=$req->Fees;
        $signWidth = (int) $req->input('DigitalSignWidth', 130);
        $signHeight = (int) $req->input('DigitalSignHeight', 45);
        $UserMaster->DigitalSignWidth = max(10, min(500, $signWidth > 0 ? $signWidth : 130));
        $UserMaster->DigitalSignHeight = max(10, min(200, $signHeight > 0 ? $signHeight : 45));
        $UserMaster->ShowInReferredUser = $req->boolean('ShowInReferredUser') ? 1 : 0;
        $setAsDefault = $req->boolean('SetAsDefaultSendToUser') ? 1 : 0;
        if ($setAsDefault && ! $UserMaster->ShowInReferredUser) {
            $setAsDefault = 0;
        }
        $UserMaster->SetAsDefaultSendToUser = $setAsDefault;
        $UserMaster->OtScheduledApproval = $req->input('OtScheduledApproval', '0') === '1' ? 1 : 0;
        if (\Illuminate\Support\Facades\Schema::hasColumn('tbl_users', 'CanUpdateBackDate')) {
            $UserMaster->CanUpdateBackDate = $req->input('CanUpdateBackDate', '0') === '1' ? 1 : 0;
        }
        $menuAccess = $req->input('MenuAccess', []);
        if (!is_array($menuAccess)) {
            $menuAccess = [];
        }
        $menuAccess = array_values(array_filter($menuAccess));
        $UserMaster->MenuAccess = empty($menuAccess) ? null : json_encode($menuAccess);
        if ($req->action !== 'Save') {
            $UserMaster->InputStyle = normalizeInputStyle($UserMaster->InputStyle ?? 'line');
            $UserMaster->OptoInputStyle = normalizeInputStyle($UserMaster->OptoInputStyle ?? 'line');
        } else {
            $UserMaster->InputStyle = 'line';
            $UserMaster->OptoInputStyle = 'line';
        }
        $UserMaster->CreatedBy = 19;
        $UserMaster->ModifiedBy = 19;
        $UserMaster->save();

        if ((int) ($UserMaster->SetAsDefaultSendToUser ?? 0) === 1) {
            UserMaster::where('id', '!=', $UserMaster->id)->update(['SetAsDefaultSendToUser' => 0]);
        }

        if ($req->hasFile('DigitalSign')) {
            $req->validate([
                'DigitalSign' => 'image|mimes:jpeg,jpg,png,webp|max:2048',
            ]);

            $uploadDir = public_path('uploads/user-signs');
            if (!is_dir($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            if (!empty($UserMaster->DigitalSign)) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $UserMaster->DigitalSign;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $extension = strtolower($req->file('DigitalSign')->getClientOriginalExtension());
            $filename = 'user_' . $UserMaster->id . '.' . $extension;
            $req->file('DigitalSign')->move($uploadDir, $filename);
            $UserMaster->DigitalSign = $filename;
            $UserMaster->save();
        } elseif ($req->action !== 'Save' && $req->boolean('RemoveDigitalSign')) {
            if (!empty($UserMaster->DigitalSign)) {
                $oldPath = public_path('uploads/user-signs') . DIRECTORY_SEPARATOR . $UserMaster->DigitalSign;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $UserMaster->DigitalSign = null;
            $UserMaster->save();
        }

        return 1;
        //return $UserMaster->Username;
        //$member->save();
    }

    function deleteuser(Request $req){
        $data=UserMaster::find($req->id)->delete();
        return 1;

    }

    function showData(Request $req){
        $data = UserMaster::find($req->id);
        if (!$data) {
            return response()->json([]);
        }

        $response = $data->toArray();
        if (!canManageUserPassword()) {
            $response['Password'] = '********';
        }

        return response()->json($response);
    }

    function consultantDetails(Request $req){
        $result = UserMaster::find($req->val);
        return json_encode($result);
    }
}
