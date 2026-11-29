<?php
// ------------------------------------------------------------
// delete_student.php - Delete Student Details (DELETE)
// First shows a confirmation page; the record is deleted only
// when the user clicks "Yes, Delete" (sent with POST).
// ------------------------------------------------------------
require 'config.php';
require_login();

$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    export_xml($conn);   // remove the student from students.xml as well

    header("Location: dashboard.php?msg=" . urlencode("Student record deleted."));
    exit;
}

// load the student so the user can see what will be deleted
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$s = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$s) {
    header("Location: dashboard.php?msg=" . urlencode("Student not found."));
    exit;
}

$page_title = "Delete Student";
require 'header.php';
?>
        <h2>Delete Student</h2>
        <div class="form confirm-box">
            <p class="warn">⚠ Are you sure you want to delete this student record? This cannot be undone.</p>
            <table>
                <tr><th>Register No</th><td><?php echo e($s['register_no']); ?></td></tr>
                <tr><th>Student Name</th><td><?php echo e($s['student_name']); ?></td></tr>
                <tr><th>Course</th><td><?php echo e($s['course']); ?></td></tr>
                <tr><th>Semester</th><td><?php echo e($s['semester']); ?></td></tr>
                <tr><th>Email ID</th><td><?php echo e($s['email']); ?></td></tr>
                <tr><th>Contact No</th><td><?php echo e($s['contact_no']); ?></td></tr>
            </table>
            <form method="post">
                <button type="submit" class="btn delete">Yes, Delete</button>
                <a href="dashboard.php" class="btn grey">Cancel</a>
            </form>
        </div>
<?php require 'footer.php'; ?>
