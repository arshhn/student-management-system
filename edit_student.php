<?php
// ------------------------------------------------------------
// edit_student.php - Edit Student Details (UPDATE)
// ------------------------------------------------------------
require 'config.php';
require_login();

$id = (int) $_GET['id'];
$error = "";

// load the current details of this student
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$s = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$s) {
    header("Location: dashboard.php?msg=" . urlencode("Student not found."));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fields = ["register_no", "student_name", "course", "semester", "email", "contact_no"];
    foreach ($fields as $key) {
        $s[$key] = trim($_POST[$key]);
    }

    if ($s['register_no'] == "" || $s['student_name'] == "" || $s['course'] == "" ||
        $s['semester'] == "" || $s['email'] == "" || $s['contact_no'] == "") {
        $error = "All fields are required.";
    } elseif (!filter_var($s['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email ID.";
    } elseif (!preg_match('/^[0-9]{10}$/', $s['contact_no'])) {
        $error = "Contact number must be exactly 10 digits.";
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE students SET register_no = ?, student_name = ?, course = ?,
                                 semester = ?, email = ?, contact_no = ?
             WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssissi", $s['register_no'], $s['student_name'],
            $s['course'], $s['semester'], $s['email'], $s['contact_no'], $id);

        try {
            mysqli_stmt_execute($stmt);
            export_xml($conn);
            header("Location: dashboard.php?msg=" . urlencode("Student details updated successfully."));
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = "Register number " . $s['register_no'] . " already belongs to another student.";
        }
    }
}

$page_title = "Edit Student";
$button = "Update Student";
require 'header.php';
?>
        <h2>Edit Student Details</h2>
        <?php if ($error) echo "<div class='alert error'>" . e($error) . "</div>"; ?>
        <?php require 'student_form.php'; ?>
<?php require 'footer.php'; ?>
