<?php
session_start();
require 'db.php';

// Security check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

// Check for success messages from redirects
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') $message = "<div class='alert alert-success'>User added successfully!</div>";
    if ($_GET['msg'] == 'deleted') $message = "<div class='alert alert-success'>User successfully deleted!</div>";
    if ($_GET['msg'] == 'updated') $message = "<div class='alert alert-success'>User details updated successfully!</div>";
}

// ==============================
// 1. HANDLE ADDING NEW USERS
// ==============================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $username = trim($_POST['student_username']);
    $password = password_hash($_POST['student_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO students (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
        // Redirect immediately to clear the POST data from the browser!
        header("Location: manage_users.php?msg=added");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Error: Username might already exist.</div>";
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_teacher'])) {
    $name = trim($_POST['teacher_name']);
    $dept = trim($_POST['department']);
    $stmt = $conn->prepare("INSERT INTO teachers (name, department) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $dept);
    
    if ($stmt->execute()) {
        // Redirect immediately to clear the POST data from the browser!
        header("Location: manage_users.php?msg=added");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Error adding teacher.</div>";
    }
    $stmt->close();
}

// ==============================
// 2. HANDLE EDITING USERS
// ==============================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_student'])) {
    $id = $_POST['edit_student_id'];
    $username = trim($_POST['edit_username']);
    $password = $_POST['edit_password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE students SET username=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $hashed, $id);
    } else {
        $stmt = $conn->prepare("UPDATE students SET username=? WHERE id=?");
        $stmt->bind_param("si", $username, $id);
    }
    $stmt->execute();
    header("Location: manage_users.php?msg=updated");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_teacher'])) {
    $id = $_POST['edit_teacher_id'];
    $name = trim($_POST['edit_name']);
    $dept = $_POST['edit_dept'];
    $stmt = $conn->prepare("UPDATE teachers SET name=?, department=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $dept, $id);
    $stmt->execute();
    header("Location: manage_users.php?msg=updated");
    exit();
}

// ==============================
// 3. HANDLE DELETING USERS
// ==============================
if (isset($_GET['delete_student'])) {
    $id = $_GET['delete_student'];
    
    // Step 1: Delete the student's evaluations first (to clear the foreign key)
    $stmt_evals = $conn->prepare("DELETE FROM evaluations WHERE student_id = ?");
    $stmt_evals->bind_param("i", $id);
    $stmt_evals->execute();
    $stmt_evals->close();

    // Step 2: Now it is safe to delete the student
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: manage_users.php?msg=deleted");
    exit();
}

if (isset($_GET['delete_teacher'])) {
    $id = $_GET['delete_teacher'];
    
    // Step 1: Delete the evaluations linked to this teacher first
    $stmt_evals = $conn->prepare("DELETE FROM evaluations WHERE teacher_id = ?");
    $stmt_evals->bind_param("i", $id);
    $stmt_evals->execute();
    $stmt_evals->close();

    // Step 2: Now it is safe to delete the teacher
    $stmt = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: manage_users.php?msg=deleted");
    exit();
}

// ==============================
// 4. FETCH USERS INTO ARRAYS
// ==============================
$students_list = [];
$res_students = $conn->query("SELECT id, username FROM students ORDER BY id DESC");
while($row = $res_students->fetch_assoc()) {
    $students_list[] = $row;
}

$teachers_list = [];
$res_teachers = $conn->query("SELECT id, name, department FROM teachers ORDER BY id DESC");
while($row = $res_teachers->fetch_assoc()) {
    $teachers_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - CDG</title>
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
                <a href="admin_settings.php" class="btn btn-outline-light btn-sm"><i class="fas fa-cog"></i> Settings</a>
                <a href="logout.php" class="btn btn-danger btn-sm fw-bold">Log out</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5 fade-up">
        <div class="mb-4 text-center">
            <h3 class="fw-bold text-light">User Management</h3>
            <p class="text-secondary text-white-50">Register and manage students and teachers.</p>
        </div>

        <?= $message ?>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 card-custom h-100 p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-user-plus me-2"></i>Add New Student</h5>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">Student Username</label>
                            <input type="text" name="student_username" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="student_password" id="studentPassword" class="form-control border-end-0" required>
                                <button class="btn border border-start-0 bg-white" type="button" onclick="togglePassword('studentPassword', 'studentEyeIcon')">
                                    <i class="fas fa-eye text-muted" id="studentEyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" name="add_student" class="btn btn-dark w-100 fw-bold">Register Student</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 card-custom h-100 p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-chalkboard-teacher me-2"></i>Add New Teacher</h5>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold">Teacher Full Name</label>
                            <input type="text" name="teacher_name" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary fw-bold">Department</label>
                            <select name="department" class="form-select" required>
                                <option value="" disabled selected>Select Department...</option>
                                <option value="BSC">BS in Criminology</option>
                                <option value="BSIS">BS in Information System</option>
                                <option value="BAEL">BA in English Language</option>
                                <option value="BSN">BS in Nursing</option>
                                <option value="BSTM">BS in Tourism Management</option>
                            </select>
                        </div>
                        <button type="submit" name="add_teacher" class="btn btn-success w-100 fw-bold">Register Teacher</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-md-6">
                <div class="card shadow-sm border-0 card-custom h-100">
                    <div class="card-header bg-dark text-white fw-bold"><i class="fas fa-users me-2"></i>Registered Students</div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <tbody>
                                <?php foreach($students_list as $student): ?>
                                    <tr>
                                        <td class="py-3 px-3 fw-bold align-middle"><?= htmlspecialchars($student['username']) ?></td>
                                        <td class="py-3 px-3 text-end">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editStudent<?= $student['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                            <a href="?delete_student=<?= $student['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 card-custom h-100">
                    <div class="card-header bg-success text-white fw-bold"><i class="fas fa-chalkboard-teacher me-2"></i>Registered Teachers</div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <tbody>
                                <?php foreach($teachers_list as $teacher): ?>
                                    <tr>
                                        <td class="py-3 px-3 align-middle">
                                            <div class="fw-bold"><?= htmlspecialchars($teacher['name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($teacher['department']) ?></small>
                                        </td>
                                        <td class="py-3 px-3 text-end align-middle">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editTeacher<?= $teacher['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                            <a href="?delete_teacher=<?= $teacher['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this teacher?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php foreach($students_list as $student): ?>
        <div class="modal fade" id="editStudent<?= $student['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Student</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="edit_student_id" value="<?= $student['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold">Username</label>
                                <input type="text" name="edit_username" class="form-control" value="<?= htmlspecialchars($student['username']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold">New Password (leave blank to keep current)</label>
                                <input type="password" name="edit_password" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_student" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php foreach($teachers_list as $teacher): ?>
        <div class="modal fade" id="editTeacher<?= $teacher['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Teacher</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="edit_teacher_id" value="<?= $teacher['id'] ?>">
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold">Full Name</label>
                                <input type="text" name="edit_name" class="form-control" value="<?= htmlspecialchars($teacher['name']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary fw-bold">Department</label>
                                <select name="edit_dept" class="form-select" required>
                                    <option value="IT Department" <?= ($teacher['department'] == 'IT Department') ? 'selected' : '' ?>>IT Department</option>
                                    <option value="Business Administration" <?= ($teacher['department'] == 'Business Administration') ? 'selected' : '' ?>>Business Administration</option>
                                    <option value="Education" <?= ($teacher['department'] == 'Education') ? 'selected' : '' ?>>Education</option>
                                    <option value="General Education" <?= ($teacher['department'] == 'General Education') ? 'selected' : '' ?>>General Education</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="update_teacher" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>