<?php
// ------------------------------------------------------------
// add_student.php - Add New Student (INSERT)
// ------------------------------------------------------------
require 'config.php';
require_login();

$error = "";
$s = ["register_no" => "", "student_name" => "", "course" => "",
      "semester" => "", "email" => "", "contact_no" => ""];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($s as $key => $value) {
        $s[$key] = trim($_POST[$key]);
    }

    // server-side validation
    if (in_array("", $s)) {
        $error = "All fields are required.";
    } elseif (!filter_var($s['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email ID.";
    } elseif (!preg_match('/^[0-9]{10}$/', $s['contact_no'])) {
        $error = "Contact number must be exactly 10 digits.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO students (register_no, student_name, course, semester, email, contact_no)
             VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssiss", $s['register_no'], $s['student_name'],
            $s['course'], $s['semester'], $s['email'], $s['contact_no']);

        try {
            mysqli_stmt_execute($stmt);
            export_xml($conn);   // keep students.xml up to date
            header("Location: dashboard.php?msg=" . urlencode("Student added successfully."));
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = "Register number " . $s['register_no'] . " already exists.";
        }
    }
}

$page_title = "Add Student";
$button = "Save Student";
require 'header.php';
?>
        <h2>Add New Student</h2>
        <?php if ($error) echo "<div class='alert error'>" . e($error) . "</div>"; ?>
        <?php require 'student_form.php'; ?>
<?php require 'footer.php'; ?>
