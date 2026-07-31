<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WhatsAppModel;
use App\Models\AppointmentModel;
use App\Models\PatientModel;
use Illuminate\Support\Facades\Http;

class WhatsAppController extends Controller
{
    function sendMessage($id){
        $result = AppointmentModel::where('id',$id)->first();
        $msg = "Dear ".$result->PatientName." your appointment for ".$result->ReferFor." is on ".date("d/m/Y", strtotime(str_replace('-', '/',$result->AppDate)));
        if($result->AppTime){
            $msg.= " at ".$result->AppTime;
        }
        $msg.= " at Sanjeevan Hospital Amravati. Any Qurey please Contact 9370109617,9552731024";
        
        return view('/whatsapp/clinic-sms-send',['id'=>$id,'result'=>$result,'msg'=>$msg]); 
    }

    function sendWhatsappSms(Request $req){
        $WhatsApp = new WhatsAppModel;
        $WhatsApp->MrdNo = $req->MrdNo; 
        $WhatsApp->PatientName = $req->PatientName;
        $WhatsApp->Phone = $req->Phone;
        $WhatsApp->ReferFor = $req->ReferFor;
        $WhatsApp->Consultant = $req->Consultant;
        $WhatsApp->AppDate = $req->AppDate;
        $WhatsApp->AppTime = $req->AppTime;
        $WhatsApp->AppId = $req->AppId;
        $WhatsApp->Roll = 1;
        $WhatsApp->Message = $req->Message;
        $WhatsApp->CreatedDate = date('Y-m-d');
        $WhatsApp->CreatedTime = date('h:i a');
        $WhatsApp->save();
        $sms_text = strip_tags($req->Message);
        $api_url = "https://smswaapi.in/api/send?number=91".$req->Phone."&type=text&message=".$sms_text."&instance_id=68021AF2A3673&access_token=680116d0733f1";
        $response = file_get_contents( $api_url);
        return 1;
        // $character = json_decode($response,true);
        // $status = $character['status'];
        // if($status == 'success'){
        //     return 1;
        // }
        // else{
        //     return 0;
        // }
        //return json_encode(array('id'=>$AppointId,'Status'=>1));
    }

    function sendWhatsappMessage($mrdno){
        $result = PatientModel::where('MrdNo',$mrdno)->first();
        $msg = "Dear ".$result->PatientName.",<br>";
        $msg.= "You are more than just a patient to us you are part of our eye clinic family.Happy Birthday and thank you for letting us be part of your journey<br><br>";
        $msg.= "From<br>
        Sanjeevan Hospital<br>
        Amravati";
        return view('/whatsapp/whatsapp-sms-send',['result'=>$result,'msg'=>$msg]); 
    }

    function sendWhatsappSms2(Request $req){
        $Phone = $req->Phone;
        $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/9PJCDQ4X1MQIZ2P.png";
            $field1 = $req->PatientName;
            $field2 = "";
            $tempname = "aa_vh_bday";
            $field3 = "";
            $field4 = "";
            $result = (new WhatsAppController)->sendMetaSms($imgurl,$Phone,$tempname,$field1,$field2,$field3,$field4);
            return 1;
       
    }

    // public function sendMetaSms($image,$phone,$tempname,$field1=null,$field2=null,$field3=null,$field4=null)
    // {
 
    //     $data = [
    //         "from_phone_number_id" => "",
    //         "phone_number"         => "91".$phone,
    //         "template_name"        => $tempname,
    //         "template_language"    => "en",
    //         "header_image"         => $image,
    //         "field_1"              => $field1,
    //         "field_2"              => $field2,
    //         "field_3"              => $field3,
    //         "field_4"              => $field4,
    //         "contact"              => [
    //             "first_name"    => "",
    //             "last_name"     => "",
    //             "email"         => "",
    //             "country"       => "india",
    //             "language_code" => "en",
    //             "groups"        => "patients"
    //         ]
    //     ];

    //     try {
    //         $response = Http::withOptions([
    //             'verify' => false,
    //         ])->withHeaders([
    //             "Content-Type"  => "application/json",
    //             "Authorization" => "Bearer zKE3zuDqBZXB9ZrVV719LSEDrZBnMyNBH3xpNdau5m6YJswASxZmB4HGSmzQGYvB"
    //         ])->post("https://meta.smartexponent.in/api/c7de75b5-e33c-40a5-ac90-a96307b9ae2a/contact/send-template-message", $data);

    //         // Log the response
    //         if ($response->successful()) {
    //             return response()->json([
    //                 'status' => 'success',
    //                 'data'   => $response->json()
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'status'  => 'error',
    //                 'code'    => $response->status(),
    //                 'message' => $response->body()
    //             ], $response->status());
    //         }
    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'status'  => 'exception',
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }

    public function sendMetaSms($image = null, $phone, $tempname, $field1 = null, $field2 = null, $field3 = null, $field4 = null)
    {
        try {
    
            $variables = array_filter([$field1, $field2, $field3, $field4]);
            $dvariables = implode(',', $variables);   // IMPORTANT: use comma
            //return $dvariables;
            $url = "http://app.smartexponent.in/wapp/api/v2/send/bytemplate";
    
            $response = Http::withOptions([
        'verify' => false,
    ])->get($url, [
        'apikey'       => 'd55b21bac37847d28c843bbdcee458ec',
        'templatename' => $tempname,
        'mobile'       => '91'.$phone, // try with 91
        'dvariables'   => $dvariables
    ]);
    
    //dd($response->body());
            return response()->json([
                'status' => $response->successful() ? 'success' : 'failed',
                'api_response' => $response->body(),
            ]);
    
        } catch (\Throwable $e) {
    
            return response()->json([
                'status' => 'exception',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}