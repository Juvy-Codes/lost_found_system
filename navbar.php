<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<style>
    .nav-bar { 
        padding: 7px 0; 
        font-family: sans-serif; 
    }
    .nav-bar a { 
        margin: 0 10px; /* Adds space on both sides of the links */
        text-decoration: none; 
        color: black;
    }
</style>

<div class="nav-bar">
    <hr>
    <a href="dashboard.php">Dashboard</a> |
    <a href="create_item.php">Report Item</a> |
    <a href="search.php">Search</a> |
    <a href="logout.php">Logout</a>
    <hr>
</div>