<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Test Series";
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
                <div class="card mb-4">
                  
                    <div class="accordion" id="accordionExample">
                    
                    <?php 
            $i=1;
            $sql2 = "SELECT ts.*,td.Name As Department,tc.Name As Course FROM tbl_test_series ts 
                     LEFT JOIN tbl_departments td ON ts.DeptId = td.id 
                     LEFT JOIN tbl_courses tc ON ts.CourseId = tc.id WHERE ts.Status=1
                     ORDER BY ts.id DESC"; 
            $res2 = getList($sql2);
            foreach($res2 as $row){ 
              $TestId = $row['id'];
              $sql = "SELECT * FROM tbl_result WHERE TestId='$TestId' AND UserId='$user_id'";
              $rncnt = getRow($sql);

              $StartDate = $row['StartDate'];
              $EndDate = $row['EndDate'];
              $StartTime = $row['StartTime'];
              $EndTime = $row['EndTime'];
              $StartTime = $StartDate . "" . $StartTime;
              //echo $StartTime;
              $EndTime = $EndDate . "" . $EndTime;
              //echo $EndTime;
              $time1 = strtotime($StartTime);
              $time2 = strtotime($EndTime);
              //echo "Time1:".$time1;
              $Curr_time = date('Y-m-d H:i');
              $currenttime = strtotime(date('Y-m-d H:i'));
              if($currenttime>=$time1)
                {
                  if($currenttime<=$time2)
                  {
                    $active=1;
                  }
                  else
                  {
                    $active=2;
                  }
                }
              else
                {
                  $active=2;
                }
                //echo $active;
              ?>
                    <div class="card">
                        <div class="card-header" id="headingTwo<?php echo $row['id']; ?>">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left px-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo<?php echo $row['id']; ?>" aria-expanded="false" aria-controls="collapseTwo<?php echo $row['id']; ?>">
                                    <?php echo $row['TestName']; ?>
                                </button>
                            </h2>
                        </div>
                        <div id="collapseTwo<?php echo $row['id']; ?>" class="collapse" aria-labelledby="headingTwo<?php echo $row['id']; ?>" data-parent="#accordionExample">
                            <div class="card-body">
                                <p><strong>Department : </strong> <?php echo $row['Department']; ?></p>
                                <p><strong>Course : </strong> <?php echo $row['Course']; ?></p>
                               <strong>Start Date - Time : </strong>
                               <p><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['StartDate']))); ?> - <?php echo date("h:i a", strtotime(str_replace('-', '/',$row['StartTime']))); ?></p>
                               <strong>End Date - Time : </strong> <p><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['EndDate']))); ?> - <?php echo date("h:i a", strtotime(str_replace('-', '/',$row['EndTime']))); ?></p>
                               <p><strong>Type : </strong> <?php echo $row['Type']; ?></p>
                               <p><strong>Fees : </strong>&#8377;<?php echo number_format($row["Fees"],2); ?></p>
                               <?php 
                if($active == 1){
                if($rncnt > 0){?>
                  <a href="view-result.php?testid=<?php echo $row['id']; ?>" class="btn btn-success btn-finish">View Result</a>
                <?php }
                else{
                if($row['Type'] == 'Paid'){?>
                <a href="start-test.php?testid=<?php echo $row['id']; ?>" class="btn btn-primary btn-finish">Pay & Start Test</a>
              <?php } else{?>
                 <a href="start-test.php?testid=<?php echo $row['id']; ?>" class="btn btn-primary btn-finish">Start Test</a>
              <?php } } }
              else{
                if($rncnt > 0){?>
                  <a href="view-result.php?testid=<?php echo $row['id']; ?>" class="btn btn-success btn-finish">View Result</a>
                <?php }
                 else{?>
                  <h5 style="color:red;">Expired</h5>
              <?php }} ?>
                               
                            </div>
                        </div>
                    </div>
                    <?php $i++;} ?>
                    
                </div>
                       
                </div>
            </div>
        </div>
    </main>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="vendor/swiper/js/swiper.min.js"></script>
<script src="js/main.js"></script>
<script src="js/color-scheme-demo.js"></script>
<script src="js/app.js"></script>
</body>
</html>
