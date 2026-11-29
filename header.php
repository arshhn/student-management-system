<?php
// ------------------------------------------------------------
// header.php - common top bar and menu for all inner pages
// ------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> - Student Information System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
</head>
<body>
    <header class="topbar">
        <div class="brand">🎓 Student Information System</div>
        <nav>
            <a href="dashboard.php">Display Students</a>
            <a href="add_student.php">Add Student</a>
            <a href="xml_view.php">XML Page</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </header>
    <main class="container">
