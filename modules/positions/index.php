<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'HR')){
    header("Location: ../../login.php");
    exit;
}

include '../../includes/config.php';

// Add new position
if(isset($_POST['submit'])){
    $name = trim($_POST['name']);
    if(!empty($name)){
        $stmt = $conn->prepare("INSERT INTO positions (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        if($stmt->affected_rows > 0){
            $message = "Position added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
    } else {
        $message = "Position name cannot be empty.";
    }
}

// Delete a position
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM positions WHERE position_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if($stmt->affected_rows > 0){
        $message = "Position deleted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}

// Fetch all positions
$result = $conn->query("SELECT * FROM positions ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Positions Management</title>
    <link rel="stylesheet" href="../../assets/css/positions.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-left">
        <a class="back" href="../hr/dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
        <div class="nav-title">StaffLink HR Dashboard</div>
    </div>
    <div class="nav-right">
        <a class="logout" href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="dashboard-container">

    <!-- Add Position Card -->
    <div class="card">
        <h3>Add New Position</h3>
        <?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Position Name" required>
            <button type="submit" name="submit">Add Position</button>
        </form>
    </div>

    <!-- Existing Positions Card -->
    <div class="card">
        <h3>Existing Positions</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Position Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['position_id']; ?>" 
                               class="btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this position?')">
                               <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
