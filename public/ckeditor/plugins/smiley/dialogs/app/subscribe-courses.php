<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Subscribe Courses";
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
                    $sql3 = "SELECT * FROM tbl_courses WHERE Status=1 AND DeptId='".$_GET['deptid']."' AND Type='Paid'";
                    $rncnt3 = getRow($sql3);
                    if($rncnt3 > 0){
                    $res2 = getList($sql3);
                    foreach($res2 as $row){
                        $sql4 = "SELECT * FROM tbl_allocate_courses WHERE DeptId='".$_GET['deptid']."' AND CourseType='Paid' AND UserId='$UserId' AND CourseId='".$row['id']."'";
                        $rncnt4 = getRow($sql4);
                     ?>
                    <div class="col-12 col-md-6">
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto pr-0">
                                        <div class="avatar avatar-50 border-0 bg-default-light rounded-circle text-default">
                                           <?php if($row["Photo"] == '') {?>
                                      <img src="no_image.jpg" style="width: 50px;height: 50px;"> 
                                      <?php } else {?>
                                      <img src="<?php echo $UploadUrl;?>/uploads/<?php echo $row["Photo"];?>" style="width: 50px;height: 50px;">
                                      <?php }  ?>
                                        </div>
                                    </div>
                                    <div class="col-4 align-self-center">
                                        <a href="course-details.php?id=<?php echo $row['id'];?>&deptid=<?php echo $_GET['deptid'];?>"><h6 class="mb-1"><?php echo $row['Name'];?></h6></a>
                                          <p class="small text-secondary">Dur: <?php echo $row['Duration'];?></p>
                                        
                                    </div>
                                    <div class="col-auto align-self-center border-left">
                                        <h6 class="mb-1">&#8377; <?php echo number_format($row['CourseFees'],2);?></h6>
                                        <?php if($rncnt4 > 0){?>
                                        <a href="#" style="padding-top: 10px;"><button class="btn btn-sm btn-default rounded" style="font-size: 10px;background-color: #0feb0f;">Subscribed</button></a>     
                                        <?php } else{?>    
                                       <a href="subscribe-now.php?id=<?php echo $row['id'];?>&deptid=<?php echo $_GET['deptid'];?>" style="padding-top: 10px;"><button class="btn btn-sm btn-default rounded" style="font-size: 10px;">Subscribe</button></a> 
                                   <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } } else{?>
                        <h3 style="color:red;padding-left: 10px;font-size: 20px;">No Subscribe Courses Found</h3>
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
