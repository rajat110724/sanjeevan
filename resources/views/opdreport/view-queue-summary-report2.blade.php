<table id="example3" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th style="width: 200px;">Total Patient</th>
            <td>{{$total}}</td>
        </tr>
        <tr>
            <th>Male</th>
            <td>{{$male}}</td>
        </tr>
        <tr>
            <th>Female</th>
            <td>{{$female}}</td>
        </tr>
        <tr>
            <th>New Patient</th>
            <td>{{$new}}</td>
        </tr>
        <tr>
            <th>Old Patient</th>
            <td>{{$old}}</td>
        </tr>
        <tr>
            <th>Appointment</th>
            <td>{{$appointment}}</td>
        </tr>
        <tr>
            <th>Dialated</th>
            <td>{{$dialted}}</td>
        </tr>
        <tr>
            <th>Free</th>
            <td>{{$free}}</td>
        </tr>
        <tr>
            <th>Paid</th>
            <td>{{$paid}}</td>
        </tr>
        @foreach($feeCounts ?? [] as $fee)
        <tr>
            <th>&#8377;{{ number_format((float) $fee->Amount, ((float) $fee->Amount == floor((float) $fee->Amount)) ? 0 : 2) }}</th>
            <td>{{ $fee->FeeCount }}</td>
        </tr>
        @endforeach
        
        
       
        
    </thead>
    <tbody>
    </tbody>
</table>