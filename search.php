<?php
session_start();
include "config.php";
include "navbar.php";

$search = "";

// Always create default query first
$query = "SELECT * FROM items";

// If search button clicked
if (isset($_POST['search'])) {
    $search = $_POST['keyword'];
    $query = "SELECT * FROM items 
              WHERE item_name LIKE '%$search%'";
}

// Execute query
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<h2>Search Items</h2>

<form method="POST">
    <input type="text" name="keyword" placeholder="Search item..." 
           value="<?php echo $search; ?>">
    <button name="search">Search</button>
</form>

<br>

<table border="1">
<tr>
    <th>Name</th>
    <th>Description</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['item_name']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="edit_item.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_item.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>