<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Test Type";
$UserId = $_SESSION['User']['id'];

 ?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?> 
        <div class="main-container">
            <div class="container">
               
                  
                 
                <div class="row text-center mt-3">
                    
                   <?php 
    $sql22 = "SELECT * FROM tbl_ts_type WHERE Status = '1'";    
    $row22 = getList($sql22);
    foreach($row22 as $rw){
    ?>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                               
                                <a href="test-series.php?Type=<?php echo $rw['id'];?>&catid=<?php echo $_REQUEST['catid'];?>&deptid=<?php echo $_GET['deptid'];?>&courseid=<?php echo $_GET['courseid'];?>&page=test-series&tblname=tbl_test_series">
                               
                                <h3 class="mb-0 font-weight-normal" style="font-size: 16px;color: black;"><?php echo $rw['Name'];?></h3>
                                </a>
                            </div>
                        </div>
                    </div>
                     <?php $i++;} ?>
                    
                  <!--  <div class="col-6 col-md-3">
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                               
                                <a href="test-series.php?deptid=<?php echo $_GET['deptid'];?>&courseid=<?php echo $_GET['courseid'];?>&page=test-series&tblname=tbl_test_series&Type=Prelims">
                               
                                <h3 class="mb-0 font-weight-normal" style="font-size: 16px;color: black;">Pre</h3>
                                </a>
                            </div>
                        </div>
                    </div>-->
                    
                </div>
                    
                       
               
            </div>
        </div>
    </main>
 <?php include_once 'footer.php'; ?>
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="vendor/swiper/js/swiper.min.js"></script>
<script src="js/main.js"></script>
<script src="js/color-scheme-demo.js"></script>
<script src="js/app.js"></script>
<script>
    function onDownloadFileFromUrl(url,filename){
         Android.onDownloadFileFromUrl(''+url+'',''+filename+'');
    }
</script>
</body>
</html>
