<?php
// ------------------------------------------------------------
// register.php - Sign up page for new users
// ------------------------------------------------------------
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $pass      = $_POST['password'];

    // server-side validation (in addition to JavaScript validation)
    if ($full_name == "" || $username == "" || $email == "" || strlen($pass) < 6) {
        $error = "Please fill all fields. Password must be at least 6 characters.";
    } else {
        // check whether the username is already taken
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            $error = "Username already exists. Choose another one.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (full_name, username, email, password) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $full_name, $username, $email, $hash);
            mysqli_stmt_execute($stmt);
            header("Location: index.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Student Information System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="logo">📝</div>
        <h1>Create Account</h1>
        <p class="subtitle">Sign up to manage student records</p>

        <?php if ($error) echo "<div class='alert error'>" . e($error) . "</div>"; ?>

        <form method="post" onsubmit="return validateRegister()">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" placeholder="Enter full name">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a username">

            <label for="email">Email ID</label>
            <input type="text" id="email" name="email" placeholder="name@example.com">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 6 characters">

            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" placeholder="Re-enter password">

            <button type="submit" class="btn">Sign Up</button>
        </form>
        <p class="switch">Already have an account? <a href="index.php">Login</a></p>
    </div>
</body>
</html>
