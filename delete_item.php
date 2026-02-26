<?php
session_start();
include "config.php";
include "navbar.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM items WHERE id=$id");

header("Location: search.php");
?>