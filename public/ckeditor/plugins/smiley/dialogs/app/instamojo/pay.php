<?php 
$purpose = "Payment";
$amount = $_GET["amount"];
//$amount = "10.00";
$name = $_GET["name"];
$phone = $_GET["phone"];
$email = $_GET["email"];
$userid = $_GET["userid"];
$id = $_GET["id"];
$deptid = $_GET['deptid'];
$BatchId = $_GET['BatchId'];
include 'src/instamojo.php';
//$api = new Instamojo\Instamojo('90bad99411f54d80d3f88c56733806bf', 'c6faccf82e01a4af18deeea18d76b2b3','https://www.instamojo.com/api/1.1/');
$api = new Instamojo\Instamojo('test_8cf378bc6919eb2a99d656f1f41', 'test_822e55c31c0f248e9ac5e39c149','https://test.instamojo.com/api/1.1/');
try {
    $response = $api->paymentRequestCreate(array(
        "purpose" => $purpose,
        "amount" => $amount,
        "buyer_name" => $name,
        "phone" => $phone,
        "email" => $email,
        "send_email" => true,
        "send_sms" => true,
        'allow_repeated_payments' => false,
       "redirect_url" => "https://naturepluswatertechnologies.in/yashacademy/app/instamojo/thankyou.php?userid=$userid&id=$id&deptid=$deptid&BatchId=$BatchId",
        "webhook" => "https://naturepluswatertechnologies.in/yashacademy/app/instamojo/webhook.php"
        ));
   $pay_ulr = $response['longurl'];
    header("Location: $pay_ulr");
    exit();
}
catch (Exception $e) {
    print('Error: ' . $e->getMessage());
}     
 ?>