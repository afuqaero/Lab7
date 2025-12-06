<?php
session_start();

// Protected page
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

require_once 'Database.php';
require_once 'User.php';

// Get matric from URL (example: update_form.php?matric=A100)
$matric = $_GET['matric'];

$database = new Database();
$db = $database->getConnection();

$userObj = new User($db);

$user = $userObj->getUser($matric);

$db->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form action="update.php" method="post">

    <label>Matric</label><br>
    <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly><br><br>

    <label>Name</label><br>
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>

    <label>Access Level</label><br>
    <input type="text" name="role" value="<?php echo $user['role']; ?>" required><br><br>

    <button type="submit">Update</button>
    <a href="read.php">Cancel</a>

</form>

</body>
</html>
