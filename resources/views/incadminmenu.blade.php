@if(hasSectionMenuAccess('dashboard'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle">
        <div>Dashboard</div>
    </a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('dashboard', 'hospital_dashboard'))
        <li class="sidenav-item">
            <a href="/{{ projectUrl() }}hospital-dashboard" class="sidenav-link">
                <div>Hospital Dashboard</div>
            </a>
        </li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('master_setup'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle">
        <div>Master Setup</div>
    </a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('master_setup', 'usermaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('usermaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>User Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'treatmentmaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('treatmentmaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Treatment Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'drugs'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('drugs','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Drug Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'packagemaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('packagemaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Package Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'procedure'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('procedure','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Procedure Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'surgerynotes'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('surgerynotes','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Surgery Notes Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'pterygiummaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('pterygiummaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Pterygium Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'autorefmaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('autorefmaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Autoref Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'insurancecompanymaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('insurancecompanymaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Insurance Company Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'tpacompanymaster'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('tpacompanymaster','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>TPA Company Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'specialityclinic'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('specialityclinic','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Speciality Clinic Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'refdoc'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('refdoc/view','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Referring Doctor Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'vendors'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('vendors','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Vendor Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'youtubelinks'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('youtubelinks','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>YouTube Link Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'pdflink'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('pdflink/view','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>PDF Link Master</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'upload_pdf'))
        <li class="sidenav-item"><a href="https://hospsoft.in/pdf_files/vyawaharehosp/upload-pdf.php" target="_blank" class="sidenav-link"><div>Upload PDF File</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'dashboard_image'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('dashboardimage','600', '1000', '20', '40', '20', '40')" class="sidenav-link"><div>Dashboard Image</div></a></li>
        @endif
        @if(hasMenuItemAccess('master_setup', 'ot_scheduled_settings'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('otScheduledSettings','600', '1000', '20', '40', '20', '40')" class="sidenav-link"><div>OT Scheduled Settings</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('opd_management'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>OPD Management</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('opd_management', 'queuemanagement'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('queuemanagement','1000', '1500', '100', '40', '100', '100')" class="sidenav-link"><div>Queue Management</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'opd_appointment'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('opdAppointment','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>OPD Appointment</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'investigation_receipt'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('OpdReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Investigation Receipt</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'followup_patients'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('ViewFollowDatePt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Follow-up Patients</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'patient_opd_details'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('patientPrevSummary','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Patient OPD Details</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'patient_balance'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('patientBalance','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Patient Balance</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'update_patient_details'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('updatePatientDetails','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Update Patient Details</div></a></li>
        @endif
        @if(hasMenuItemAccess('opd_management', 'consultation_charges'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('ConsultationCharges','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Consultation Charges</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('ipd_management'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>IPD Management</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('ipd_management', 'ot_notes'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('addOtNotes','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>O.T. Notes</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ot_notes_other'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('addOtNotesOther','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>O.T. Notes Other</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ot_notes_list'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('viewOtNoteLists','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>O.T. Notes List</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'discharge_card'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('addDischargeCard','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Discharge Card</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ipd_bill'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('bill','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>IPD Bill</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ipd_receipt'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('IpdReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>IPD Receipt</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ipd_madam_receipt'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('IpdMadamReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>IPD Madam Receipt</div></a></li>
        @endif
        @if(hasMenuItemAccess('ipd_management', 'ipd_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('IpdReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>IPD Report</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('operation_theatre'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Operation Theatre</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('operation_theatre', 'ot_schedule'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('OtScheduled','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>O.T. Schedule</div></a></li>
        @endif
        @if(hasMenuItemAccess('operation_theatre', 'ot_list'))
        <li class="sidenav-item"><a href="/{{ projectUrl() }}OtList" class="sidenav-link"><div>O.T. List</div></a></li>
        @endif
        @if(hasMenuItemAccess('operation_theatre', 'ot_scheduled_list'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('viewOtSchLists','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>O.T. Scheduled List</div></a></li>
        @endif
        @if(hasMenuItemAccess('operation_theatre', 'ot_scheduled_request') && otScheduledApprovalRequired())
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('otScheduledRequest','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>OT Scheduled Request</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('iol_stock'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>IOL Stock Management</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('iol_stock', 'stock_in'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('stockIn','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Stock In</div></a></li>
        @endif
        @if(hasMenuItemAccess('iol_stock', 'stock_out'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('stockOut','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Stock Out</div></a></li>
        @endif
        @if(hasMenuItemAccess('iol_stock', 'iol_stock_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('lenseReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>IOL Stock Report</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('accounts_billing'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Accounts &amp; Billing</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('accounts_billing', 'opd_expenses'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('OpdExpense','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>OPD Expenses</div></a></li>
        @endif
        @if(hasMenuItemAccess('accounts_billing', 'other_cheque_receipt'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('OtherReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Other Cheque Receipt</div></a></li>
        @endif
        @if(hasMenuItemAccess('accounts_billing', 'vendor_bill_entry'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('addVendorReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Vendor Bill Entry</div></a></li>
        @endif
        @if(hasMenuItemAccess('accounts_billing', 'vendor_bill_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('vendorReceipt','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Vendor Bill Report</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('patient_communication'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Patient Communication</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('patient_communication', 'send_brochures'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('SendBrochures','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Send Brochures</div></a></li>
        @endif
        @if(hasMenuItemAccess('patient_communication', 'send_youtube_link'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('SendYoutubeLinks','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Send YouTube Link</div></a></li>
        @endif
        @if(hasMenuItemAccess('patient_communication', 'send_message_referring_doctor'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('msgtorefdoc/add','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Send Message to Referring Doctor</div></a></li>
        @endif
        @if(hasMenuItemAccess('patient_communication', 'patient_birthday'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('ViewPatientBirthday','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Patient Birthday</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('reports'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Reports</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('reports', 'daily_queue_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('queueReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Daily Queue Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('reports', 'average_patient_stay_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('AvgPtStay','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Average Patient Stay Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('reports', 'special_instruction_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('SpecInstReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Special Instruction Report</div></a></li>
        @endif
        @if(hasMenuItemAccess('reports', 'project_report'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('ProjectReport','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Project Report</div></a></li>
        @endif
    </ul>
</li>
@endif

@if(hasSectionMenuAccess('utilities'))
<li class="sidenav-item">
    <a href="javascript:" class="sidenav-link sidenav-toggle"><div>Utilities</div></a>
    <ul class="sidenav-menu">
        @if(hasMenuItemAccess('utilities', 'bring_back_to_queue'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('BringBackToQueue','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Bring Back to Queue</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'db_backup'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('DbBackup','600', '900', '20', '40', '20', '40')" class="sidenav-link"><div>DB Backup</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'appointment'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('Appointment','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Appointment</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'cashless'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('Cashless','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Cashless</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'clear_cache'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('ClearCache','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Clear Cache</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'update_patient_details'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('updatePatientDetails','600', '1300', '20', '40', '20', '40')" class="sidenav-link"><div>Update Patient Details</div></a></li>
        @endif
        @if(hasMenuItemAccess('utilities', 'voice_recognition'))
        <li class="sidenav-item"><a href="javascript:void()" onclick="openNewWindow('VoiceRecognitionTest','700', '1100', '20', '40', '20', '40')" class="sidenav-link"><div>Voice Recognition</div></a></li>
        @endif
    </ul>
</li>
@endif

