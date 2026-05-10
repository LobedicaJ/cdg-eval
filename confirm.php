<?php
session_start();
require 'db.php';

// Security check: Redirect if not logged in or if they haven't filled out the form yet
if (!isset($_SESSION['student_id']) || !isset($_SESSION['draft_eval'])) {
    header("Location: evaluate.php");
    exit();
}

$draft = $_SESSION['draft_eval'];

// If they click "Confirm & Submit", save it to the database!
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_final'])) {
    $student_id = $_SESSION['student_id'];
    $teacher_id = $draft['teacher_id'];
    $rating = $draft['rating'];
    $opinion = $draft['opinion'];
    $reason = ''; // Leaving this blank since we combined opinion and reason in the form

    // Prepare the SQL statement to insert the evaluation safely
    $stmt = $conn->prepare("INSERT INTO evaluations (student_id, teacher_id, rating, opinion, reason) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $student_id, $teacher_id, $rating, $opinion, $reason);
    
    if ($stmt->execute()) {
        // Clear the temporary draft and go to the success page
        unset($_SESSION['draft_eval']);
        header("Location: success.php");
        exit();
    } else {
        $error = "Something went wrong. Please try again.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm - CDG Portal</title>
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
                        <h3 class="fw-bold text-dark">Review Your Feedback</h3>
                        <p class="text-muted">Please confirm your evaluation before submitting.</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>

                    <div class="bg-light p-4 rounded mb-4 border">
                        <h5 class="fw-bold cdg-green mb-1"><?= htmlspecialchars($draft['teacher_name']) ?></h5>
                        <p class="text-muted small mb-3">Teacher Evaluated</p>

                        <div class="mb-3">
                            <span class="fw-bold text-secondary d-block">Rating:</span>
                            <div class="text-warning fs-4">
                                <?php 
                                // Loop to display the stars based on the rating number
                                for($i = 1; $i <= 5; $i++) {
                                    if($i <= $draft['rating']) {
                                        echo '<i class="fas fa-star"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-secondary"></i>';
                                    }
                                }
                                ?>
                                <span class="text-dark fs-6 ms-2">(<?= $draft['rating'] ?> / 5)</span>
                            </div>
                        </div>

                        <div>
                            <span class="fw-bold text-secondary d-block">Your Opinion:</span>
                            <p class="mb-0 text-dark fst-italic">"<?= nl2br(htmlspecialchars($draft['opinion'])) ?>"</p>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <div class="d-flex gap-3">
                            <a href="evaluate.php" class="btn btn-secondary btn-lg w-50 fw-bold shadow-sm">Go Back</a>
                            
                            <button type="submit" name="submit_final" class="btn btn-success btn-lg w-50 fw-bold shadow-sm">Confirm</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>