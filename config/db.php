<?php
$conn = new mysqli("localhost", "root", "", "apex_task3", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "Database Connected Successfully!";
?>