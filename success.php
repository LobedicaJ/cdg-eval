<?php
session_start();

// Security check
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - CDG Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg d-flex align-items-center vh-100">

    <div class="container text-center">
        <div class="card shadow-lg p-5 mx-auto border-0 card-custom fade-up" style="max-width: 500px;">
            
            <div class="mb-4">
                <i class="fas fa-check-circle cdg-green" style="font-size: 5rem;"></i>
            </div>

            <h2 class="fw-bold text-dark mb-2">Submitted Successfully!</h2>
            <p class="text-muted mb-5">Thank you for sharing your thoughts. Your feedback helps Colegio de Getafe improve our teaching standards.</p>

            <div class="d-grid gap-3">
                <a href="evaluate.php" class="btn btn-success btn-lg fw-bold shadow-sm">
                    <i class="fas fa-user-tie me-2"></i> Evaluate Next Teacher
                </a>
                
                <a href="logout.php" class="btn btn-outline-secondary btn-lg fw-bold">
                    <i class="fas fa-sign-out-alt me-2"></i> Log out
                </a>
            </div>
            
        </div>
    </div>

</body>
</html>