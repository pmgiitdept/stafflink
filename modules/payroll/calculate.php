<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Get employee_id from GET
$employee_id = $_GET['employee_id'] ?? null;
if(!$employee_id){
    echo "No employee selected for payroll calculation.";
    exit;
}

// Define payroll period (current month)
$start_date = date("Y-m-01");
$end_date   = date("Y-m-t");

// 1. Fetch total overtime from attendance
$sql_att = "SELECT SUM(work_hours - 8) AS total_overtime FROM attendance 
            WHERE employee_id=? AND date BETWEEN ? AND ?";
$stmt_att = $conn->prepare($sql_att);
$stmt_att->bind_param("iss", $employee_id, $start_date, $end_date);
$stmt_att->execute();
$att_result = $stmt_att->get_result();
$attendance = $att_result->fetch_assoc();
$total_overtime = $attendance['total_overtime'] ?? 0;
if($total_overtime < 0) $total_overtime = 0;

// 2. Fetch payroll data
$sql_pay = "SELECT * FROM payroll WHERE employee_id=?";
$stmt_pay = $conn->prepare($sql_pay);
$stmt_pay->bind_param("i", $employee_id);
$stmt_pay->execute();
$pay_data = $stmt_pay->get_result()->fetch_assoc();

// 3. If payroll does not exist, get default salary values from employee setup
if(!$pay_data){
    // Fetch salary setup from HR form or employees table (example assumes HR sets default salary)
    $sql_emp = "SELECT basic_salary, allowances, deductions FROM employees WHERE employee_id=?";
    $stmt_emp = $conn->prepare($sql_emp);
    $stmt_emp->bind_param("i", $employee_id);
    $stmt_emp->execute();
    $emp_data = $stmt_emp->get_result()->fetch_assoc();

    $basic_salary = $emp_data['basic_salary'] ?? 0;
    $allowances   = $emp_data['allowances'] ?? 0;
    $deductions   = $emp_data['deductions'] ?? 0;

    // Insert payroll record
    $insert_sql = "INSERT INTO payroll (employee_id, basic_salary, allowances, deductions, overtime_pay, net_salary, pay_date)
                   VALUES (?, ?, ?, ?, 0, 0, ?)";
    $today = date("Y-m-d");
    $stmt_insert = $conn->prepare($insert_sql);
    $stmt_insert->bind_param("iddds", $employee_id, $basic_salary, $allowances, $deductions, $today);
    $stmt_insert->execute();

    $pay_data = [
        'basic_salary' => $basic_salary,
        'allowances'   => $allowances,
        'deductions'   => $deductions
    ];
}

// 4. Calculate hourly rate and overtime pay
$standard_hours = 160;
$hourly_rate = $pay_data['basic_salary'] / $standard_hours;
$overtime_pay = $total_overtime * $hourly_rate * 1.5;

// 5. Calculate net salary
$net_salary = $pay_data['basic_salary'] + $pay_data['allowances'] + $overtime_pay - $pay_data['deductions'];

// 6. Update payroll
$update_sql = "UPDATE payroll SET overtime_pay=?, net_salary=?, pay_date=? WHERE employee_id=?";
$stmt_update = $conn->prepare($update_sql);
$today = date("Y-m-d");
$stmt_update->bind_param("ddsi", $overtime_pay, $net_salary, $today, $employee_id);
$stmt_update->execute();

if($stmt_update->affected_rows > 0){
    echo "Payroll calculated successfully for Employee ID {$employee_id}.<br>";
    echo "Net Salary: " . number_format($net_salary, 2) . "<br>";
    echo "Overtime Pay: " . number_format($overtime_pay, 2);
} else {
    echo "Payroll calculated successfully, but no changes were made (possibly first calculation).";
}
?>
