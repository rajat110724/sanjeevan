<table class="table table-striped table-bordered dt-responsive nowrap surgical-pres-table" style="width:100%; margin-bottom:0;">
    <thead>
        <tr>
            <th>#</th>
            <th>Medicine</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
            <td width="10"><input type="checkbox" name="MedicineId[]" value="{{$result->id}}" class="common_selector Proccedures"></td>
            <input type="hidden" name="ProcId[]" value="{{$result->id}}">
            <td>{{$result->Name}}</td>
            <td>{{$result->Amount}}</td>
        </tr>
        @php $i++;@endphp
        @endforeach
    </tbody>
</table>

<script type="text/javascript">
$(document).ready(function() {
    var $wrap = $('#surgicalpresccustresult2');
    if (!$wrap.length) {
        return;
    }

    function get_filter(class_name) {
        var filter = [];
        $wrap.find('.' + class_name + ':checked').each(function() {
            filter.push($(this).val());
        });
        return filter;
    }

    $wrap.find('.common_selector').off('click.surgPresList2').on('click.surgPresList2', function() {
        var ProccedureId = get_filter('Proccedures');
        if (!ProccedureId.length) {
            $('#ProcId2').val('0');
            $('#TotAmt2').val('0');
            $('#TotalAmount2').html('0');
        } else {
            $('#ProcId2').val(ProccedureId.join(','));
            getTotAmount2();
        }
    });
});

function getTotAmount2() {
    var ProcId = $('#ProcId2').val();
    $.ajax({
        url: "{{ url('getSurgTotAmount') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: ProcId
        },
        success: function(data) {
            $('#TotAmt2').val(data);
            $('#TotalAmount2').html(data);
        }
    });
}

function saveSurgicalPres2() {
    var ProcId = $('#ProcId2').val();
    var id = $('#id2').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    if (!ProcId || ProcId === '0') {
        alert('Please select at least one medicine');
        return;
    }
    $.ajax({
        url: "{{ url('saveSurgicalPres2') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: ProcId,
            id: id
        },
        success: function() {
            setTimeout(function() {
                window.open(
                    '/{{ projectUrl() }}printSurgicalPres2/' + id,
                    'popUpWindow42',
                    'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        }
    });
}
</script>
