<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Online Classes";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?> 
        <div class="main-container">
            
            <div class="container mb-4">
               
                <div class="row">
                    <?php 
                    $i=1;
                    $sql3 = "SELECT * FROM tbl_online_classes WHERE DeptId='".$_GET['deptid']."'";
                    if($Type == 'Paid'){
                $sql3.="  AND BatchId IN($BatchId)";
            }
            else{
               $sql3.="  "; 
            }
                    $rncnt3 = getRow($sql3);
                    if($rncnt3 > 0){
                    $res2 = getList($sql3);
                    foreach($res2 as $row){ ?>
                    <div class="col-12 col-md-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <!-- <div class="col-auto">
                                        <div class="avatar avatar-50 bg-default-light text-default rounded">
                                     <?php if($row["Photo"] == '') {?>
                                      <img src="no_image.jpg" style="width: 50px;height: 50px;"> 
                                      <?php } else if(file_exists($UploadUrl.'/uploads/'.$row["Photo"])){?>
                                      <img src="<?php echo $UploadUrl;?>/uploads/<?php echo $row["Photo"];?>" style="width: 50px;height: 50px;">
                                      <?php }  else{?>
                                      <img src="no_image.jpg" style="width: 50px;height: 50px;"> 
                                      <?php } ?>
                                    
                                        </div>
                                    </div> -->
                                    <div class="col">
                                        <a href="online-classes-details.php?id=<?php echo $row["id"];?>"><h5 class="mb-1"><?php echo $row["SessionName"];?> </h5></a>
                                        <p class="text-secondary" style="text-align:justify;"><?php echo $row["ShortDetails"];?></p>

                                    </div>
                                    <?php 
                                $url =  $SiteUrl.'uploads/'.$row["File"];
                                if($row["File"] == ''){} 
                                else {?> 
                                    <div class="col-auto pl-0">
                                        <a href="JavaScript:Void(0);" 
onclick="onDownloadFileFromUrl('<?php echo $url;?>','<?php echo $row["File"];?>')"><button class="btn btn-40 bg-default-light text-default rounded-circle">
                                            <i class="fa fa-download"></i>
                                        </button></a>
                                    </div>
                                    <?php } ?>
                                </div>
                               
                            </div>
                        </div>
                    </div>
                    <?php }} else{?>
                        <h3 style="color:red;padding-left: 10px;font-size: 20px;">No Online Classes Found</h3>
                    <?php } ?>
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
