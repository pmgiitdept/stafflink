<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';
require_once '../../assets/tcpdf/src/tcpdf.php';

// Determine employee_id
if($_SESSION['role'] === 'Employee'){
    // Employee can only view own payslip
    $sql_emp = "SELECT employee_id FROM employees WHERE user_id=?";
    $stmt_emp = $conn->prepare($sql_emp);
    $stmt_emp->bind_param("i", $_SESSION['user_id']);
    $stmt_emp->execute();
    $employee = $stmt_emp->get_result()->fetch_assoc();
    $employee_id = $employee['employee_id'];
} elseif($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'HR'){
    // Admin/HR can view any employee payslip (pass ?employee_id= in URL)
    $employee_id = $_GET['employee_id'] ?? null;
    if(!$employee_id){
        echo "No employee selected.";
        exit;
    }
}

// Fetch payroll data
$sql = "SELECT p.*, e.first_name, e.last_name, e.department_id, e.position_id 
        FROM payroll p 
        JOIN employees e ON p.employee_id = e.employee_id
        WHERE p.employee_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$pay = $stmt->get_result()->fetch_assoc();

// Fetch department and position
$sql_dep = "SELECT name FROM departments WHERE department_id=?";
$stmt_dep = $conn->prepare($sql_dep);
$stmt_dep->bind_param("i", $pay['department_id']);
$stmt_dep->execute();
$department = $stmt_dep->get_result()->fetch_assoc()['name'];

$sql_pos = "SELECT name FROM positions WHERE position_id=?";
$stmt_pos = $conn->prepare($sql_pos);
$stmt_pos->bind_param("i", $pay['position_id']);
$stmt_pos->execute();
$position = $stmt_pos->get_result()->fetch_assoc()['name'];

// Create new PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Title
$pdf->Cell(0, 10, 'Payslip', 0, 1, 'C');

// Employee Info
$pdf->Ln(5);
$pdf->Cell(0, 6, "Employee: {$pay['first_name']} {$pay['last_name']}", 0, 1);
$pdf->Cell(0, 6, "Department: {$department}", 0, 1);
$pdf->Cell(0, 6, "Position: {$position}", 0, 1);
$pdf->Cell(0, 6, "Pay Date: {$pay['pay_date']}", 0, 1);
$pdf->Ln(5);

// Payroll Details
$html = '
<table border="1" cellpadding="5">
    <tr>
        <th>Description</th>
        <th>Amount</th>
    </tr>
    <tr>
        <td>Basic Salary</td>
        <td>'.number_format($pay['basic_salary'],2).'</td>
    </tr>
    <tr>
        <td>Allowances</td>
        <td>'.number_format($pay['allowances'],2).'</td>
    </tr>
    <tr>
        <td>Overtime Pay</td>
        <td>'.number_format($pay['overtime_pay'],2).'</td>
    </tr>
    <tr>
        <td>Deductions</td>
        <td>'.number_format($pay['deductions'],2).'</td>
    </tr>
    <tr>
        <th>Net Salary</th>
        <th>'.number_format($pay['net_salary'],2).'</th>
    </tr>
</table>
';

$pdf->writeHTML($html, true, false, true, false, '');

// Output PDF to browser
$pdf->Output('Payslip_'.$pay['first_name'].'_'.$pay['last_name'].'.pdf', 'I');
