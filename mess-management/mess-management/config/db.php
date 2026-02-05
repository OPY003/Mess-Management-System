<?php
// Database connection configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'messmanagement');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Connection failed. Please try again later.");
}

// Set charset to utf8
$conn->set_charset("utf8");

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Global function for executing queries
function query($sql) {
    global $conn;
    return $conn->query($sql);
}

// Global function for prepared statements
function prepare($sql) {
    global $conn;
    return $conn->prepare($sql);
}

// Global function to escape strings
function escape($str) {
    global $conn;
    return $conn->real_escape_string($str);
}
?>
