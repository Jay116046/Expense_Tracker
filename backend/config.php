<?php
// Do not output PHP errors directly to the client. Log them instead.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(0);

$servername = "localhost";
$username = "root"; // Default XAMPP username for XAMPP is usually 'root'
$password = ""; // Default XAMPP password is usually empty
$dbname = "expense_tracker";

// Create connection
// Configure error logging to a file so nothing is printed to stdout
$logFile = __DIR__ . DIRECTORY_SEPARATOR . 'php_errors.log';
ini_set('log_errors', '1');
ini_set('error_log', $logFile);

// Create connection only if mysqli is available
if (class_exists('mysqli')) {
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection (do not echo HTML). If connection fails, set $conn to null.
    if ($conn->connect_error) {
        error_log('Database connection failed: ' . $conn->connect_error);
        // Close if possible and set to null so callers can handle it.
        $conn = null;
    }
} else {
    error_log('mysqli extension not available in this PHP installation.');
    $conn = null;
}
// Intentionally no closing PHP tag to avoid accidental trailing whitespace