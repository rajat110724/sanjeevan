<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MedicineModel;

class MedicineController extends Controller
{
    function drugs(){
        return view('masters/medicine');
    }
    function viewMedicineList(Request $req){
        $result = MedicineModel::all();
        return view('masters/viewmedicinelist',['data'=>$result]);
    }

    function saveMedicine(Request $req){
        if($req->action == 'Save'){
            $Drug = new MedicineModel;
        }
        else{
            $Drug = MedicineModel::find($req->id);
        }
        $Drug->Name = $req->Name; 
        $Drug->Amount = $req->Amount;
        $Drug->Status = 1;
        $Drug->save();
        return 1;
    }

    function editMedicine(Request $req){
        $data = MedicineModel::find($req->id);
        return json_encode($data);
    }

    function deleteMedicine(Request $req){
        $data=MedicineModel::find($req->id)->delete();
        return 1;
    }

}
