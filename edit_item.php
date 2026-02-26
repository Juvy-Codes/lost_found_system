<?php
session_start();
include "config.php";
include "navbar.php";

$id = $_GET['id'];

// Get current data
$result = mysqli_query($conn, "SELECT * FROM items WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];

    $sql = "UPDATE items 
            SET item_name='$item_name',
                description='$description',
                status='$status'
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: search.php");
}
?>

<h2>Edit Item</h2>

<form method="POST">
    <table>
        <tr>
            <td>Item Name:</td>
            <td><input type="text" name="item_name" value="<?php echo $row['item_name']; ?>"></td>
        </tr>
        <tr>
            <td>Description:</td>
            <td><textarea name="description"><?php echo $row['description']; ?></textarea></td>
        </tr>
        <tr>
            <td>Status:</td>
            <td>
                <select name="status">
                    <option <?php if($row['status']=="Lost") echo "selected"; ?>>Lost</option>
                    <option <?php if($row['status']=="Found") echo "selected"; ?>>Found</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><button name="update">Update</button></td>
        </tr>
    </table>
</form>