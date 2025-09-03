<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

if(!isset($_GET['id'])){
    echo "No attendance record selected.";
    exit;
}

$attendance_id = $_GET['id'];

// Fetch record
$sql = "SELECT a.*, e.first_name, e.last_name FROM attendance a 
        LEFT JOIN employees e ON a.employee_id=e.employee_id
        WHERE a.attendance_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $attendance_id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['submit'])){
    $clock_in = $_POST['clock_in'];
    $clock_out = $_POST['clock_out'];
    $work_hours = (strtotime($clock_out) - strtotime($clock_in)) / 3600;

    $update_sql = "UPDATE attendance SET clock_in=?, clock_out=?, work_hours=? WHERE attendance_id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssdi", $clock_in, $clock_out, $work_hours, $attendance_id);
    $update_stmt->execute();

    header("Location: reports.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance</title>
</head>
<body>
<h2>Edit Attendance: <?php echo $record['first_name'] . ' ' . $record['last_name']; ?></h2>
<form method="POST">
    <label>Clock In:</label><br>
    <input type="datetime-local" name="clock_in" value="<?php echo date('Y-m-d\TH:i', strtotime($record['clock_in'])); ?>"><br>

    <label>Clock Out:</label><br>
    <input type="datetime-local" name="clock_out" value="<?php echo $record['clock_out'] ? date('Y-m-d\TH:i', strtotime($record['clock_out'])) : ''; ?>"><br><br>

    <button type="submit" name="submit">Update</button>
</form>
<a href="reports.php">Back to Reports</a>
</body>
</html>
