<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Subjects";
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
                   if($_GET['page'] == 'resources'){
              $sql = "SELECT tc.Subjects FROM tbl_resource_subjects tc WHERE tc.DeptId='".$_GET['deptid']."' AND tc.CourseId='".$_GET['courseid']."'";
            }
            else if($_GET['page'] == 'current-affairs'){
              $sql = "SELECT tc.Subjects FROM tbl_current_affair_subjects tc WHERE tc.DeptId='".$_GET['deptid']."' AND tc.CourseId='".$_GET['courseid']."'";
            }
            else if($_GET['page'] == 'ques-papers'){
              $sql = "SELECT tc.Subjects FROM tbl_ques_paper_subjects tc WHERE tc.DeptId='".$_GET['deptid']."' AND tc.CourseId='".$_GET['courseid']."'";
            }
            else{
                   $sql = "SELECT tc.Subjects FROM tbl_courses tc WHERE tc.Status=1 AND tc.DeptId='".$_GET['deptid']."' AND id='".$_GET['courseid']."'"; 
               }
               //echo $sql;
            $row = getRecord($sql);
            $subjects2 = $row['Subjects'];
            if($subjects2==''){
               $subjects = 0; 
            }
            else{
              $subjects = $row['Subjects'];  
            }
            $sql2 = "SELECT * FROM tbl_subjects WHERE Status=1 AND id IN($subjects)";
            $res2 = getList($sql2);
            foreach($res2 as $result){ 
              $PageName = $_GET['page'].".php";
              $sql2 = "SELECT * FROM ".$_GET['tblname']." WHERE DeptId='".$_GET['deptid']."' AND SubjectId='".$result['id']."'";
              $row2 = getRecord($sql2);
             if($row2['SubTopicId']==0){
                            $url = $PageName."?deptid=".$_GET['deptid']."&courseid=".$_GET['courseid']."&subjectid=".$result['id']."&page=".$_GET['page'];
                        }
                        else{
                            $url = "sub-topics.php?deptid=".$_GET['deptid']."&courseid=".$_GET['courseid']."&subjectid=".$result['id']."&page=".$_GET['page'];
                        }
                    ?>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                              
                                <a href="<?php echo $url;?>">
                                
                               <!--  <div class="avatar avatar-60 bg-default-light rounded-circle text-default">
                                    <i class="material-icons vm md-36 text-template">subscriptions</i>
                                </div> -->
                                <h3 class="mb-0 font-weight-normal" style="font-size: 16px;color: black;"><?php echo $result['Name'];?></h3>
                                </a>
                            </div>
                        </div>
                    </div>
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
