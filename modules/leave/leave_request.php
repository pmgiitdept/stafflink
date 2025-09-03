<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Handle approval/rejection
if(isset($_GET['action']) && isset($_GET['id'])){
    $leave_id = intval($_GET['id']);
    $action = $_GET['action'];

    if(in_array($action, ['Approved', 'Rejected'])){
        $stmt = $conn->prepare("UPDATE leaves SET status = ? WHERE leave_id = ?");
        $stmt->bind_param("si", $action, $leave_id);
        $stmt->execute();
    }
    header("Location: index.php");
    exit;
}

// Fetch all leave requests
$sql = "SELECT l.leave_id, l.leave_type, l.start_date, l.end_date, l.status, l.reason,
               e.first_name, e.last_name, d.name AS department
        FROM leaves l
        JOIN employees e ON l.employee_id = e.employee_id
        LEFT JOIN departments d ON e.department_id = d.department_id
        ORDER BY l.start_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Management</title>
    <link rel="stylesheet" href="../../assets/css/hr_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-title">StaffLink HR Dashboard</div>
    <div class="nav-actions">
        <a class="back" href="../hr/dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container" style="flex-direction: column; align-items:center; gap:30px;">
    <h2>Leave Requests</h2>

    <div style="width:100%; max-width:1000px; overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Leave Type</th>
                    <th>Dates</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['first_name'].' '.$row['last_name']; ?></td>
                    <td><?php echo $row['department']; ?></td>
                    <td><?php echo $row['leave_type']; ?></td>
                    <td><?php echo $row['start_date']." to ".$row['end_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                    <td>
                        <?php 
                            if($row['status'] == "Pending") echo "<span style='color:orange'>Pending</span>";
                            elseif($row['status'] == "Approved") echo "<span style='color:green'>Approved</span>";
                            else echo "<span style='color:red'>Rejected</span>";
                        ?>
                    </td>
                    <td>
                        <?php if($row['status'] == "Pending"): ?>
                            <a href="?action=Approved&id=<?php echo $row['leave_id']; ?>" class="btn-action"><i class="fas fa-check"></i> Approve</a>
                            <a href="?action=Rejected&id=<?php echo $row['leave_id']; ?>" class="btn-action btn-danger"><i class="fas fa-times"></i> Reject</a>
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
