<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Add new department
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    if($stmt->affected_rows > 0){
        $message = "Department added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}

// Fetch departments
$dep_result = $conn->query("SELECT * FROM departments ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <link rel="stylesheet" href="../../assets/css/departments.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="../hr/dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="nav-title">StaffLink HR Dashboard</div>
    </div>
    <div class="nav-right">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container">

    <!-- Add Department Card -->
    <div class="card">
        <h3>Add Department</h3>
        <?php if(isset($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Department Name" required>
            <button type="submit" name="submit">Add Department</button>
        </form>
    </div>

    <!-- Existing Departments Card -->
    <div class="card">
        <h3>Existing Departments</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($dep = $dep_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $dep['department_id']; ?></td>
                        <td><?php echo $dep['name']; ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
