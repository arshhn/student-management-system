<?php
// ------------------------------------------------------------
// dashboard.php - Display Student Details (SELECT)
// ------------------------------------------------------------
require 'config.php';
require_login();

// optional search by register number, name or course
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
if ($search != "") {
    $like = "%" . $search . "%";
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM students
         WHERE register_no LIKE ? OR student_name LIKE ? OR course LIKE ?
         ORDER BY register_no");
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY register_no");
}

// small statistics for the summary cards
$total   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students"))[0];
$courses = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT course) FROM students"))[0];

$page_title = "Dashboard";
require 'header.php';
?>
        <h2>Welcome, <?php echo e($_SESSION['full_name']); ?></h2>

        <?php if (isset($_GET['msg'])) echo "<div class='alert success'>" . e($_GET['msg']) . "</div>"; ?>

        <div class="cards">
            <div class="card"><span><?php echo $total; ?></span>Total Students</div>
            <div class="card"><span><?php echo $courses; ?></span>Courses</div>
            <div class="card"><a href="xml_view.php">View XML Records &rarr;</a></div>
        </div>

        <div class="toolbar">
            <form method="get" class="search">
                <input type="text" name="search" placeholder="Search by register no, name or course"
                       value="<?php echo e($search); ?>">
                <button class="btn small">Search</button>
            </form>
            <a href="add_student.php" class="btn small">+ Add New Student</a>
        </div>

        <table>
            <tr>
                <th>Register No</th><th>Student Name</th><th>Course</th>
                <th>Semester</th><th>Email ID</th><th>Contact No</th><th>Actions</th>
            </tr>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="7" class="empty">No student records found.</td></tr>
            <?php endif; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo e($row['register_no']); ?></td>
                <td><?php echo e($row['student_name']); ?></td>
                <td><?php echo e($row['course']); ?></td>
                <td><?php echo e($row['semester']); ?></td>
                <td><?php echo e($row['email']); ?></td>
                <td><?php echo e($row['contact_no']); ?></td>
                <td class="actions">
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn small edit">Edit</a>
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn small delete">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
<?php require 'footer.php'; ?>
