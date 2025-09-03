<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'HR'){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Fetch all employees for payslip dropdown (if needed in future)
// $sql = "SELECT employee_id, first_name, last_name FROM employees ORDER BY last_name, first_name";
// $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/hr_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-title">StaffLink HR Dashboard</div>
        <div class="nav-actions">
            <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <h2>Welcome HR Manager!</h2>

    <div class="dashboard-container">
        <div class="card employees">
            <i class="fas fa-users"></i>
            <h3>Manage Employees</h3>
            <a href="../employee/index.php">Go</a>
        </div>

        <div class="card departments">
            <i class="fas fa-building"></i>
            <h3>Departments</h3>
            <a href="../departments/index.php">Go</a>
        </div>

        <div class="card positions">
            <i class="fas fa-briefcase"></i>
            <h3>Positions</h3>
            <a href="../positions/index.php">Go</a>
        </div>

        <div class="card leave">
            <i class="fas fa-calendar-check"></i>
            <h3>Approve Leaves</h3>
            <a href="../leave/leave_request.php">Go</a>
        </div>
    </div>
</body>
</html>
