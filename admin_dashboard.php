<?php
session_start();
require 'db.php';

// Security check: Only admins allowed!
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// THE ANALYTICS ENGINE: Calculate average ratings and total reviews per teacher
$analytics_query = "
    SELECT
        t.id,
        t.name,
        t.department,
        COUNT(e.id) as total_reviews,
        IFNULL(AVG(e.rating), 0) as avg_rating
    FROM teachers t
    LEFT JOIN evaluations e ON t.id = e.teacher_id
    GROUP BY t.id
    ORDER BY avg_rating DESC
";
$teacher_stats = $conn->query($analytics_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CDG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="#">CDG Admin Dashboard</a>
            <div class="d-flex gap-2">
                <a href="manage_users.php" class="btn btn-outline-light btn-sm">Manage Users</a>
                <a href="admin_settings.php" class="btn btn-outline-light btn-sm"><i class="fas fa-cog"></i> Settings</a>
                <a href="logout.php" class="btn btn-danger btn-sm fw-bold">Log out</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5 fade-up">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-light">Teacher Performance Analytics</h3>
        </div>

        <div class="card shadow-sm border-0 card-custom">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3 px-4">Teacher Name</th>
                            <th class="py-3">Department</th>
                            <th class="py-3 text-center">Total Reviews</th>
                            <th class="py-3 text-center">Average Rating</th>
                            <th class="py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($stat = $teacher_stats->fetch_assoc()): ?>
                            <tr>
                                <td class="py-3 px-4 fw-bold text-dark"><?= htmlspecialchars($stat['name']) ?></td>
                                <td class="py-3 text-secondary"><?= htmlspecialchars($stat['department']) ?></td>
                                <td class="py-3 text-center fw-bold text-primary"><?= $stat['total_reviews'] ?></td>
                                <td class="py-3 text-center">
                                    <div class="text-warning fs-5">
                                        <?= number_format($stat['avg_rating'], 1) ?> <i class="fas fa-star"></i>
                                    </div>
                                </td>
                                <td class="py-3 text-center">
                                    <a href="view_opinions.php?teacher_id=<?= $stat['id'] ?>" class="btn btn-sm btn-success shadow-sm">View Opinions</a>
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