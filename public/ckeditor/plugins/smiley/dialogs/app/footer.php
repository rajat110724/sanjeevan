  <div class="footer">
        <div class="row no-gutters justify-content-center">
            <div class="col-auto">
                <a href="dashboard.php" <?php if($PageName == 'Home') {?> class="" <?php } ?>>
                    <i class="material-icons">home</i>
                    <p>Home</p>
                </a>
            </div>
           
       
            <div class="col-auto">
                <a href="profile.php" <?php if($PageName == 'Profile') {?> class="active" <?php } ?>>
                    <i class="material-icons">account_circle</i>
                    <p>Profile</p>
                </a>
            </div>
            
            <div class="col-auto">
                <a href="choose-department.php" <?php if($PageName == 'course') {?> class="active" <?php } ?>>
                    <i class="material-icons">auto_stories</i>
                    <p>Exams</p>
                </a>
            </div>
            
            <div class="col-auto">
                <a href="change-course.php?deptid=<?php echo $_SESSION['DeptId'];?>" <?php if($PageName == 'refer') {?> class="active" <?php } ?>>
                    <i class="material-icons">auto_stories</i>
                    <p>Courses</p>
                </a>
            </div>

            
            
        </div>
    </div>
