<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Handle search/filter
$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$sql = "SELECT e.employee_id, u.username, e.first_name, e.last_name, e.contact, d.name AS department, p.name AS position, e.employment_type
        FROM employees e
        LEFT JOIN users u ON e.user_id = u.user_id
        LEFT JOIN departments d ON e.department_id = d.department_id
        LEFT JOIN positions p ON e.position_id = p.position_id
        WHERE e.first_name LIKE ? OR e.last_name LIKE ? OR u.username LIKE ?";

$stmt = $conn->prepare($sql);
$likeSearch = "%$search%";
$stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
    <link rel="stylesheet" href="../../assets/css/employee_list.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- Navigation -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="../hr/dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="nav-title">StaffLink HR Dashboard</div>
    </div>
    <div class="nav-actions">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="page-container">
    <div class="header-section">
        <h2>Employee List</h2>
        <a href="add_employee.php" class="btn-primary"><i class="fas fa-user-plus"></i> Add New Employee</a>
    </div>

    <!-- Search -->
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search by name or username" 
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit"><i class="fas fa-search"></i> Search</button>
    </form>

    <!-- Employee Table -->
    <div class="table-container">
        <table class="employee-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Contact</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Employment Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['employee_id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo $row['contact']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td><?php echo $row['position']; ?></td>
                <td><?php echo $row['employment_type']; ?></td>
                <td>
                    <a href="edit_employee.php?id=<?php echo $row['employee_id']; ?>" class="btn-action"><i class="fas fa-edit"></i> Edit</a>
                    <a href="delete_employee.php?id=<?php echo $row['employee_id']; ?>" onclick="return confirm('Are you sure?')" class="btn-action btn-danger"><i class="fas fa-trash-alt"></i> Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
