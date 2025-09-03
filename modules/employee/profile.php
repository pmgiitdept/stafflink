<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee'){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

$user_id = $_SESSION['user_id'];

// Fetch employee info
$sql = "SELECT e.*, d.name AS department, p.name AS position, u.username
        FROM employees e
        LEFT JOIN departments d ON e.department_id = d.department_id
        LEFT JOIN positions p ON e.position_id = p.position_id
        LEFT JOIN users u ON e.user_id = u.user_id
        WHERE e.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows !== 1){
    echo "Profile not found.";
    exit;
}
$employee = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../../assets/css/employee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="nav-title">My Profile</div>
    </div>
    <div class="nav-actions">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <img src="<?php echo $employee['attachments'] ? '../../uploads/'.$employee['attachments'] : '../../assets/img/default.png'; ?>" 
                 alt="Profile Picture" class="profile-img">
            <h2><?php echo htmlspecialchars($employee['first_name']." ".$employee['last_name']); ?></h2>
            <p><?php echo htmlspecialchars($employee['position']); ?> - <?php echo htmlspecialchars($employee['department']); ?></p>
        </div>
        <div class="profile-details">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($employee['username']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($employee['dob']); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($employee['contact']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($employee['address']); ?></p>
            <p><strong>Hire Date:</strong> <?php echo htmlspecialchars($employee['hire_date']); ?></p>
            <p><strong>Employment Type:</strong> <?php echo htmlspecialchars($employee['employment_type']); ?></p>
        </div>
    </div>
</div>

</body>
</html>
