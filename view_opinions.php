<?php
session_start();
require 'db.php';

// Security check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['teacher_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$teacher_id = $_GET['teacher_id'];

// Get the Teacher's Details
$stmt = $conn->prepare("SELECT name, department FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get all the evaluations for this teacher
$evals_query = "SELECT e.rating, e.opinion, e.created_at, s.username
                FROM evaluations e
                JOIN students s ON e.student_id = s.id
                WHERE e.teacher_id = ?
                ORDER BY e.created_at DESC";
$stmt = $conn->prepare($evals_query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$evaluations = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Opinions - CDG</title>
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
        <div class="mb-4">
            <h3 class="fw-bold text-light mb-0"><?= htmlspecialchars($teacher['name']) ?></h3>
            <p class="text-secondary text-white-50"><?= htmlspecialchars($teacher['department']) ?></p>
        </div>

        <div class="row">
            <?php if ($evaluations->num_rows == 0): ?>
                <div class="col-12 text-center text-muted mt-5">
                    <i class="fas fa-folder-open fs-1 mb-3"></i>
                    <h5>No evaluations yet.</h5>
                </div>
            <?php else: ?>
                <?php while($eval = $evaluations->fetch_assoc()): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 card-custom h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fst-italic"><i class="fas fa-user-secret me-1"></i> Anonymous Student</span>
                                    <span class="text-muted small"><?= date('M d, Y', strtotime($eval['created_at'])) ?></span>
                                </div>
                                <div class="text-warning mb-2">
                                    <?php
                                    for($i = 1; $i <= 5; $i++) {
                                        echo ($i <= $eval['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star text-secondary"></i>';
                                    }
                                    ?>
                                </div>
                                <p class="text-dark mb-0 fst-italic">"<?= nl2br(htmlspecialchars($eval['opinion'])) ?>"</p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>