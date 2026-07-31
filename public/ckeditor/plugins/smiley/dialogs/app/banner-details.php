<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Details";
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
        <?php include_once 'back-header.php';
        
        $sql = "SELECT * FROM tbl_home_banners WHERE id='".$_GET['id']."'";
        $row = getRecord($sql);
        
        ?> 
        <div class="main-container">
            <div class="container">
               
                  
                 
                <div class="row ">
                 
                   
                    <div class="col-12 col-md-12">
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                                
                                
                                <div class="avatar  bg-default-light text-default rounded">
                                    <img src="<?php echo $UploadUrl;?>/uploads/<?php echo $row['Photo'];?>" width="100%">
                                    </div>
                                
                                <h5 style="padding-top:10px;padding-bottom:10px;" class="mb-0 font-weight-normal" style="font-size: 16px;color: black;"><strong><?php echo $row['Name'];?></h5></strong>
                                
                                <p style="text-align:justify;"><?php echo $row['Details'];?></p><br>
                                </a>
                            </div>
                        </div>
                    </div>
                  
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
