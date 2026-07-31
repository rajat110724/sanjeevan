<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\YoutubeModel;
use Session;
class YoutubeController extends Controller
{
    function youtubelinks(){
        $result = $this->getNoteName();
        return view('masters/youtubelinks',['data'=>$result]);
    }
    function viewYoutubeLinkList(Request $req){
        $result = YoutubeModel::all();
        return view('masters/viewyoutubelinkslist',['data'=>$result]);
    }

    function getNoteName(){
        $result = YoutubeModel::select()->distinct()->orderBy('Name', 'asc')->get();
        return $result;
    }
    function saveYoutubeLink(Request $req){
        if($req->action == 'Save'){
            $Package = new YoutubeModel;
        }
        else{
            $Package = YoutubeModel::find($req->id);
        }
        $Package->Name = $req->Name; 
        $Package->Details = $req->Details;
        $Package->Status = $req->Status;
        
        $Package->save();
        return 1;
    }

    function editYoutubeLink(Request $req){
        $data = YoutubeModel::find($req->id);
        return json_encode($data);
    }

    function deleteYoutubeLink(Request $req){
        $data=YoutubeModel::find($req->id)->delete();
        return 1;
    }

    function sendYoutubeLink(Request $req){
        $id = $req->YoutubeLink;
         $result = YoutubeModel::where('id',$id)->first();
         $youtubelink = $result->Details;
         $title = $result->Name;
         $PatientName = $req->PatientName;
         $Phone = $req->WhatsappNo;
         //$youtubelink = "";
         if($id == 26){
            // $field1 = "Dear ".$PatientName;
            // $msg = "Dear ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "cashless_facility_e";
            $field3 = "";
            $field4 = "";
            $imgurl = "";
         }
         else if($id == 27){
            // $msg = "प्रिय श्री. ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "aacashless_facility_m";
            $field3 = "";
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/9YP008PBZ8WI6SM.png";
         }
         else if($id == 28){
            // $msg = "माननीय श्री ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "aa_cashless_facility_h";
            $field3 = "";
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/LJ7VZMA2MDZ5OV5.png";
         }
         else if($id == 29){
            // $msg = "Dear ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "aa_myopia_control_e";
            $field3 = "";
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/52BWRGGZB5Z8RB5.png";
         }
         else if($id == 30){
            // $msg = "Dear ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "aa_myopia_control_m";
            $field3 = "";
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/8QGIYAK1XG8HC34.png";
         }
         else if($id == 31){
            // $msg = "Dear ".$PatientName."\n\n";
            // $msg.= $youtubelink;
            $field1 = "";
            $field2 = "";
            $tempname = "app_myopia_control_h";
            $field3 = "";
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/68IHNKGHOJXZ997.png";
         }
         else{
            $field1 = $PatientName;
            $field2 = $title;
            $tempname = "visit_youtube_link";
            $field3 = $youtubelink;
            $field4 = "";
            $imgurl = "https://app.smartexponent.in/waupload/20260227/2390/P40L3DPMC8QSR82.png";
         }
        // return $youtubelink;
       
        $result = (new WhatsAppController)->sendMetaSms($imgurl,$Phone,$tempname,$field1,$field2,$field3,$field4);

         return 1;
     }
 

    function SendYoutubeLinks(){
        $result = $this->getNoteName();
        return view('youtubelinks/send-youtube-links',['brochurelist'=>$result]);
    }
    
}
