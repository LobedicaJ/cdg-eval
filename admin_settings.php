<?php
session_start();
require 'db.php';

// Security check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$admin_id = $_SESSION['admin_id'];

// Handle the update request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_admin'])) {
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];

    // Check if they typed a new password or just want to change the username
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admins SET username = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_username, $hashed_password, $admin_id);
    } else {
        // Only update username
        $stmt = $conn->prepare("UPDATE admins SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $new_username, $admin_id);
    }

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success fw-bold'><i class='fas fa-check-circle me-2'></i>Admin credentials updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: That username might already be taken.</div>";
    }
    $stmt->close();
}

// Get the current username to show in the box
$stmt = $conn->prepare("SELECT username FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$current_admin = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Settings - CDG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="admin_dashboard.php">CDG Admin Dashboard</a>
            <div class="d-flex gap-2">
                <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5 fade-up">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-light">Account Settings</h3>
                    <p class="text-secondary text-white-50">Update your admin username and password.</p>
                </div>

                <?= $message ?>

                <div class="card shadow-sm border-0 card-custom p-4">
                    <form method="POST" action="">
                        
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">New Admin Username</label>
                            <input type="text" name="new_username" class="form-control" value="<?= htmlspecialchars($current_admin['username']) ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary fw-bold">New Password</label>
                            <div class="input-group">
                                <input type="password" name="new_password" id="adminPassword" class="form-control border-end-0" placeholder="Leave blank to keep current password">
                                <button class="btn border border-start-0 bg-white" type="button" onclick="togglePassword('adminPassword', 'adminEyeIcon')">
                                    <i class="fas fa-eye text-muted" id="adminEyeIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted mt-1 d-block">Only type here if you want to change it.</small>
                        </div>

                        <button type="submit" name="update_admin" class="btn btn-dark btn-lg w-100 fw-bold shadow-sm">Save Changes</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>