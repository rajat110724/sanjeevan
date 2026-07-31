<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PdfFileModel;
use Session;

class PdfFileController extends Controller
{
    function view(){
        //$result = PdfFileModel::select()->distinct()->orderBy('name', 'asc')->get();
        return view('masters/pdf_file_links/pdf-links');
    }
    function list(Request $req){
        $result = PdfFileModel::all();
        return view('masters/pdf_file_links/view-pdf-links',['data'=>$result]);
    }

  
    function save(Request $req){
        if($req->action == 'Save'){
            $Data = new PdfFileModel;
        }
        else{
            $Data = PdfFileModel::find($req->id);
        }
        $Data->name = $req->Name; 
        $Data->filename = $req->filename;
        $Data->url = $req->Details;
        $Data->status = $req->Status;
        $Data->roll = $req->roll;
        $Data->save();
        return 1;
    }

    function edit(Request $req){
        $data = PdfFileModel::find($req->id);
        return json_encode($data);
    }

    function delete(Request $req){
        $data=PdfFileModel::find($req->id)->delete();
        return 1;
    }
}
