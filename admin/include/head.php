<?php
include_once('include/function.php');
if($obj->sis_check_adminauth( ) == 'failed') {
    header('location: index.php');
    exit();
} 
if( $obj->sis_check_adminauth( ) == 'success') {
?>

<!doctype html>
<!-- 
* Bootstrap Simple Admin Template
* Version: 2.1
* Author: Alexis Luna
* Website: https://github.com/alexis-luna/bootstrap-simple-admin-template
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/x-icon" href="<?php echo $obj->get_setting('site_icon_url'); ?>">
    <title>Admin Dashboard | <?php echo $obj->get_setting('site_logo_url'); ?></title>    
    <link href="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/css/master.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/css/custom.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/css/upload.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/vendor/flagiconcss/css/flag-icon.min.css" rel="stylesheet">
    
                                
</head>

<body>
    <div class="wrapper">
        <?php include_once('sidebar.php'); ?>
        <div id="body" class="active">
            <!-- navbar navigation component -->
            <nav class="navbar navbar-expand-lg navbar-white bg-white">
                <button type="button" id="sidebarCollapse" class="btn btn-light">
                    <i class="bi bi-menu-button-wide"></i><span></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="nav navbar-nav ms-auto">
                        <!--<li class="nav-item dropdown">-->
                        <!--    <div class="nav-dropdown">-->
                        <!--        <a href="#" id="nav1" class="nav-item nav-link dropdown-toggle text-secondary" data-bs-toggle="dropdown" aria-expanded="false">-->
                        <!--            <i class="fas fa-link"></i> <span>Quick Links</span> <i style="font-size: .8em;" class="fas fa-caret-down"></i>-->
                        <!--        </a>-->
                        <!--        <div class="dropdown-menu dropdown-menu-end nav-link-menu" aria-labelledby="nav1">-->
                        <!--            <ul class="nav-list">-->
                        <!--                <li><a href="" class="dropdown-item"><i class="fas fa-list"></i> Access Logs</a></li>-->
                        <!--                <div class="dropdown-divider"></div>-->
                        <!--                <li><a href="" class="dropdown-item"><i class="fas fa-database"></i> Back ups</a></li>-->
                        <!--                <div class="dropdown-divider"></div>-->
                        <!--                <li><a href="" class="dropdown-item"><i class="fas fa-cloud-download-alt"></i> Updates</a></li>-->
                        <!--                <div class="dropdown-divider"></div>-->
                        <!--                <li><a href="" class="dropdown-item"><i class="fas fa-user-shield"></i> Roles</a></li>-->
                        <!--            </ul>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</li>-->
                        <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <a href="#" id="nav2" class="nav-item nav-link dropdown-toggle text-secondary" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user"></i> <span>
                                    <?php $username = $obj->sis_query("SELECT name FROM admin"); echo $username['name']; ?>
                                    </span> <i style="font-size: .8em;" class="fas fa-caret-down"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end nav-link-menu">
                                    <ul class="nav-list">
                                        <li><a href="manage-profile.php" class="dropdown-item"><i class="fas fa-address-card"></i> Profile</a></li>
                                        <!-- <li><a href="dashboard.php" class="dropdown-item"><i class="fas fa-envelope"></i> Messages</a></li> -->
                                        <li><a href="setting.php" class="dropdown-item"><i class="fas fa-cog"></i> Settings</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="logout.php" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            <!-- end of navbar navigation -->
            <div class="content">
            <?php } ?>