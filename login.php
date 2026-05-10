<?php
session_start();
require 'db.php';

$error = '';

// 2. Ensure Admin test account exists
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");
$check_admin = $conn->query("SELECT id FROM admins LIMIT 1");
if ($check_admin->num_rows == 0) {
    $hashed_pw = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password) VALUES ('admin01', '$hashed_pw')");
}
// -------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    // CHECK 1: Is this an Admin?
    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            header("Location: admin_dashboard.php"); // Go to Admin Panel
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $stmt->close(); // Close the previous query
        
        // CHECK 2: Not an admin? Is this a Student?
        $stmt = $conn->prepare("SELECT id, password FROM students WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($pass, $row['password'])) {
                $_SESSION['student_id'] = $row['id'];
                header("Location: evaluate.php"); // Go to Evaluation Form
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Account not found in our system.";
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CDG: Tell us What You Think</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg d-flex align-items-center vh-100">
    <div class="container text-center">
        <div class="card shadow-lg p-5 mx-auto border-0 card-custom fade-up" style="max-width: 450px;">
            
            <h2 class="cdg-header mb-1">Login</h2>
            <h5 class="text-muted mb-4">CDG: Tell us What You Think</h5>
            
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold text-secondary">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg" required>
                </div>
                
                <div class="mb-4 text-start">
                    <label class="form-label fw-bold text-secondary">Password</label>
                    <div class="input-group input-group-lg">
                        <input type="password" name="password" id="loginPassword" class="form-control border-end-0" required>
                        
                        <button class="btn border border-start-0 bg-white" type="button" onclick="togglePassword('loginPassword', 'loginEyeIcon')">
                            <i class="fas fa-eye text-muted" id="loginEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">Login</button>
            </form>
            
            <div class="mt-4 text-muted small">
                <p class="mb-0">Colegio de Getafe - Teacher Evaluation System</p>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>