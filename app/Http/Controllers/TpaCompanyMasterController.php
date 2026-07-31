<?php

namespace App\Http\Controllers;

use App\Models\TpaCompanyMasterModel;
use Illuminate\Http\Request;
use Session;

class TpaCompanyMasterController extends Controller
{
    function tpacompanymaster()
    {
        return view('masters/tpa-company-master');
    }

    function viewTpaCompanyMasterList(Request $req)
    {
        $result = TpaCompanyMasterModel::orderBy('Name')->orderBy('id', 'desc')->get();

        return view('masters/view-tpa-company-master-list', ['data' => $result]);
    }

    function saveTpaCompanyMaster(Request $req)
    {
        $userId = Session::get('UserId');

        if ($req->action == 'Save') {
            $row = new TpaCompanyMasterModel;
            $row->CreatedBy = $userId;
        } else {
            $row = TpaCompanyMasterModel::find($req->id);
            if (! $row) {
                return 0;
            }
            $row->ModifiedBy = $userId;
        }

        $row->Name = trim($req->Name);
        $row->Status = $req->Status;
        $row->save();

        return 1;
    }

    function editTpaCompanyMaster(Request $req)
    {
        $data = TpaCompanyMasterModel::find($req->id);

        return json_encode($data);
    }

    function deleteTpaCompanyMaster(Request $req)
    {
        TpaCompanyMasterModel::find($req->id)?->delete();

        return 1;
    }
}
