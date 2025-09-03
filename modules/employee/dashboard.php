<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee'){
    header("Location: ../../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/employee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-title">StaffLink Employee Portal</div>
    <div class="nav-actions">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="card">
        <h2>Welcome, Employee!</h2>
        <ul class="menu">
            <li><a href="../leave/index.php"><i class="fas fa-calendar-alt"></i> Request Leave</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> View Profile</a></li>
        </ul>
    </div>
</div>

</body>
</html>
