<?php
// ------------------------------------------------------------
// index.php - Login page (splash page of the application)
// ------------------------------------------------------------
require 'config.php';

$error = "";
$msg   = "";
if (isset($_GET['registered']) && $_SERVER['REQUEST_METHOD'] != 'POST') {
    $msg = "Account created. Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $pass     = $_POST['password'];

    // look up the user (prepared statement prevents SQL injection)
    $stmt = mysqli_prepare($conn, "SELECT full_name, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['username']  = $username;
        $_SESSION['full_name'] = $row['full_name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Information System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="logo">🎓</div>
        <h1>Student Information System</h1>
        <p class="subtitle">University Academic Management Portal</p>

        <?php if ($error) echo "<div class='alert error'>" . e($error) . "</div>"; ?>
        <?php if ($msg)   echo "<div class='alert success'>" . e($msg) . "</div>"; ?>

        <form method="post" onsubmit="return validateLogin()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password">

            <button type="submit" class="btn">Login</button>
        </form>
        <p class="switch">New user? <a href="register.php">Sign up here</a></p>
    </div>
</body>
</html>
