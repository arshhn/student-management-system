<?php
// ------------------------------------------------------------
// logout.php - end the session and go back to the login page
// ------------------------------------------------------------
require 'config.php';   // starts the session
session_destroy();
header("Location: index.php");
exit;
?>
