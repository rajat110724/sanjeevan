<link rel="icon" type="image/x-icon" href="{{url('assets/img/favicon.jpg')}}">
<link href="{{url('assets/fonts/roboto.css')}}?v={{ filemtime(public_path('assets/fonts/roboto.css')) }}" rel="stylesheet"><!-- Icon fonts -->
<link rel="stylesheet" href="{{url('assets/fonts/fontawesome.css')}}?v={{ filemtime(public_path('assets/fonts/fontawesome.css')) }}">
<link rel="stylesheet" href="{{url('assets/fonts/ionicons.css')}}?v={{ filemtime(public_path('assets/fonts/ionicons.css')) }}">
<link rel="stylesheet" href="{{url('assets/fonts/linearicons.css')}}?v={{ filemtime(public_path('assets/fonts/linearicons.css')) }}">
<link rel="stylesheet" href="{{url('assets/fonts/open-iconic.css')}}?v={{ filemtime(public_path('assets/fonts/open-iconic.css')) }}">
<link rel="stylesheet" href="{{url('assets/fonts/pe-icon-7-stroke.css')}}?v={{ filemtime(public_path('assets/fonts/pe-icon-7-stroke.css')) }}">
<link rel="stylesheet" href="{{url('assets/fonts/feather.css')}}?v={{ filemtime(public_path('assets/fonts/feather.css')) }}"><!-- Core stylesheets -->
<link rel="stylesheet" href="{{url('assets/css/bootstrap-material.css')}}?v={{ filemtime(public_path('assets/css/bootstrap-material.css')) }}">
<link rel="stylesheet" href="{{url('assets/css/shreerang-material.css')}}?v={{ filemtime(public_path('assets/css/shreerang-material.css')) }}">
@unless(!empty($queueLeanAssets ?? false))
<link rel="stylesheet" href="{{url('assets/libs/flot/flot.css')}}?v={{ filemtime(public_path('assets/libs/flot/flot.css')) }}">
@endunless
<link rel="stylesheet" href="{{url('assets/css/pages/authentication.css')}}?v={{ filemtime(public_path('assets/css/pages/authentication.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/growl/growl.css')}}?v={{ filemtime(public_path('assets/libs/growl/growl.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/toastr/toastr.css')}}?v={{ filemtime(public_path('assets/libs/toastr/toastr.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/smartwizard/smartwizard.css')}}?v={{ filemtime(public_path('assets/libs/smartwizard/smartwizard.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.css')}}?v={{ filemtime(public_path('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/typeahead-js/typeahead.css')}}?v={{ filemtime(public_path('assets/libs/typeahead-js/typeahead.css')) }}">
<link rel="stylesheet" href="{{url('assets/css/uikit.css')}}?v={{ filemtime(public_path('assets/css/uikit.css')) }}"><!-- Libs -->
<link rel="stylesheet" href="{{url('assets/libs/perfect-scrollbar/perfect-scrollbar.css')}}?v={{ filemtime(public_path('assets/libs/perfect-scrollbar/perfect-scrollbar.css')) }}">

<link rel="stylesheet" href="{{url('assets/libs/datatables/datatables.css')}}?v={{ filemtime(public_path('assets/libs/datatables/datatables.css')) }}">

<link rel="stylesheet" href="{{url('assets/libs/select2/select2.css')}}?v={{ filemtime(public_path('assets/libs/select2/select2.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/bootstrap-multiselect/bootstrap-multiselect.css')}}?v={{ filemtime(public_path('assets/libs/bootstrap-multiselect/bootstrap-multiselect.css')) }}">
<link rel="stylesheet" href="{{url('assets/libs/bootstrap-select/bootstrap-select.css')}}?v={{ filemtime(public_path('assets/libs/bootstrap-select/bootstrap-select.css')) }}">

<style>
    .autocomplete-list {
          border: 1px solid #ccc;
          max-height: 150px;
          overflow-y: auto;
          position: absolute;
          background-color: white;
          z-index: 1000;
          width: 100%;
        }
    
        .autocomplete-item {
          padding: 8px;
          cursor: pointer;
        }
    
        .autocomplete-item:hover,
        .autocomplete-item.active {
          background-color: #98e6ed;
        }

        .vn-topnav-bar {
            background-color: #54626a !important;
            overflow: visible;
        }
        #layout-sidenav.vn-topnav-inner {
            display: flex !important;
            align-items: center;
            flex-direction: row;
            width: 100% !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 1.25rem !important;
            min-height: 48px;
        }
        #layout-sidenav .sidenav-horizontal-wrapper {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
        }
        #layout-sidenav .sidenav-horizontal-wrapper .sidenav-inner {
            white-space: nowrap;
            padding-left: 0;
        }
        #layout-sidenav .sidenav-horizontal-wrapper .sidenav-item {
            flex-shrink: 0;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-link {
            padding: 0.85rem 1rem !important;
            font-family: 'Roboto', Arial, sans-serif !important;
            font-size: 0.9375rem !important;
            font-weight: 400 !important;
            line-height: 1.4 !important;
            white-space: nowrap;
            color: rgba(255, 255, 255, 0.92) !important;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-link:hover,
        #layout-sidenav.sidenav-horizontal .sidenav-item.open > .sidenav-link {
            color: #fff !important;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-link div {
            font-size: inherit;
            font-weight: inherit;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-toggle {
            padding-right: calc(1rem + 1.1em) !important;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-toggle::after {
            right: 0.65rem !important;
            width: 0.42em !important;
            height: 0.42em !important;
            border-color: rgba(255, 255, 255, 0.85) !important;
        }
        #layout-sidenav .sidenav-horizontal-prev,
        #layout-sidenav .sidenav-horizontal-next {
            position: relative;
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 2rem !important;
            min-width: 2rem !important;
            min-height: 48px;
            flex-shrink: 0;
            background: transparent !important;
            color: rgba(255, 255, 255, 0.7) !important;
            text-decoration: none !important;
            z-index: 10;
            cursor: pointer;
        }
        #layout-sidenav .sidenav-horizontal-prev:hover,
        #layout-sidenav .sidenav-horizontal-next:hover {
            color: #fff !important;
        }
        #layout-sidenav .sidenav-horizontal-prev::after,
        #layout-sidenav .sidenav-horizontal-next::after {
            content: "" !important;
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            display: block !important;
            width: 0.5rem !important;
            height: 0.5rem !important;
            border: 1px solid rgba(255, 255, 255, 0.75) !important;
            border-top: 0 !important;
            font-family: inherit !important;
            font-size: inherit !important;
            font-weight: inherit !important;
            color: transparent !important;
        }
        #layout-sidenav .sidenav-horizontal-prev::after {
            border-right: 0 !important;
            transform: translate(-50%, -50%) rotate(45deg) !important;
        }
        #layout-sidenav .sidenav-horizontal-next::after {
            border-left: 0 !important;
            transform: translate(-50%, -50%) rotate(-45deg) !important;
        }
        #layout-sidenav .sidenav-horizontal-prev.disabled,
        #layout-sidenav .sidenav-horizontal-next.disabled {
            opacity: 0.35;
            cursor: default;
            pointer-events: none;
        }
        @media (max-width: 1400px) {
            #layout-sidenav.vn-topnav-inner {
                max-width: 100% !important;
                padding: 0 0.75rem !important;
            }
            #layout-sidenav.sidenav-horizontal .sidenav-item .sidenav-link {
                padding: 0.75rem 0.75rem !important;
                font-size: 0.875rem !important;
            }
        }
        #layout-sidenav.sidenav-horizontal .sidenav-inner > .sidenav-item > .sidenav-menu {
            max-height: calc(100vh - 72px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            width: auto !important;
            min-width: 15rem !important;
            max-width: 22rem !important;
            z-index: 1100 !important;
            -webkit-overflow-scrolling: touch;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            background-color: #54626a !important;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-menu .sidenav-link {
            padding: 0.5rem 1rem !important;
            font-family: 'Roboto', Arial, sans-serif !important;
            font-size: 0.875rem !important;
            font-weight: 400 !important;
            line-height: 1.35 !important;
            white-space: normal !important;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-menu .sidenav-link div {
            font-size: inherit;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-menu::-webkit-scrollbar {
            width: 6px;
        }
        #layout-sidenav.sidenav-horizontal .sidenav-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.35);
            border-radius: 3px;
        }
        </style>
@include('partials.input-style')