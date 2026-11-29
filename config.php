<?php
// ------------------------------------------------------------
// config.php - database connection and common helper functions
// Works on XAMPP (localhost) and on Vercel with a cloud MySQL.
// ------------------------------------------------------------

// Database settings: on Vercel they come from environment variables,
// on XAMPP the default values below are used.
$host     = getenv('DB_HOST') ?: "localhost";
$port     = (int) (getenv('DB_PORT') ?: 3306);
$user     = getenv('DB_USER') ?: "root";     // default XAMPP user
$password = getenv('DB_PASS') ?: "";         // default XAMPP password is empty
$database = getenv('DB_NAME') ?: "university_db";

// Connect PHP to the MySQL database (cloud MySQL needs an SSL connection)
$conn = mysqli_init();
$flags = 0;
if (getenv('DB_SSL')) {
    mysqli_ssl_set($conn, null, null, null, null, null);
    $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
}
if (!@mysqli_real_connect($conn, $host, $user, $password, $database, $port, null, $flags)) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Store PHP sessions in the MySQL "sessions" table.
// (Vercel runs PHP on many short-lived servers, so sessions saved
//  as files would be lost; the database keeps the user logged in.)
class DbSessionHandler implements SessionHandlerInterface {
    private $db;
    public function __construct($db) { $this->db = $db; }
    public function open($path, $name): bool { return true; }
    public function close(): bool { return true; }
    public function read($id): string|false {
        $stmt = mysqli_prepare($this->db, "SELECT data FROM sessions WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row ? $row['data'] : "";
    }
    public function write($id, $data): bool {
        $stmt = mysqli_prepare($this->db,
            "REPLACE INTO sessions (id, data, updated_at) VALUES (?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ss", $id, $data);
        return mysqli_stmt_execute($stmt);
    }
    public function destroy($id): bool {
        $stmt = mysqli_prepare($this->db, "DELETE FROM sessions WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "s", $id);
        return mysqli_stmt_execute($stmt);
    }
    public function gc($max_lifetime): int|false {
        mysqli_query($this->db, "DELETE FROM sessions WHERE updated_at < NOW() - INTERVAL 1 DAY");
        return 0;
    }
}
session_set_save_handler(new DbSessionHandler($conn), true);
session_start();

// Where students.xml is kept (Vercel only allows writing in /tmp)
define('XML_FILE', getenv('VERCEL') ? '/tmp/students.xml' : __DIR__ . '/students.xml');

// Only logged-in users may open the student pages
function require_login() {
    if (!isset($_SESSION['username'])) {
        header("Location: index.php");
        exit;
    }
}

// Escape text before printing it in HTML
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Write every student from MySQL into students.xml
// (called after every Add, Edit and Delete so the XML stays up to date)
function export_xml($conn) {
    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $root = $xml->createElement('students');
    $xml->appendChild($root);

    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY register_no");
    while ($row = mysqli_fetch_assoc($result)) {
        $s = $xml->createElement('student');
        $s->appendChild($xml->createElement('register_no', $row['register_no']));
        $s->appendChild($xml->createElement('name',        e($row['student_name'])));
        $s->appendChild($xml->createElement('course',      e($row['course'])));
        $s->appendChild($xml->createElement('semester',    $row['semester']));
        $s->appendChild($xml->createElement('email',       e($row['email'])));
        $s->appendChild($xml->createElement('contact',     $row['contact_no']));
        $root->appendChild($s);
    }
    $xml->save(XML_FILE);
}
?>
