<?php
session_start();
require 'db.php';

// Security check: Redirect to login if they aren't logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

// --- QUICK SETUP: AUTO-CREATE TEST TEACHERS ---
$check_teachers = $conn->query("SELECT id FROM teachers LIMIT 1");
if ($check_teachers->num_rows == 0) {
    $conn->query("INSERT INTO teachers (name, department) VALUES 
        ('Mr. Juan Dela Cruz', 'IT Department'),
        ('Ms. Maria Clara', 'Mathematics'),
        ('Dr. Jose Rizal', 'History')");
}
// ----------------------------------------------

// Fetch all teachers for the dropdown
$teachers = $conn->query("SELECT * FROM teachers ORDER BY name ASC");

// If they submit the form, we save it to a SESSION temporarily and go to the confirm page!
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['review_eval'])) {
    $_SESSION['draft_eval'] = [
        'teacher_id' => $_POST['teacher_id'],
        'teacher_name' => $_POST['teacher_name'], // Hidden field so we know the name easily
        'rating' => $_POST['rating'],
        'opinion' => trim($_POST['opinion'])
    ];
    header("Location: confirm.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluate - CDG Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="animated-bg">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-5 fade-up" style="animation-delay: 0.1s;">
        <div class="container">
            <a class="navbar-brand fw-bold cdg-green" href="#">CDG Tell Us What You Think</a>
            <div class="d-flex">
                <a href="logout.php" class="btn btn-outline-secondary btn-sm fw-bold">Log out</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg p-4 p-md-5 card-custom fade-up" style="animation-delay: 0.2s;">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">Teacher Evaluation</h3>
                        <p class="text-muted">Your honest feedback helps us improve.</p>
                    </div>

                    <form method="POST" action="">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Select Teacher</label>
                            <select name="teacher_id" id="teacherSelect" class="form-select form-select-lg" required onchange="updateTeacherName()">
                                <option value="" disabled selected>Choose a teacher...</option>
                                <?php while($t = $teachers->fetch_assoc()): ?>
                                    <option value="<?= $t['id'] ?>" data-name="<?= htmlspecialchars($t['name']) ?>">
                                        <?= htmlspecialchars($t['name']) ?> (<?= htmlspecialchars($t['department']) ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="teacher_name" id="hiddenTeacherName">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary d-block">Overall Rating</label>
                            <div class="star-rating">
                                <input type="radio" id="star5" name="rating" value="5" required><label for="star5"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star4" name="rating" value="4"><label for="star4"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star3" name="rating" value="3"><label for="star3"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star2" name="rating" value="2"><label for="star2"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star1" name="rating" value="1"><label for="star1"><i class="fas fa-star"></i></label>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold text-secondary">Opinion: Why do you say so?</label>
                            <textarea name="opinion" class="form-control" rows="4" placeholder="Share your thoughts about this teacher's performance..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="review_eval" class="btn btn-success btn-lg fw-bold shadow-sm">Review & Confirm</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>