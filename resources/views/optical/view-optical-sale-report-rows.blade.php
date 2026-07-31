<table id="saleReportTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th>id</th>
            <th>BillNo</th>
            <th>SaleDate</th>
            <th>MrdNo</th>
            <th>PatientName</th>
            <th>MobileNo</th>
            <th>AgeGender</th>
            <th>Address</th>
            <th>SubTotal</th>
            <th>Advance</th>
            <th>NetAmount</th>
            <th>PaidAmount</th>
            <th>PayMode</th>
            <th>DeliveryDate</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->BillNo }}</td>
            <td>@if(!empty($row->SaleDate)){{ date('d/m/Y', strtotime($row->SaleDate)) }}@endif</td>
            <td>{{ $row->MrdNo ?? '' }}</td>
            <td>{{ $row->PatientName }}</td>
            <td>{{ $row->MobileNo }}</td>
            <td>{{ $row->AgeGender }}</td>
            <td>{{ $row->Address }}</td>
            <td>&#8377;{{ number_format((float) ($row->SubTotal ?? 0), 2) }}</td>
            <td>&#8377;{{ number_format((float) ($row->Advance ?? 0), 2) }}</td>
            <td>&#8377;{{ number_format((float) ($row->NetAmount ?? 0), 2) }}</td>
            <td>&#8377;{{ number_format((float) ($row->PaidAmount ?? 0), 2) }}</td>
            <td>{{ $row->PayMode }}</td>
            <td>@if(!empty($row->DeliveryDate)){{ date('d/m/Y', strtotime($row->DeliveryDate)) }}@endif</td>
        </tr>
        @endforeach
    </tbody>
</table>
