<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1){
    header("Location: ../auth/login.php");
}

// Fetch all users
$result = $conn->query("SELECT users.*, roles.role_name 
FROM users 
JOIN roles ON users.role_id = roles.id");
?>

<h2>Welcome Admin 🚀</h2>
<a href="../auth/logout.php">Logout</a>

<h3>All Users</h3>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['role_name']; ?></td>
    <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure you want to delete this user?')">
       Delete
    </a>
</td>
</tr>
<?php endwhile; ?>

</table>