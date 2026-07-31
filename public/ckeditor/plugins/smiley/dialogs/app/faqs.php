<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "FAQ's";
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
                        $srno = 1;
                        $sql = "SELECT * FROM tbl_faqs ORDER BY id DESC";
                        $rx = $conn->query($sql);
                        while($nx = $rx->fetch_assoc()){
                    ?>
                    <div class="card">
                        <div class="card-header" id="headingThree<?php echo $nx['id']; ?>">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left px-0 collapsed" type="button" data-toggle="collapse" data-target="#collapseThree<?php echo $nx['id']; ?>" aria-expanded="false" aria-controls="collapseThree<?php echo $nx['id']; ?>">
                                    <?php echo $nx['Question']; ?>
                                </button>
                            </h2>
                        </div>
                        <div id="collapseThree<?php echo $nx['id']; ?>" class="collapse" aria-labelledby="headingThree<?php echo $nx['id']; ?>" data-parent="#accordionExample">
                            <div class="card-body">
                                <p style="text-align:justify;"><?php echo $nx['Answer']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php $srno++;} ?>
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
