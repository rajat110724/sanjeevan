<script src="{{ url('assets/js/jquery-3.6.0.min.js') }}?v={{ filemtime(public_path('assets/js/jquery-3.6.0.min.js')) }}"></script>
<script src="{{ url('assets/js/pace.js') }}?v={{ filemtime(public_path('assets/js/pace.js')) }}"></script>
<script src="{{ url('assets/libs/popper/popper.js') }}?v={{ filemtime(public_path('assets/libs/popper/popper.js')) }}"></script>
<script src="{{ url('assets/js/bootstrap.js') }}?v={{ filemtime(public_path('assets/js/bootstrap.js')) }}"></script>
<script src="{{ url('assets/js/sidenav.js') }}?v={{ filemtime(public_path('assets/js/sidenav.js')) }}"></script>
<script src="{{ url('assets/js/layout-helpers.js') }}?v={{ filemtime(public_path('assets/js/layout-helpers.js')) }}"></script>
<script src="{{ url('assets/js/sidenav-init.js') }}?v={{ filemtime(public_path('assets/js/sidenav-init.js')) }}"></script>
<script src="{{ url('assets/js/material-ripple.js') }}?v={{ filemtime(public_path('assets/js/material-ripple.js')) }}"></script>
<script src="{{ url('assets/libs/perfect-scrollbar/perfect-scrollbar.js') }}?v={{ filemtime(public_path('assets/libs/perfect-scrollbar/perfect-scrollbar.js')) }}"></script>
@unless(!empty($queueLeanAssets ?? false))
<script src="{{ url('assets/libs/eve/eve.js') }}?v={{ filemtime(public_path('assets/libs/eve/eve.js')) }}"></script>
<script src="{{ url('assets/libs/flot/flot.js') }}?v={{ filemtime(public_path('assets/libs/flot/flot.js')) }}"></script>
<script src="{{ url('assets/libs/flot/curvedLines.js') }}?v={{ filemtime(public_path('assets/libs/flot/curvedLines.js')) }}"></script>
<script src="{{ url('assets/libs/chart-am4/core.js') }}?v={{ filemtime(public_path('assets/libs/chart-am4/core.js')) }}"></script>
<script src="{{ url('assets/libs/chart-am4/charts.js') }}?v={{ filemtime(public_path('assets/libs/chart-am4/charts.js')) }}"></script>
<script src="{{ url('assets/libs/chart-am4/animated.js') }}?v={{ filemtime(public_path('assets/libs/chart-am4/animated.js')) }}"></script>
<script src="{{ url('assets/libs/raphael/raphael.js') }}?v={{ filemtime(public_path('assets/libs/raphael/raphael.js')) }}"></script>
<script src="{{ url('assets/libs/morris/morris.js') }}?v={{ filemtime(public_path('assets/libs/morris/morris.js')) }}"></script>
@endunless
<script src="{{ url('assets/libs/growl/growl.js') }}?v={{ filemtime(public_path('assets/libs/growl/growl.js')) }}"></script>
<script src="{{ url('assets/libs/toastr/toastr.js') }}?v={{ filemtime(public_path('assets/libs/toastr/toastr.js')) }}"></script>
@unless(!empty($queueLeanAssets ?? false))
<script src="{{ url('assets/js/demo.js') }}?v={{ filemtime(public_path('assets/js/demo.js')) }}"></script>
<script src="{{ url('assets/js/analytics.js') }}?v={{ filemtime(public_path('assets/js/analytics.js')) }}"></script>
<script src="{{ url('assets/js/pages/dashboards_ecommerce.js') }}?v={{ filemtime(public_path('assets/js/pages/dashboards_ecommerce.js')) }}"></script>
@endunless
<script src="{{ url('assets/js/pages/ui_notifications.js') }}?v={{ filemtime(public_path('assets/js/pages/ui_notifications.js')) }}"></script>
<script src="{{ url('assets/libs/datatables/datatables.js') }}?v={{ filemtime(public_path('assets/libs/datatables/datatables.js')) }}"></script>
<script src="{{ url('assets/js/pages/tables_datatables.js') }}?v={{ filemtime(public_path('assets/js/pages/tables_datatables.js')) }}"></script>
<script src="{{ url('assets/libs/validate/validate.js') }}?v={{ filemtime(public_path('assets/libs/validate/validate.js')) }}"></script>
<script src="{{ url('assets/libs/select2/select2.js') }}?v={{ filemtime(public_path('assets/libs/select2/select2.js')) }}"></script>
<script src="{{ url('assets/js/pages/forms_validation.js') }}?v={{ filemtime(public_path('assets/js/pages/forms_validation.js')) }}"></script>
<script src="{{ url('assets/libs/bootstrap-select/bootstrap-select.js') }}?v={{ filemtime(public_path('assets/libs/bootstrap-select/bootstrap-select.js')) }}"></script>
<script src="{{ url('assets/libs/bootstrap-multiselect/bootstrap-multiselect.js') }}?v={{ filemtime(public_path('assets/libs/bootstrap-multiselect/bootstrap-multiselect.js')) }}"></script>
<script src="{{ url('assets/js/pages/forms_selects.js') }}?v={{ filemtime(public_path('assets/js/pages/forms_selects.js')) }}"></script>
<script src="{{ url('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.js') }}?v={{ filemtime(public_path('assets/libs/bootstrap-sweetalert/bootstrap-sweetalert.js')) }}"></script>
<script src="{{ url('assets/libs/typeahead-js/typeahead.js') }}?v={{ filemtime(public_path('assets/libs/typeahead-js/typeahead.js')) }}"></script>
<!-- <script src="{{url('assets/js/pages/forms_typeahead.js')}}"></script> -->
<script type="text/javascript" charset="utf-8" src="{{ url('assets/js/combobox.js') }}?v={{ filemtime(public_path('assets/js/combobox.js')) }}"></script>
<script type="text/javascript" charset="utf-8">
var no = new ComboBox('cb_identifier');
</script>
<script>
        function openSaleBill(){
            setTimeout(function() {
        window.open(
            '/{{projectUrl()}}saleBill', 'salebill',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
        );
    }, 1);   
        }
     
        </script>
{{-- One-time /assets/ cache: repeat full page visits reuse cached JS & CSS; bump sw-assets.js to invalidate --}}
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('{{ asset('sw-assets.js') }}').catch(function() {});
    });
}
</script>