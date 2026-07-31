<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\MasterController;
use App\Models\OTNoteOtherModel;
use App\Models\ConsultantModel;

class OTNoteOtherController extends Controller
{
    function otNotes(){
        return view('/ipd/view-otnotes');
    }
    function addOtNotesOther(){
        $patientList = (new MasterController)->patientList();
        $surgerynotesList = (new MasterController)->surgerynotesList();
        return view('/ipd/add-otnotes-other',['surgerynotesList'=>$surgerynotesList,'patientList'=>$patientList]);
    }
    function addOtNotesOther2($mrdno){
        $patientList = (new MasterController)->patientList();
        $surgerynotesList = (new MasterController)->surgerynotesList();
        return view('/ipd/add-otnotes-other2',['surgerynotesList'=>$surgerynotesList,'patientList'=>$patientList,'MrdNo'=>$mrdno]);
    }

    function checkOtOtherPatient(Request $req){
        $val = $req->id;
        $seperate = explode(" / ", $val);
        $mrdno = $seperate[0];
        $eye = $req->eye;
        $result = OTNoteOtherModel::where(['txtmrdno'=>$mrdno,'cmbtreateye'=>$eye])->first();
        $cnt = OTNoteOtherModel::where(['txtmrdno'=>$mrdno,'cmbtreateye'=>$eye])->count();
        if($cnt > 0){
            return json_encode(array('Status'=>1,'result'=>$result));
        }
        else{
            return json_encode(array('Status'=>0));
        }
    }

    function saveOtNotesOther(Request $req){
        if($req->action == 'Save'){
        $OtNote = new OTNoteOtherModel;
        }
        else{
            $OtNote = OTNoteOtherModel::find($req->saveid);   
        }
        $OtNote->PatientId = $req->PatientId; 
        $OtNote->cmbtreateye = $req->cmbtreateye;
        $OtNote->dtentrydate = $req->dtentrydate;
        $OtNote->txtallergicto = $req->txtallergicto; 
        $OtNote->cmbvip = $req->cmbvip;
        $OtNote->cmbcategory = $req->cmbcategory;
        $OtNote->cmbpackage = $req->cmbpackage; 
        $OtNote->txtadvance = $req->txtadvance;
        $OtNote->txtmrdno = $req->txtmrdno;
        $OtNote->txtptname = $req->txtptname;
        $OtNote->txtage = $req->txtage; 
        $OtNote->txtmobile = $req->txtmobile;
        $OtNote->txtaddress = $req->txtaddress;
        $OtNote->txtdiagnosis = $req->txtdiagnosis; 
        $OtNote->txtsugestedsurgery = $req->txtsugestedsurgery;
        $OtNote->txtoct = $req->txtoct;
        $OtNote->cmbsurgeryperformed = $req->cmbsurgeryperformed; 
        $OtNote->cmbbsrandom = $req->cmbbsrandom;
        $OtNote->txtbsfasting = $req->txtbsfasting;
        $OtNote->cmbusrandom = $req->cmbusrandom;
        $OtNote->txtusfasting = $req->txtusfasting; 
        $OtNote->cmbhbsag = $req->cmbhbsag;
        $OtNote->txtbp = $req->txtbp;
        $OtNote->cmbbspostmeal = $req->cmbbspostmeal; 
        $OtNote->txtbspostmeal = $req->txtbspostmeal;
        $OtNote->cmbuspostmeal = $req->cmbuspostmeal;
        $OtNote->txtuspostmeal = $req->txtuspostmeal; 
        $OtNote->cmbecg = $req->cmbecg;
        $OtNote->cmbhiv = $req->cmbhiv;
        $OtNote->txtfitnessby = $req->txtfitnessby;
        $OtNote->txtother = $req->txtother; 
        $OtNote->txtramtest = $req->txtramtest;
        $OtNote->chkprostate = $req->chkprostate;
        $OtNote->txtprostate = $req->txtprostate; 
        $OtNote->cmbprostate = $req->cmbprostate;
        $OtNote->cmbdialatedwith = $req->cmbdialatedwith;
        $OtNote->cmbpupdilation = $req->cmbpupdilation; 
        $OtNote->cmbopdlri = $req->cmbopdlri;
        $OtNote->txtpropincision = $req->txtpropincision;
        $OtNote->txtpropincisionat = $req->txtpropincisionat;
        $OtNote->txtpropincisioncyl = $req->txtpropincisioncyl; 
        $OtNote->cmbsocket = $req->cmbsocket;
        $OtNote->cmbptcooperation = $req->cmbptcooperation;
        $OtNote->cmbpropanaesthesia = $req->cmbpropanaesthesia; 
        $OtNote->txtnucleus = $req->txtnucleus;
        $OtNote->txtquickremark = $req->txtquickremark;
        $OtNote->txtsurgeon = $req->txtsurgeon; 
        $OtNote->txtsurassitant = $req->txtsurassitant;
        $OtNote->txtanesthetist = $req->txtanesthetist;
        $OtNote->txtanasthesiagiven = $req->txtanasthesiagiven;
        $OtNote->cmbioltype = $req->cmbioltype; 
        $OtNote->txtcompanyname = $req->txtcompanyname;
        $OtNote->txtipdiolpower = $req->txtipdiolpower;
        $OtNote->txtcylfortoric = $req->txtcylfortoric; 
        $OtNote->txtaxis = $req->txtaxis;
        $OtNote->txtaconstant = $req->txtaconstant;
        $OtNote->cmbccc = $req->cmbccc; 
        $OtNote->txtcapstaining = $req->txtcapstaining;
        $OtNote->txtirrigationsol = $req->txtirrigationsol;
        $OtNote->txtviscoelastic = $req->txtviscoelastic;
        $OtNote->txtintracameralantibiotic = $req->txtintracameralantibiotic;
        $OtNote->cmblri = $req->cmblri;
        $OtNote->cmbwoundhydration = $req->cmbwoundhydration; 
        $OtNote->txtremark = $req->txtremark;
        $OtNote->admissiondate = $req->admissiondate;
        $OtNote->txtsurgerydate = $req->txtsurgerydate;
        $OtNote->cmbhearingstatus = $req->cmbhearingstatus;
        $OtNote->followupdate = $req->followupdate;
        $OtNote->surgerynotes = $req->surgerynotes;
        $OtNote->txtsurgerynotes = $req->txtsurgerynotes;
        $OtNote->save();
        return $OtNote->id;

    }

   

    function printOtNotesOther($id){
        $result = OTNoteOtherModel::find($id);
        return view('/ipd/view-print-ot-notes-other',['data'=>$result]);
    }

}
