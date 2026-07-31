<!DOCTYPE html>
<html lang="en" class="default-style {{ userGlobalInputStyleClass() }}">

<head>
    <title>{{projectTitle()}}</title>
    <link rel="icon" type="image/x-icon" href="{{ url('assets/img/favicon.ico') }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{url('assets/fonts/roboto.css')}}" rel="stylesheet"><!-- Icon fonts -->
    <link rel="stylesheet" href="{{ url('assets/fonts/roboto.css') }}?v={{ filemtime(public_path('assets/fonts/roboto.css')) }}">
<link rel="stylesheet" href="{{ url('assets/fonts/fontawesome.css') }}?v={{ filemtime(public_path('assets/fonts/fontawesome.css')) }}">
<link rel="stylesheet" href="{{ url('assets/fonts/linearicons.css') }}?v={{ filemtime(public_path('assets/fonts/linearicons.css')) }}">

<!-- Core Styles -->
<link rel="stylesheet" href="{{ url('assets/css/bootstrap-material.css') }}?v={{ filemtime(public_path('assets/css/bootstrap-material.css')) }}">
<link rel="stylesheet" href="{{ url('assets/css/shreerang-material.css') }}?v={{ filemtime(public_path('assets/css/shreerang-material.css')) }}">

<!-- Plugins -->
<link rel="stylesheet" href="{{ url('assets/libs/toastr/toastr.css') }}?v={{ filemtime(public_path('assets/libs/toastr/toastr.css')) }}">
<link rel="stylesheet" href="{{ url('assets/libs/growl/growl.css') }}?v={{ filemtime(public_path('assets/libs/growl/growl.css')) }}">
<link rel="stylesheet" href="{{ url('assets/libs/bootstrap-select/bootstrap-select.css') }}?v={{ filemtime(public_path('assets/libs/bootstrap-select/bootstrap-select.css')) }}">
<link rel="stylesheet" href="{{ url('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.css') }}?v={{ filemtime(public_path('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.css')) }}">
<link rel="stylesheet" href="{{ url('assets/css/drawing-module.css') }}?v={{ filemtime(public_path('assets/css/drawing-module.css')) }}">

<!-- Custom Styles -->
<link rel="stylesheet" href="{{ url('jquery-ui.css') }}?v={{ filemtime(public_path('jquery-ui.css')) }}">
<link rel="stylesheet" href="{{ url('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
@include('partials.input-style')

    <style type="text/css">
    .container,
    .container-fluid {
        padding-right: 0.75rem !important;
        padding-left: 0.75rem !important;
    }

    /* Shared Save-button shape for all page action buttons */
    .opto-form-card .opto-action-btn,
    .opto-form-card .cons-footer-btn,
    .opto-form-card .btn.btn-secondary,
    #navs-wc-summary .btn,
    #modal-cons-whatsapp .cons-footer-btn,
    #modal-opto-send-to .modal-footer .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        height: 36px;
        min-height: 36px;
        padding: 0 14px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        margin: 0;
        border: none !important;
        border-radius: 6px !important;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.07), 0px 4px 5px 0px rgba(0, 0, 0, 0.05), 0px 1px 10px 0px rgba(0, 0, 0, 0.03);
        text-transform: uppercase;
        letter-spacing: 0.02em;
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.1s ease;
        cursor: pointer;
    }

    .opto-form-card .btn.btn-secondary {
        min-width: 36px;
        width: auto;
        padding: 0 10px;
        color: #fff !important;
        background-color: rgb(65, 110, 110) !important;
    }

    .opto-form-card .btn.btn-secondary:hover,
    .opto-form-card .btn.btn-secondary:focus {
        background-color: rgb(52, 90, 90) !important;
        color: #fff !important;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.15), 0px 4px 5px 0px rgba(0, 0, 0, 0.1), 0px 1px 10px 0px rgba(0, 0, 0, 0.06);
    }

    .opto-form-card .opto-action-btn,
    #navs-wc-summary .btn.btn-primary {
        color: #fff !important;
    }

    .opto-form-card .opto-action-btn:active:not(:disabled),
    .opto-form-card .cons-footer-btn:active:not(:disabled),
    .opto-form-card .btn.btn-secondary:active:not(:disabled),
    #navs-wc-summary .btn:active:not(:disabled),
    #modal-cons-whatsapp .cons-footer-btn:active:not(:disabled),
    #modal-opto-send-to .modal-footer .btn:active:not(:disabled) {
        transform: translateY(1px);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .opto-form-card .opto-action-btn:disabled,
    .opto-form-card .cons-footer-btn:disabled,
    #modal-cons-whatsapp .cons-footer-btn:disabled,
    #modal-opto-send-to .modal-footer .btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }

    .opto-action-btn i,
    .cons-footer-btn i {
        font-size: 13px;
        line-height: 1;
        flex-shrink: 0;
    }

    #navs-wc-summary .btn.btn-primary {
        background-color: rgb(79, 175, 184) !important;
    }

    #navs-wc-summary .btn.btn-primary:hover,
    #navs-wc-summary .btn.btn-primary:focus {
        background-color: rgb(62, 158, 168) !important;
        color: #fff !important;
    }

    #modal-opto-send-to .modal-footer .btn.btn-secondary {
        background-color: #6c757d !important;
        color: #fff !important;
        min-width: 90px;
    }

    #modal-opto-send-to .modal-footer .btn.btn-secondary:hover,
    #modal-opto-send-to .modal-footer .btn.btn-secondary:focus {
        background-color: #5a6268 !important;
        color: #fff !important;
    }

    #modal-opto-send-to .modal-footer .btn.btn-primary {
        background-color: rgb(79, 175, 184) !important;
        min-width: 90px;
    }

    #modal-opto-send-to .modal-footer .btn.btn-primary:hover,
    #modal-opto-send-to .modal-footer .btn.btn-primary:focus {
        background-color: rgb(62, 158, 168) !important;
        color: #fff !important;
    }

    #modal-opto-send-to .modal-footer .btn.btn-referred-out {
        background-color: rgb(65, 110, 110) !important;
        min-width: 90px;
    }

    #modal-opto-send-to .modal-footer .btn.btn-referred-out:hover,
    #modal-opto-send-to .modal-footer .btn.btn-referred-out:focus {
        background-color: rgb(52, 90, 90) !important;
        color: #fff !important;
    }

    #modal-opto-send-to .modal-footer {
        gap: 8px;
    }

    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 7px;
        position: relative;
        box-sizing: border-box;
    }

    #validation-form66 .form-row {
        align-items: stretch;
    }

    #validation-form66 .form-row > .form-group {
        display: flex;
        flex-direction: column;
    }

    #validation-form66 .form-row > .form-group > fieldset {
        flex: 1 1 auto;
        width: 100%;
    }

    #validation-form66 .form-row > .form-group > fieldset.opto-panel-stretch {
        display: flex;
        flex-direction: column;
    }

    #validation-form66 .form-row > .form-group > fieldset > .table-responsive {
        flex-shrink: 0;
    }

    #validation-form66 .opto-fieldset-body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
    }

    #validation-form66 .opto-fieldset-body > .table-responsive {
        flex: 1 1 auto;
    }

    .form-control {
        min-height: 1px;
        height: 25px;

        font-size: 17px;
    }

    .table th,
    .table td {
        padding: 0.325rem;
        font-weight: bold;
    }

    label {
        font-weight: bold;
    }

    .select {
        height: 32px;
    }

    blink {
        -webkit-animation: 1s linear infinite condemned_blink_effect;
        /* for Safari 4.0 - 8.0 */
        animation: 1s linear infinite condemned_blink_effect;
    }

    /* for Safari 4.0 - 8.0 */
    @-webkit-keyframes condemned_blink_effect {
        0% {
            visibility: hidden;
        }

        50% {
            visibility: hidden;
        }

        100% {
            visibility: visible;
        }
    }

    @keyframes condemned_blink_effect {
        0% {
            visibility: hidden;
        }

        50% {
            visibility: hidden;
        }

        100% {
            visibility: visible;
        }
    }

    .lblclass {
        color: #8b888e;
        font-weight: 400;
    }

    .txtbold {
        font-weight: 600;
    }

    .opto-tab-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        max-width: 100%;
        gap: 6px;
        padding: 0 !important;
        background: transparent;
        border: none;
        overflow: hidden;
    }

    .opto-tab-header .opto-nav-tabs {
        flex: 1 1 auto;
        margin-bottom: 0;
        min-width: 0;
    }

    .opto-nav-tabs {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 4px;
        padding: 4px 6px;
        margin: 0;
        list-style: none;
        background: linear-gradient(135deg, #ffffff 0%, #f3fafb 100%);
        border: 1px solid #c5e3e6;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(79, 175, 184, 0.1);
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .opto-nav-tabs .nav-item {
        margin: 0;
        flex: 0 1 auto;
        min-width: 0;
    }

    .opto-nav-tabs .opto-tab-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.2;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        white-space: nowrap;
        color: #416E6E;
        background: #fff;
        border: 1px solid #e3ecee;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        max-width: 100%;
    }

    .opto-nav-tabs .opto-tab-link:hover,
    .opto-nav-tabs .opto-tab-link:focus {
        color: #4FAFB8;
        background: rgba(79, 175, 184, 0.08);
        border-color: #b8dde2;
        text-decoration: none;
    }

    .opto-nav-tabs .opto-tab-link.active {
        color: #fff !important;
        background: #4FAFB8 !important;
        border-color: #4FAFB8 !important;
        box-shadow: 0 2px 6px rgba(79, 175, 184, 0.35);
    }

    .opto-nav-tabs .opto-tab-link i {
        font-size: 16px;
        line-height: 1;
        flex-shrink: 0;
        color: #4FAFB8;
    }

    .opto-nav-tabs .opto-tab-link.active i {
        color: #fff;
    }

    .opto-nav-tabs .opto-tab-link:hover i,
    .opto-nav-tabs .opto-tab-link:focus i {
        color: #4FAFB8;
    }

    .opto-nav-tabs .opto-tab-link.active:hover i,
    .opto-nav-tabs .opto-tab-link.active:focus i {
        color: #fff;
    }

    .opto-nav-tabs .opto-tab-link-info {
        color: #fff !important;
        background: rgb(65, 110, 110) !important;
        border-color: rgb(65, 110, 110) !important;
        min-width: 0;
        max-width: 130px;
        font-size: 13px;
        text-transform: none;
        letter-spacing: 0;
        padding: 6px 10px;
    }

    .opto-nav-tabs .opto-tab-link-info .opto-prev-optcons-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }

    .opto-nav-tabs .opto-tab-link-info i {
        color: #fff !important;
    }

    .opto-nav-tabs .opto-tab-link-info:hover,
    .opto-nav-tabs .opto-tab-link-info:focus {
        color: #fff !important;
        background: rgb(52, 90, 90) !important;
        border-color: rgb(52, 90, 90) !important;
    }

    .opto-nav-tabs .opto-tab-link-action:not(.active):hover {
        background: rgba(65, 110, 110, 0.08);
        border-color: #c5d5d5;
    }

    .opto-nav-tabs .opto-cashless-item {
        flex: 0 0 auto;
        margin-left: auto;
        display: flex;
        align-items: center;
    }

    .opto-cashless-label {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #c00;
        font-weight: bold;
        font-size: 12px;
        white-space: nowrap;
        padding: 5px 10px;
        min-height: 34px;
        background: #fff5f5;
        border: 1px solid #f5c2c7;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(220, 53, 69, 0.12);
    }

    .opto-cashless-label i {
        color: #dc3545;
    }

    .opto-cashless-label blink {
        color: #c00;
    }

    .opto-page-header-wrap {
        width: 100%;
        align-self: flex-start;
        overflow: hidden;
    }

    .opto-page-header-wrap.table-responsive {
        overflow-x: hidden;
        overflow-y: visible;
    }

    .opto-page-header {
        --opto-header-h: 112px;
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) 220px;
        width: 100%;
        align-items: start;
        overflow: hidden;
    }

    .opto-page-header .opto-side-logo,
    .opto-page-header .opto-side-visit {
        height: var(--opto-header-h);
        max-height: var(--opto-header-h);
        overflow: hidden;
    }

    .opto-page-header .opto-side-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dee2e6;
        background: #fff;
        padding: 2px;
    }

    .opto-page-header .opto-side-logo table {
        width: 100%;
        height: auto !important;
        margin-bottom: 0;
    }

    .opto-page-header .opto-side-logo th {
        vertical-align: middle;
        text-align: center;
        padding: 0 !important;
        background-color: transparent;
        border: none !important;
    }

    .opto-page-header .opto-side-logo img {
        width: 72px;
        height: auto;
        max-height: calc(var(--opto-header-h) - 6px);
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .opto-page-header .opto-side-visit {
        border: 1px solid #dee2e6;
        background: #fff;
        width: 100%;
    }

    .opto-page-header .opto-visit-scroll {
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        padding-right: 0;
    }

    .opto-page-header .opto-visit-scroll table {
        width: 100%;
        margin-bottom: 0;
        table-layout: auto;
        border-collapse: collapse;
    }

    .opto-page-header .opto-visit-scroll th {
        white-space: nowrap;
        padding: 3px 3px !important;
        font-weight: bold;
        vertical-align: middle;
        overflow: visible;
        text-overflow: clip;
        border: 1px solid #c5d0d0 !important;
    }

    .opto-page-header .opto-visit-scroll th.opto-visit-no {
        font-size: 13px;
        width: 1%;
        text-align: center;
        padding-left: 2px !important;
        padding-right: 2px !important;
    }

    .opto-page-header .opto-visit-scroll th.opto-visit-date {
        font-size: 11px;
        width: 1%;
        text-align: left;
        padding-left: 3px !important;
        padding-right: 4px !important;
    }

    .opto-page-header .opto-visit-scroll th.opto-visit-consult,
    .opto-page-header .opto-visit-scroll th.opto-visit-opto {
        font-size: 13px;
        width: 1%;
        text-align: center;
        font-weight: bold;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    .opto-page-header .opto-visit-scroll tbody th.opto-visit-consult,
    .opto-page-header .opto-visit-scroll tbody th.opto-visit-opto {
        color: #c00 !important;
    }

    .opto-page-header .opto-main {
        min-width: 0;
        padding-left: 0;
        overflow: hidden;
        max-width: 100%;
    }

    .opto-patient-bar {
        margin-bottom: 1px;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .opto-patient-bar-inner {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        background: linear-gradient(135deg, #ffffff 0%, #f3fafb 100%);
        border: 1px solid #c5e3e6;
        border-left: 4px solid #4FAFB8;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(79, 175, 184, 0.12);
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        box-sizing: border-box;
    }

    .opto-patient-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 40px;
        padding: 4px 10px;
        background: #fff;
        border: 1px solid #e3ecee;
        border-radius: 5px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        flex: 0 0 auto;
        min-width: 0;
    }

    .opto-patient-chip-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 4px;
        background: rgba(79, 175, 184, 0.12);
        color: #4FAFB8;
        flex-shrink: 0;
        font-size: 15px;
    }

    .opto-patient-chip-value {
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        height: auto !important;
        min-height: 0 !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        color: #2c3e50 !important;
        line-height: 1.2;
        width: auto !important;
        min-width: 0;
        max-width: 100%;
        opacity: 1 !important;
        -webkit-text-fill-color: #2c3e50;
        white-space: nowrap;
        flex-shrink: 1;
    }

    .opto-patient-chip-value:focus {
        outline: none;
        box-shadow: none !important;
    }

    .opto-patient-chip-mrd,
    .opto-patient-chip-age,
    .opto-patient-chip-gender,
    .opto-patient-chip-visit,
    .opto-patient-chip-fees {
        flex: 0 0 auto;
        padding: 2px 5px;
    }

    .opto-patient-chip-mrd .opto-patient-chip-value,
    .opto-patient-chip-age .opto-patient-chip-value,
    .opto-patient-chip-visit .opto-patient-chip-value,
    .opto-patient-chip-fees .opto-patient-chip-value {
        width: auto !important;
        flex-shrink: 0;
    }

    .opto-patient-chip-value:not(input) {
        flex-shrink: 0;
    }

    .opto-patient-chip-gender .opto-patient-chip-value {
        font-size: 15px !important;
    }

    .opto-patient-chip-name {
        flex: 0 1 auto;
        min-width: 0;
        max-width: 100%;
        overflow: hidden;
    }

    .opto-patient-name-text {
        display: inline-block;
        font-size: 16px;
        font-weight: 700;
        color: #dc3545;
        line-height: 1.2;
        text-transform: uppercase;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        min-width: 0;
        max-width: 100%;
        vertical-align: middle;
    }

    .opto-patient-chip-date,
    .opto-patient-chip-balance {
        flex: 0 0 auto;
        padding: 2px 5px;
    }

    .opto-patient-day {
        font-size: 15px;
        font-weight: 700;
        color: #28a745;
        margin-left: 2px;
        white-space: nowrap;
    }

    .opto-patient-date-text {
        font-size: 16px;
        font-weight: 700;
        color: #2c3e50;
        white-space: nowrap;
    }

    .opto-patient-balance-value {
        font-size: 16px;
        font-weight: 700;
        color: #dc3545;
        white-space: nowrap;
    }

    .container-fluid > .form-row.align-items-center {
        align-items: flex-start !important;
    }

    .opto-patient-bar .opto-patient-chip-value:disabled,
    .opto-patient-bar .opto-patient-chip-value[readonly] {
        cursor: default;
    }

    .opto-patient-day.is-sunday {
        color: #dc3545;
    }

    .opto-patient-chip-balance {
        background: #fff5f5;
        border-color: #f5c2c7;
    }

    .opto-patient-chip-balance .opto-patient-chip-icon {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
    }

    .opto-patient-chip-mrd #MrdNo,
    .opto-patient-chip-visit #VisitNo,
    .opto-patient-chip-fees #Fees {
        width: auto !important;
        min-width: 0 !important;
        flex-shrink: 0;
    }

    .opto-tabs-card {
        margin-bottom: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .opto-tabs-card > .card-body {
        padding: 6px 0 0 !important;
    }

    .opto-tabs-card .card-header {
        border-bottom: none;
        padding: 0 !important;
        margin-bottom: 0 !important;
        background: transparent;
    }

    .opto-tabs-card .nav-tabs {
        border-bottom: none;
        margin-bottom: 0 !important;
    }

    .opto-form-card {
        margin-top: 0 !important;
        border-top: none;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
    }

    .opto-form-card > .card-body {
        padding-top: 0 !important;
    }

    #cover-spin {
    position:fixed;
    width:100%;
    left:0;right:0;top:0;bottom:0;
    background-color: rgba(255,255,255,0.7);
    z-index:9999;
    display:none;
}

@-webkit-keyframes spin {
	from {-webkit-transform:rotate(0deg);}
	to {-webkit-transform:rotate(360deg);}
}

@keyframes spin {
	from {transform:rotate(0deg);}
	to {transform:rotate(360deg);}
}

#cover-spin::after {
    content:'';
    display:block;
    position:absolute;
    left:48%;top:40%;
    width:40px;height:40px;
    border-style:solid;
    border-color:rgb(79, 175, 184);
    border-top-color:transparent;
    border-width: 4px;
    border-radius:50%;
    -webkit-animation: spin .8s linear infinite;
    animation: spin .8s linear infinite;
}
    </style>
</head>

<?php 
 if(file_exists('json_files/json-file.json')){ 
    $json = file_get_contents('json_files/json-file.json');
    //Decode JSON
    $json_data = json_decode($json,true);
    $results = array();
    }

    if(file_exists('json_files/timetables_date.json')){ 
        $json2 = file_get_contents('json_files/timetables_date.json');
        //Decode JSON
        $json_data2 = json_decode($json2,true);
        $results2 = array();
        }
        

            //echo $json_data2['items'][0]['Treatment'];
        
    //$data[0]->ConfirmOpto = explode(",",$data[0]->ConfirmOpto);

    $CopyMrdno = Session::get('MrdNo');
    $CopyMrdno2 = Session::get('MrdNo2');
    
    //for opto data
    //echo $optodata;
    if (!isset($opto_data)) {
        $opto_data = json_decode($optodata, true) ?: ['items' => []];
    }
    if (empty($opto_data['items']) || !is_array($opto_data['items'])) {
        $optoRecord = \App\Models\OptoModel::where([
            'MrdNo' => $MrdNo,
            'VisitDate' => $VisitDate,
            'VisitNo' => $VisitNo,
        ])->first();
        if (!$optoRecord && !empty($OptoId)) {
            $optoRecord = \App\Models\OptoModel::find($OptoId);
        }
        $opto_data['items'] = $optoRecord ? $optoRecord->toArray() : [];
    }
    //echo $opto_data['items']['PatientName'];

    //for comsultant data
    //echo $consultdata;
    if (!isset($consult_data)) {
        $consult_data = json_decode($consultdata, true) ?: ['items' => []];
    }
    if (empty($consult_data['items']) || !is_array($consult_data['items'])) {
        $consultRecord = \App\Models\ConsultantModel::where([
            'MrdNo' => $MrdNo,
            'VisitDate' => $VisitDate,
            'VisitNo' => $VisitNo,
        ])->first();
        $consult_data['items'] = $consultRecord ? $consultRecord->toArray() : [];
    }

    //for comsultant treatment data
    //echo $consult_treatdata;
    if (!isset($consult_treat_data)) {
        $consult_treat_data = json_decode($consult_treatdata, true) ?: ['items' => []];
    }
    if (empty($consult_treat_data['items']) || !is_array($consult_treat_data['items'])) {
        $consultTreatRecord = \App\Models\ConsultantTreatmentModel::where([
            'MrdNo' => $MrdNo,
            'VisitDate' => $VisitDate,
            'VisitNo' => $VisitNo,
        ])->first();
        $consult_treat_data['items'] = $consultTreatRecord ? $consultTreatRecord->toArray() : [];
    }

    //for patient data
    //echo $ptdata;
    $pt_data = json_decode($ptdata,true);
    $pt_data['items'] = $pt_data['items'] ?? [];

    //for queue patient data
    //echo $queuedata;
    $queue_data = json_decode($queuedata,true);
    $queue_data['items'] = $queue_data['items'] ?? [];

    $__cashlessRaw = trim((string) ($queue_data['items']['Cashless'] ?? $pt_data['items']['Cashless'] ?? ''));
    $isCashless = in_array($__cashlessRaw, ['Cashless', 'Yes'], true)
        || strcasecmp($__cashlessRaw, 'cashless') === 0;

    //for visit date data
    //echo $visitlist;
    $visit_list = json_decode($visitlist,true);
    $results = array();
?>
<input type="hidden" value="{{$VisitNo}}" id="copyvisitno">
<input type="hidden" value="{{$VisitDate}}" id="copyvisitdate">
<input type="hidden" value="{{$MrdNo}}" id="copymrdno">

<body class="{{ userGlobalInputStyleClass() }}">
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">
            <div class="layout-container">
                <!-- [ Layout content ] Start -->
                <div class="container-fluid flex-grow-1">
                    <div class="form-row align-items-center">
                        <div class="table-responsive opto-page-header-wrap">
                            <div class="opto-page-header">
                            <div class="opto-side-logo">
                                <table id="report-table" class="table table-bordered table-striped mb-0">
                                        <tbody>
                                            <tr>
                                            <th>
                                <img src="{{url('VLOGO2.jpg')}}" alt="" />
                                </th>
                                </tr>
                                </tbody>
                                    </table>
                                </div>
                                <div class="opto-main">
                                    @php
                                        $headerVisitDay = date('D', strtotime($VisitDate));
                                        $headerVisitDateDisplay = date('d-m-Y', strtotime($VisitDate));
                                        $headerGenderIcon = ($pt_data['items']['Gender'] ?? '') === 'Female' ? 'fa-venus' : (($pt_data['items']['Gender'] ?? '') === 'Male' ? 'fa-mars' : 'fa-venus-mars');
                                    @endphp
                                    <div class="opto-patient-bar">
                                        <div class="opto-patient-bar-inner">
                                            <div class="opto-patient-chip opto-patient-chip-mrd" title="MRD No">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-id-card-alt"></i></span>
                                                <input type="text" id="MrdNo" class="opto-patient-chip-value" value="{{ $MrdNo }}" readonly="readonly" size="2">
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-name" title="Patient Name">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-user"></i></span>
                                                <span class="opto-patient-name-text" title="{{ strtoupper($pt_data['items']['PatientName']) }}">{{ strtoupper($pt_data['items']['PatientName']) }}</span>
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-age" title="Age">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-birthday-cake"></i></span>
                                                <span class="opto-patient-chip-value">{{ $pt_data['items']['Age'] }}</span>
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-gender" title="Gender">
                                                <span class="opto-patient-chip-icon"><i class="fas {{ $headerGenderIcon }}"></i></span>
                                                <span class="opto-patient-chip-value">{{ $pt_data['items']['Gender'] }}</span>
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-visit" title="Visit No">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-file-medical-alt"></i></span>
                                                <input type="text" class="opto-patient-chip-value" value="{{ $VisitNo }}" id="VisitNo" readonly="readonly" size="2">
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-fees" title="Fees">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-rupee-sign"></i></span>
                                                <input type="text" class="opto-patient-chip-value" value="{{ $queue_data['items']['Amount'] }}" id="Fees" size="3"
                                                    oninput="changeFees({{ $VisitNo }},'{{ $VisitDate }}',{{ $MrdNo }})"
                                                    <?php if($VisitDate != date('Y-m-d')){?> disabled <?php } else{?> disabled <?php } ?>>
                                            </div>
                                            <div class="opto-patient-chip opto-patient-chip-date" title="Visit Date">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-calendar-day"></i></span>
                                                <input type="hidden" id="VisitDate" value="{{ $VisitDate }}">
                                                <span class="opto-patient-date-text" id="VisitDateDisplay">{{ $headerVisitDateDisplay }}</span>
                                                <span class="opto-patient-day {{ $headerVisitDay == 'Sun' ? 'is-sunday' : '' }}" id="VisitDateDay">({{ $headerVisitDay }})</span>
                                            </div>
                                            @if($PtBal > 0)
                                            <div class="opto-patient-chip opto-patient-chip-balance" title="Balance">
                                                <span class="opto-patient-chip-icon"><i class="fas fa-wallet"></i></span>
                                                <span class="opto-patient-balance-value">{{ $PtBal }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                   
                                    <div class="card mb-2 opto-tabs-card">
                                        <div class="card-body">
                                            <div class="card-header opto-tab-header">
                                                <ul class="nav nav-tabs card-header-tabs nav-responsive-md opto-nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link <?php if($_GET['page'] == 'tab1'){?>active<?php } ?>"
                                                            data-toggle="tab" href="#navs-wc-home" onclick="pressTab(1)">
                                                            <i class="fas fa-eye"></i><span>Optometrist</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link <?php if($_GET['page'] == 'consult'){?>active<?php } ?>"
                                                            data-toggle="tab" href="#navs-wc-profile" onclick="pressTab(2)">
                                                            <i class="fas fa-user-md"></i><span>Consultant</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link <?php if(isset($_GET['page']) && $_GET['page'] == 'documents'){?>active<?php } ?>"
                                                            data-toggle="tab" href="#navs-wc-documents" onclick="pressTab(3)">
                                                            <i class="fas fa-paperclip"></i><span>Attach Documents</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link <?php if(isset($_GET['page']) && $_GET['page'] == 'draw'){?>active<?php } ?>"
                                                            data-toggle="tab" href="#navs-wc-draw" onclick="pressTab(4)">
                                                            <i class="fas fa-paint-brush"></i><span>Draw Image</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link opto-tab-link-action" href="javascript:void(0)"
                                                            onclick="viewSummary({{$MrdNo}})">
                                                            <i class="fas fa-file-alt"></i><span>OPD Summary</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link opto-tab-link-action" href="javascript:void(0)"
                                                            onclick="showOTnotes({{$MrdNo}})">
                                                            <i class="fas fa-procedures"></i><span>O.T. Notes</span>
                                                        </a>
                                                    </li>
                                                    {{-- O.T. Notes Other tab hidden as requested
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link opto-tab-link-action" href="javascript:void(0)"
                                                            onclick="otNotesOther()">
                                                            <i class="fas fa-notes-medical"></i><span>O.T. Notes Other</span>
                                                        </a>
                                                    </li>
                                                    --}}
                                                    <li class="nav-item">
                                                        <a class="nav-link opto-tab-link opto-tab-link-info" href="javascript:void(0)" id="prevoptcons">
                                                            <i class="fas fa-history"></i><span class="opto-prev-optcons-text"></span>
                                                        </a>
                                                    </li>
                                                    <?php if($isCashless){?>
                                                    <li class="nav-item opto-cashless-item">
                                                        <span class="opto-cashless-label"><i class="fas fa-credit-card"></i> <blink>Cashless</blink></span>
                                                    </li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                               
                                <div class="opto-side-visit">

                                    <div class="opto-visit-scroll">
                                    <table id="report-table" class="table table-bordered table-striped mb-0 opto-visit-table">
                                        <tbody>
                                        <?php foreach($visit_list['items'] as $result) {?>
                                            <tr 
                                            <?php if(date('Y-m-d') == $result['VisitDate']){?> 
                                            style="cursor: pointer;background-color: cadetblue;"
                                            <?php } else{?>
                                                style="cursor: pointer;"
                                                <?php } ?> id="VisitCol{{$result['VisitNo']}}"
                                                onclick="getVisitDetails({{$MrdNo}},{{$result['VisitNo']}},'{{$result['VisitDate']}}')">
                                                <th class="opto-visit-no">{{$result['VisitNo']}}</th>
                                                <th class="opto-visit-date">{{date('d-m-Y', strtotime($result['VisitDate']))}}</th>
                                                @php
                                                    $consultShort = trim($result['ConsultantShortName'] ?? '');
                                                    $optoShort = trim($result['OptoShortName'] ?? '');
                                                @endphp
                                                <th class="opto-visit-consult">{{ $consultShort }}</th>
                                                <th class="opto-visit-opto">{{ $optoShort }}</th>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                                
                               

                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="{{$VisitNo}}" id="PrevVal">
                    <input type="hidden" value="{{date('Y-m-d')}}" id="CurrDate">
                    <input type="hidden" value="{{ canUpdateBackDate() ? '1' : '0' }}" id="CanUpdateBackDate">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-2 opto-form-card">
                                <div class="card-body" style="padding: 1px;padding-left: 6px;padding-right: 6px">

                                    <input type="hidden" id="pageval" value="{{$_GET['page']}}">
                                    <div class="tab-content">
                                        <div class="tab-pane fade <?php if($_GET['page'] == 'tab1'){?>show active<?php }  else{}?>"
                                            id="navs-wc-home">
                                            @include('opd/incoptoform')
                                        </div><!-- Close Tab 1-->
                                        <!-- Open Tab 2 -->
                                        
                                        <div class="tab-pane fade <?php if($_GET['page'] == 'consult'){?>show active<?php } else{}?>"
                                            id="navs-wc-profile">
                                            @include('opd/incconsultantform')
                                        </div>
                                        <div class="tab-pane fade <?php if(isset($_GET['page']) && $_GET['page'] == 'documents'){?>show active<?php } ?>"
                                            id="navs-wc-documents">
                                            @include('opd/incopto-documents')
                                        </div>
                                        <div class="tab-pane fade <?php if(isset($_GET['page']) && $_GET['page'] == 'draw'){?>show active<?php } ?>"
                                            id="navs-wc-draw">
                                            @include('opd/incopto-drawing')
                                        </div>
                                        <div class="tab-pane fade" id="navs-wc-summary">
                                            <div class="col-sm-12 sub_btn"
                                                style="padding-top:10px;padding-bottom:10px;">
                                                <button class="btn btn-primary opto-action-btn" type="button"
                                                    onclick="viewSummary({{$MrdNo}})"><i class="fas fa-file-alt"></i><span class="opto-action-btn-text">View Summary</span></button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- [ Layout content ] Start -->
    <!-- [ Layout container ] End -->
    <!-- Overlay -->
    <div id="cover-spin"></div>
    <script src="{{url('assets/js/jquery-3.6.0.min.js')}}"></script>
    <script>
        (function() {
            var richEditors = [
                { hidden: 'Advice', editor: 'AdviceEditor' },
                { hidden: 'Diagnosis', editor: 'DiagnosisEditor' },
                { hidden: 'InvStName', editor: 'InvStNameEditor' },
                { hidden: 'Remark', editor: 'RemarkEditor' },
                { hidden: 'ReferTo', editor: 'ReferToEditor' }
            ];
            var savedRange = null;
            var activeEditorId = null;
            var richClipboardHtml = null;
            var richClipboardText = null;

            function richFieldByHidden(hiddenId) {
                for (var i = 0; i < richEditors.length; i++) {
                    if (richEditors[i].hidden === hiddenId) {
                        return richEditors[i];
                    }
                }
                return null;
            }

            function selectionInside(editor) {
                var sel = window.getSelection();
                if (!sel || sel.rangeCount === 0 || sel.isCollapsed) {
                    return false;
                }
                var node = sel.getRangeAt(0).commonAncestorContainer;
                if (node.nodeType === 3) {
                    node = node.parentNode;
                }
                return editor.contains(node);
            }

            function caretInside(editor) {
                var sel = window.getSelection();
                if (!sel || sel.rangeCount === 0) {
                    return false;
                }
                var node = sel.getRangeAt(0).commonAncestorContainer;
                if (node.nodeType === 3) {
                    node = node.parentNode;
                }
                return editor.contains(node);
            }

            function saveRichClipboard() {
                var sel = window.getSelection();
                if (!sel || sel.rangeCount === 0 || sel.isCollapsed) {
                    return;
                }
                var div = document.createElement('div');
                div.appendChild(sel.getRangeAt(0).cloneContents());
                richClipboardHtml = div.innerHTML;
                richClipboardText = div.textContent || '';
            }

            function pasteRichClipboard() {
                if (richClipboardHtml) {
                    document.execCommand('insertHTML', false, richClipboardHtml);
                    return true;
                }
                if (richClipboardText) {
                    document.execCommand('insertText', false, richClipboardText);
                    return true;
                }
                return false;
            }

            function showRichClipToast(message) {
                if (!message || !$.growl || !$.growl.notice) {
                    return;
                }
                var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
                $.growl.notice({
                    title: '',
                    message: message,
                    location: isRtl ? 'tl' : 'tr',
                    duration: 2000,
                    size: 'medium'
                });
            }

            function syncActiveEditorHidden() {
                var field = null;
                for (var i = 0; i < richEditors.length; i++) {
                    if (richEditors[i].editor === activeEditorId) {
                        field = richEditors[i];
                        break;
                    }
                }
                if (field) {
                    syncToHidden(field.hidden, field.editor);
                }
            }

            function looksHtml(val) {
                return /<[^>]+>/.test(val);
            }

            function syncFromHidden(hiddenId, editorId) {
                var val = $('#' + hiddenId).val() || '';
                var $editor = $('#' + editorId);
                if (looksHtml(val)) {
                    $editor.html(val);
                } else {
                    $editor.text(val);
                }
            }

            function syncToHidden(hiddenId, editorId) {
                $('#' + hiddenId).val($('#' + editorId).html());
            }

            function syncAllFromHidden() {
                richEditors.forEach(function(field) {
                    syncFromHidden(field.hidden, field.editor);
                });
            }

            function syncAllToHidden() {
                richEditors.forEach(function(field) {
                    syncToHidden(field.hidden, field.editor);
                });
            }

            window.syncAllRichEditorsToHidden = syncAllToHidden;

            window.syncRichEditorFromHidden = function(hiddenId) {
                var field = richFieldByHidden(hiddenId);
                if (field) {
                    syncFromHidden(field.hidden, field.editor);
                }
            };

            window.setRichField = function(hiddenId, val) {
                $('#' + hiddenId).val(val || '');
                window.syncRichEditorFromHidden(hiddenId);
            };

            function getTextOffsetInNode(root, container, offset) {
                var range = document.createRange();
                range.selectNodeContents(root);
                range.setEnd(container, offset);
                return range.toString().length;
            }

            function setCursorAtTextOffset(root, offset) {
                if (!root) {
                    return;
                }
                var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
                var node;
                var cum = 0;
                while ((node = walker.nextNode())) {
                    var len = node.textContent.length;
                    if (cum + len >= offset) {
                        var range = document.createRange();
                        range.setStart(node, offset - cum);
                        range.collapse(true);
                        var sel = window.getSelection();
                        sel.removeAllRanges();
                        sel.addRange(range);
                        root.focus();
                        return;
                    }
                    cum += len;
                }
                var endRange = document.createRange();
                endRange.selectNodeContents(root);
                endRange.collapse(false);
                var selEnd = window.getSelection();
                selEnd.removeAllRanges();
                selEnd.addRange(endRange);
                root.focus();
            }

            window.saveDescFieldSelection = function(hiddenId) {
                var field = richFieldByHidden(hiddenId);
                if (!field) {
                    saveTextareaCursor(hiddenId);
                    return;
                }
                syncToHidden(field.hidden, field.editor);
                var editor = document.getElementById(field.editor);
                var sel = window.getSelection();
                if (editor && sel && sel.rangeCount && caretInside(editor)) {
                    var range = sel.getRangeAt(0);
                    window.descFieldCursor = {
                        type: 'rich',
                        id: hiddenId,
                        editorId: field.editor,
                        start: getTextOffsetInNode(editor, range.startContainer, range.startOffset),
                        end: getTextOffsetInNode(editor, range.endContainer, range.endOffset)
                    };
                } else {
                    var len = (editor && editor.textContent) ? editor.textContent.length : 0;
                    window.descFieldCursor = {
                        type: 'rich',
                        id: hiddenId,
                        editorId: field.editor,
                        start: len,
                        end: len
                    };
                }
            };

            window.getDescFieldPlainText = function(hiddenId) {
                var field = richFieldByHidden(hiddenId);
                if (!field) {
                    return $('#' + hiddenId).val() || '';
                }
                syncToHidden(field.hidden, field.editor);
                var html = $('#' + hiddenId).val() || '';
                if (looksHtml(html)) {
                    return $('<div>').html(html).text();
                }
                return html;
            };

            window.setDescFieldPlainText = function(hiddenId, text, cursorPos) {
                var field = richFieldByHidden(hiddenId);
                if (!field) {
                    var el = document.getElementById(hiddenId);
                    $('#' + hiddenId).val(text);
                    if (el && typeof el.setSelectionRange === 'function') {
                        var pos = typeof cursorPos === 'number' ? cursorPos : text.length;
                        el.setSelectionRange(pos, pos);
                        el.focus();
                    }
                    return;
                }
                $('#' + hiddenId).val(text);
                $('#' + field.editor).text(text);
                if (typeof cursorPos === 'number') {
                    setCursorAtTextOffset(document.getElementById(field.editor), cursorPos);
                } else {
                    document.getElementById(field.editor).focus();
                }
            };

            window.syncAdviceFromHidden = function() {
                syncFromHidden('Advice', 'AdviceEditor');
            };
            window.syncAdviceToHidden = function() {
                syncToHidden('Advice', 'AdviceEditor');
            };
            window.setAdviceField = function(val) {
                window.setRichField('Advice', val);
            };

            function restoreSelection() {
                if (!savedRange) {
                    return;
                }
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedRange);
            }

            function applyFormat(cmd) {
                if (!activeEditorId) {
                    return;
                }
                $('#' + activeEditorId).focus();
                restoreSelection();

                if (cmd === 'bold') {
                    document.execCommand('bold', false, null);
                } else if (cmd === 'italic') {
                    document.execCommand('italic', false, null);
                } else if (cmd === 'normal') {
                    document.execCommand('removeFormat', false, null);
                } else if (cmd === 'copy') {
                    document.execCommand('copy');
                    saveRichClipboard();
                    showRichClipToast('Text copied');
                } else if (cmd === 'cut') {
                    document.execCommand('cut');
                    saveRichClipboard();
                    showRichClipToast('Text cut');
                } else if (cmd === 'paste') {
                    var pasted = false;
                    try {
                        pasted = document.execCommand('paste');
                    } catch (err) {
                        pasted = false;
                    }
                    if (!pasted) {
                        pasted = pasteRichClipboard();
                    }
                    syncActiveEditorHidden();
                    if (pasted) {
                        showRichClipToast('Text pasted');
                    } else {
                        showRichClipToast('Nothing to paste. Copy text first using the menu.');
                    }
                } else {
                    syncActiveEditorHidden();
                    $('#advice-format-menu').hide();
                    savedRange = null;
                    return;
                }

                syncActiveEditorHidden();
                $('#advice-format-menu').hide();
                savedRange = null;
                return;
            }

            function showFormatMenu(e) {
                e.preventDefault();
                e.stopPropagation();

                var editor = e.currentTarget;
                if (!editor || !caretInside(editor)) {
                    $('#advice-format-menu').hide();
                    return false;
                }

                var sel = window.getSelection();
                savedRange = sel.getRangeAt(0).cloneRange();
                activeEditorId = editor.id;

                var hasSelection = selectionInside(editor);
                $('#advice-format-menu button[data-cmd="copy"]').prop('disabled', !hasSelection);
                $('#advice-format-menu button[data-cmd="cut"]').prop('disabled', !hasSelection);
                $('#advice-format-menu button[data-cmd="bold"]').prop('disabled', !hasSelection);
                $('#advice-format-menu button[data-cmd="italic"]').prop('disabled', !hasSelection);
                $('#advice-format-menu button[data-cmd="normal"]').prop('disabled', !hasSelection);

                $('#advice-format-menu').css({
                    top: e.clientY + 'px',
                    left: e.clientX + 'px',
                    display: 'block'
                });
                return false;
            }

            $(function() {
                syncAllFromHidden();

                richEditors.forEach(function(field) {
                    $('#' + field.editor).on('input blur', function() {
                        syncToHidden(field.hidden, field.editor);
                    });
                    var editorEl = document.getElementById(field.editor);
                    if (editorEl) {
                        editorEl.addEventListener('contextmenu', showFormatMenu, true);
                        editorEl.addEventListener('copy', function() {
                            saveRichClipboard();
                        }, true);
                        editorEl.addEventListener('cut', function() {
                            saveRichClipboard();
                        }, true);
                    }
                });

                $('#advice-format-menu button').on('mousedown', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    applyFormat($(this).data('cmd'));
                });

                $(document).on('mousedown', function(e) {
                    if (!$(e.target).closest('#advice-format-menu, .advice-rich-editor').length) {
                        $('#advice-format-menu').hide();
                    }
                });

                $('#validation-form55').on('submit', function() {
                    syncAllToHidden();
                });
            });
        })();
    </script>
    @include('masters/inccommonmodal')
    @include('masters/inccommonmodal2')
    @include('masters/incdrugmodal')
    @include('masters/incspecinstmodal')
    @include('masters/incspecclinicmodal')
    <div class="layout-overlay layout-sidenav-toggle"></div><!-- [ Layout wrapper] End -->
    <!-- Modal -->

    <script src="{{ url('assets/js/bootstrap.js') }}?v={{ filemtime(public_path('assets/js/bootstrap.js')) }}"></script>
<script src="{{ url('assets/js/sidenav.js') }}?v={{ filemtime(public_path('assets/js/sidenav.js')) }}"></script>
<script src="{{ url('assets/js/layout-helpers.js') }}?v={{ filemtime(public_path('assets/js/layout-helpers.js')) }}"></script>
<script src="{{ url('assets/js/material-ripple.js') }}?v={{ filemtime(public_path('assets/js/material-ripple.js')) }}"></script>

<!-- Plugins -->
<script src="{{ url('assets/libs/perfect-scrollbar/perfect-scrollbar.js') }}?v={{ filemtime(public_path('assets/libs/perfect-scrollbar/perfect-scrollbar.js')) }}"></script>
<script src="{{ url('assets/libs/growl/growl.js') }}?v={{ filemtime(public_path('assets/libs/growl/growl.js')) }}"></script>
<script src="{{ url('assets/libs/toastr/toastr.js') }}?v={{ filemtime(public_path('assets/libs/toastr/toastr.js')) }}"></script>
<script src="{{ url('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.js') }}?v={{ filemtime(public_path('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.js')) }}"></script>

<!-- Drawing module (Fabric.js + jsPDF) -->
<script src="https://cdn.jsdelivr.net/npm/fabric@5.3.0/dist/fabric.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="{{ url('assets/js/drawing-module.js') }}?v={{ filemtime(public_path('assets/js/drawing-module.js')) }}"></script>

<!-- Validation -->
<script src="{{ url('assets/libs/validate/validate.js') }}?v={{ filemtime(public_path('assets/libs/validate/validate.js')) }}"></script>
<script src="{{ url('assets/js/pages/forms_validation.js') }}?v={{ filemtime(public_path('assets/js/pages/forms_validation.js')) }}"></script>

<!-- Demo (remove if not needed in production) -->
<script src="{{ url('assets/js/demo.js') }}?v={{ filemtime(public_path('assets/js/demo.js')) }}"></script>

    <script>
        function sendYoutubeLink(){
            var YoutubeLink = $('#YoutubeLink').val();
            var WhatsappNo = $('#WhatsappNo').val();
            var PatientName = $('#PatientName').val();
            $.ajax({
            url: "{{ url('sendYoutubeLink') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                YoutubeLink:YoutubeLink,
                WhatsappNo:WhatsappNo,
                PatientName:PatientName
            },
            beforeSend: function() {
                $('#sendlinkbtn').attr('disabled', 'disabled');
                $('#sendlinkbtn .cons-btn-text').text('Sending...');
            },
            success: function(data) {
                $('#sendlinkbtn').attr('disabled', false);
                $('#sendlinkbtn .cons-btn-text').text('Send');
                $('#modal-cons-whatsapp').modal('hide');
            }
        });
        }
        function addNewSpClinic() {
        $('#Spaction').val('Save');
        $('#Spid').val('');
        $('#SpClinicName').val('');
        $('#SpName').val('');
        $('#drugbtn').text("Save");
        $('#specclinictitle').html(
            "Add <span class='font-weight-light'>Specility Clinic</span>");
            spec_clinic_lists();

    }

    function spec_clinic_lists() {
        $.ajax({
            url: "{{ url('viewSpecialityClinicList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#speccliniccustresult').html(data);
            }
        });
    }

    function cliniclists() {
        $.ajax({
            url: "{{ url('getSpecClinic') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#ClinicName').html(data);
            }
        });
    }

  

    function saveSpecialityClinic() {
        var SpClinicName = $('#SpClinicName').val();
        var SpName = $('#SpName').val();
        var action = $('#Spaction').val();
        var id = $('#Spid').val();
        $.ajax({
            url: "{{ url('saveSpecialityClinic') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                ClinicName: SpClinicName,
                Name: SpName,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#specclinicbtn').attr('disabled', 'disabled');
                $('#specclinicbtn').text('Please Wait...');
            },
            success: function(data) {
                cliniclists();
                $('#ClinicName').attr("selected",true).val('');
                $('#SpecDocName').attr("selected",true).val('');
                $('#modal-report-spec').modal('hide');
                $('#Spaction').val('Save');
                $('#Spid').val('');
                $('#specclinicbtn').attr('disabled', false);
                $('#specclinicbtn').text('Submit');
                

            }
        });
    }

        function getSpecConsultant(val) {
        $.ajax({
            url: "{{ url('getSpecConsultant') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val:val
            },
            success: function(data) {
                //console.log(data);
                $('#SpecDocName').html(data);
            }
        });
    }

        function getTreatmentList(){
        var query = $('#Treatment').val();
            var len = query.length;
            if(len > 0){
            if (query != '') {
                $.ajax({
                    url: "{{ url('fetchData') }}",
                    method: "POST",
                    data: {
                        query: query,
                        _token: '{{csrf_token()}}'
                    },
                    success: function(data) {
                        //console.log(data);
                        $('#TreatmentList').fadeIn();
                        $('#TreatmentList').html(data);
                    }
                });
            }
        }
        else{
            $('#TreatmentList').fadeOut();
            getRecords(query);
        }
        
    }
   

    function dlRestoreValue(i) {

        let t = $('#' + i);
        if (t.val() === '') {

            if (t.attr('org-placeholder') !== t.attr('placeholder')) {
                t.val(t.attr('placeholder'));
            }

            t.attr('placeholder', '');
            if (t.val() === '') {
                t.attr('placeholder', t.attr('org-placeholder'));
            }

        }

    }

    function dlShowAllOnArrowClick(i) {

        $('#' + i)
            .on('click', function(e) {

                let t = $(this);
                if ((t.width() - (e.clientX - t.offset().left)) < 14) {
                    if (t.val() !== "") {
                        t.attr('placeholder', t.val());
                        t.val('');
                    }
                } else {
                    dlRestoreValue(i)
                }
            })

            .on('mouseleave', function() {
                dlRestoreValue(this.id);
            })


            .on('mouseenter', function() {
                if (!$(this).is("[org-placeholder]")) $(this).attr('org-placeholder', $(this).attr('placeholder'));
            })

    }
    dlShowAllOnArrowClick('ReOcMov');
    dlShowAllOnArrowClick('LeOcMov');
    dlShowAllOnArrowClick('ReLids');
    dlShowAllOnArrowClick('LeLids');
    dlShowAllOnArrowClick('ReConj');
    dlShowAllOnArrowClick('LeConj');
    dlShowAllOnArrowClick('ReCornea');
    dlShowAllOnArrowClick('LeCornea');
    dlShowAllOnArrowClick('ReCorneaRemark');
    dlShowAllOnArrowClick('ReAntChamber');
    dlShowAllOnArrowClick('LeAntChamber');
    dlShowAllOnArrowClick('ReIris');
    dlShowAllOnArrowClick('LeIris');
    dlShowAllOnArrowClick('RePupil');
    dlShowAllOnArrowClick('LePupil');
    dlShowAllOnArrowClick('ReLens');
    dlShowAllOnArrowClick('LeLens');
    dlShowAllOnArrowClick('ReLens2');
    dlShowAllOnArrowClick('LeLens2');
    dlShowAllOnArrowClick('ReNlp');
    dlShowAllOnArrowClick('LeNlp');



    function getDialated() {
        if ($('#Dialated').prop('checked') == true) {
            $('#ConsDialated').val(1).prop('checked', true);
            $('#Dialated').val(1).prop('checked', true);
        } else {
            $('#Dialated').val(0).prop('checked', false);
            $('#ConsDialated').val(0).prop('checked', false);
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDiaEye').val('BE').attr("selected", true);
        }
    }

    function getConsDialated() {
        if ($('#ConsDialated').prop('checked') == true) {
            $('#ConsDialated').val(1).prop('checked', true);
            $('#Dialated').val(1).prop('checked', true);
        } else {
            $('#Dialated').val(0).prop('checked', false);
            $('#ConsDialated').val(0).prop('checked', false);
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDiaEye').val('BE').attr("selected", true);
        }
    }

    function getDiaEye(val) {
        if (val === '' || val === null || val === undefined) {
            if ($('#ConsDiaEye option[value=""]').length) {
                $('#ConsDiaEye').val('').attr("selected", true);
            }
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDialated').prop('checked', false);
            $('#Dialated').prop('checked', false);
        } else {
            $('#DiaEye').val(val).attr("selected", true);
            $('#ConsDiaEye').val(val).attr("selected", true);
            $('#ConsDialated').prop('checked', true);
            $('#Dialated').prop('checked', true);
        }
    }

    function showOTnotes(mrdno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdOtNotesReport/' + mrdno, 'popUpWindow3',
                'height=1000,width=900,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }
    function getPrevOptoCons(mrdno,visitdate){
        $.ajax({
            url: "{{ url('getPrevOptoCons') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitdate:visitdate
            },
            success: function(data) {
                //console.log(data);
                $('#prevoptcons .opto-prev-optcons-text').html(data);
            }
        });
    }
    function getOptoVisitDetails(mrdno, visitno, visitdate, onComplete) {
        getPrevOptoCons(mrdno,visitdate);
        var CurrDate = $('#CurrDate').val();
        $.ajax({
            url: "{{ url('getVisitDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno,
                visitdate: visitdate
            },
            success: function(data) {
                //console.log(data);
                //console.log(data['items'].id);
                //var res = JSON.parse(data);
                //var result = res.items;
                var result = data['items'];
                $('#id').val(result.id)
                $('#VisitNo').val(result.VisitNo)
                $('#VisitDate').val(result.VisitDate)
                updateVisitDateDisplay(result.VisitDate)
                $('#OptVisitNo').val(result.VisitNo)
                $('#OptVisitDate').val(result.VisitDate)
                $('#ConsVisitNo').val(result.VisitNo)
                $('#ConsVisitDate').val(result.VisitDate)
                $('#RefBy').val(result.RefBy);
                $('#ConfirmConsult').val(result.ConfirmConsult).attr("selected", true);
                $("#ConfirmOpto").val(result.ConfirmOpto).attr("selected", true);
                $('#Complaint1').val(result.Complaint1);
                $('#CompDays1').val(result.CompDays1).attr("selected", true);
                $('#CompEyes1').val(result.CompEyes1).attr("selected", true);
                $('#Complaint2').val(result.Complaint2);
                $('#CompDays2').val(result.CompDays2).attr("selected", true);
                $('#CompEyes2').val(result.CompEyes2).attr("selected", true);
                $('#Complaint3').val(result.Complaint3);
                $('#CompDays3').val(result.CompDays3).attr("selected", true);
                $('#CompEyes3').val(result.CompEyes3).attr("selected", true);
                $('#PastHistory').val(result.PastHistory);
                $('#SrSphRe').val(result.SrSphRe);
                $('#SrCylRe').val(result.SrCylRe);
                $('#SrAxisRe').val(result.SrAxisRe);
                $('#SrNearAddRe').val(result.SrNearAddRe);
                $('#SrVaGlassRe').val(result.SrVaGlassRe);
                $('#SrNvRe').val(result.SrNvRe);
                $('#SrSphLe').val(result.SrSphLe);
                $('#SrCylLe').val(result.SrCylLe);
                $('#SrAxisLe').val(result.SrAxisLe);
                $('#SrNearAddLe').val(result.SrNearAddLe);
                $('#SrVaGlassLe').val(result.SrVaGlassLe);
                $('#SrNvLe').val(result.SrNvLe);
                $('#GlassType').val(result.GlassType);
                $('#Uses').val(result.Uses);
                $('#Remarks').val(result.Remarks);
                $('#VaRe').val(result.VaRe);
                $('#VaReNear').val(result.VaReNear);
                $('#VaPhRe').val(result.VaPhRe);
                $('#OgRe').val(result.OgRe);
                $('#VaLe').val(result.VaLe);
                $('#VaLeNear').val(result.VaLeNear);
                $('#VaPhLe').val(result.VaPhLe);
                $('#OgLe').val(result.OgLe);
                $('#PgSphRe').val(result.PgSphRe);
                $('#PgCylRe').val(result.PgCylRe);
                $('#PgCylRe').val(result.PgCylRe);
                $("input[name='PgAxisRe']").val(result.PgAxisRe);
                $('#PgNearAddRe').val(result.PgNearAddRe);
                $('#PgSphLe').val(result.PgSphLe);
                $('#PgCylLe').val(result.PgCylLe);
                $('#PgNearAddLe').val(result.PgNearAddLe);
                $("input[name='PgAxisLe']").val(result.PgAxisLe);
                $('#ColorVision').val(result.ColorVision);
                $("input[name='IopNctRe']").val(result.IopNctRe);
                $("input[name='IopNctLe']").val(result.IopNctLe);
                $("input[name='IopAtRe']").val(result.IopAtRe);
                $("input[name='IopAtLe']").val(result.IopAtLe);
                $("input[name='RefSphRe']").val(result.RefSphRe);
                $("input[name='RefCylRe']").val(result.RefCylRe);
                $("input[name='RefAxisRe']").val(result.RefAxisRe);
                $('#AutorefId').val(result.AutorefId);
                $("input[name='AutorefSphRe']").val(result.AutorefSphRe);
                $("input[name='AutorefCylRe']").val(result.AutorefCylRe);
                $("input[name='AutorefAxisRe']").val(result.AutorefAxisRe);
                $("input[name='AutorefSphLe']").val(result.AutorefSphLe);
                $("input[name='AutorefCylLe']").val(result.AutorefCylLe);
                $("input[name='AutorefAxisLe']").val(result.AutorefAxisLe);
                $("input[name='RefSphLe']").val(result.RefSphLe);
                $("input[name='RefCylLe']").val(result.RefCylLe);
                $("input[name='RefAxisLe']").val(result.RefAxisLe);
                updateAutorefPgDatalists();
                if (result.ChkDm == 'DM') {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', true);
                } else {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', false);
                }

                if (result.ChkHt == 'HT') {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', true);
                } else {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', false);
                }

                if (result.ChkCad == 'C.A.D') {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', true);
                } else {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', false);
                }

                if (result.ChkProst == 'Prost.') {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', true);
                } else {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', false);
                }

                if (result.ChkCopd == 'COPD') {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', true);
                } else {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', false);
                }

                if (result.ChkOther == 'Other') {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', true);
                } else {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', false);
                }
                $('#dmtext').val(result.DmFrom);
                $('#dmtext2').val(result.HtFrom);
                $('#dmtext3').val(result.ProstFrom);
                $('#dmtext4').val(result.CopdFrom);
                $('#dmtext5').val(result.CadFrom);
                $('#dmtext6').val(result.OtherFrom);

                $('#DmPeriod').val(result.DmPeriod).attr('selected', true);
                $('#HtPeriod').val(result.HtPeriod).attr('selected', true);
                $('#CadPeriod').val(result.CadPeriod).attr('selected', true);
                $('#ProstPeriod').val(result.ProstPeriod).attr('selected', true);
                $('#CopdPeriod').val(result.CopdPeriod).attr('selected', true);
                $('#OtherPeriod').val(result.OtherPeriod).attr('selected', true);
                $('#AllergyHistory').val(result.AllergyHistory);
                $('#MedicalHistory').val(result.MedicalHistory);
                $('#convare').html(result.SrVaGlassRe)
                $('#convale').html(result.SrVaGlassLe)
                $('#connvre').html(result.IopNctRe)
                $('#connvle').html(result.IopNctLe)
                $('#IopAtRe2').val(result.IopAtRe2);
                $('#IopAtLe2').val(result.IopAtLe2);
                applyBackDateUi(visitdate);
            },
            complete: function() {
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            }
        });
    }

    function getConsultVisitDetails(mrdno, visitno, visitdate, onComplete) {
        getPrevOptoCons(mrdno,visitdate);
        var CurrDate = $('#CurrDate').val();
        $.ajax({
            url: "{{ url('getConsultVisitDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno,
                visitdate: visitdate
            },
            success: function(data) {
                //console.log(data);

                 var res = JSON.parse(data);
                 //console.log(res);
                 var result = res['result']['items'];
                 var result2 = res['result2']['items'];
                 //console.log(result.id);
                 
                $('#consid').val(result.id)
                $('#VisitNo').val(result.VisitNo)
                $('#VisitDate').val(result.VisitDate)
                updateVisitDateDisplay(result.VisitDate)
                $('#OptVisitNo').val(result.VisitNo)
                $('#OptVisitDate').val(result.VisitDate)
                $('#ConsVisitNo').val(result.VisitNo)
                $('#ConsVisitDate').val(result.VisitDate)
                $('#ReOcMov').val(result.ReOcMov);
                $('#LeOcMov').val(result.LeOcMov);
                $('#OrbitalRe').val(result.OrbitalRe);
                $('#OrbitalLe').val(result.OrbitalLe);
                $('#ReLids').val(result.ReLids);
                $('#LeLids').val(result.LeLids);
                $('#ReConj').val(result.ReConj);
                $('#LeConj').val(result.LeConj);
                $('#ReCornea').val(result.ReCornea);
                $('#LeCornea').val(result.LeCornea);
                $('#ReCorneaRemark').val(result.ReCorneaRemark);
                $('#LeCorneaRemark').val(result.LeCorneaRemark);
                $('#ReAntChamber').val(result.ReAntChamber);
                $('#LeAntChamber').val(result.LeAntChamber);
                $('#ReIris').val(result.ReIris);
                $('#LeIris').val(result.LeIris);
                $('#RePupil').val(result.RePupil);
                $('#LePupil').val(result.LePupil);
                $('#ReLens').val(result.ReLens);
                $('#LeLens').val(result.LeLens);
                $('#ReLens2').val(result.ReLens2);
                $('#LeLens2').val(result.LeLens2);
                $('#ReNlp').val(result.ReNlp);
                $('#LeNlp').val(result.LeNlp);
                $('#CouncRemark').val(result.CouncRemark);
                $('#ReMedia').val(result.ReMedia);
                $('#LeMedia').val(result.LeMedia);
                $('#ReOptDisc').val(result.ReOptDisc);
                $('#LeOptDisc').val(result.LeOptDisc);
                $('#FundusRemark').val(result.FundusRemark);
                $("input[name='AlRe']").val(result.AlRe);
                $("input[name='AlLe']").val(result.AlLe);
                $("input[name='WtwRe']").val(result.WtwRe);
                $("input[name='WtwLe']").val(result.WtwLe);
                $("input[name='IOL1']").val(result.IOL1);
                $("input[name='IOL2']").val(result.IOL2);
                $("input[name='IOL4']").val(result.IOL4);
                $("input[name='IOL3']").val(result.IOL3);
                $("input[name='IOL5']").val(result.IOL5);
                $("input[name='IOL6']").val(result.IOL6);
                if (typeof setRichField === 'function') {
                    setRichField('Diagnosis', result.Diagnosis);
                    setRichField('Advice', result.Advice);
                    setRichField('Remark', result.Remark);
                    setRichField('ReferTo', result.ReferTo);
                    setRichField('InvStName', result.InvStName);
                } else {
                    $("#Diagnosis").val(result.Diagnosis);
                    $("#Advice").val(result.Advice);
                    $("#Remark").val(result.Remark);
                    $("#ReferTo").val(result.ReferTo);
                    $('#InvStName').val(result.InvStName);
                }
                $("#BP").val(result.BP);

                $("#Treatment").val(result2.Treatment);
                if (result2.TreatChk1 == 1) {
                    $("#TreatChk1").val(1).attr('checked', true);
                } else {
                    $("#TreatChk1").val(0).attr('checked', false);
                }
                $("#TreatName1").val(result2.TreatName1);
                $("#TreatType1").val(result2.TreatType1).attr('selected', true);
                $("#TreatDose1").val(result2.TreatDose1).attr('selected', true);
                $("#TreatFreq1").val(result2.TreatFreq1).attr('selected', true);
                $("#TreatDur1").val(result2.TreatDur1).attr('selected', true);
                $("#TreatEye1").val(result2.TreatEye1).attr('selected', true);

                if (result2.TreatChk2 == 1) {
                    $("#TreatChk2").val(1).attr('checked', true);
                } else {
                    $("#TreatChk2").val(0).attr('checked', false);
                }
                $("#TreatName2").val(result2.TreatName2);
                $("#TreatType2").val(result2.TreatType2).attr('selected', true);
                $("#TreatDose2").val(result2.TreatDose2).attr('selected', true);
                $("#TreatFreq2").val(result2.TreatFreq2).attr('selected', true);
                $("#TreatDur2").val(result2.TreatDur2).attr('selected', true);
                $("#TreatEye2").val(result2.TreatEye2).attr('selected', true);

                if (result2.TreatChk3 == 1) {
                    $("#TreatChk3").val(1).attr('checked', true);
                } else {
                    $("#TreatChk3").val(0).attr('checked', false);
                }
                $("#TreatName3").val(result2.TreatName3);
                $("#TreatType3").val(result2.TreatType3).attr('selected', true);
                $("#TreatDose3").val(result2.TreatDose3).attr('selected', true);
                $("#TreatFreq3").val(result2.TreatFreq3).attr('selected', true);
                $("#TreatDur3").val(result2.TreatDur3).attr('selected', true);
                $("#TreatEye3").val(result2.TreatEye3).attr('selected', true);

                if (result2.TreatChk4 == 1) {
                    $("#TreatChk4").val(1).attr('checked', true);
                } else {
                    $("#TreatChk4").val(0).attr('checked', false);
                }
                $("#TreatName4").val(result2.TreatName4);
                $("#TreatType4").val(result2.TreatType4).attr('selected', true);
                $("#TreatDose4").val(result2.TreatDose4).attr('selected', true);
                $("#TreatFreq4").val(result2.TreatFreq4).attr('selected', true);
                $("#TreatDur4").val(result2.TreatDur4).attr('selected', true);
                $("#TreatEye4").val(result2.TreatEye4).attr('selected', true);

                if (result2.TreatChk5 == 1) {
                    $("#TreatChk5").val(1).attr('checked', true);
                } else {
                    $("#TreatChk5").val(0).attr('checked', false);
                }
                $("#TreatName5").val(result2.TreatName5);
                $("#TreatType5").val(result2.TreatType5).attr('selected', true);
                $("#TreatDose5").val(result2.TreatDose5).attr('selected', true);
                $("#TreatFreq5").val(result2.TreatFreq5).attr('selected', true);
                $("#TreatDur5").val(result2.TreatDur5).attr('selected', true);
                $("#TreatEye5").val(result2.TreatEye5).attr('selected', true);

                if (result2.TreatChk6 == 1) {
                    $("#TreatChk6").val(1).attr('checked', true);
                } else {
                    $("#TreatChk6").val(0).attr('checked', false);
                }
                $("#TreatName6").val(result2.TreatName6);
                $("#TreatType6").val(result2.TreatType6).attr('selected', true);
                $("#TreatDose6").val(result2.TreatDose6).attr('selected', true);
                $("#TreatFreq6").val(result2.TreatFreq6).attr('selected', true);
                $("#TreatDur6").val(result2.TreatDur6).attr('selected', true);
                $("#TreatEye6").val(result2.TreatEye6).attr('selected', true);

                if (result2.TreatChk7 == 1) {
                    $("#TreatChk7").val(1).attr('checked', true);
                } else {
                    $("#TreatChk7").val(0).attr('checked', false);
                }
                $("#TreatName7").val(result2.TreatName7);
                $("#TreatType7").val(result2.TreatType7).attr('selected', true);
                $("#TreatDose7").val(result2.TreatDose7).attr('selected', true);
                $("#TreatFreq7").val(result2.TreatFreq7).attr('selected', true);
                $("#TreatDur7").val(result2.TreatDur7).attr('selected', true);
                $("#TreatEye7").val(result2.TreatEye7).attr('selected', true);

                if (result2.TreatChk8 == 1) {
                    $("#TreatChk8").val(1).attr('checked', true);
                } else {
                    $("#TreatChk8").val(0).attr('checked', false);
                }
                $("#TreatName8").val(result2.TreatName8);
                $("#TreatType8").val(result2.TreatType8).attr('selected', true);
                $("#TreatDose8").val(result2.TreatDose8).attr('selected', true);
                $("#TreatFreq8").val(result2.TreatFreq8).attr('selected', true);
                $("#TreatDur8").val(result2.TreatDur8).attr('selected', true);
                $("#TreatEye8").val(result2.TreatEye8).attr('selected', true);

                if (result2.TreatChk9 == 1) {
                    $("#TreatChk9").val(1).attr('checked', true);
                } else {
                    $("#TreatChk9").val(0).attr('checked', false);
                }
                $("#TreatName9").val(result2.TreatName9);
                $("#TreatType9").val(result2.TreatType9).attr('selected', true);
                $("#TreatDose9").val(result2.TreatDose9).attr('selected', true);
                $("#TreatFreq9").val(result2.TreatFreq9).attr('selected', true);
                $("#TreatDur9").val(result2.TreatDur9).attr('selected', true);
                $("#TreatEye9").val(result2.TreatEye9).attr('selected', true);

                if (result2.TreatChk10 == 1) {
                    $("#TreatChk10").val(1).attr('checked', true);
                } else {
                    $("#TreatChk10").val(0).attr('checked', false);
                }
                $("#TreatName10").val(result2.TreatName10);
                $("#TreatType10").val(result2.TreatType10).attr('selected', true);
                $("#TreatDose10").val(result2.TreatDose10).attr('selected', true);
                $("#TreatFreq10").val(result2.TreatFreq10).attr('selected', true);
                $("#TreatDur10").val(result2.TreatDur10).attr('selected', true);
                $("#TreatEye10").val(result2.TreatEye10).attr('selected', true);
                applyBackDateUi(visitdate);
           
            },
            complete: function() {
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            }
        });
    }

    function getVisitDetails(mrdno, visitno, visitdate) {
        //alert(visitno);alert(visitdate);
        var PrevVal = $('#PrevVal').val();
        //alert(PrevVal);
        $('#VisitCol' + PrevVal).css("background-color", "");
        $('#copymrdno').val(mrdno);
        $('#copyvisitno').val(visitno);
        $('#copyvisitdate').val(visitdate);
        $('#PrevVal').val(visitno);
        $('#VisitCol' + visitno).css("background-color", "cadetblue");
        var pageval = $('#pageval').val();
        $('#cover-spin').show(0);
        var visitLoadPending = 3;
        function visitLoadDone() {
            visitLoadPending--;
            if (visitLoadPending <= 0) {
                $('#cover-spin').hide(0);
            }
        }
        getOptoVisitDetails(mrdno, visitno, visitdate, visitLoadDone);
        getConsultVisitDetails(mrdno, visitno, visitdate, visitLoadDone);
        loadVisitDocuments(mrdno, visitno, visitdate, visitLoadDone);
    }

    function corrRef(orgval, crval) {
        var val = $('#' + orgval).val();
        $('#' + crval).val(val);
    }

    function otNotes() {
        var MrdNo = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}addOtNotes2/' + MrdNo, 'otnotes',
                'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
            );
        }, 1);
    }

    function otNotesOther() {
        var MrdNo = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}addOtNotesOther2/' + MrdNo, 'otnotesother',
                'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
            );
        }, 1);
    }



    function treatcheck(val) {
        if ($('#' + val).prop('checked') == true) {
            $('#' + val).val(1);
        } else {
            $('#' + val).val(0);
        }
    }

    function addNewDrug() {
        $('#drugaction').val('Save');
        $('#drugid').val('');
        $('#DrugName').val('');
        $('#DrugType').val('').attr("selected", true);
        $('#DrugDose').val('').attr("selected", true);
        $('#DrugFreq').val('').attr("selected", true);
        $('#drugbtn').text("Save");
        $('#drugtitle').html(
            "Add <span class='font-weight-light'>Drug</span>");
        procedure_lists();

    }

    function procedure_lists() {
        $.ajax({
            url: "{{ url('viewDrugList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#drugcustresult').html(data);
            }
        });
    }

    function drugList() {
        $.ajax({
            url: "{{ url('saveDrugList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                $('.treatments').html(data);

            }
        });
    }

    function saveDrug() {
        var Type = $('#DrugType').val();
        var Name = $('#DrugName').val();
        var Dose = $('#DrugDose').val();
        var Freq = $('#DrugFreq').val();
        var MrdNo = $('#MrdNo').val();
        var VisitDate = $('#VisitDate').val();
        var VisitNo = $('#VisitNo').val();
        var action = $('#drugaction').val();
        var id = $('#drugid').val();
        $.ajax({
            url: "{{ url('saveDrug') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: Type,
                Name: Name,
                Dose: Dose,
                Freq: Freq,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#drugbtn').attr('disabled', 'disabled');
                $('#drugbtn').text('Please Wait...');
            },
            success: function(data) {

                $('#modal-report656').modal('hide');
                $('#drugaction').val('Save');
                $('#drugid').val('');
                $('#drugbtn').attr('disabled', false);
                $('#drugbtn').text('Submit');
                drugList();
                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";  

            }
        });
    }


    function addNewSpecInst(idval, type) {
        $('#specinstaction').val('Save');
        $('#specinstid').val('');
        $('#SpecInstName').val('');
        $('#SpecInstDetails').val('');
        $('#specinstcmbid').val(idval);
        $('#SpecInstType').val(type).attr("selecetd", true);
        $('#specinstbtn').text("Save");
        $('#specinsttitle').html(
            "Add <span class='font-weight-light'>New</span>");
        specinstlists(idval, type);

    }

    function specinstlists(idval, type) {
        $.ajax({
            url: "{{ url('viewSpecInstList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: type
            },
            success: function(data) {
                //console.log(data);
                $('#specinstcustresult').html(data);
            }
        });
    }

    function specInst_List() {
        var idval = $('#specinstcmbid').val();
        var Type = $('#SpecInstType').val();
        $.ajax({
            url: "{{ url('saveSpecInstList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: Type
            },
            success: function(data) {
                $('#' + idval).html(data);

            }
        });
    }

    function saveSpecInst() {
        var SpecInstName = $('#SpecInstName').val();
        var SpecInstDetails = $('#SpecInstDetails').val();
        var SpecInstType = $('#SpecInstType').val();
        var action = $('#specinstaction').val();
        var id = $('#specinstid').val();
        $.ajax({
            url: "{{ url('saveSpecInst') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                SpecInstName: SpecInstName,
                SpecInstDetails: SpecInstDetails,
                SpecInstType: SpecInstType,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#specinstbtn').attr('disabled', 'disabled');
                $('#specinstbtn').text('Please Wait...');
            },
            success: function(data) {

                $('#modal-report-inst').modal('hide');
                $('#specinstaction').val('Save');
                $('#specinstid').val('');
                $('#specinstbtn').attr('disabled', false);
                $('#specinstbtn').text('Submit');
                specInst_List();

                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";  

            }
        });
    }


    function getSpecInstDetails(val, detailsid) {
        if (val == '') {
            if (typeof setRichField === 'function') {
                setRichField(detailsid, '');
            } else {
                $('#' + detailsid).val('');
            }
            return;
        }
        $.ajax({
            url: "{{ url('getSpecInstDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },

            success: function(data) {
                if (typeof setRichField === 'function' && richFieldUsesEditor(detailsid)) {
                    setRichField(detailsid, data);
                } else if (val != '') {
                    $('#' + detailsid).val(data);
                } else {
                    $('#' + detailsid).val('');
                }

            }
        });
    }

    function richFieldUsesEditor(detailsid) {
        return ['Advice', 'Diagnosis', 'InvStName', 'Remark', 'ReferTo'].indexOf(detailsid) !== -1;
    }

    function changeFees(visitno, visitdate, mrdno) {
        var Fees = $('#Fees').val();
        $.ajax({
            url: "{{ url('changeFees') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                visitno: visitno,
                visitdate: visitdate,
                mrdno: mrdno,
                Fees: Fees
            },

            success: function(data) {


            }
        });
    }

    function getLocalDayName(dateStr) {
        if (!dateStr) {
            return '';
        }
        var parts = dateStr.split('-');
        if (parts.length < 3) {
            return '';
        }
        var dt = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][dt.getDay()];
    }

    function updateVisitDateDisplay(dateStr) {
        if (!dateStr) {
            return;
        }
        var parts = dateStr.split('-');
        if (parts.length < 3) {
            return;
        }
        var display = parts[2].padStart(2, '0') + '-' + parts[1].padStart(2, '0') + '-' + parts[0];
        var dayName = getLocalDayName(dateStr);
        $('#VisitDateDisplay').text(display);
        $('#VisitDateDay').text('(' + dayName + ')');
        if (dayName === 'Sun') {
            $('#VisitDateDay').addClass('is-sunday');
        } else {
            $('#VisitDateDay').removeClass('is-sunday');
        }
    }

    function updateOnDateLabel(dayname, dravail_status) {
        if (dayname == 'Sun') {
            $('#OnDateRequired').hide();
            $('#OnDateDay').removeClass('cons-on-date-day-normal').addClass('text-danger').text(' (' + dayname + ')').show();
            $('#sundayerrormsg').hide().html('');
            $('#alldaymsg2').html('');
        } else {
            $('#OnDateRequired').show();
            $('#OnDateDay').removeClass('text-danger').addClass('cons-on-date-day-normal').text(' (' + dayname + ')').show();
            $('#sundayerrormsg').hide().html('');
            if (dravail_status != '') {
                $('#alldaymsg2').html(dravail_status);
            } else {
                $('#alldaymsg2').html('');
            }
        }
    }

    function getReviewDays(val) {
        $.ajax({
            url: "{{ url('getReviewDays') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var dayname = res.dayname;
                var days = res.days;
                var dravail_status = res.dravail_status;
                updateOnDateLabel(dayname, dravail_status);
                $('#ReviewDay').val(days);
                $('#Review').val('days').attr("selected",true);
            }
        });
    }

    function getTreatNameDetails(name, dose, freq) {
        var treatname = $('#' + name).val();
        $.ajax({
            url: "{{ url('getTreatNameDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                name: treatname
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                //$('#' + dose).val(data.Dose);
                //$('#' + freq).val(data.Freq);
            }
        });
    }

    function getOptoValue(optval, conval) {
        var opt_val = $('#' + optval).val();
        $('#' + conval).html(opt_val);
    }

    function success_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.notice({
            title: 'Success',
            message: 'Record Saved Successfully!',
            location: isRtl ? 'tl' : 'tr'
        });
    }

    function axisComp(cyl, axis) {
        var cyl = $('#' + cyl).val();
        if (cyl != '') {
            $('#' + axis).attr('required', true);
        } else {
            $('#' + axis).attr('required', false);
        }
    }

    function loadVisitDocuments(mrdno, visitno, visitdate, onComplete) {
        $('#DocMrdNo').val(mrdno);
        $('#DocVisitNo').val(visitno);
        $('#DocVisitDate').val(visitdate);
        $('#visitDocTableLoader').addClass('show');

        $.ajax({
            url: "{{ url('getVisitDocuments') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                mrdno: mrdno,
                visitno: visitno,
                visitdate: visitdate
            },
            success: function(data) {
                renderVisitDocuments(data.items || []);
            },
            complete: function() {
                $('#visitDocTableLoader').removeClass('show');
                if (typeof onComplete === 'function') {
                    onComplete();
                }
            }
        });
    }

    function renderVisitDocActions(doc) {
        var fileType = (doc.FileType || '').toLowerCase();
        var downloadUrl = '/{{ projectUrl() }}downloadVisitDocument/' + doc.id;
        return '<td class="visit-doc-actions">' +
            '<button type="button" class="btn btn-info visit-doc-action-btn btn-view-visit-doc" data-id="' + doc.id +
            '" data-name="' + escapeAttr(doc.OriginalName || '') + '" data-type="' + fileType +
            '" title="View"><i class="fas fa-eye"></i></button>' +
            '<a href="' + downloadUrl + '" class="btn btn-secondary visit-doc-action-btn" title="Download"><i class="fas fa-download"></i></a>' +
            '<button type="button" class="btn btn-danger visit-doc-action-btn btn-delete-visit-doc" data-id="' + doc.id +
            '" title="Delete"><i class="fas fa-trash"></i></button>' +
            '</td>';
    }

    function openVisitDocumentModal(docId, fileName, fileType) {
        var viewUrl = '/{{ projectUrl() }}viewVisitDocument/' + docId;
        var downloadUrl = '/{{ projectUrl() }}downloadVisitDocument/' + docId;
        var ext = (fileType || '').toLowerCase();
        var $body = $('#visitDocViewBody');

        $('#visitDocViewTitle').text(fileName || 'Document');
        $('#visitDocViewDownload').attr('href', downloadUrl);
        $body.empty();

        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) >= 0) {
            $body.html('<div style="padding:12px;text-align:center;"><img src="' + viewUrl + '" class="visit-doc-preview-img" alt="' + escapeHtml(fileName || '') + '"></div>');
        } else if (ext === 'pdf') {
            $body.html('<iframe src="' + viewUrl + '" class="visit-doc-preview-frame" title="' + escapeHtml(fileName || '') + '"></iframe>');
        } else {
            $body.html(
                '<div class="visit-doc-preview-fallback">' +
                '<p class="text-muted mb-3">Preview is not available for this file type.</p>' +
                '<a href="' + downloadUrl + '" class="btn btn-primary"><i class="fas fa-download"></i> Download File</a>' +
                '</div>'
            );
        }

        $('#visitDocViewModal').modal('show');
    }

    function renderVisitDocuments(items) {
        var tbody = $('#visitDocTableBody');
        tbody.empty();
        $('#visitDocCount').text(items.length);

        if (!items.length) {
            tbody.append('<tr id="visitDocEmptyRow"><td colspan="7" class="text-center text-muted">No documents uploaded for this visit.</td></tr>');
            return;
        }

        items.forEach(function(doc, index) {
            var sizeKb = doc.FileSize ? (doc.FileSize / 1024).toFixed(1) : '0.0';
            var uploadedOn = doc.CreatedDateTime ? formatDocDateTime(doc.CreatedDateTime) : '';
            var fileType = (doc.FileType || '').toUpperCase();

            tbody.append(
                '<tr data-doc-id="' + doc.id + '">' +
                '<td>' + (index + 1) + '</td>' +
                '<td>' + escapeHtml(doc.OriginalName || '') + '</td>' +
                '<td>' + fileType + '</td>' +
                '<td>' + sizeKb + ' KB</td>' +
                '<td>' + escapeHtml(doc.Remarks || '') + '</td>' +
                '<td>' + uploadedOn + '</td>' +
                renderVisitDocActions(doc) +
                '</tr>'
            );
        });
    }

    function formatDocDateTime(dateStr) {
        var d = new Date(dateStr.replace(' ', 'T'));
        if (isNaN(d.getTime())) {
            return dateStr;
        }
        var day = ('0' + d.getDate()).slice(-2);
        var month = ('0' + (d.getMonth() + 1)).slice(-2);
        var year = d.getFullYear();
        var hours = ('0' + d.getHours()).slice(-2);
        var mins = ('0' + d.getMinutes()).slice(-2);
        return day + '-' + month + '-' + year + ' ' + hours + ':' + mins;
    }

    function escapeHtml(text) {
        return $('<div>').text(text || '').html();
    }

    function escapeAttr(text) {
        return String(text || '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function pressTab(val) {
        if (val == 1) {
            $('#pageval').val('tab1');
        } else if (val == 3) {
            $('#pageval').val('documents');
        } else if (val == 4) {
            $('#pageval').val('draw');
            if (typeof window.initDrawingModules === 'function') {
                window.initDrawingModules('#opto-drawing-module');
                var $dm = $('#opto-drawing-module');
                var inst = $dm.data('dm-instance');
                if (inst && inst.canvas) {
                    setTimeout(function () {
                        inst.canvas.calcOffset();
                        inst.canvas.requestRenderAll();
                    }, 50);
                }
            }
        } else {
            $('#pageval').val('consult');
        }

    }

    function exitcoun() {
        window.close();
        window.opener.location.reload(true);
    }

    function copy() {
        var MrdNo = $('#copymrdno').val();
        var VisitNo = $('#copyvisitno').val();
        var VisitDate = $('#copyvisitdate').val();
        //alert(MrdNo);alert(VisionNo);alert(VisitDate);
        //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisionNo + "?page=tab1&action=copy"; 

        $.ajax({
            url: "{{ url('copyRecord') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: MrdNo,
                VisitNo: VisitNo,
                VisitDate: VisitDate
            },
            beforeSend: function() {
                $('#copybutton').attr('disabled', 'disabled');
                $('#copybutton .opto-action-btn-text').text('...');
            },
            success: function(data) {
                //alert("Record Copied");
                // $('#pastebutton').attr('disabled', false);
                // $('#pastebutton').text('Paste');
                $('#copybutton').attr("disabled", false);
                $('#copybutton .opto-action-btn-text').text('Copy');

            }
        });
    }

    function paste() {
        // var MrdNo = $('#copymrdno').val();
        //  var VisitNo = $('#copymrdno').val();
        //   var VisitDate = $('#copyvisitdate').val();
        $.ajax({
            url: "{{ url('pasteRecord') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            beforeSend: function() {
                $('#pastebutton').attr('disabled', 'disabled');
                $('#pastebutton .opto-action-btn-text').text('...');
            },
            success: function(data) {
                //console.log(data);exit();
                //alert("Record Pasted Successfully!");
                $('#pastebutton').attr('disabled', false);
                $('#pastebutton .opto-action-btn-text').text('Paste');
                var res = JSON.parse(data);
                var result = res.result;
                $('#RefBy').val(result.RefBy);
                $('#ConfirmConsult').val(result.ConfirmConsult).attr("selected", true);
                $("#ConfirmOpto").val(result.ConfirmOpto).attr("selected", true);
                $('#Complaint1').val(result.Complaint1);
                $('#CompDays1').val(result.CompDays1).attr("selected", true);
                $('#CompEyes1').val(result.CompEyes1).attr("selected", true);
                $('#Complaint2').val(result.Complaint2);
                $('#CompDays2').val(result.CompDays2).attr("selected", true);
                $('#CompEyes2').val(result.CompEyes2).attr("selected", true);
                $('#Complaint3').val(result.Complaint3);
                $('#CompDays3').val(result.CompDays3).attr("selected", true);
                $('#CompEyes3').val(result.CompEyes3).attr("selected", true);
                $('#PastHistory').val(result.PastHistory);
                $('#SrSphRe').val(result.SrSphRe);
                $('#SrCylRe').val(result.SrCylRe);
                $('#SrAxisRe').val(result.SrAxisRe);
                $('#SrNearAddRe').val(result.SrNearAddRe);
                $('#SrVaGlassRe').val(result.SrVaGlassRe);
                $('#SrNvRe').val(result.SrNvRe);
                $('#SrSphLe').val(result.SrSphLe);
                $('#SrCylLe').val(result.SrCylLe);
                $('#SrAxisLe').val(result.SrAxisLe);
                $('#SrNearAddLe').val(result.SrNearAddLe);
                $('#SrVaGlassLe').val(result.SrVaGlassLe);
                $('#SrNvLe').val(result.SrNvLe);
                $('#GlassType').val(result.GlassType);
                $('#Uses').val(result.Uses);
                $('#Remarks').val(result.Remarks);
                $('#VaRe').val(result.VaRe);
                $('#VaReNear').val(result.VaReNear);
                $('#VaPhRe').val(result.VaPhRe);
                $('#OgRe').val(result.OgRe);
                $('#VaLe').val(result.VaLe);
                $('#VaLeNear').val(result.VaLeNear);
                $('#VaPhLe').val(result.VaPhLe);
                $('#OgLe').val(result.OgLe);
                $('#PgSphRe').val(result.PgSphRe);
                $('#PgCylRe').val(result.PgCylRe);
                $('#PgCylRe').val(result.PgCylRe);
                $("input[name='PgAxisRe']").val(result.PgAxisRe);
                $('#PgNearAddRe').val(result.PgNearAddRe);
                $('#PgSphLe').val(result.PgSphLe);
                $('#PgCylLe').val(result.PgCylLe);
                $('#PgNearAddLe').val(result.PgNearAddLe);
                $("input[name='PgAxisLe']").val(result.PgAxisLe);
                $('#ColorVision').val(result.ColorVision);
                $("input[name='IopNctRe']").val(result.IopNctRe);
                $("input[name='IopNctLe']").val(result.IopNctLe);
                $("input[name='IopAtRe']").val(result.IopAtRe);
                $("input[name='IopAtLe']").val(result.IopAtLe);
                $("input[name='RefSphRe']").val(result.RefSphRe);
                $("input[name='RefCylRe']").val(result.RefCylRe);
                $("input[name='RefAxisRe']").val(result.RefAxisRe);
                $('#AutorefId').val(result.AutorefId);
                $("input[name='AutorefSphRe']").val(result.AutorefSphRe);
                $("input[name='AutorefCylRe']").val(result.AutorefCylRe);
                $("input[name='AutorefAxisRe']").val(result.AutorefAxisRe);
                $("input[name='AutorefSphLe']").val(result.AutorefSphLe);
                $("input[name='AutorefCylLe']").val(result.AutorefCylLe);
                $("input[name='AutorefAxisLe']").val(result.AutorefAxisLe);
                $("input[name='RefSphLe']").val(result.RefSphLe);
                $("input[name='RefCylLe']").val(result.RefCylLe);
                $("input[name='RefAxisLe']").val(result.RefAxisLe);
                $('#convare').html(result.SrVaGlassRe)
                $('#convale').html(result.SrVaGlassLe)
                $('#connvre').html(result.IopNctRe)
                $('#connvle').html(result.IopNctLe)
                if (result.ChkDm == 'DM') {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', true);
                } else {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', false);
                }

                if (result.ChkHt == 'HT') {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', true);
                } else {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', false);
                }

                if (result.ChkCad == 'C.A.D') {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', true);
                } else {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', false);
                }

                if (result.ChkProst == 'Prost.') {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', true);
                } else {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', false);
                }

                if (result.ChkCopd == 'COPD') {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', true);
                } else {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', false);
                }

                if (result.ChkOther == 'Other') {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', true);
                } else {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', false);
                }
                $('#dmtext').val(result.DmFrom);
                $('#dmtext2').val(result.HtFrom);
                $('#dmtext3').val(result.ProstFrom);
                $('#dmtext4').val(result.CopdFrom);
                $('#dmtext5').val(result.CadFrom);
                $('#dmtext6').val(result.OtherFrom);

                $('#DmPeriod').val(result.DmPeriod).attr('selected', true);
                $('#HtPeriod').val(result.HtPeriod).attr('selected', true);
                $('#CadPeriod').val(result.CadPeriod).attr('selected', true);
                $('#ProstPeriod').val(result.ProstPeriod).attr('selected', true);
                $('#CopdPeriod').val(result.CopdPeriod).attr('selected', true);
                $('#OtherPeriod').val(result.OtherPeriod).attr('selected', true);
                $('#AllergyHistory').val(result.AllergyHistory);
                $('#MedicalHistory').val(result.MedicalHistory);
                updateAutorefPgDatalists();


                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=tab1";
            }
        });
    }


    function copy2() {
        var MrdNo = $('#copymrdno').val();
        var VisitNo = $('#copyvisitno').val();
        var VisitDate = $('#copyvisitdate').val();
        $.ajax({
            url: "{{ url('copyRecord2') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: MrdNo,
                VisitNo: VisitNo,
                VisitDate: VisitDate
            },
            beforeSend: function() {
                //$('#copybutton2').attr('disabled', 'disabled');
                $('#copybutton2 .opto-action-btn-text').text('Please Wait...');
            },
            success: function(data) {
                //alert("Record Copied");
                //     $('#pastebutton2').attr('disabled', false);
                //    $('#pastebutton2').text('Paste');
                //     $('#copybutton2').attr("disabled",true);
                $('#copybutton2 .opto-action-btn-text').text('Copy');
            }
        });
    }

    function paste2() {
        $.ajax({
            url: "{{ url('pasteRecord2') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            beforeSend: function() {
                // $('#pastebutton2').attr('disabled', 'disabled');
                $('#pastebutton2 .opto-action-btn-text').text('Please Wait...');
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var result = res.result;
                var result2 = res.result2;
                $('#ReOcMov').val(result.ReOcMov);
                $('#LeOcMov').val(result.LeOcMov);
                $('#OrbitalRe').val(result.OrbitalRe);
                $('#OrbitalLe').val(result.OrbitalLe);
                $('#ReLids').val(result.ReLids);
                $('#LeLids').val(result.LeLids);
                $('#ReConj').val(result.ReConj);
                $('#LeConj').val(result.LeConj);
                $('#ReCornea').val(result.ReCornea);
                $('#LeCornea').val(result.LeCornea);
                $('#ReCorneaRemark').val(result.ReCorneaRemark);
                $('#LeCorneaRemark').val(result.LeCorneaRemark);
                $('#ReAntChamber').val(result.ReAntChamber);
                $('#LeAntChamber').val(result.LeAntChamber);
                $('#ReIris').val(result.ReIris);
                $('#LeIris').val(result.LeIris);
                $('#RePupil').val(result.RePupil);
                $('#LePupil').val(result.LePupil);
                $('#ReLens').val(result.ReLens);
                $('#LeLens').val(result.LeLens);
                $('#ReLens2').val(result.ReLens2);
                $('#LeLens2').val(result.LeLens2);
                $('#ReNlp').val(result.ReNlp);
                $('#LeNlp').val(result.LeNlp);
                $('#CouncRemark').val(result.CouncRemark);
                $('#ReMedia').val(result.ReMedia);
                $('#LeMedia').val(result.LeMedia);
                $('#ReOptDisc').val(result.ReOptDisc);
                $('#LeOptDisc').val(result.LeOptDisc);
                $('#FundusRemark').val(result.FundusRemark);
                $("input[name='AlRe']").val(result.AlRe);
                $("input[name='AlLe']").val(result.AlLe);
                $("input[name='WtwRe']").val(result.WtwRe);
                $("input[name='WtwLe']").val(result.WtwLe);
                $("input[name='IOL1']").val(result.IOL1);
                $("input[name='IOL2']").val(result.IOL2);
                $("input[name='IOL4']").val(result.IOL4);
                $("input[name='IOL3']").val(result.IOL3);
                $("input[name='IOL5']").val(result.IOL5);
                $("input[name='IOL6']").val(result.IOL6);
                if (typeof setRichField === 'function') {
                    setRichField('Diagnosis', result.Diagnosis);
                    setRichField('Advice', result.Advice);
                    setRichField('Remark', result.Remark);
                    setRichField('ReferTo', result.ReferTo);
                    setRichField('InvStName', result.InvStName);
                } else {
                    $("#Diagnosis").val(result.Diagnosis);
                    $("#Advice").val(result.Advice);
                    $("#Remark").val(result.Remark);
                    $("#ReferTo").val(result.ReferTo);
                    $('#InvStName').val(result.InvStName);
                }
                $("#BP").val(result.BP);

                $("#Treatment").val(result2.Treatment);
                if (result2.TreatChk1 == 1) {
                    $("#TreatChk1").val(1).attr('checked', true);
                } else {
                    $("#TreatChk1").val(0).attr('checked', false);
                }
                $("#TreatName1").val(result2.TreatName1);
                $("#TreatType1").val(result2.TreatType1).attr('selected', true);
                $("#TreatDose1").val(result2.TreatDose1).attr('selected', true);
                $("#TreatFreq1").val(result2.TreatFreq1).attr('selected', true);
                $("#TreatDur1").val(result2.TreatDur1).attr('selected', true);
                $("#TreatEye1").val(result2.TreatEye1).attr('selected', true);

                if (result2.TreatChk2 == 1) {
                    $("#TreatChk2").val(1).attr('checked', true);
                } else {
                    $("#TreatChk2").val(0).attr('checked', false);
                }
                $("#TreatName2").val(result2.TreatName2);
                $("#TreatType2").val(result2.TreatType2).attr('selected', true);
                $("#TreatDose2").val(result2.TreatDose2).attr('selected', true);
                $("#TreatFreq2").val(result2.TreatFreq2).attr('selected', true);
                $("#TreatDur2").val(result2.TreatDur2).attr('selected', true);
                $("#TreatEye2").val(result2.TreatEye2).attr('selected', true);

                if (result2.TreatChk3 == 1) {
                    $("#TreatChk3").val(1).attr('checked', true);
                } else {
                    $("#TreatChk3").val(0).attr('checked', false);
                }
                $("#TreatName3").val(result2.TreatName3);
                $("#TreatType3").val(result2.TreatType3).attr('selected', true);
                $("#TreatDose3").val(result2.TreatDose3).attr('selected', true);
                $("#TreatFreq3").val(result2.TreatFreq3).attr('selected', true);
                $("#TreatDur3").val(result2.TreatDur3).attr('selected', true);
                $("#TreatEye3").val(result2.TreatEye3).attr('selected', true);

                if (result2.TreatChk4 == 1) {
                    $("#TreatChk4").val(1).attr('checked', true);
                } else {
                    $("#TreatChk4").val(0).attr('checked', false);
                }
                $("#TreatName4").val(result2.TreatName4);
                $("#TreatType4").val(result2.TreatType4).attr('selected', true);
                $("#TreatDose4").val(result2.TreatDose4).attr('selected', true);
                $("#TreatFreq4").val(result2.TreatFreq4).attr('selected', true);
                $("#TreatDur4").val(result2.TreatDur4).attr('selected', true);
                $("#TreatEye4").val(result2.TreatEye4).attr('selected', true);

                if (result2.TreatChk5 == 1) {
                    $("#TreatChk5").val(1).attr('checked', true);
                } else {
                    $("#TreatChk5").val(0).attr('checked', false);
                }
                $("#TreatName5").val(result2.TreatName5);
                $("#TreatType5").val(result2.TreatType5).attr('selected', true);
                $("#TreatDose5").val(result2.TreatDose5).attr('selected', true);
                $("#TreatFreq5").val(result2.TreatFreq5).attr('selected', true);
                $("#TreatDur5").val(result2.TreatDur5).attr('selected', true);
                $("#TreatEye5").val(result2.TreatEye5).attr('selected', true);

                if (result2.TreatChk6 == 1) {
                    $("#TreatChk6").val(1).attr('checked', true);
                } else {
                    $("#TreatChk6").val(0).attr('checked', false);
                }
                $("#TreatName6").val(result2.TreatName6);
                $("#TreatType6").val(result2.TreatType6).attr('selected', true);
                $("#TreatDose6").val(result2.TreatDose6).attr('selected', true);
                $("#TreatFreq6").val(result2.TreatFreq6).attr('selected', true);
                $("#TreatDur6").val(result2.TreatDur6).attr('selected', true);
                $("#TreatEye6").val(result2.TreatEye6).attr('selected', true);

                if (result2.TreatChk7 == 1) {
                    $("#TreatChk7").val(1).attr('checked', true);
                } else {
                    $("#TreatChk7").val(0).attr('checked', false);
                }
                $("#TreatName7").val(result2.TreatName7);
                $("#TreatType7").val(result2.TreatType7).attr('selected', true);
                $("#TreatDose7").val(result2.TreatDose7).attr('selected', true);
                $("#TreatFreq7").val(result2.TreatFreq7).attr('selected', true);
                $("#TreatDur7").val(result2.TreatDur7).attr('selected', true);
                $("#TreatEye7").val(result2.TreatEye7).attr('selected', true);

                if (result2.TreatChk8 == 1) {
                    $("#TreatChk8").val(1).attr('checked', true);
                } else {
                    $("#TreatChk8").val(0).attr('checked', false);
                }
                $("#TreatName8").val(result2.TreatName8);
                $("#TreatType8").val(result2.TreatType8).attr('selected', true);
                $("#TreatDose8").val(result2.TreatDose8).attr('selected', true);
                $("#TreatFreq8").val(result2.TreatFreq8).attr('selected', true);
                $("#TreatDur8").val(result2.TreatDur8).attr('selected', true);
                $("#TreatEye8").val(result2.TreatEye8).attr('selected', true);

                if (result2.TreatChk9 == 1) {
                    $("#TreatChk9").val(1).attr('checked', true);
                } else {
                    $("#TreatChk9").val(0).attr('checked', false);
                }
                $("#TreatName9").val(result2.TreatName9);
                $("#TreatType9").val(result2.TreatType9).attr('selected', true);
                $("#TreatDose9").val(result2.TreatDose9).attr('selected', true);
                $("#TreatFreq9").val(result2.TreatFreq9).attr('selected', true);
                $("#TreatDur9").val(result2.TreatDur9).attr('selected', true);
                $("#TreatEye9").val(result2.TreatEye9).attr('selected', true);

                if (result2.TreatChk10 == 1) {
                    $("#TreatChk10").val(1).attr('checked', true);
                } else {
                    $("#TreatChk10").val(0).attr('checked', false);
                }
                $("#TreatName10").val(result2.TreatName10);
                $("#TreatType10").val(result2.TreatType10).attr('selected', true);
                $("#TreatDose10").val(result2.TreatDose10).attr('selected', true);
                $("#TreatFreq10").val(result2.TreatFreq10).attr('selected', true);
                $("#TreatDur10").val(result2.TreatDur10).attr('selected', true);
                $("#TreatEye10").val(result2.TreatEye10).attr('selected', true);

                //    $('#pastebutton2').attr('disabled', true);
                $('#pastebutton2 .opto-action-btn-text').text('Paste');
                //alert("Record Pasted Successfully!");
                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";
            }
        });
    }

    function patientCheck(mrdno, visitno) {
        $('#cover-spin').show(0);
        $.ajax({
            url: "{{ url('patientCheck') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno
            },
            success: function(data) {
                $('#cover-spin').hide(0);
                //console.log(data);
                window.close();
                //window.location.href="/{{projectUrl()}}queuemanagement";
                window.opener.location.reload(true);

            }
        });
    }

    function viewSummary(mrdno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdSummary/' + mrdno, 'popUpWindow2',
                'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
            // window.open(
            //     '/{{projectUrl()}}ptsummary.html', 'popUpWindow2',
            //     'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            // );
        }, 1);
    }

    function opdDetailPrint(mrdno, visitno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdDetailPrint/' + mrdno + '/' + visitno, 'popUpWindow3',
                'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }

    function getConsultRec(val, visitno) {
        var MrdNo = $('#MrdNo').val();
        var page = $('#pageval').val();
        //alert(page);exit();
        $.ajax({
            url: "{{ url('getVisitNoDate') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            success: function(data) {
                var res = JSON.parse(data);
                var VisitDate = res.VisitDate;
                var VisionNo = res.VisionNo;
                //alert(VisitDate);alert(VisionNo);exit();

                window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" +
                    VisionNo + "?page=" + page;
            }
        });
        //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + val + "/" + visitno + "?page=tab1";
    }

    function chkre_normal() {
        if ($('#ChkReNormal').prop('checked') == true) {
            $('#ChkReNormal').val(1);
            $('#ReOcMov').val('Normal');
            $('#ReLids').val('Flat');
            $('#ReConj').val('Normal');
            $('#ReCornea').val('Bright and Clear');
            $('#ReAntChamber').val('Normal Depth');
            $('#ReIris').val('Colour and Pattern Normal');
            $('#RePupil').val('NSRL');
            $('#ReLens').val('Transparent');
            $('#ReNlp').val('No Regurgitation');
            if ($('#ChkBeNormal').prop('checked') == true) {
                $('#LeOcMov').val('Normal');
                $('#LeLids').val('Flat');
                $('#LeConj').val('Normal');
                $('#LeCornea').val('Bright and Clear');
                $('#LeAntChamber').val('Normal Depth');
                $('#LeIris').val('Colour and Pattern Normal');
                $('#LePupil').val('NSRL');
                $('#LeLens').val('Transparent');
                $('#LeNlp').val('No Regurgitation');

            }
        } else {
            $('#ChkReNormal').val(0);
            $('#ReOcMov').val('');
            $('#ReLids').val('');
            $('#ReConj').val('');
            $('#ReCornea').val('');
            $('#ReAntChamber').val('');
            $('#ReIris').val('');
            $('#RePupil').val('');
            $('#ReLens').val('');
            $('#ReNlp').val('');
        }
    }

    function chkle_normal() {
        if ($('#ChkLeNormal').prop('checked') == true) {
            $('#ChkLeNormal').val(1);
            $('#LeOcMov').val('Normal');
            $('#LeLids').val('Flat');
            $('#LeConj').val('Normal');
            $('#LeCornea').val('Bright and Clear');
            $('#LeAntChamber').val('Normal Depth');
            $('#LeIris').val('Colour and Pattern Normal');
            $('#LePupil').val('NSRL');
            $('#LeLens').val('Transparent');
            $('#LeNlp').val('No Regurgitation');
        } else {
            $('#ChkLeNormal').val(0);
            $('#LeOcMov').val('');
            $('#LeLids').val('');
            $('#LeConj').val('');
            $('#LeCornea').val('');
            $('#LeAntChamber').val('');
            $('#LeIris').val('');
            $('#LePupil').val('');
            $('#LeLens').val('');
            $('#LeNlp').val('');
        }
    }

    function chkle_fundus() {
        if ($('#ChkLeFundus').prop('checked') == true) {
            $('#ChkLeFundus').val(1);
            $('#LeMedia').val('Hazy');
            $('#LeOptDisc').val('Details not seen');
            $('#LeMacBV').val('Details not seen');
            $('#LeBv').val('Details not seen');
            $('#LeMidPerPh').val('Details not Seen');
        } else {
            $('#ChkLeFundus').val(0);
            $('#LeMedia').val('Clear');
            $('#LeOptDisc').val('Normal');
            $('#LeMacBV').val('Foveal reflex healthy');
            $('#LeBv').val('Blood Vessels are normal');
            $('#LeMidPerPh').val('Details not Seen');
        }
    }

    function chkre_fundus() {
        if ($('#ChkReFundus').prop('checked') == true) {
            $('#ChkReFundus').val(1);
            $('#ReMedia').val('Hazy');
            $('#ReOptDisc').val('Details not seen');
            $('#ReMacBV').val('Details not seen');
            $('#ReBv').val('Details not seen');
            $('#ReMidPerPh').val('Details not seen');
        } else {
            $('#ChkReFundus').val(0);
            $('#ReMedia').val('Clear');
            $('#ReOptDisc').val('Normal');
            $('#ReMacBV').val('Foveal reflex healthy');
            $('#ReBv').val('Blood Vessels are normal');
            $('#ReMidPerPh').val('Details not Seen');
        }
    }
    // function chkbe_normal(){
    //     if ($('#ChkBeNormal').prop('checked') == true) {
    //     $('#ChkReNormal').val(1);
    //         $('#ReOcMov').val('Normal');
    //         $('#ReLids').val('Flat');
    //         $('#ReConj').val('Normal');
    //         $('#ReCornea').val('Bright and Clear');
    //         $('#ReAntChamber').val('Normal Depth');
    //         $('#ReIris').val('Colour and Pattern Normal');
    //         $('#RePupil').val('NSRL');
    //         $('#ReLens').val('Transparent');
    //         $('#ReNlp').val('No Regurgitation');

    //         $('#ChkLeNormal').val(1);
    //         $('#LeOcMov').val('Normal');
    //         $('#LeLids').val('Flat');
    //         $('#LeConj').val('Normal');
    //         $('#LeCornea').val('Bright and Clear');
    //         $('#LeAntChamber').val('Normal Depth');
    //         $('#LeIris').val('Colour and Pattern Normal');
    //         $('#LePupil').val('NSRL');
    //         $('#LeLens').val('Transparent');
    //         $('#LeNlp').val('No Regurgitation');
    //     }
    // }

    function copyValueLe(reval, leval) {
        if ($('#ChkBeNormal').prop('checked') == true) {
            var rightval = $('#' + reval).val();
            $('#' + leval).val(rightval);
        }
    }

    function updateAutorefPgDatalists() {
        function collectValues(sourceSelector, fieldIds) {
            var values = [];

            $(sourceSelector + ' option').each(function() {
                var val = $.trim($(this).val() || $(this).attr('value') || '');
                if (val && values.indexOf(val) === -1) {
                    values.push(val);
                }
            });

            fieldIds.forEach(function(id) {
                var val = $.trim($('#' + id).val() || '');
                if (val && values.indexOf(val) === -1) {
                    values.push(val);
                }
            });

            return values.map(function(val) {
                return $('<option>').attr('value', val);
            });
        }

        $('#autorefSphList').empty().append(collectValues('#datalist3', ['PgSphRe', 'PgSphLe']));
        $('#autorefCylList').empty().append(collectValues('#datalist4', ['PgCylRe', 'PgCylLe']));
    }



    function getValue(val, idval) {
        $('#ModalValue').val(val);
        $('#ValueId').val(idval);
        $('#OldValue').val('');
        $('#search_text77').val('');
        $('#Ref_By').focus();
        desc_lists(val);
        $('.modal-title').html("Add <span class='font-weight-light'>New</span>");
    }

    function getValue2(val, idval) {
        $('#ModalValue2').val(val);
        $('#ValueId2').val(idval);
        $('#OldValue2').val('');
        $('#search_text772').val('');
        desc_lists2(val);
        $('.modal-title').html("Add <span class='font-weight-light'>New</span>");
    }

    function getAppDate2() {
        var Review = $('#Review').val();
        getAppDate(Review);
    }

    function getAppDate(val) {
        var CurrDate = $('#CurrDate').val();
        var ReviewDay = $('#ReviewDay').val();
        $.ajax({
            url: "{{ url('getAppDate') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val,
                ReviewDay: ReviewDay
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var dayname = res.dayname;
                var date = res.date;
                var dravail_status = res.dravail_status;
                updateOnDateLabel(dayname, dravail_status);
                $('#AppointDate').val(date);
            }
        });
    }

    function getRecords(val) {
        $.ajax({
            url: "{{ url('getTreatments') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Treatment: val
            },
            success: function(data) {
                //console.log(data);
                $('#showTreatments').html(data);
                 $('#Treatment').val(val);
         $('#TreatmentList').fadeOut();
            }
        });
    }

    function getsaveprintval(val, btnval) {
        $('#saveprintval').val(val);
        $('#savebtnval').val(btnval);
    }

    function canUserUpdateBackDate() {
        return $('#CanUpdateBackDate').val() === '1';
    }

    function isVisitBackDated(visitdate) {
        var CurrDate = $('#CurrDate').val();
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        return visitdate !== '' && CurrDate !== '' && visitdate < CurrDate;
    }

    function formatVisitDateDisplay(visitdate) {
        visitdate = (visitdate || '').toString().substr(0, 10);
        if (!/^\d{4}-\d{2}-\d{2}$/.test(visitdate)) {
            return visitdate;
        }
        var parts = visitdate.split('-');
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }

    function applyBackDateUi(visitdate) {
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        var backDated = isVisitBackDated(visitdate);
        var canUpdate = canUserUpdateBackDate();
        var allowSave = !backDated || canUpdate;

        $('#saveopto').attr('disabled', !allowSave);
        $('#saveopto2').attr('disabled', !allowSave);

        if (backDated && !canUpdate) {
            $('#consbtns').hide();
            $('#consbtns2').show();
        } else {
            $('#consbtns').show();
            $('#consbtns2').hide();
        }
        if (typeof syncConsCostCoatedFooter === 'function') {
            syncConsCostCoatedFooter();
        }
    }

    function confirmBackDatePrint(visitdate, onConfirm) {
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        if (!isVisitBackDated(visitdate)) {
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
            return;
        }

        var displayDate = formatVisitDateDisplay(visitdate);
        swal({
            title: "Print Warning",
            text: "Do you want to print " + displayDate + " on that record?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-warning",
            confirmButtonText: "Yes, print",
            cancelButtonText: "No",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm && typeof onConfirm === 'function') {
                onConfirm();
            }
        });
    }

    function checkPreviousDetails(mrdno){
        printDetailPrint(mrdno);
    }

    function checkPreviousBrief(mrdno){
        printBriefPrint(mrdno);
    }
    
    function printDetailPrint(mrdno) {
        var visitno = $('#VisitNo').val();
        var visitdate = $('#VisitDate').val();
        confirmBackDatePrint(visitdate, function() {
            setTimeout(function() {
                window.open('/{{projectUrl()}}opdDetailPrint/' + mrdno +
                    '/' + visitno + '/' + visitdate, 'popUpWindow3',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        });
    }

    function printBriefPrint(mrdno) {
        var visitno = $('#VisitNo').val();
        var visitdate = $('#VisitDate').val();
        confirmBackDatePrint(visitdate, function() {
            setTimeout(function() {
                window.open(
                    '/{{projectUrl()}}opdShortDetailPrint/' +
                    mrdno + '/' + visitno + '/' + visitdate,
                    'popUpWindow3',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        });
    }

    function openCorneaPrint(mrdno, visitno, visitdate) {
        confirmBackDatePrint(visitdate, function() {
            setTimeout(function() {
                window.open(
                    '/{{projectUrl()}}corneaPrint/' +
                    mrdno + '/' + visitno + '/' + visitdate,
                    'popUpWindow4',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        });
    }
    function syncOptoHeaderSideHeights() {
        var main = document.querySelector('.opto-page-header .opto-main');
        var header = document.querySelector('.opto-page-header');
        if (!main || !header) {
            return;
        }
        var h = Math.ceil(main.getBoundingClientRect().height);
        if (h > 0) {
            header.style.setProperty('--opto-header-h', h + 'px');
        }
    }

    function syncOptoBoxHeights() {
        var row = document.querySelector('#validation-form66 .form-row');
        if (!row) {
            return;
        }

        var groups = row.querySelectorAll(':scope > .form-group');
        groups.forEach(function(group) {
            var fieldset = group.querySelector(':scope > fieldset');
            if (fieldset) {
                fieldset.style.minHeight = '';
            }
        });

        var rows = {};
        groups.forEach(function(group) {
            var fieldset = group.querySelector(':scope > fieldset');
            if (!fieldset) {
                return;
            }
            var top = Math.round(group.offsetTop);
            if (!rows[top]) {
                rows[top] = [];
            }
            rows[top].push(fieldset);
        });

        Object.keys(rows).forEach(function(top) {
            var fieldsets = rows[top];
            var maxH = 0;
            fieldsets.forEach(function(fs) {
                maxH = Math.max(maxH, fs.offsetHeight);
            });
            fieldsets.forEach(function(fs) {
                fs.style.minHeight = maxH + 'px';
            });
        });
    }

    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content')
            || $('#validation-form66 input[name="_token"]').val()
            || '';
    }

    function resetOptoSaveButtons() {
        var allowSave = !isVisitBackDated($('#VisitDate').val()) || canUserUpdateBackDate();
        $('#saveopto').attr('disabled', !allowSave);
        $('#saveopto .opto-action-btn-text').text('Save');
        $('#saveopto2').attr('disabled', !allowSave);
        $('#saveopto2 .opto-action-btn-text').text('Save');
    }

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });

        applyBackDateUi($('#VisitDate').val());

        syncOptoHeaderSideHeights();
        syncOptoBoxHeights();
        setTimeout(function() {
            syncOptoHeaderSideHeights();
            syncOptoBoxHeights();
        }, 50);
        $(window).on('load resize', function() {
            syncOptoHeaderSideHeights();
            syncOptoBoxHeights();
        });

        $('a[href="#navs-wc-draw"]').on('shown.bs.tab', function () {
            if (typeof window.initDrawingModules === 'function') {
                window.initDrawingModules('#opto-drawing-module');
                var inst = $('#opto-drawing-module').data('dm-instance');
                if (inst && inst.canvas) {
                    inst.canvas.calcOffset();
                    inst.canvas.requestRenderAll();
                }
            }
        });
        if ($('#pageval').val() === 'draw') {
            $('a[href="#navs-wc-draw"]').trigger('shown.bs.tab');
        }

        if ($('#AppointDate').length && $('#OnDateDay').length) {
            var initialDay = getLocalDayName($('#AppointDate').val());
            if (initialDay) {
                updateOnDateLabel(initialDay, '');
            }
        }

        if ($('#VisitDate').length) {
            updateVisitDateDisplay($('#VisitDate').val());
        }

        updateAutorefPgDatalists();
        $('#PgSphRe, #PgSphLe, #PgCylRe, #PgCylLe').on('input change', updateAutorefPgDatalists);

        $('#accordion-2').on('shown.bs.collapse hidden.bs.collapse', syncOptoBoxHeights);

        //  $('#ChkReNormal').prop('checked',true);
        //  $('#ChkLeNormal').prop('checked',true);
        //  chkre_normal();
        //  chkle_normal();

        //  $('#ChkReFundus').prop('checked',true);
        //  $('#ChkLeFundus').prop('checked',true);
        //  chkre_fundus();
        //  chkle_fundus();

        $(document).on("shown.bs.modal", "#modal-report", function() {
            $('#search_text77').focus();
        });

        $(document).on("shown.bs.modal", "#modal-report22", function() {
            $('#search_text772').focus();
        });

        $(document).on("click", ".updatespecinst", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editSpecInst') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    $('#SpecInstName').val(data.Name);
                    $('#SpecInstType').val(data.Type).attr("selected", true);
                    $('#SpecInstDetails').val(data.Details)
                    $('#specinstaction').val('Edit');

                    $('#specinstid').val(id);
                    $('#specinstbtn').text("Update");
                    $('#modal-report-inst').modal('show');
                    $('.modal-title').html(
                        "Update <span class='font-weight-light'>Record</span>");

                }
            });
        });



        $(document).on("click", ".deletespecinst", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            var idval = $('#specinstcmbid').val();
            var type = $('#SpecInstType').val();
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Record!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete",
                cancelButtonText: "No, cancel",
                closeOnConfirm: false,
                closeOnCancel: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ url('deleteSpecInst') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Record has been deleted.", "success");

                            addNewSpecInst(idval, type);
                            specInst_List();

                        }
                    });

                } else {
                    swal("Cancelled", "Record is safe :)", "error");
                }
            });


        });

        $(document).on("click", ".updatedrug", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editDrug') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    $('#DrugName').val(data.Name);
                    $('#DrugType').val(data.Type).attr("selected", true);
                    $('#DrugDose').val(data.Dose).attr("selected", true);
                    $('#DrugFreq').val(data.Freq).attr("selected", true);
                    $('#drugaction').val('Edit');

                    $('#drugid').val(id);
                    $('#drugbtn').text("Update");
                    $('#modal-report656').modal('show');
                    $('.modal-title').html(
                        "Update <span class='font-weight-light'>Drug</span>");

                }
            });
        });



        $(document).on("click", ".deletedrug", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Drug!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete",
                cancelButtonText: "No, cancel",
                closeOnConfirm: false,
                closeOnCancel: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ url('deleteDrug') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Drug has been deleted.", "success");

                            procedure_lists();

                        }
                    });

                } else {
                    swal("Cancelled", "Drug is safe :)", "error");
                }
            });


        });
        // $(document).on("input", "#Treatment", function(event) {
        //     var val = $(this).val();
        //     getRecords(val);
        // });


        $(document).on("click", ".updatespclinic", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editSpecialityClinic') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    $('#SpClinicName').val(data.ClinicName);
                    $('#SpName').val(data.Name);
                    $('#Spaction').val('Edit');

                    $('#Spid').val(id);
                    $('#specclinicbtn').text("Update");
                    $('#modal-report-spec').modal('show');
                    $('#specclinictitle').html(
            "Update <span class='font-weight-light'>Specility Clinic</span>");
           

                }
            });
        });



        $(document).on("click", ".deletespclinic", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Record!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete",
                cancelButtonText: "No, cancel",
                closeOnConfirm: false,
                closeOnCancel: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ url('deleteSpecialityClinic') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Speciality Clinic has been deleted.", "success");

                            spec_clinic_lists();
                   

                        }
                    });

                } else {
                    swal("Cancelled", "Speciality Clinic is safe :)", "error");
                }
            });


        });


        $('#validation-form55').on('submit', function(e) {
            e.preventDefault();
            if (typeof window.syncAllRichEditorsToHidden === 'function') {
                window.syncAllRichEditorsToHidden();
            }
            if (isVisitBackDated($('#VisitDate').val()) && !canUserUpdateBackDate()) {
                swal("Not Allowed", "You are not allowed to save or update back-dated records.", "warning");
                return;
            }
            var saveprintval = $('#saveprintval').val();
            var savebtnval = $('#savebtnval').val();
            if (saveprintval == 2) {
                var btnname = "Detail Print";
            } else if (saveprintval == 3) {
                var btnname = "Brief Print";
            } else if (saveprintval == 4) {
                var btnname = "Cornea Print";
            } else {
                var btnname = "Save";
            }
            $.ajax({
                url: "{{ url('saveConsultant') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#' + savebtnval).attr('disabled', 'disabled');
                    $('#' + savebtnval + ' .cons-btn-text').text('Please Wait...');
                },
                success: function(data) {
                    //console.log(data);
                    var res = JSON.parse(data);
                    var mrdno = res.mrdno;
                    var visitno = res.visitno;
                    var visitdate = res.visitdate;
                    success_toast();
                    $('#' + savebtnval).attr('disabled', false);
                    $('#' + savebtnval + ' .cons-btn-text').text(btnname);
                    if (saveprintval == 2) {
                        printDetailPrint(mrdno);
                    }

                    if (saveprintval == 3) {
                        printBriefPrint(mrdno);
                    }

                    if (saveprintval == 4) {
                        openCorneaPrint(mrdno, visitno, visitdate);
                    }
                },
                error: function(xhr) {
                    $('#' + savebtnval).attr('disabled', false);
                    $('#' + savebtnval + ' .cons-btn-text').text(btnname);
                    var message = 'Unable to save consultant form. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    swal("Not Allowed", message, "warning");
                }
            });

        });

        $('#validation-form66').on('submit', function(e) {
            e.preventDefault();
            if (isVisitBackDated($('#VisitDate').val()) && !canUserUpdateBackDate()) {
                swal("Not Allowed", "You are not allowed to save or update back-dated records.", "warning");
                return;
            }
            var ConfirmOpto = $('#ConfirmOpto').val();
            if (ConfirmOpto == '') {
                error_toast();
            } else {
                var formData = new FormData(this);
                var token = getCsrfToken();
                if (token) {
                    formData.set('_token', token);
                }

                $.ajax({
                    url: "{{ url('saveOpto') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    beforeSend: function() {
                        $('#saveopto').attr('disabled', 'disabled');
                        $('#saveopto .opto-action-btn-text').text('Please Wait...');
                        $('#saveopto2').attr('disabled', 'disabled');
                        $('#saveopto2 .opto-action-btn-text').text('Please Wait...');
                    },
                    success: function(data) {
                        //console.log(data);
                        success_toast();
                        resetOptoSaveButtons();
                    },
                    error: function(xhr) {
                        resetOptoSaveButtons();
                        if (xhr.status === 419) {
                            alert('Your session has expired. The page will reload — please click Save again.');
                            window.location.reload();
                            return;
                        }
                        var message = 'Unable to save opto form. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        swal("Not Allowed", message, "warning");
                    }
                });
            }

        });



        $('#add-drugs').click(function() {
            $('#DrugType').val('').attr("selected", true);
            $('#DrugName').val('');
            $('#DrugDose').val('').attr("selected", true);
            $('#DrugFreq').val('').attr("selected", true);
        });

        $('#btnUploadVisitDoc').on('click', function() {
            var files = $('#visitDocFiles')[0].files;
            if (!files || !files.length) {
                alert('Please select at least one file to upload.');
                return;
            }

            var formData = new FormData();
            formData.append('_token', getCsrfToken());
            formData.append('MrdNo', $('#DocMrdNo').val());
            formData.append('VisitNo', $('#DocVisitNo').val());
            formData.append('VisitDate', $('#DocVisitDate').val());
            formData.append('Remarks', $('#visitDocRemarks').val());

            for (var i = 0; i < files.length; i++) {
                formData.append('documents[]', files[i]);
            }

            var $btn = $('#btnUploadVisitDoc');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');

            $.ajax({
                url: "{{ url('uploadVisitDocument') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: { 'X-CSRF-TOKEN': getCsrfToken() },
                success: function(res) {
                    if (res.status === 1) {
                        success_toast();
                        $('#visitDocFiles').val('');
                        $('#visitDocRemarks').val('');
                        loadVisitDocuments($('#DocMrdNo').val(), $('#DocVisitNo').val(), $('#DocVisitDate').val());
                    } else {
                        alert(res.message || 'Upload failed.');
                    }
                },
                error: function(xhr) {
                    var message = 'Unable to upload document(s).';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    alert(message);
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="fas fa-upload"></i> Upload');
                }
            });
        });

        $(document).on('click', '.btn-view-visit-doc', function() {
            openVisitDocumentModal($(this).data('id'), $(this).data('name'), $(this).data('type'));
        });

        $('#visitDocViewModal').on('hidden.bs.modal', function() {
            $('#visitDocViewBody').empty();
        });

        $(document).on('click', '.btn-delete-visit-doc', function() {
            if (!confirm('Delete this document?')) {
                return;
            }

            var docId = $(this).data('id');
            var $row = $(this).closest('tr');

            $.ajax({
                url: "{{ url('deleteVisitDocument') }}",
                method: "POST",
                data: {
                    _token: getCsrfToken(),
                    id: docId
                },
                success: function(res) {
                    if (res.status === 1) {
                        $row.remove();
                        var count = $('#visitDocTableBody tr[data-doc-id]').length;
                        $('#visitDocCount').text(count);
                        if (count === 0) {
                            $('#visitDocTableBody').append('<tr id="visitDocEmptyRow"><td colspan="7" class="text-center text-muted">No documents uploaded for this visit.</td></tr>');
                        }
                        success_toast();
                    } else {
                        alert(res.message || 'Unable to delete document.');
                    }
                },
                error: function() {
                    alert('Unable to delete document.');
                }
            });
        });
    });

    function error_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.error({
            title: 'Error',
            message: 'Please Select Optometric!',
            location: isRtl ? 'tl' : 'tr'
        });
    }
    function get_drug_name(srno){
        var query = $('#TreatName'+srno).val();
            var len = query.length;
            if(len > 0){
            if (query != '') {
                $.ajax({
                    url: "{{ url('fetchData2') }}",
                    method: "POST",
                    data: {
                        query: query,
                        _token: '{{csrf_token()}}',
                        srno:srno
                    },
                    success: function(data) {
                        //console.log(data);
                        $('#DrugLists'+srno).fadeIn();
                        $('#DrugLists'+srno).html(data);
                    }
                });
            }
        }
        else{
            $('#DrugLists'+srno).fadeOut();
        }
        
    }

    function selectliValue(Name,srno){
        $('#TreatName'+srno).val(Name);
        $('#DrugLists'+srno).fadeOut();
    }
    </script>
</body>

</html>