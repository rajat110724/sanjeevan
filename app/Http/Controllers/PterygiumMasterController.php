<?php

namespace App\Http\Controllers;

use App\Models\PterygiumMasterModel;
use Illuminate\Http\Request;
use Session;

class PterygiumMasterController extends Controller
{
    function pterygiummaster()
    {
        return view('masters/pterygium-master');
    }

    function viewPterygiumMasterList(Request $req)
    {
        $result = PterygiumMasterModel::orderBy('id', 'desc')->get();

        return view('masters/view-pterygium-master-list', ['data' => $result]);
    }

    function savePterygiumMaster(Request $req)
    {
        $userId = Session::get('UserId');

        if ($req->action == 'Save') {
            $row = new PterygiumMasterModel;
            $row->CreatedBy = $userId;
        } else {
            $row = PterygiumMasterModel::find($req->id);
            if (!$row) {
                return 0;
            }
            $row->ModifiedBy = $userId;
        }

        $row->Name = trim($req->Name);
        $row->ShortName = trim((string) $req->ShortName);
        $row->Status = $req->Status;
        $row->IsDefault = ($req->IsDefault == 1) ? 1 : 0;
        $row->save();

        if ($row->IsDefault == 1) {
            PterygiumMasterModel::where('id', '!=', $row->id)->update(['IsDefault' => 0]);
        }

        return 1;
    }

    function editPterygiumMaster(Request $req)
    {
        $data = PterygiumMasterModel::find($req->id);

        return json_encode($data);
    }

    function deletePterygiumMaster(Request $req)
    {
        PterygiumMasterModel::find($req->id)?->delete();

        return 1;
    }
}
