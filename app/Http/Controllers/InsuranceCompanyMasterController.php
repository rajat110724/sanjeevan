<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompanyMasterModel;
use Illuminate\Http\Request;
use Session;

class InsuranceCompanyMasterController extends Controller
{
    function insurancecompanymaster()
    {
        return view('masters/insurance-company-master');
    }

    function viewInsuranceCompanyMasterList(Request $req)
    {
        $result = InsuranceCompanyMasterModel::orderBy('Name')->orderBy('id', 'desc')->get();

        return view('masters/view-insurance-company-master-list', ['data' => $result]);
    }

    function saveInsuranceCompanyMaster(Request $req)
    {
        $userId = Session::get('UserId');

        if ($req->action == 'Save') {
            $row = new InsuranceCompanyMasterModel;
            $row->CreatedBy = $userId;
        } else {
            $row = InsuranceCompanyMasterModel::find($req->id);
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

    function editInsuranceCompanyMaster(Request $req)
    {
        $data = InsuranceCompanyMasterModel::find($req->id);

        return json_encode($data);
    }

    function deleteInsuranceCompanyMaster(Request $req)
    {
        InsuranceCompanyMasterModel::find($req->id)?->delete();

        return 1;
    }
}
