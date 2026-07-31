<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title>{{projectTitle()}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no,minimum-scale=1,maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Codedthemes">
    @include('headerscript')

</head>
<style>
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
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <!-- customar project  start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h3>{{$Label}}</h3>
                    <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                        <thead>
                        <tr style="background-color: rgb(65, 110, 110);color: white;">
                               
                    
                                <th>MRD No</th>
                                <th>Name</th>
                                <th>Gender/Age</th>
                                <th>In Time</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Opto</th>
                                <th>Consultant</th>
                    
                    
                              
                                <th>Action</th>
                               
                              
                            </tr>
                        </thead>
                        <tbody>
                    
                           <?php  $i=1;
                            use App\Http\Controllers\QueueController;
                            $currdate = date('Y-m-d');
                            foreach($data as $result){
                            $MrdNo = $result->MrdNo;
                            $otdt = (new QueueController)->checkOtPatient($MrdNo);
                            $stpt = (new QueueController)->checkOtStudyPatient($MrdNo);
                           $ot_optoname = (new QueueController)->checkOtOpto($MrdNo);
                           // $PtDetails = (new QueueController)->getVisitDetails($MrdNo);
                            $PtBal = (new QueueController)->getPatientBal($MrdNo);
                                if($result->Dilated == 1){
                                    $bgcolor = "rgb(133 198 205)";
                                }
                                else if($result->Appointment == 1){
                                    $bgcolor = "#e3e337";
                                }
                                else if($stpt != 0){
                                    $bgcolor = "#f9bef9";
                                }
                                else if($otdt != "" && $currdate<=$otdt){
                                    $bgcolor = "darkgrey";
                                }
                                else{
                                    $bgcolor = "";
                                }
                    
                               
                                if($PtBal == 0){
                                $BalAmt = "";
                                }
                                else{
                                $BalAmt = "<br><span style='color:red'>Bal : $PtBal</span>";
                                }
                    
                                if($result->OpdType == 1){
                                    $OpdTypeName = "OPD";
                                    }
                                    else{
                                    $OpdTypeName = "App";
                                    }
                    
                                    if($result->PayMode == 'Mobile Payment'){
                                        $PayMode = "Online";
                                        }
                                        else{
                                        $PayMode = $result->PayMode;
                                        }
                    
                                      
                                ?>
                            <tr style="background-color:{{$bgcolor}}">
                              
                                <td style="font-size: 17px;"><strong>{{$result->MrdNo}}</strong>
                                </td>
                                <td style="font-size: 17px;"><strong>{{strtoupper($result->PatientName)}}</strong>
                                    <?php echo $BalAmt;?></td>
                                <td style="font-size: 17px;">{{$result->Gender}} / {{$result->Age}}</td>
                                <td>{{date("h:i a", strtotime(str_replace('-', '/',$result->InTime)))}}</td>
                                <td>{{$result->PatientType}} - ({{$OpdTypeName}})</td>
                                
                                <?php if($result->chkstatus == 1){?>
                                    <td>{{$result->Amount}} - ({{$PayMode}})</td>    
                                <?php } else{?>
                                <td>{{$result->Amount}} - ({{$PayMode}})</td>
                                <?php } ?>
                                
                                <td>{{$result->ConfirmOpto}}</td>
                                <td>{{$result->PrevConsultant}}</td>
                                
                    
                                 <td>
                                    <?php if($result->Checked == 1){?>
                                    <a href='javascript:void(0);' class="badge badge-pill badge-danger"
                                        onclick="backToQueue({{$result->MrdNo}},'{{$result->InDate}}')" style="background-color: rgb(65, 110, 110);font-size: 16px;border-radius: 0rem;">
                                        Back To Queue</a>
                                    <?php } ?>
                                    </td> 
                                
                               
                              
                            </tr>
                            <?php $i++;}?>
                        </tbody>
                    </table>
    </div>
            </div>
        </div>
    </div>
    <div id="cover-spin"></div>
    <!-- customar project  end -->
</div>
@include('footerscript')
<script type="text/javascript">
    $(document).ready(function() {
        $('#example').DataTable({
            responsive: true,
            "pageLength": 50,
            scrollX: true,
            "order": [
                [0, "asc"]
            ]
            
        });
    });

    function backToQueue(MrdNo,VisitDate){
    $('#cover-spin').show(0);
    $.ajax({
            url: "{{ url('backToQueue') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: MrdNo,
                VisitDate:VisitDate
            },
            success: function(data) {
                //console.log(data);
                $('#cover-spin').hide(0);
                alert("Patient Added in queue Successfully!");
                window.close();
                window.opener.location.reload();
            }
        });
}
    </script>