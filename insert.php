<?php
require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

// Get POST data
$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$role = $_POST['role'];

// Create user
$result = $user->createUser($matric, $name, $password, $role);

if ($result === true) {
    echo "Registration successful! <a href='login.php'>Click here to login</a>";
} else {
    echo "Registration failed: $result";
}

$db->close();
?>
