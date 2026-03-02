<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1){
    header("Location: ../auth/login.php");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role_id = $_POST['role_id'];

    $update = $conn->prepare("UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
    $update->bind_param("ssii", $name, $email, $role_id, $id);
    $update->execute();

    header("Location: admin.php");
}
?>

<h2>Edit User</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
    
    Role:
    <select name="role_id">
        <option value="1" <?php if($user['role_id']==1) echo "selected"; ?>>Admin</option>
        <option value="2" <?php if($user['role_id']==2) echo "selected"; ?>>User</option>
    </select>
    <br><br>

    <button type="submit" name="update">Update</button>
</form>