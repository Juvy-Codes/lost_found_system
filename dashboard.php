<?php
session_start();
include "config.php";
include "navbar.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>