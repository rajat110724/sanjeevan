<div class="mb-3">
    Glass Name: <strong>{{ $glassName }}</strong>
    &nbsp;|&nbsp; <strong>{{ number_format($data->count()) }}</strong> bill(s)
</div>
@if($data->isEmpty())
<div class="text-muted py-3">No sale bills found for this glass name in the selected date range.</div>
@else
<table id="glassNameDetailTable" class="table table-striped table-bordered nowrap" style="width:100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Bill No</th>
            <th>Sale Date</th>
            <th>Patient Name</th>
            <th>Mobile No</th>
            <th>Sub Total</th>
            <th>Advance</th>
            <th>Total Paid</th>
            <th>Balance</th>
            <th>Payment Mode</th>
            <th>Delivery Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $row)
        @php
            $subTotal = (float) ($row->SubTotal ?? 0);
            $advance = (float) ($row->Advance ?? 0);
            $balance = (float) ($row->NetAmount ?? 0);
            $totalPaid = $subTotal - $balance;
        @endphp
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $row->BillNo }}</td>
            <td>{{ date('d/m/Y', strtotime(str_replace('-', '/', $row->SaleDate))) }}</td>
            <td>{{ $row->PatientName }}</td>
            <td>{{ $row->MobileNo }}</td>
            <td align="right">&#8377;{{ number_format($subTotal, 2) }}</td>
            <td align="right">&#8377;{{ number_format($advance, 2) }}</td>
            <td align="right">&#8377;{{ number_format($totalPaid, 2) }}</td>
            <td align="right">&#8377;{{ number_format($balance, 2) }}</td>
            <td>{{ $row->PayMode }}</td>
            <td>
                @if(!empty($row->DeliveryDate))
                {{ date('d/m/Y', strtotime(str_replace('-', '/', $row->DeliveryDate))) }}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: aqua;">
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th>Total</th>
            <th align="right">&#8377;{{ number_format($totalSubTotal, 2) }}</th>
            <th align="right">&#8377;{{ number_format($totalAdvance, 2) }}</th>
            <th align="right">&#8377;{{ number_format($totalPaid, 2) }}</th>
            <th align="right">&#8377;{{ number_format($totalBalance, 2) }}</th>
            <th></th>
            <th></th>
        </tr>
    </tfoot>
</table>
@endif
