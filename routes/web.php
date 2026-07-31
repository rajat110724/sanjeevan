<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\RestoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\OptoController;
use App\Http\Controllers\ConsultantController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\SurgeryNoteController;
use App\Http\Controllers\PterygiumMasterController;
use App\Http\Controllers\AutorefMasterController;
use App\Http\Controllers\InsuranceCompanyMasterController;
use App\Http\Controllers\TpaCompanyMasterController;
use App\Http\Controllers\EmpController;
use App\Http\Controllers\AccountSettingController;
use App\Http\Controllers\OpdAppointmentController;
use App\Http\Controllers\DischargeController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\IpdReceiptController;
use App\Http\Controllers\OpdReceiptController;
use App\Http\Controllers\CounsellingController;
use App\Http\Controllers\TempBillController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DrugsController;
use App\Http\Controllers\OTNoteController;
use App\Http\Controllers\OtConsentController;
use App\Http\Controllers\OpticalController;
use App\Http\Controllers\LenseController;
use App\Http\Controllers\MedicalCertiController;
use App\Http\Controllers\OTNoteOtherController;
use App\Http\Controllers\DischargeOtherController;
use App\Http\Controllers\SpecInstController;
use App\Http\Controllers\OtScheduledController;
use App\Http\Controllers\OpdExpenseController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\IpdMadamReceiptController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\IpdReportController;
use App\Http\Controllers\PatientBalanceController;
use App\Http\Controllers\SpecialityController;
use App\Http\Controllers\OtherReceiptController;
use App\Http\Controllers\UtilityController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\ConsultationChargesController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\YoutubeController;
use App\Http\Controllers\PdfFileController;
use App\Http\Controllers\RefDocController;
use App\Http\Controllers\DashboardImageController;
use App\Http\Controllers\OtScheduledSettingsController;
use App\Http\Controllers\DrawingController;

Route::get('/favicon.ico', function () {
    $path = public_path('assets/img/favicon.jpg');
    abort_unless(file_exists($path), 404);
    return response()->file($path, ['Content-Type' => 'image/jpeg']);
});

Route::get('/ot-docs/{file}', function ($file) {
    $requestedFile = basename($file);
    $docsPath = base_path('docs');

    if ($requestedFile === 'logo.jpg') {
        $requestedFile = 'logo.jpg.jpeg';
    }

    $fullPath = $docsPath . DIRECTORY_SEPARATOR . $requestedFile;

    abort_unless(File::exists($fullPath), 404);

    return response()->file($fullPath);
})->where('file', '[A-Za-z0-9\.\-\s]+');
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::controller(RestoController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/', 'index');
    Route::post('/login', 'login');
    Route::get('/dashboard','dashboard');
    Route::get('/optical-dashboard','opticalDashboard');
});

Route::get('/hospital-dashboard', [DashboardController::class, 'index']);

Route::controller(MasterController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::post('/getPatientDetails','getPatientDetails');
    Route::post('/getIpdPatientDetails','getIpdPatientDetails');
    Route::post('/patientList','getPatientList');
    Route::post('/visitdate','visitdate');
    Route::post('/getDescList','getDescList');
    Route::post('/getDescJson','getDescJson');
    Route::post('/saveDesc','saveDesc');
    Route::post('/updateDesc','updateDesc');
    Route::post('/deleteDesc','deleteDesc');
    Route::post('/newPatientDataList','newPatientDataList');
    Route::post('/findCurrAge','findCurrAge');
    Route::post('/getDescList2','getDescList2');
    Route::post('/getSurgeryNotes','getSurgeryNotes');
});

Route::controller(UserController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/usermaster', 'usermaster');
    Route::post('/usermasterlist', 'usermasterlist');
    Route::post('/usermastersave', 'usermastersave');
    Route::post('/deleteuser','deleteuser');
    Route::post('/showData','showData');
    Route::post('/consultantDetails','consultantDetails');
});

Route::controller(TreatmentController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::post('/getTreatments','getTreatments');
    Route::get('/treatmentmaster','treatmentmaster');
    Route::post('/getMoreTreatments','getMoreTreatments');
    Route::post('/saveTreatments','saveTreatments');
    Route::post('/getSaveTreatments','getSaveTreatments');
    Route::post('/deleteTreatment','deleteTreatment');
    Route::post('/getTreatments2','getTreatments2');
    Route::post('/getTreatDate','getTreatDate');
    Route::post('/getTapDate','getTapDate');
    Route::post('/getUnchkTapDate','getUnchkTapDate');
    Route::post('/updateTreatmentName','updateTreatmentName');
    
});

Route::controller(PackageController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/packagemaster','packagemaster');
    Route::post('/savePackage','savePackage');
    Route::post('/calBalanceAmt','calBalanceAmt');
    Route::post('/getPackageDetails','getPackageDetails');
    Route::post('/viewPackageList','viewPackageList');
    Route::post('/editPackage','editPackage');
    Route::post('/deleteCharge','deleteCharge');
    Route::post('/deletePackage','deletePackage');
    
});

Route::controller(ProcedureController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/procedure','procedure');
    Route::post('/viewProcedureList','viewProcedureList');
    Route::post('/saveProcedure','saveProcedure');
    Route::post('/editProcedure','editProcedure');
    Route::post('/deleteProcedure','deleteProcedure');
    Route::post('/getProcedureDetails','getProcedureDetails');
    
});

Route::controller(SpecialityController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/specialityclinic','specialityclinic');
    Route::post('/viewSpecialityClinicList','viewSpecialityClinicList');
    Route::post('/saveSpecialityClinic','saveSpecialityClinic');
    Route::post('/editSpecialityClinic','editSpecialityClinic');
    Route::post('/deleteSpecialityClinic','deleteSpecialityClinic');
    Route::post('/getSpecialityClinicDetails','getSpecialityClinicDetails');
    Route::post('/getSpecConsultant','getSpecConsultant');
    Route::post('/getSpecClinic','getSpecClinic');
    
    
    
});

Route::controller(SurgeryNoteController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/surgerynotes','surgerynotes');
    Route::post('/viewSurgeryNoteList','viewSurgeryNoteList');
    Route::post('/saveSurgeryNote','saveSurgeryNote');
    Route::post('/editSurgeryNote','editSurgeryNote');
    Route::post('/deleteSurgeryNote','deleteSurgeryNote');
});

Route::controller(PterygiumMasterController::class)->group(function(){
    Route::get('/pterygiummaster', 'pterygiummaster');
    Route::post('/viewPterygiumMasterList', 'viewPterygiumMasterList');
    Route::post('/savePterygiumMaster', 'savePterygiumMaster');
    Route::post('/editPterygiumMaster', 'editPterygiumMaster');
    Route::post('/deletePterygiumMaster', 'deletePterygiumMaster');
});

Route::controller(AutorefMasterController::class)->group(function(){
    Route::get('/autorefmaster', 'autorefmaster');
    Route::post('/viewAutorefMasterList', 'viewAutorefMasterList');
    Route::post('/saveAutorefMaster', 'saveAutorefMaster');
    Route::post('/editAutorefMaster', 'editAutorefMaster');
    Route::post('/deleteAutorefMaster', 'deleteAutorefMaster');
});

Route::controller(InsuranceCompanyMasterController::class)->group(function(){
    Route::get('/insurancecompanymaster', 'insurancecompanymaster');
    Route::post('/viewInsuranceCompanyMasterList', 'viewInsuranceCompanyMasterList');
    Route::post('/saveInsuranceCompanyMaster', 'saveInsuranceCompanyMaster');
    Route::post('/editInsuranceCompanyMaster', 'editInsuranceCompanyMaster');
    Route::post('/deleteInsuranceCompanyMaster', 'deleteInsuranceCompanyMaster');
});

Route::controller(TpaCompanyMasterController::class)->group(function(){
    Route::get('/tpacompanymaster', 'tpacompanymaster');
    Route::post('/viewTpaCompanyMasterList', 'viewTpaCompanyMasterList');
    Route::post('/saveTpaCompanyMaster', 'saveTpaCompanyMaster');
    Route::post('/editTpaCompanyMaster', 'editTpaCompanyMaster');
    Route::post('/deleteTpaCompanyMaster', 'deleteTpaCompanyMaster');
});

Route::controller(YoutubeController::class)->group(function(){
    // Artisan::call('cache:clear');
     Route::get('/youtubelinks','youtubelinks');
     Route::post('/viewYoutubeLinkList','viewYoutubeLinkList');
     Route::post('/saveYoutubeLink','saveYoutubeLink');
     Route::post('/editYoutubeLink','editYoutubeLink');
     Route::post('/deleteYoutubeLink','deleteYoutubeLink');
     Route::post('/sendYoutubeLink','sendYoutubeLink');
     Route::get('/SendYoutubeLinks', 'SendYoutubeLinks');
     
 });

Route::controller(DashboardImageController::class)->group(function () {
    Route::get('/dashboardimage', 'index');
    Route::post('/updateDashboardImage', 'update');
});

Route::controller(OtScheduledSettingsController::class)->group(function () {
    Route::get('/otScheduledSettings', 'index');
    Route::post('/updateOtScheduledSettings', 'update');
});

Route::controller(DrugsController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/drugs','drugs');
    Route::post('/viewDrugList','viewDrugList');
    Route::post('/saveDrug','saveDrug');
    Route::post('/editDrug','editDrug');
    Route::post('/deleteDrug','deleteDrug');
    Route::post('/saveDrugList','saveDrugList');
});

Route::controller(MedicineController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::post('/viewMedicineList','viewMedicineList');
    Route::post('/saveMedicine','saveMedicine');
    Route::post('/editMedicine','editMedicine');
    Route::post('/deleteMedicine','deleteMedicine');
    
    
});

Route::controller(SpecInstController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::post('/viewSpecInstList','viewSpecInstList');
    Route::post('/saveSpecInst','saveSpecInst');
    Route::post('/editSpecInst','editSpecInst');
    Route::post('/deleteSpecInst','deleteSpecInst');
    Route::post('/saveSpecInstList','saveSpecInstList');
    Route::post('/getSpecInstDetails','getSpecInstDetails');
});

Route::controller(QueueController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/queuemanagement', 'queuemanagement');
    Route::get('/queuelist', 'queuelist')->name('queue.listing');
    Route::post('/saveQueue', 'saveQueue');
    Route::post('/EditQueue', 'EditQueue');
    Route::post('/deletqueue','deletqueue');
    Route::post('/saveOldQueue', 'saveOldQueue');
    Route::get('/new-patients', 'newpatients')->name('emp.listing');
    Route::post('/getPatientRes', 'getPatientRes');
    Route::post('/viewQueueList', 'viewQueueList');
    Route::post('/viewNewPatientList', 'viewNewPatientList');
    Route::get('/opdPrint/{id}', 'opdPrint');
    Route::post('/fetchPatientDetails', 'fetchPatientDetails');
    Route::get('/newPatient', 'newPatient');
    Route::post('/deletPatient','deletPatient');
    Route::post('/updatePatientData','updatePatientData');
    Route::post('/calculateAge','calculateAge');
    Route::post('/patientOut','patientOut');
    Route::post('/fetchQueuePatientDetails', 'fetchQueuePatientDetails');
    Route::post('/updateQueueDetails', 'updateQueueDetails');
    Route::post('/changeFees', 'changeFees');
    Route::post('/refreshQueue', 'refreshQueue');
    Route::post('/regeneratePatientFolder', 'regeneratePatientFolder');
    Route::get('/dailyReport/{date}', 'dailyReport');
    Route::get('/viewOpdQueue', 'viewOpdQueue');
    Route::get('/patientPrevSummary', 'patientPrevSummary');
    Route::post('/getLastVisit', 'getLastVisit');
    Route::post('/getPatientList', 'getPatientList');
    Route::get('/BringBackToQueue', 'BringBackToQueue');
    Route::post('/getLastQueueDetails', 'getLastQueueDetails');
    Route::post('/backToQueue', 'backToQueue');
    Route::get('/stickerPrint/{mrdno}','stickerPrint');
    Route::get('/todayPatientList/{val}','todayPatientList');
    Route::get('/optoSendAssignList','optoSendAssignList');
    Route::post('/optoReferedOut','optoReferedOut');
    Route::get('/getQueueColumnPrefs','getQueueColumnPrefs');
    Route::post('/saveQueueColumnPrefs','saveQueueColumnPrefs');
    Route::get('/sendSms/{val}','sendSms');
    Route::post('/sendNewPatientSms', 'sendNewPatientSms');
    Route::post('/getSearchPatientList', 'getSearchPatientList');
    
});

Route::controller(DrawingController::class)->group(function () {
    Route::get('/drawing', 'index');
    Route::post('/drawing/save', 'store');
    Route::get('/drawing/file/{id}', 'file')->whereNumber('id');
    Route::get('/drawing/{id}', 'show')->whereNumber('id');
    Route::match(['put', 'post'], '/drawing/update/{id}', 'update')->whereNumber('id');
    Route::match(['delete', 'post'], '/drawing/delete/{id}', 'destroy')->whereNumber('id');
    Route::post('/drawing/upload', 'upload');
});

Route::controller(OptoController::class)->group(function(){
// Artisan::call('cache:clear');
    Route::get('/optoform/{id}/{date}/{qid}', 'optoform');
    Route::post('/saveOpto', 'saveOpto');
    Route::get('/opdDetailPrint/{id}/{no}/{date}', 'opdDetailPrint');
    Route::post('/patientCheck', 'patientCheck');
    Route::post('/getMaxVisitNo', 'getMaxVisitNo');
    Route::post('/getVisitNoDate', 'getVisitNoDate');
    Route::post('/copyRecord', 'copyRecord');
    Route::post('/pasteRecord', 'pasteRecord');
    Route::get('/opdShortDetailPrint/{id}/{no}/{date}', 'opdShortDetailPrint');
    Route::post('/getVisitDetails', 'getVisitDetails');
    Route::post('/getOptoFormVisitData', 'getOptoFormVisitData');
    Route::post('/fetchData', 'fetchData');
    Route::post('/fetchData2', 'fetchData2');
    Route::get('/corneaPrint/{id}/{no}/{date}', 'corneaPrint');
    Route::post('/saveOptoInputStyle', 'saveOptoInputStyle');
    Route::get('/getOptoInputStyle', 'getOptoInputStyle');
    Route::post('/saveOptoSendAssign', 'saveOptoSendAssign');
    Route::post('/getVisitDocuments', 'getVisitDocuments');
    Route::post('/uploadVisitDocument', 'uploadVisitDocument');
    Route::post('/deleteVisitDocument', 'deleteVisitDocument');
    Route::get('/viewVisitDocument/{id}', 'viewVisitDocument');
    Route::get('/downloadVisitDocument/{id}', 'downloadVisitDocument');
    
    
});

Route::controller(ConsultantController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::post('/saveConsultant', 'saveConsultant');
    Route::get('/opdSummary/{mrdno}', 'opdSummary');
    Route::post('/getAppDate', 'getAppDate');
    Route::post('/copyRecord2', 'copyRecord2');
    Route::post('/pasteRecord2', 'pasteRecord2');
    Route::post('/getTreatNameDetails', 'getTreatNameDetails');
    Route::post('/getReviewDays', 'getReviewDays');
    Route::post('/getConsultVisitDetails', 'getConsultVisitDetails');
    Route::post('/getVisitSummaryDetails', 'getVisitSummaryDetails');
    Route::post('/getPrevOptoCons', 'getPrevOptoCons');
    Route::post('/getConsFieldHeights', 'getConsFieldHeights');
    Route::post('/saveConsFieldHeights', 'saveConsFieldHeights');
});

Route::controller(OpdAppointmentController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/opdAppointment', 'opdAppointment');
    Route::post('/viewOpdAppointmentList', 'viewOpdAppointmentList');
    Route::post('/saveAppointment', 'saveAppointment');
    Route::post('/addInQueue', 'addInQueue');
    Route::post('/getAppTime','getAppTime');
});

Route::controller(CounsellingController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/counselling', 'addCounselling');
    Route::post('/getLastCounsellingId', 'getLastCounsellingId');
    Route::post('/saveCounselling', 'saveCounselling');
    Route::post('/fetchCounsellingDetails', 'fetchCounsellingDetails');
    Route::get('/viewCounsellings', 'viewCounsellings');
    Route::post('/viewCounsellingList', 'viewCounsellingList');
    Route::post('/deletCounselling', 'deletCounselling');
});

Route::controller(DischargeController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/dischargeCard', 'dischargeCard');
    Route::post('/viewDischargeCard', 'viewDischargeCard');
    Route::get('/addDischargeCard', 'addDischargeCard');
    Route::post('/saveDischargeCard', 'saveDischargeCard');
    Route::post('/deletDischargeCard', 'deletDischargeCard');
    Route::get('/editDischargeCard/{id}', 'editDischargeCard');
    Route::post('/getPatientTreatment', 'getPatientTreatment');
    Route::get('/printDischargeCard/{id}', 'printDischargeCard');
    Route::post('/checkDcPatient', 'checkDcPatient');
    Route::post('/getPatientTreatment2', 'getPatientTreatment2');
    Route::get('/addDischargeCard2/{mrdno}/{otid}', 'addDischargeCard2');
    Route::post('/checkDcPatient2', 'checkDcPatient2');
    Route::post('/getDischargePatientList', 'getDischargePatientList');
    Route::post('/getDischargePatientByMrd', 'getDischargePatientByMrd');
    Route::post('/getDischargeModalRecent', 'getDischargeModalRecent');
    Route::post('/searchDischargeModal', 'searchDischargeModal');
});

Route::controller(OtScheduledController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/OtScheduled', 'OtScheduled');
    Route::get('/OtList', 'otListSearch');
    Route::post('/saveOtScheduled', 'saveOtScheduled');
    Route::post('/getOtSchDetails', 'getOtSchDetails');
    Route::post('/getMaxSchId', 'getMaxSchId');
    Route::post('/viewOtScheduleList', 'viewOtScheduleList');
    Route::post('/viewOtScheduleList2', 'viewOtScheduleList2');
    Route::post('/deleteOtSchedule', 'deleteOtSchedule');
    Route::get('/otSchList/{schdate}', 'otSchList');
    Route::get('/printOtDocument/{id}/{template}', 'printOtDocument');
    Route::get('/preOptNotes/{id}', 'preOptNotes');
    Route::post('/fixedDate','fixedDate');
    Route::post('/listFixedDates','listFixedDates');
    Route::post('/deleteFixedDate','deleteFixedDate');
    Route::post('/deleteFixedDatesBulk','deleteFixedDatesBulk');
    Route::post('/updateOtPostponeInline','updateOtPostponeInline');
    Route::post('/verifyOtScheduled','verifyOtScheduled');
    Route::post('/approveOtScheduled','approveOtScheduled');
    Route::post('/surgicalPrescLists','surgicalPrescLists');
    Route::post('/saveSurgicalPres','saveSurgicalPres');
    Route::post('/getSurgTotAmount','getSurgTotAmount');
    Route::get('/printSurgicalPres/{id}','printSurgicalPres');
    Route::post('/viewOtSchedulePostPoneList','viewOtSchedulePostPoneList');
    Route::post('/updateOperationDate','updateOperationDate');
    Route::get('/viewOtSchLists', 'viewOtSchLists');
    Route::get('/otScheduledRequest', 'otScheduledRequest');
    Route::post('/viewOtScheduledRequestList', 'viewOtScheduledRequestList');

    Route::post('/getMaxSchId2', 'getMaxSchId2');
    Route::post('/saveOtOtherScheduled', 'saveOtOtherScheduled');
    Route::post('/getOtOtherSchDetails', 'getOtOtherSchDetails');
    Route::get('/preOptNotes2/{id}', 'preOptNotes2');
    Route::post('/surgicalPrescLists2','surgicalPrescLists2');
    Route::post('/saveSurgicalPres2','saveSurgicalPres2');
    Route::get('/printSurgicalPres2/{id}','printSurgicalPres2');
    Route::post('/viewOtSchedulePostPoneList2','viewOtSchedulePostPoneList2');
    Route::post('/updateOperationDate2','updateOperationDate2');
    Route::get('/preOptNotesTreatments/{id}','preOptNotesTreatments');
    Route::post('/savePreOptNotesTreatments','savePreOptNotesTreatments');
    Route::get('/otSchList2/{schdate}', 'otSchList2');
    Route::post('/getLatestVisitClinicalForOt', 'getLatestVisitClinicalForOt');
    
    
    
});

Route::controller(OTNoteController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/otNotes','otNotes');
    Route::get('/addOtNotes','addOtNotes');
    Route::get('/addOtNotes2/{mrdno}','addOtNotes2');
    Route::get('/addOtNotes3/{id}','addOtNotes3');
    Route::post('/saveOtNotes', 'saveOtNotes');
    Route::post('/checkOtPatient', 'checkOtPatient');
    Route::post('/checkOtNoteByScheduleId', 'checkOtNoteByScheduleId');
    Route::get('/printOtNotes/{id}', 'printOtNotes');
    Route::post('/getPrevVisitDetails', 'getPrevVisitDetails');
    Route::post('/checkLastOtPatient', 'checkLastOtPatient');
    Route::get('/opdOtNotesReport/{mrdno}', 'opdOtNotesReport');
    Route::get('/viewOtNoteLists', 'viewOtNoteLists');
    Route::post('/otNoteLists', 'otNoteLists');
    Route::post('/getOtPatientList', 'getOtPatientList');
    Route::post('/getOtNotesModalRecent', 'getOtNotesModalRecent');
    Route::post('/searchOtNotesModal', 'searchOtNotesModal');
    Route::post('/getOtOtherPatientList', 'getOtOtherPatientList');
    
    
});

Route::controller(OTNoteOtherController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/otNotesOther','otNotesOther');
    Route::get('/addOtNotesOther','addOtNotesOther');
    Route::get('/addOtNotesOther2/{mrdno}','addOtNotesOther2');
    Route::post('/saveOtNotesOther', 'saveOtNotesOther');
    Route::post('/checkOtOtherPatient', 'checkOtOtherPatient');
    Route::get('/printOtNotesOther/{id}', 'printOtNotesOther');

});

Route::controller(DischargeOtherController::class)->group(function(){
    // Artisan::call('cache:clear');
    Route::get('/addDischargeCardOther2/{mrdno}/{otid}', 'addDischargeCardOther2');
    Route::post('/checkDcOtherPatient', 'checkDcOtherPatient');
    Route::post('/saveDischargeCardOther', 'saveDischargeCardOther');
    Route::get('/printDischargeCardOther/{id}', 'printDischargeCardOther');
    Route::post('/getDichargeOtherTreatment', 'getDichargeOtherTreatment');
});

Route::controller(BillController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/bill', 'bill');
    Route::post('/viewIpdBills', 'viewIpdBills');
    Route::get('/addIpdBill', 'addIpdBill');
    Route::post('/saveIpdBill', 'saveIpdBill');
    Route::post('/deletIpdBill', 'deletIpdBill');
    Route::post('/getBillPackageDetails', 'getBillPackageDetails');
    Route::post('/billChargesView', 'billChargesView');
    Route::post('/calBillBalanceAmt', 'calBillBalanceAmt');
    Route::post('/totSumBills', 'totSumBills');
    Route::post('/saveTempBills', 'saveTempBills');
    Route::post('/saveIpdBill', 'saveIpdBill');
    Route::post('/fetchBillChargesRecord', 'fetchBillChargesRecord');
    Route::post('/deleteBillChargesRecord', 'deleteBillChargesRecord');
    Route::post('/getBillDetails', 'getBillDetails');
    Route::post('/getDischargeDetailsForBill', 'getDischargeDetailsForBill');
    Route::get('/ipdBillPrint/{billno}', 'ipdBillPrint');
    Route::post('/getBillCharges', 'getBillCharges');
    Route::post('/fetchBillChargesRecord2', 'fetchBillChargesRecord2');
    Route::post('/updateBillCharges', 'updateBillCharges');
    Route::post('/totSumBills2', 'totSumBills2');
    Route::post('/updateIpdBill', 'updateIpdBill');
    Route::get('/addIpdBill2/{mrdno}/{otid}/{dcid}', 'addIpdBill2');
    Route::get('/addOtherIpdBill2/{mrdno}/{otid}/{dcid}', 'addOtherIpdBill2');
    Route::post('/billChargesView2', 'billChargesView2');
    Route::post('/getBillPackageDetails2', 'getBillPackageDetails2');
    Route::post('/saveUpdateCharges', 'saveUpdateCharges');
    Route::get('/editBill/{id}', 'editBill');
    
});

// Route::controller(TempBillController::class)->group(function(){
//     Route::get('/tempBill', 'tempBill');
//     Route::post('/viewIpdTempBills', 'viewIpdTempBills');
//     Route::post('/deletIpdTempBill', 'deletIpdTempBill');
//     Route::get('/addIpdTempBill', 'addIpdTempBill');
//     Route::post('/getCounsellingDetails', 'getCounsellingDetails');
//     Route::post('/saveIpdTempBill', 'saveIpdTempBill');
//     Route::post('/billChargesView2', 'billChargesView');
//     Route::post('/transferTempBill', 'transferTempBill');
//     Route::post('/divideAmt', 'divideAmt');
//     Route::get('/editTempBill/{id}', 'editTempBill');
//     Route::post('/getBillCharges2', 'getBillCharges');
//     Route::post('/fetchBillChargesRecord3', 'fetchBillChargesRecord3');
//     Route::post('/updateBillCharges2', 'updateBillCharges2');
//     Route::post('/totSumBills3', 'totSumBills3');
//     Route::post('/updateIpdTempBill', 'updateIpdTempBill');
// });

Route::controller(IpdReceiptController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/IpdReceipt', 'IpdReceipt');
    Route::post('/viewIpdReceipts', 'viewIpdReceipts');
    Route::post('/saveIpdReceipt', 'saveIpdReceipt');
    Route::post('/fetchIpdReceiptRecord', 'fetchIpdReceiptRecord');
    Route::post('/deleteIpdReceipt', 'deleteIpdReceipt');
    Route::get('/addIpdReceipt/{mrdno}/{otid}', 'addIpdReceipt');
    Route::get('/ipdReceiptPrint/{id}', 'ipdReceiptPrint');
    Route::post('/getIpdReceiptNo', 'getIpdReceiptNo');
    Route::get('/addOtherIpdReceipt/{mrdno}/{otid}', 'addOtherIpdReceipt');
});

Route::controller(OtherReceiptController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/OtherReceipt', 'OtherReceipt');
    Route::post('/viewOtherReceipts', 'viewOtherReceipts');
    Route::post('/saveOtherReceipt', 'saveOtherReceipt');
    Route::post('/fetchOtherReceiptRecord', 'fetchOtherReceiptRecord');
    Route::post('/deleteOtherReceipt', 'deleteOtherReceipt');
    Route::get('/otherReceiptPrint/{id}', 'otherReceiptPrint');
    Route::post('/getOtherReceiptNo', 'getOtherReceiptNo');
});

Route::controller(IpdMadamReceiptController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/IpdMadamReceipt', 'IpdMadamReceipt');
    Route::post('/viewIpdMadamReceipts', 'viewIpdMadamReceipts');
    Route::post('/saveIpdMadamReceipt', 'saveIpdMadamReceipt');
    Route::post('/fetchIpdMadamReceiptRecord', 'fetchIpdMadamReceiptRecord');
    Route::post('/deleteIpdMadamReceipt', 'deleteIpdMadamReceipt');
    Route::get('/addIpdMadamReceipt/{mrdno}/{otid}', 'addIpdMadamReceipt');
    Route::get('/ipdMadamReceiptPrint/{id}', 'ipdMadamReceiptPrint');
    Route::post('/getIpdMadamReceiptNo', 'getIpdMadamReceiptNo');
});

Route::controller(OpdReceiptController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/OpdReceipt', 'OpdReceipt');
    Route::post('/viewOpdReceipts', 'viewOpdReceipts');
    Route::post('/saveOpdReceipt', 'saveOpdReceipt');
    Route::post('/fetchOpdReceiptRecord', 'fetchOpdReceiptRecord');
    Route::post('/deleteOpdReceipt', 'deleteOpdReceipt');
    Route::post('/getProcRec', 'getProcRec');
    Route::post('/getProcRec2', 'getProcRec2');
    Route::get('/opdReceiptPrint/{id}', 'opdReceiptPrint');
});

Route::controller(OpdExpenseController::class)->group(function(){
//Artisan::call('cache:clear');
Route::get('/OpdExpense', 'OpdReceipt');
Route::post('/viewOpdExpense', 'viewOpdReceipts');
Route::post('/saveOpdExpense', 'saveOpdReceipt');
Route::post('/fetchOpdExpenseRecord', 'fetchOpdReceiptRecord');
Route::post('/deleteOpdExpense', 'deleteOpdReceipt');
Route::post('/getExpenseProcRec', 'getProcRec');
Route::post('/getExpenseProcRec2', 'getProcRec2');
Route::get('/opdExpensePrint/{id}', 'opdReceiptPrint');
});

Route::controller(ReportController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/queueReport', 'queueReport');
    Route::post('/viewDailyQueueReport', 'viewDailyQueueReport');
    Route::post('/updateOpdQueueFee', 'updateOpdQueueFee');
    Route::post('/viewQueueSummaryReport', 'viewQueueSummaryReport');
    Route::post('/viewQueueSummaryReport2', 'viewQueueSummaryReport2');
    Route::post('/viewExpensesReport', 'viewExpensesReport');
    Route::post('/viewExpensesSummaryReport', 'viewExpensesSummaryReport');
    Route::post('/allSummaryReport', 'allSummaryReport');
    Route::get('/ipdBillReport', 'ipdBillReport');
    Route::post('/viewIpdTempBillReport', 'viewIpdTempBillReport');
    Route::post('/viewIpdBillReport', 'viewIpdBillReport');
    Route::post('/opdReport', 'opdReport');
    Route::post('/opdReceiptReport', 'opdReceiptReport');
    Route::post('/opdExpenseReport', 'opdExpenseReport');
    Route::post('/viewReceiptReport', 'viewReceiptReport');
    Route::post('/viewIpd_ReceiptReport', 'viewIpd_ReceiptReport');
    Route::post('/viewIpd_Madam_ReceiptReport', 'viewIpd_Madam_ReceiptReport');
    
    Route::get('/ViewFollowDatePt', 'ViewFollowDatePt');
    Route::post('/FollowDatePt', 'FollowDatePt');

    Route::get('/ViewPatientBirthday', 'ViewPatientBirthday');
    Route::post('/BirthdayPatient', 'BirthdayPatient');
    
    
});

Route::controller(IpdReportController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/IpdReport', 'IpdReport');
    Route::post('/viewIpdReceiptReport', 'viewIpdReceiptReport');
    Route::post('/viewIpdMadamReceiptReport', 'viewIpdMadamReceiptReport');
});



Route::controller(OtConsentController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/OtConsent', 'OtConsent');
    Route::post('/saveOtConsent', 'saveOtConsent');
    Route::get('/printOtConsent/{id}', 'printOtConsent');
});

Route::controller(OpticalController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/itemMaster', 'itemMaster');
    Route::post('/viewItemList', 'viewItemList');
    Route::post('/itemCode', 'itemCode');
    Route::post('/getFrameDetails', 'getFrameDetails');
    Route::post('/saveItem', 'saveItem');
    Route::get('/saleBill', 'saleBill');
    Route::post('/getBillNoList', 'getBillNoList');
    Route::post('/checkCustDetails', 'checkCustDetails');
    Route::post('/itemLists', 'itemLists');
    Route::post('/addItem', 'addItem');
    Route::post('/deleteTempFrameItem', 'deleteTempFrameItem');
    Route::post('/getItemSubTotal', 'getItemSubTotal');
    Route::post('/getSubRefract', 'getSubRefract');
    Route::post('/saveSaleBill', 'saveSaleBill');
    Route::get('/opticalReceipt', 'opticalReceipt');
    Route::post('/getBillNoDetails', 'getBillNoDetails');
    Route::get('/printOpticalReceipt/{id}', 'printOpticalReceipt');
    Route::get('/editSaleBill/{id}', 'editSaleBill');
    Route::post('/saveOpticalReceipt', 'saveOpticalReceipt');
    Route::get('/opticalStockLedger', 'opticalStockLedger');
    Route::post('/viewOpticalStockLedger', 'viewOpticalStockLedger');
    Route::get('/opticalSaleLedger', 'opticalSaleLedger');
    Route::post('/viewOpticalSaleLedger', 'viewOpticalSaleLedger');
    Route::get('/opticalSaleReport', 'opticalSaleReport');
    Route::post('/viewOpticalSaleReportTable', 'viewOpticalSaleReportTable');
    Route::get('/opticalCollectionReport', 'opticalCollectionReport');
    Route::post('/viewOpticalCollectionLedger', 'viewOpticalCollectionLedger');
    Route::get('/makeOrder', 'makeOrder');
    Route::post('/viewMakeOrder', 'viewMakeOrder');
    Route::post('/saveMakeOrder', 'saveMakeOrder');
    Route::get('/completedOrder', 'completedOrder');
    Route::get('/deliveryOrders', 'deliveryOrders');
    Route::post('/viewCompletedOrder', 'viewCompletedOrder');
    Route::post('/saveWorkComplete', 'saveWorkComplete');
    Route::get('/opticalSellReport', 'opticalSellReport');
    Route::post('/viewOpticalSellReport', 'viewOpticalSellReport');
    Route::post('/viewOpticalSummaryReport', 'viewOpticalSummaryReport');
    Route::post('/viewReceiptSummaryReport', 'viewReceiptSummaryReport');
    Route::get('/opticalOutstandingReport', 'opticalOutstandingReport');
    Route::post('/viewOpticalOutstandingLedger', 'viewOpticalOutstandingLedger');
    Route::get('/glassNameReport', 'glassNameReport');
    Route::post('/viewGlassNameReportSummary', 'viewGlassNameReportSummary');
    Route::post('/viewGlassNameReportDetails', 'viewGlassNameReportDetails');
    Route::post('/getGlassNameOptions', 'getGlassNameOptions');
    Route::post('/getGlassNameMasterList', 'getGlassNameMasterList');
    Route::post('/getGlassNameRate', 'getGlassNameRate');
    Route::post('/saveGlassName', 'saveGlassName');
    Route::post('/getGlassNameRecord', 'getGlassNameRecord');
});

Route::controller(LenseController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/stockIn', 'stockIn');
    Route::post('/companyLists', 'companyLists');
    Route::post('/modelLists', 'modelLists');
    Route::post('/modelLists2', 'modelLists2');
    Route::post('/powerLists', 'powerLists');
    Route::post('/powerLists2', 'powerLists2');
    Route::post('/saveLense', 'saveLense');
    Route::post('/viewLenseStockList', 'viewLenseStockList');
    Route::post('/editLense', 'editLense');
    Route::post('/deleteLense', 'deleteLense');
    Route::get('/stockOut', 'stockOut');
    Route::post('/saveLenseOut', 'saveLenseOut');
    Route::get('/lenseReport', 'lenseReport');
    Route::post('/model_list', 'model_list');
    Route::post('/power_list', 'power_list');
    Route::post('/viewLenseStockReport', 'viewLenseStockReport');
    Route::post('/viewLenseStockReport2', 'viewLenseStockReport2');
    Route::post('/viewLenseStockReport3', 'viewLenseStockReport3');
    Route::post('/vendorLists', 'vendorLists');
    Route::post('/iolCompanyLists', 'iolCompanyLists');
    Route::post('/srNoLists', 'srNoLists');
});

Route::controller(AppointmentController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/Appointment','Appointment');
    Route::post('/viewAppointments', 'viewAppointments');
    Route::get('/addNewAppointment','addNewAppointment');
    Route::post('/saveNewAppointmnet', 'saveNewAppointmnet');
    Route::post('/deletAppointment', 'deletAppointment');
    Route::post('/checkAppointment', 'checkAppointment');
    Route::get('/editAppointment/{id}','editAppointment');
    
});

Route::controller(MedicalCertiController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/medicalCertificate', 'medicalCertificate');
    Route::post('/saveMedicalCertificate', 'saveMedicalCertificate');
    Route::get('/previewMedicalCertificate/{id}', 'previewMedicalCertificate');
    Route::post('/savePrintMedicalCerti', 'savePrintMedicalCerti');
    Route::get('/printMedicalCertificate/{id}', 'printMedicalCertificate');
});

Route::controller(AccountSettingController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/my-profile', 'myProfile');
    Route::post('/updateMyProfile', 'updateMyProfile');
    Route::post('/saveInputStyle', 'saveInputStyle');
    Route::get('/getInputStyle', 'getInputStyle');
    Route::get('/changePassword', 'changePassword');
    Route::post('/updatePassword', 'updatePassword');
});

Route::controller(PatientBalanceController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/patientBalance', 'patientBalance');
    Route::post('/viewPatientBalance', 'viewPatientBalance');
    Route::get('/addNewPatientBalance', 'addNewPatientBalance');
    Route::post('/saveNewPatientBalance', 'saveNewPatientBalance');
    Route::get('/opdReceipt2/{id}', 'opdReceipt2');
});

Route::controller(UtilityController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/Cashless', 'Cashless');
    Route::post('/viewCashlessPatients', 'viewCashlessPatients');
    Route::get('/AvgPtStay', 'AvgPtStay');
    Route::post('/viewAvgPatients', 'viewAvgPatients');
    Route::get('/SpecInstReport', 'SpecInstReport');
    Route::post('/viewSpecInstReport', 'viewSpecInstReport');
    Route::get('/ProjectReport', 'ProjectReport');
    Route::post('/viewProjectReport', 'viewProjectReport');
    Route::post('/calAvgTime', 'calAvgTime');
    Route::get('/SpeedTest', 'SpeedTest');
    Route::post('/viewSpeedQueueList', 'viewSpeedQueueList');
    Route::get('/speedoptoform/{id}/{date}/{qid}', 'speedoptoform');
    Route::get('/SendBrochures', 'SendBrochures');
    Route::post('/SaveBrochure', 'SaveBrochure');
    Route::get('/updatePatientDetails', 'updatePatientDetails');
    Route::post('/saveUpdatePatientDetails', 'saveUpdatePatientDetails');
    Route::get('/DbBackup', 'dbBackup');
    Route::post('/runDbBackup', 'runDbBackup');
    Route::get('/VoiceRecognitionTest', 'voiceRecognitionTest');
});

Route::controller(WhatsAppController::class)->group(function(){
   // Artisan::call('cache:clear');
    Route::get('/sendMessage/{id}', 'sendMessage');
    Route::post('/sendWhatsappSms', 'sendWhatsappSms');
    Route::get('/sendWhatsappMessage/{mrdno}', 'sendWhatsappMessage');
    Route::post('/sendWhatsappSms2', 'sendWhatsappSms2');
    
    
});

Route::controller(ConsultationChargesController::class)->group(function(){
    //Artisan::call('cache:clear');
    Route::get('/ConsultationCharges', 'ConsultationCharges');
    Route::post('/viewConsultationCharges', 'viewConsultationCharges');
    Route::post('/saveConsultationCharges', 'saveConsultationCharges');
    Route::post('/fetchConsultationChargesRecord', 'fetchConsultationChargesRecord');
    Route::post('/deleteConsultationCharges', 'deleteConsultationCharges');
    Route::get('/consultationChargesPrint/{id}', 'consultationChargesPrint');
    
});

Route::controller(VendorController::class)->group(function(){
    Route::get('/vendors', 'vendors');
    Route::post('/viewVendors', 'viewVendors');
    Route::get('/addNewVendor', 'addNewVendor');
    Route::post('/saveNewVendor', 'saveNewVendor');
    Route::post('/deletVendor', 'deletVendor');
    Route::get('/editVendor/{id}','editVendor');
    Route::get('/vendorReceipt', 'vendorReceipt');
    Route::post('/deleteVendorReceipt', 'deleteVendorReceipt');
    Route::post('/viewVendorReceipt', 'viewVendorReceipt');
    Route::get('/addVendorReceipt', 'addVendorReceipt');
    Route::post('/saveVendorReceipt', 'saveVendorReceipt');
    Route::get('/download/{file}', 'download');
    Route::get('/editVendorReceipt/{id}','editVendorReceipt');
    Route::get('/printVendorReceipt/{file}','printVendorReceipt');
    
});

Route::controller(PdfFileController::class)->group(function () {
    Route::get('/pdflink/view', 'view');
    Route::post('/pdflink/list', 'list');
    Route::post('/pdflink/save', 'save');
    Route::post('/pdflink/edit', 'edit');
    Route::post('/pdflink/delete', 'delete');
});

Route::controller(RefDocController::class)->group(function () {
    Route::get('/msgtorefdoc/add', 'add');
    Route::post('/msgtorefdoc/save', 'save');
    Route::post('/refdoc/getdocdetails', 'getdocdetails');
    Route::get('/refdoc/view', 'view');
    Route::post('/refdoc/list', 'list');
    Route::post('/refdoc/save', 'savedoc');
    Route::post('/refdoc/edit', 'edit');
    Route::post('/refdoc/delete', 'delete');
});

Route::get('/logout', function () {
    if(session()->has('UserId')){
        session()->pull('UserId');
    }
    return redirect('/');
 });

Route::get('/ClearCache', function () {
    Artisan::call('route:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    return 'All cache cleared (routes, config, view, app). <a href="/">Open home</a>';
});
