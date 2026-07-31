<div class="mb-3">
    Showing bills from <strong>01/01/2026</strong> upto selected date.
    <strong>{{ number_format($billCount) }}</strong> bill(s) with pending balance
    &nbsp;|&nbsp; Total outstanding: <strong>&#8377;{{ number_format($totalBalance, 2) }}</strong>
</div>
<table id="example3" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>Bill No</th>
            <th>Sale Date</th>
            <th>Delivery Date</th>
            <th>Patient Name</th>
            <th>Subtotal</th>
            <th>Advance</th>
            <th>Balance</th>
            <th>Payment Mode</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $index => $result)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $result->BillNo }}</td>
            <td>{{ date('d/m/Y', strtotime(str_replace('-', '/', $result->SaleDate))) }}</td>
            <td>{{ $result->DeliveryDate ? date('d/m/Y', strtotime(str_replace('-', '/', $result->DeliveryDate))) : '' }}</td>
            <td>{{ $result->PatientName }}</td>
            <td>&#8377;{{ number_format($result->SubTotal, 2) }}</td>
            <td>&#8377;{{ number_format($result->Advance ?? 0, 2) }}</td>
            <td>&#8377;{{ number_format($result->NetAmount, 2) }}</td>
            <td>{{ $result->PayMode }}</td>
            <td>
                <button type="button" class="btn btn-primary btn-sm py-0 px-2 pay-outstanding-btn"
                    data-billno="{{ $result->BillNo }}">Pay</button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center text-muted py-4">No outstanding bills found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#example3')) {
        $('#example3').DataTable().destroy();
    }

    $('#example3').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        deferRender: true,
        pageLength: 50,
        order: [[3, 'asc']],
        buttons: [{
            extend: 'excelHtml5',
            title: 'Outstanding Report',
            text: 'Export to Excel'
        }]
    });

    $(document).off('click', '.pay-outstanding-btn').on('click', '.pay-outstanding-btn', function() {
        var billNo = $(this).data('billno');
        window.open(
            '/{{ projectUrl() }}opticalReceipt?BillNo=' + encodeURIComponent(billNo),
            'opticalReceipt',
            'height=600,width=1300,left=20,top=40,right=40,bottom=40,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    });
});
</script>
