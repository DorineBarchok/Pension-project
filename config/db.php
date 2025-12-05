<?php
// config/db.php

// Database credentials
$host = "localhost";        
$db_name = "digitalized_pensionsystem"; // Correct DB name
$username = "root";         
$password = "";             

// Create a connection
$conn = new mysqli($host, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to avoid encoding issues
$conn->set_charset("utf8");

?>