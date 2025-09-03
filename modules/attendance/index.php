<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee'){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

$employee_id_sql = "SELECT employee_id FROM employees WHERE user_id=?";
$stmt = $conn->prepare($employee_id_sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$employee_id = $employee['employee_id'];

// Check if employee already clocked in today
$today = date("Y-m-d");
$check_sql = "SELECT * FROM attendance WHERE employee_id=? AND date=?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("is", $employee_id, $today);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$attendance_today = $check_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
</head>
<body>
<h2>Attendance</h2>

<?php if(!$attendance_today || $attendance_today['clock_out'] !== NULL): ?>
    <form method="POST" action="log.php">
        <input type="hidden" name="action" value="clock_in">
        <button type="submit">Clock In</button>
    </form>
<?php elseif($attendance_today['clock_in'] && !$attendance_today['clock_out']): ?>
    <form method="POST" action="log.php">
        <input type="hidden" name="action" value="clock_out">
        <button type="submit">Clock Out</button>
    </form>
<?php endif; ?>

</body>
</html>
