<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee'){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Get employee_id from employees table using logged-in user_id
$user_id = $_SESSION['user_id'];
$sql = "SELECT employee_id FROM employees WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows !== 1){
    echo "Employee profile not found.";
    exit;
}
$employee = $res->fetch_assoc();
$employee_id = $employee['employee_id'];

// Handle leave request submission
if(isset($_POST['submit'])){
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO leaves (employee_id, leave_type, start_date, end_date, reason) 
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $employee_id, $leave_type, $start_date, $end_date, $reason);

    if($stmt->execute()){
        $message = "Leave request submitted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}

// Fetch employee's leave history
$sql = "SELECT * FROM leaves WHERE employee_id = ? ORDER BY start_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$leaves = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Requests</title>
    <link rel="stylesheet" href="../../assets/css/employee.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="../employee/dashboard.php">← Back</a>
        <div class="nav-title">My Leave Requests</div>
    </div>
    <div class="nav-actions">
        <a class="logout" href="../../logout.php">Logout</a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="card">
        <h2>Request Leave</h2>
        <?php if(!empty($message)) echo "<p style='color:green'>{$message}</p>"; ?>

        <form method="POST">
            <label>Leave Type:</label><br>
            <select name="leave_type" required>
                <option value="">--Select Type--</option>
                <option value="Sick">Sick</option>
                <option value="Vacation">Vacation</option>
                <option value="Others">Others</option>
            </select><br><br>

            <label>Start Date:</label><br>
            <input type="date" name="start_date" required><br><br>

            <label>End Date:</label><br>
            <input type="date" name="end_date" required><br><br>

            <label>Reason:</label><br>
            <textarea name="reason" rows="3" required></textarea><br><br>

            <button type="submit" name="submit">Submit Request</button>
        </form>
    </div>

    <div class="card">
        <h2>My Leave History</h2>
        <table>
            <tr>
                <th>Type</th>
                <th>Dates</th>
                <th>Status</th>
                <th>Reason</th>
            </tr>
            <?php while($row = $leaves->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                    <td><?php echo $row['start_date']." to ".$row['end_date']; ?></td>
                    <td>
                        <?php 
                            if($row['status'] == "Pending") echo "<span style='color:orange'>Pending</span>";
                            elseif($row['status'] == "Approved") echo "<span style='color:green'>Approved</span>";
                            else echo "<span style='color:red'>Rejected</span>";
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
