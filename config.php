<?php
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $project_dir = "/demo_project/";
    $admin_dir = "/demo_project/admin/";
    
    define('BASE_URL', $protocol . $host . $project_dir);
    define('ADMIN_BASE_URL', $protocol . $host . $admin_dir);
}