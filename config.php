<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hthtdh'); // تأكد من أن هذا هو اسم قاعدة البيانات الصحيح

// Create connection
 $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
 $conn->set_charset("utf8mb4");

// Create necessary tables if they don't exist
require_once 'functions.php';
createTables();
?>