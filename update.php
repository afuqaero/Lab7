<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();
$userObj = new User($db);

$matric = $_POST['matric'];
$name = $_POST['name'];
$role = $_POST['role'];

$result = $userObj->updateUser($matric, $name, $role);

if ($result === true) {
    header("Location: read.php");
    exit();
} else {
    echo "Update failed: $result";
}
?>
