<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

if(!isset($_GET['id'])){
    echo "No employee selected.";
    exit;
}

$employee_id = $_GET['id'];

// Optional: fetch attachment file to delete it from server
$sql = "SELECT attachments FROM employees WHERE employee_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 1){
    $employee = $result->fetch_assoc();
    if($employee['attachments'] != '' && file_exists('../../uploads/'.$employee['attachments'])){
        unlink('../../uploads/'.$employee['attachments']); // delete file
    }
}

// Delete employee record
$delete_sql = "DELETE FROM employees WHERE employee_id=?";
$delete_stmt = $conn->prepare($delete_sql);
$delete_stmt->bind_param("i", $employee_id);
$delete_stmt->execute();

if($delete_stmt->affected_rows > 0){
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting employee: " . $delete_stmt->error;
}
?>
