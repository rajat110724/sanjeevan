<?php 
session_start();
require_once '../config.php';?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="../../favicon.ico">
  <title>Thank You, Mojo</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" >
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
  </head>
  <body>
    <div class="container">
  <div class="page-header">
        <h1><a href="index.php">Yash Academy</a></h1>
       
    </div>
  <h3 style="color:#6da552">Thank You, Payment succus!!</h3>
<?php
include 'src/instamojo.php';
//$api = new Instamojo\Instamojo('90bad99411f54d80d3f88c56733806bf', 'c6faccf82e01a4af18deeea18d76b2b3','https://www.instamojo.com/api/1.1/');
$api = new Instamojo\Instamojo('test_8cf378bc6919eb2a99d656f1f41', 'test_822e55c31c0f248e9ac5e39c149','https://test.instamojo.com/api/1.1/');
$payid = $_GET["payment_request_id"];
try {
    $response = $api->paymentRequestStatus($payid);
  /*echo "<h4>Payment ID: " . $response['payments'][0]['payment_id'] . "</h4>" ;
    echo "<h4>Post ID: " . $response['payments'][0]['post_id'] . "</h4>" ;
    echo "<h4>Payment Name: " . $response['payments'][0]['buyer_name'] . "</h4>" ;
    echo "<h4>Payment Email: " . $response['payments'][0]['email'] . "</h4>" ;*/
    $email = $response['email'];
    $user_id = $_GET["userid"];
    $UserId = $_GET["userid"];
    $id = $_GET["id"];
    $deptid = $_GET["deptid"];
    $BatchId = $_GET['BatchId'];
    $query = "SELECT Type,Duration,CourseFees FROM tbl_courses WHERE id = '$id'";
$row = getRecord($query);
$CourseFees = $row['CourseFees'];
$Duration = $row['Duration'];

$query2 = "SELECT StartDate,BatchTime,Strength FROM tbl_batches WHERE id = '$BatchId'";
$row2 = getRecord($query2);
$StartDate = $row2['StartDate'];
$BatchTime = $row2['BatchTime'];
   
    $CurrDate = date('Y-m-d');
    $OrderTime = date('h:i a');
    $Amount = $response['payments'][0]['amount'];
     $payment_id = $response['payments'][0]['payment_id'];
      $payment_status = $response['payments'][0]['status'];
      $buyer_name = $response['payments'][0]['buyer_name'];
      $buyer_phone = $response['payments'][0]['buyer_phone'];
      $buyer_email = $response['payments'][0]['buyer_email'];
      $instrument_type = $response['payments'][0]['instrument_type'];
      $billing_instrument = $response['payments'][0]['billing_instrument'];
      $created_at = $response['payments'][0]['created_at'];  
      $sql3 = "SELECT * FROM tbl_payment_details WHERE payment_id='$payment_id'";
      $row = getRecord($sql3);
      $oldpayid = $row['payment_id'];
      if($oldpayid == $payment_id){}
        else{
      $sql = "INSERT INTO tbl_payment_details SET UserId='$UserId',PkgId='$PkgId',payment_id='$payment_id',payment_status='$payment_status',amount='$Amount',buyer_name='$buyer_name',buyer_phone='$buyer_phone',buyer_email='$buyer_email',instrument_type='$instrument_type',billing_instrument='$billing_instrument',created_at='$created_at'";
      $conn->query($sql);
    
      $sql2 = "UPDATE tbl_users SET CourseType='Paid',PackageStatus=1,PkgAmount='$Amount' WHERE id='$UserId'";
      $conn->query($sql2);
      
      $sql22 = "SELECT * FROM tbl_allocate_courses WHERE UserId='$UserId' AND DeptId='$deptid' AND CourseId='$id'";
$rncnt22 = getRow($sql22);
if($rncnt22 > 0){}
else{
$sql4 = "INSERT INTO tbl_allocate_courses SET UserId='$UserId',DeptId='$deptid',CourseId='$id',BatchId='$BatchId',StartDate='$StartDate',BatchTime='$BatchTime',Duration='$Duration',CourseType='Paid',CourseFees='$CourseFees',Status='1',Main=1,CreatedBy='$user_id',CreatedDate='$CreatedDate'";
$conn->query($sql4);
}
  }

?>
       <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "for Subscribing Course",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="../dashboard.php";
  }
}); });</script>
<?php
       
 }
catch (Exception $e) {
    print('Error: ' . $e->getMessage());
}
?>

</div> <!-- /container -->
</body>
</html>