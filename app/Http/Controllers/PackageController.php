<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PackageModel;
use Session;
class PackageController extends Controller
{
    function packagemaster(){
        return view('masters/packagemaster');
    }

    function savePackage(Request $req){
        $packageName = trim($req->Name);
        $packageAmt = (float) $req->Amount;
        $chargeNames = $req->charge_name ?? [];
        $chargeAmts = $req->charge_amount ?? [];

        if ($packageName === '' || $packageAmt <= 0) {
            return response()->json(['status' => 0, 'message' => 'Package name and amount are required.']);
        }

        if (!is_array($chargeNames) || count($chargeNames) === 0) {
            return response()->json(['status' => 0, 'message' => 'Please add at least one charge.']);
        }

        $charges = [];
        $chargesTotal = 0;
        foreach ($chargeNames as $i => $cname) {
            $cname = trim((string) $cname);
            $camt = isset($chargeAmts[$i]) ? (float) $chargeAmts[$i] : 0;
            if ($cname === '' || $camt <= 0) {
                continue;
            }
            $charges[] = ['name' => $cname, 'amount' => $camt];
            $chargesTotal += $camt;
        }

        if (count($charges) === 0) {
            return response()->json(['status' => 0, 'message' => 'Please add at least one valid charge.']);
        }

        if (abs(round($chargesTotal, 2) - round($packageAmt, 2)) >= 0.01) {
            return response()->json([
                'status' => 0,
                'message' => 'Charges total (₹' . number_format($chargesTotal, 2) . ') must match package amount (₹' . number_format($packageAmt, 2) . ').'
            ]);
        }

        if ($req->action == 'Save') {
            $exists = PackageModel::where(['PackageName' => $packageName])->exists();
            if ($exists) {
                return response()->json(['status' => 0, 'message' => 'Package Name Already Exists']);
            }
        } else {
            // Edit: remove old package rows (by previous name stored in id)
            $oldName = $req->id ?: $packageName;
            PackageModel::where(['PackageName' => $oldName])->delete();
            // If renamed, also clear any leftover under new name
            if ($oldName !== $packageName) {
                PackageModel::where(['PackageName' => $packageName])->delete();
            }
        }

        if ($req->action == 'Save') {
            PackageModel::where(['PackageName' => $packageName])->delete();
        }

        $userId = Session::get('UserId', 19);
        foreach ($charges as $charge) {
            $Package = new PackageModel;
            $Package->Name = $charge['name'];
            $Package->Days = 1;
            $Package->Rate = $charge['amount'];
            $Package->Amount = $charge['amount'];
            $Package->PackageName = $packageName;
            $Package->PackageAmt = $packageAmt;
            $Package->BalanceAmt = 0;
            $Package->Status = 1;
            $Package->CreatedBy = $userId;
            $Package->ModifiedBy = $userId;
            $Package->save();
        }

        return response()->json(['status' => 1, 'message' => 'Package saved successfully.']);
    }

    function calBalanceAmt(Request $req){
        $PackageName = $req->PackageName;
        $TotAmt = PackageModel::select()->where(['PackageName'=>$PackageName])->sum('Amount');
        $PackageAmt2 = DB::select("SELECT PackageAmt FROM tbl_charges WHERE PackageName='$PackageName'");
        $PackageAmt = $PackageAmt2[0]->PackageAmt;
        return $PackageAmt - $TotAmt;
    }

    function getPackageDetails(Request $req){
        $PackageName = $req->PackageName;
        $result = PackageModel::select()->where(['PackageName'=>$PackageName])->first();
        return json_encode($result);
        
    }

    function viewPackageList(Request $req){
        $PackageName = $req->PackageName;
        $result = DB::select("SELECT DISTINCT(PackageName) As PackageName,PackageAmt FROM tbl_charges WHERE id!=58");
        return view('masters/viewpackagelist',['data'=>$result]);
    }

    function editPackage(Request $req){
        $packageName = $req->id;
        $header = PackageModel::where(['PackageName' => $packageName])->first();
        $charges = PackageModel::where(['PackageName' => $packageName])
            ->select('id', 'Name', 'Amount', 'Rate', 'Days')
            ->get();

        return response()->json([
            'PackageName' => $header ? $header->PackageName : $packageName,
            'PackageAmt' => $header ? $header->PackageAmt : 0,
            'charges' => $charges,
        ]);
    }

    function deleteCharge(Request $req){
        $data=PackageModel::find($req->id)->delete();
        return 1;
    }

    function deletePackage(Request $req){
        PackageModel::where(['PackageName'=>$req->id])->delete();
        return 1;
    }


    function packageList(){
        $data=PackageModel::select('PackageName')->distinct('PackageName')->get();
        return $data;
    }
    
}
