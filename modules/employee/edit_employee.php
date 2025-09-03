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

// Fetch existing employee data
$sql = "SELECT * FROM employees WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows !== 1){
    echo "Employee not found.";
    exit;
}
$employee = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['submit'])){
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $department_id = $_POST['department_id'];
    $position_id = $_POST['position_id'];
    $hire_date = $_POST['hire_date'];
    $employment_type = $_POST['employment_type'];

    // Handle new attachment upload
    $attachments = $employee['attachments']; // keep old if not uploaded
    if(isset($_FILES['attachments']) && $_FILES['attachments']['name'] != ''){
        $file_name = $_FILES['attachments']['name'];
        $file_tmp = $_FILES['attachments']['tmp_name'];
        $destination = '../../uploads/' . $file_name;
        if(move_uploaded_file($file_tmp, $destination)){
            $attachments = $file_name;
        }
    }

    $update_sql = "UPDATE employees SET first_name=?, last_name=?, dob=?, contact=?, address=?, department_id=?, position_id=?, hire_date=?, employment_type=?, attachments=? WHERE employee_id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssssiissi", $first_name, $last_name, $dob, $contact, $address, $department_id, $position_id, $hire_date, $employment_type, $attachments, $employee_id);
    $update_stmt->execute();

    if($update_stmt->affected_rows >= 0){
        header("Location: index.php");
        exit;
    } else {
        $error = "Error updating employee: " . $update_stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="../../assets/css/edit_employee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- Navbar -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="index.php"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="nav-title">StaffLink HR Dashboard</div>
    </div>
    <div class="nav-actions">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="card">
        <h3>Edit Employee</h3>

        <?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($employee['first_name']); ?>" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($employee['last_name']); ?>" required>

            <label>Date of Birth:</label>
            <input type="date" name="dob" value="<?php echo $employee['dob']; ?>">

            <label>Contact:</label>
            <input type="text" name="contact" value="<?php echo htmlspecialchars($employee['contact']); ?>">

            <label>Address:</label>
            <textarea name="address"><?php echo htmlspecialchars($employee['address']); ?></textarea>

            <label>Department ID:</label>
            <input type="number" name="department_id" value="<?php echo $employee['department_id']; ?>">

            <label>Position ID:</label>
            <input type="number" name="position_id" value="<?php echo $employee['position_id']; ?>">

            <label>Hire Date:</label>
            <input type="date" name="hire_date" value="<?php echo $employee['hire_date']; ?>">

            <label>Employment Type:</label>
            <select name="employment_type">
                <option value="Full-time" <?php if($employee['employment_type']=='Full-time') echo 'selected'; ?>>Full-time</option>
                <option value="Part-time" <?php if($employee['employment_type']=='Part-time') echo 'selected'; ?>>Part-time</option>
                <option value="Contract" <?php if($employee['employment_type']=='Contract') echo 'selected'; ?>>Contract</option>
            </select>

            <label>Attachments:</label>
            <input type="file" name="attachments">
            <?php if($employee['attachments'] != ''): ?>
                <p>Current: <?php echo htmlspecialchars($employee['attachments']); ?></p>
            <?php endif; ?>

            <button type="submit" name="submit">Update Employee</button>
        </form>
    </div>
</div>
</body>
</html>
