<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Fetch all attendance records
$sql = "SELECT a.*, e.first_name, e.last_name FROM attendance a 
        LEFT JOIN employees e ON a.employee_id=e.employee_id
        ORDER BY a.date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Reports</title>
</head>
<body>
<h2>Attendance Reports</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <td>
        <?php if($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'HR'): ?>
            <a href="edit.php?id=<?php echo $row['attendance_id']; ?>">Edit</a>
        <?php endif; ?>
    </td>
    <tr>
        <th>Employee</th>
        <th>Date</th>
        <th>Clock In</th>
        <th>Clock Out</th>
        <th>Work Hours</th>
        <th>Work Hours</th>
        <th>Overtime</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
        <td><?php echo $row['date']; ?></td>
        <td><?php echo $row['clock_in']; ?></td>
        <td><?php echo $row['clock_out']; ?></td>
        <td><?php echo round($row['work_hours'], 2); ?></td>
        <td><?php echo round($row['work_hours'], 2); ?></td>
        <td><?php echo round($row['overtime'], 2); ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
