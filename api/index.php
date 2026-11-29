<?php
// ------------------------------------------------------------
// api/index.php - Vercel entry point (not used on XAMPP).
// Vercel runs PHP only from the api folder, so every page request
// (for example /dashboard.php) is sent here and this file runs the
// matching page from the project folder.
// ------------------------------------------------------------
$pages = ["index", "register", "dashboard", "add_student", "edit_student",
          "delete_student", "xml_view", "students_xml", "logout"];

$page = isset($_GET['page']) ? $_GET['page'] : "index";
if (!in_array($page, $pages)) {
    http_response_code(404);
    exit("Page not found");
}
unset($_GET['page']);

chdir(dirname(__DIR__));          // so require 'config.php' etc. work
require dirname(__DIR__) . "/$page.php";
