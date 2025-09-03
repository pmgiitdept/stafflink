<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin'){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Handle Add Department
if(isset($_POST['add_department'])){
    $dept_name = $_POST['department_name'];
    if(!empty($dept_name)){
        $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
        $stmt->bind_param("s", $dept_name);
        $stmt->execute();
    }
}

// Handle Add Position
if(isset($_POST['add_position'])){
    $pos_name = $_POST['position_name'];
    if(!empty($pos_name)){
        $stmt = $conn->prepare("INSERT INTO positions (name) VALUES (?)");
        $stmt->bind_param("s", $pos_name);
        $stmt->execute();
    }
}

// Fetch Departments
$dep_result = $conn->query("SELECT * FROM departments ORDER BY name");
// Fetch Positions
$pos_result = $conn->query("SELECT * FROM positions ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <h2>StaffLink Admin</h2>
        </div>
        <div class="nav-right">
            <a class="logout" href="../../logout.php">Logout</a>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="card employees">
            <i class="fas fa-users"></i>
            <h3>Employees</h3>
            <a href="../employee/index.php">Manage Employees</a>
        </div>

        <div class="card leave">
            <i class="fas fa-calendar-check"></i>
            <h3>Leave Management</h3>
            <a href="../leave/index.php">Approve Leaves</a>
        </div>

        <div class="card performance">
            <i class="fas fa-chart-line"></i>
            <h3>Performance</h3>
            <a href="../performance/index.php">View Performance</a>
        </div>

        <div class="card recruitment">
            <i class="fas fa-briefcase"></i>
            <h3>Recruitment</h3>
            <a href="../recruitment/index.php">Job Postings</a>
        </div>

        <div class="card reports">
            <i class="fas fa-file-alt"></i>
            <h3>Reports</h3>
            <a href="../reports/index.php">View Reports</a>
        </div>
    </div>

    <div class="form-container">
        <div>
            <h3>Add Department</h3>
            <form method="POST">
                <input type="text" name="department_name" placeholder="Department Name" required>
                <button type="submit" name="add_department">Add Department</button>
            </form>
            <table>
                <tr><th>ID</th><th>Department Name</th></tr>
                <?php while($dep = $dep_result->fetch_assoc()): ?>
                    <tr><td><?php echo $dep['department_id']; ?></td><td><?php echo $dep['name']; ?></td></tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div>
            <h3>Add Position</h3>
            <form method="POST">
                <input type="text" name="position_name" placeholder="Position Name" required>
                <button type="submit" name="add_position">Add Position</button>
            </form>
            <table>
                <tr><th>ID</th><th>Position Name</th></tr>
                <?php while($pos = $pos_result->fetch_assoc()): ?>
                    <tr><td><?php echo $pos['position_id']; ?></td><td><?php echo $pos['name']; ?></td></tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
