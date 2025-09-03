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

$action = $_POST['action'];
$today = date("Y-m-d");

if($action === 'clock_in'){
    $sql = "INSERT INTO attendance (employee_id, date, clock_in) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $employee_id, $today);
    $stmt->execute();
} elseif($action === 'clock_out'){
    $sql = "UPDATE attendance 
            SET clock_out = NOW(), 
                work_hours = TIMESTAMPDIFF(MINUTE, clock_in, NOW())/60,
                overtime = GREATEST(TIMESTAMPDIFF(MINUTE, clock_in, NOW())/60 - 8, 0)
            WHERE employee_id=? AND date=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $employee_id, $today);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
