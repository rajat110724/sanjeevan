<?php

namespace App\Http\Controllers;

use App\Models\AutorefMasterModel;
use Illuminate\Http\Request;
use Session;

class AutorefMasterController extends Controller
{
    function autorefmaster()
    {
        return view('masters/autoref-master');
    }

    function viewAutorefMasterList(Request $req)
    {
        $result = AutorefMasterModel::orderBy('id', 'desc')->get();

        return view('masters/view-autoref-master-list', ['data' => $result]);
    }

    function saveAutorefMaster(Request $req)
    {
        $userId = Session::get('UserId');

        if ($req->action == 'Save') {
            $row = new AutorefMasterModel;
            $row->CreatedBy = $userId;
        } else {
            $row = AutorefMasterModel::find($req->id);
            if (!$row) {
                return 0;
            }
            $row->ModifiedBy = $userId;
        }

        $row->Name = trim($req->Name);
        $row->Status = $req->Status;
        $row->save();

        return 1;
    }

    function editAutorefMaster(Request $req)
    {
        $data = AutorefMasterModel::find($req->id);

        return json_encode($data);
    }

    function deleteAutorefMaster(Request $req)
    {
        AutorefMasterModel::find($req->id)?->delete();

        return 1;
    }
}
