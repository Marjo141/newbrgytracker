<?php
// Database configuration: adjust user/password for your XAMPP MySQL setup.
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'barangay_borrow_checker');

define('APP_NAME', 'Barangay Borrow Checker Management System');

define('BASE_URL', ''); // leave empty when using direct URLs or adjust if installed in a subfolder

function db_connect() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
