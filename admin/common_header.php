<?php
// require_once('../config.php');
require_once dirname(__DIR__) . '/config.php';
require_once('../get_data.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>Headers Listing</title>
<?php // $base_var = 'http://localhost:8080/demo_project/admin';?>
<link rel="stylesheet" href="<?php echo ADMIN_BASE_URL;?>css/admin_style.css">
</head>
<body>
    
<div class="navbar">

    <div class="logo">
        Admin Panel
    </div>

    <div class="nav-links">
        <!-- <a href="dashboard.php">Dashboard</a> -->
        <a href="<?php echo ADMIN_BASE_URL.'headers/list.php'; ?>">Headers</a>
        <a href="<?php echo ADMIN_BASE_URL.'sliders/list.php'; ?>">Slider</a>
    </div>

</div>