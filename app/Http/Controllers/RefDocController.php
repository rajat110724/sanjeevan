<?php

namespace App\Http\Controllers;

use App\Models\RefDocModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefDocController extends Controller
{
    function add()
    {
        $brochurelist = DB::table('tbl_pdf_files')->where(['roll' => 'Opd'])->get();
        $inputText = "Reply *hi* to this message to active links 
                                    From Sanjeevan Hospital Amravati. For Any Qurey please Call 9370109617,9552731024
                                    https://www.youtube.com/@vyawaharenetralayaamravati4958/videos";
        // Remove multiple spaces and new lines
        $outputText = preg_replace('/\s+/', ' ', $inputText); // Replace multiple spaces/new lines with a single space
        $outputText = trim(preg_replace('/ {2,}/', '', $outputText)); // Remove extra spaces from the beginning and end

        // Add newlines where required
        $outputText = str_replace(
            ['active links From', 'Amravati. For Any', '9552731024 '],
            ["active links \nFrom", "Amravati. For Any", "\nhttps://www.youtube.com/@vyawaharenetralayaamravati4958/videos"],
            $outputText
        );
        $msgtext = nl2br($outputText);

        $refdoclist = RefDocModel::all();
        return view('/utility/msg_to_refdoc/send-message', ['refdoclist'=>$refdoclist,'msgtext'=>$msgtext,'brochurelist' => $brochurelist]);
    }

    function getdocdetails(Request $req){
        $id = $req->id;
        $data = RefDocModel::find($req->id);
        return json_encode($data);
    }

    function save(Request $req){
        $FileId = $req->BrochureId;
        $file_details = DB::table('tbl_pdf_files')->where(['id' => $FileId])->first();
            if (!$file_details) {
                return response()->json(['status' => 'error', 'message' => 'File details not found']);
            }
            $FileUrl = $file_details->url;
            $FileName = $file_details->filename;
            $name = $file_details->name;
            $msg = $req->Message;
            $sms_text = strip_tags($msg);

            $myURL = 'https://cloud.connectsdigital.in/api/send?';
            $options = [
                "number" => "91".$req->Phone,
                "type" => "media",
                "message" => $sms_text,
                "media_url" => $FileUrl,
                "filename" => $FileName,
                "instance_id" => "68021AF2A3673",
                "access_token" => "680116d0733f1"
            ];
            $myURL .= http_build_query($options, '', '&');

            // Log the API URL for debugging
            Log::info('Sending WhatsApp message:', ['url' => $myURL]);

            $myData = @file_get_contents($myURL);

            if ($myData === false) {
                return response()->json(['status' => 'error', 'message' => 'API request failed', 'error' => error_get_last()]);
            }

            // Log the API response
            Log::info('WhatsApp API Response:', ['response' => $myData]);

       
        return 1;
       
    }

    function view(){
        //$result = PdfFileModel::select()->distinct()->orderBy('name', 'asc')->get();
        return view('masters/refered_dr/view-record');
    }
    function list(Request $req){
        $result = RefDocModel::all();
        return view('masters/refered_dr/list-record',['data'=>$result]);
    }

    function savedoc(Request $req){
        if($req->action == 'Save'){
            $Package = new RefDocModel;
           
        }
        else{
            $Package = RefDocModel::find($req->id);
           
        }
        $Package->Name = $req->Name; 
        $Package->Phone = $req->Phone;
        $Package->Speciality = $req->Speciality;
        $Package->City = $req->City;
        $Package->Status = 1;
        $Package->save();
        return 1;
    }

    function edit(Request $req){
        $data = RefDocModel::find($req->id);
        return json_encode($data);
    }

    function delete(Request $req){
        $data=RefDocModel::find($req->id)->delete();
        return 1;
    }
}
