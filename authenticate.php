<?php
session_start();
require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();

$userObj = new User($db);

$matric = $_POST['matric'];
$password = $_POST['password'];

$user = $userObj->authenticate($matric, $password);

if ($user !== false) {
    $_SESSION['matric'] = $user['matric'];
    $_SESSION['name']   = $user['name'];
    $_SESSION['role']   = $user['role'];

    header("Location: read.php");
    exit;
} else {
    echo "Invalid username or password, try <a href='login.php'>login</a> again.";
}
?>
