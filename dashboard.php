<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Auto logout after 15 minutes
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 900)){
    session_destroy();
    header("Location: login.php");
    exit;
}
$_SESSION['last_activity'] = time();

// Redirect users based on role
if($_SESSION['role'] === 'Admin'){
    header("Location: modules/admin/dashboard.php");
    exit;
} elseif($_SESSION['role'] === 'HR'){
    header("Location: modules/hr/dashboard.php");
    exit;
} else {
    header("Location: modules/employee/dashboard.php");
    exit;
}
?>
