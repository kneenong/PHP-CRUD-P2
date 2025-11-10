<?php
session_start();
include_once 'database.php';
include_once 'models/User.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    // Get form data
    $user->full_name = $_POST['full_name'];
    $user->email = $_POST['email'];
    $user->username = $_POST['username'];
    $user->password = $_POST['password'];

    try {
        // Create the user
        if($user->create()) {
            header('Location: profile.php?message=created');
            exit();
        } else {
            header('Location: profile.php?error=create_failed');
            exit();
        }
    } catch (Exception $e) {
        if (strpos($e->getMessage(), 'Username') !== false) {
            header('Location: profile.php?error=username_exists');
        } elseif (strpos($e->getMessage(), 'Email') !== false) {
            header('Location: profile.php?error=email_exists');
        } else {
            header('Location: profile.php?error=create_failed');
        }
        exit();
    }
} else {
    header('Location: profile.php');
    exit();
}
?>