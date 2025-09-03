<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

if(isset($_POST['submit'])){
    // Employee info
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $department_id = !empty($_POST['department_id']) ? $_POST['department_id'] : null;
    $position_id = !empty($_POST['position_id']) ? $_POST['position_id'] : null;
    $hire_date = $_POST['hire_date'];
    $employment_type = $_POST['employment_type'];

    // Handle attachments
    $attachments = '';
    if(isset($_FILES['attachments']) && $_FILES['attachments']['error'] == 0){
        $file_name = $_FILES['attachments']['name'];
        $file_tmp = $_FILES['attachments']['tmp_name'];
        $destination = '../../uploads/' . $file_name;
        if(move_uploaded_file($file_tmp, $destination)){
            $attachments = $file_name;
        }
    }

    // 1. Create user account
    $username = strtolower($first_name . '.' . $last_name);
    $default_password = password_hash('123456', PASSWORD_BCRYPT);
    $role = 'Employee';

    $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt_user->bind_param("sss", $username, $default_password, $role);
    $stmt_user->execute();

    if($stmt_user->affected_rows > 0){
        $user_id = $stmt_user->insert_id;

        // 2. Insert into employees
        $sql = "INSERT INTO employees (user_id, first_name, last_name, dob, contact, address, department_id, position_id, hire_date, employment_type, attachments)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssisss", $user_id, $first_name, $last_name, $dob, $contact, $address, $department_id, $position_id, $hire_date, $employment_type, $attachments);
        $stmt->execute();

        if($stmt->affected_rows > 0){
            $message = "Employee and user account created successfully! Default password: 123456";
        } else {
            $message = "Error adding employee: " . $stmt->error;
        }

    } else {
        $message = "Error creating user: " . $stmt_user->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="../../assets/css/add_employee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-left">
            <a class="back" href="../employee/index.php" style="color:#fff; text-decoration:none; font-weight:bold;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <div class="nav-title">StaffLink HR Dashboard</div>
        </div>
        <div class="nav-actions">
            <a class="logout" href="../../logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <div class="form-wrapper">
        <div class="form-card">
            <h2>Add Employee</h2>

            <?php if(!empty($message)) echo "<p class='message'>{$message}</p>"; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="first_name" placeholder="First Name" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="last_name" placeholder="Last Name" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" name="dob" placeholder="Date of Birth">
                </div>

                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="contact" placeholder="Contact">
                </div>

                <div class="input-group">
                    <i class="fas fa-home"></i>
                    <textarea name="address" placeholder="Address"></textarea>
                </div>

                <div class="input-group">
                    <i class="fas fa-building"></i>
                    <select name="department_id">
                        <option value="">-- Select Department --</option>
                        <?php
                        $dep_result = $conn->query("SELECT department_id, name FROM departments ORDER BY name");
                        while($dep = $dep_result->fetch_assoc()){
                            echo "<option value='{$dep['department_id']}'>{$dep['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="input-group">
                    <i class="fas fa-briefcase"></i>
                    <select name="position_id">
                        <option value="">-- Select Position --</option>
                        <?php
                        $pos_result = $conn->query("SELECT position_id, name FROM positions ORDER BY name");
                        while($pos = $pos_result->fetch_assoc()){
                            echo "<option value='{$pos['position_id']}'>{$pos['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="input-group">
                    <i class="fas fa-calendar-day"></i>
                    <input type="date" name="hire_date">
                </div>

                <div class="input-group">
                    <i class="fas fa-clock"></i>
                    <select name="employment_type">
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                    </select>
                </div>

                <div class="input-group">
                    <i class="fas fa-paperclip"></i>
                    <input type="file" name="attachments">
                </div>

                <button type="submit" name="submit">Add Employee</button>
            </form>
        </div>
    </div>
</body>
</html>
