<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'HR' && $_SESSION['role'] !== 'Admin')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Fetch employees with payroll info
$sql = "SELECT e.employee_id, e.first_name, e.last_name, p.net_salary, p.pay_date
        FROM employees e
        LEFT JOIN payroll p ON e.employee_id = p.employee_id
        ORDER BY e.last_name, e.first_name";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payroll Management</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #007BFF; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h2>Payroll Management</h2>
    <table>
        <tr>
            <th>Employee</th>
            <th>Net Salary</th>
            <th>Pay Date</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo number_format($row['net_salary'], 2); ?></td>
                <td><?php echo $row['pay_date']; ?></td>
                <td>
                    <a href="calculate.php?employee_id=<?php echo $row['employee_id']; ?>">Calculate</a> |
                    <a href="payslip.php?employee_id=<?php echo $row['employee_id']; ?>">View Payslip</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="../../modules/hr/dashboard.php">Back to HR Dashboard</a>
</body>
</html>
