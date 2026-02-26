<?php
session_start();
include "config.php";
include "navbar.php";

if (isset($_POST['submit'])) {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO items (user_id, item_name, description, status)
            VALUES ('$user_id', '$item_name', '$description', '$status')";
    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
}
?>

<form method="POST">
    <table>
        <tr>
            <td>Item Name:</td>
            <td><input type="text" name="item_name"></td>
        </tr>
        <tr>
            <td>Description:</td>
            <td><textarea name="description"></textarea></td>
        </tr>
        <tr>
            <td>Status:</td>
            <td>
                <select name="status">
                    <option>Lost</option>
                    <option>Found</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><button name="submit">Submit</button></td>
        </tr>
    </table>
</form>