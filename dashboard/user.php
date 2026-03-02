<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 2){
    header("Location: ../auth/login.php");
}
?>

<h2>Welcome User 👤</h2>
<a href="../auth/logout.php">Logout</a>