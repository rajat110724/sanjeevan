<?php session_start();
require_once 'config.php';
$uid = $_REQUEST['uid'];
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$rncnt11 = getRow($sql11);
if($rncnt11 > 0){
    $row = getRecord($sql11);
    $_SESSION['User'] = $row;
}    
$UserId = $_SESSION['User']['id'];
$PageName = "Home";

if($_REQUEST['deptid'] != ''){
$deptid = $_REQUEST['deptid'];
$_SESSION['DeptId'] = $deptid;
}
if($_REQUEST['courseid'] != ''){
$courseid = $_REQUEST['courseid'];
$_SESSION['CourseId'] = $courseid;
}

$sql2 = "SELECT * FROM tbl_courses WHERE id='".$_SESSION['CourseId']."'";
    $row2 = getRecord($sql2);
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

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="manifest" href="manifest.json" />

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay" data-page="shop" style="text-align: center;">
    <?php include_once 'sidebar.php'; ?>

    <!-- Begin page content -->
    <main class="flex-shrink-0 main has-footer">
        <!-- Fixed navbar -->
      <?php include_once 'top_header.php'; ?>

        <!-- page content start -->

        <div class="main-container">
            <div class=" ">
         <h5><?php echo $row2['Name'];?></h5>
                       
                        <div class="row justify-content-equal no-gutters">
                            
                              
                             <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="subscribe-courses.php"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/my-course.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>My Course</small></p>
                                </div>
                            </div>
                            
                             <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=choose-test-series-type&tblname=tbl_test_series"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/7.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Test Series</small></p>
                                </div>
                            </div>
                            
                             <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="scholarship-test.php"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/scholarship.png" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Scholarship Test</small></p>
                                </div>
                            </div>
                            
                             <div class="col-4 col-md-2 " style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=online-classes&tblname=tbl_online_classes"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/4.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Online Classes</small></p>
                                </div>
                            </div>

                            <div class="col-4 col-md-2 " style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=study-material&tblname=tbl_study_materials"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/1.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Subject Wise Notes</small></p>
                                </div>
                            </div>

                              <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=resources&tblname=tbl_resources"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/8.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Resources</small></p>
                                </div>
                            </div>

                            <div class="col-4 col-md-2 " style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=mind-maps&tblname=tbl_mind_maps"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/1.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Mind Maps</small></p>
                                </div>
                            </div>

                            

                             


                          

                            <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=current-affairs&tblname=tbl_current_affairs"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/6.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Current Affairs</small></p>
                                </div>
                            </div>


                            <div class="col-4 col-md-2 " style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="departments.php?page=ques-papers&tblname=tbl_ques_papers"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/1.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Prev. Year Ques Paper</small></p>
                                </div>
                            </div>
                            
                           
                           <!-- <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="faqs.php"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/9.jpg" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>FAQ's</small></p>
                                </div>
                            </div>-->
                            
                            
                            <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="choose-department.php"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/exam.png" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Change Exam</small></p>
                                </div>
                            </div>
                            
                            
                            <div class="col-4 col-md-2" style="background-color: #fff;">
                               <div class="card-body p-2">
                                    <a href="change-course.php?deptid=<?php echo $_SESSION['DeptId'];?>"><div class="avatar avatar-60 mb-1 rounded">
                                        <div class="background">
                                            <img src="icons/course.png" alt="">
                                        </div>
                                    </div></a>
                                   <p class="text-secondary"><small>Change Course</small></p>
                                </div>
                            </div>

                           

                            
                        </div>
                        
                    
            </div>
           <br>
            <div class="container mb-4 px-0">
                <!-- Swiper -->
                <div class="swiper-container offerslide2tab1 text-center">
                    <div class="swiper-wrapper">
                         <?php 
                           $sql = "SELECT * FROM tbl_home_banners ORDER BY id ASC";
                           $rx = $conn->query($sql);
                          while($nx = $rx->fetch_assoc()){

                          ?>
                        <div class="swiper-slide">
                            <a href="banner-details.php?id=<?php echo $nx["id"];?>"><div class="card overflow-hidden">
                                <div class="background">
                                    <img src="<?php echo $UploadUrl;?>/uploads/<?php echo $nx["Photo"];?>" alt="">
                                </div>
                                <div class="card-body py-4 text-white" style="height:200px;">
                                   
                                </div>
                            </div></a>
                        </div>
                        <?php } ?>
                        
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination white-pagination text-left mb-3"></div>
                </div>
            </div>  
 
        </div>
    </main>

    <!-- footer-->
  <?php include_once 'footer.php'; ?>


    <!-- Required jquery and libraries -->
      <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>

    <!-- PWA app service registration and works -->
    <script src="js/pwa-services.js"></script>

    <!-- page level custom script -->
    <script src="js/app.js"></script>

   
    <script src="js/toastr.min.js"></script>
    
    <script>
        function logout(){
       Android.logout();
       window.location.href="logout.php";
  }
    </script>
</body>

</html>
