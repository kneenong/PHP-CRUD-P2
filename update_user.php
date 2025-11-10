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
    $user->id = $_POST['id'];
    $user->full_name = $_POST['full_name'];
    $user->email = $_POST['email'];
    $user->username = $_POST['username'];

    try {
        // Update the user
        if($user->update()) {
            header('Location: profile.php?message=updated');
            exit();
        } else {
            header('Location: profile.php?error=update_failed');
            exit();
        }
    } catch (Exception $e) {
        if (strpos($e->getMessage(), 'Username') !== false) {
            header('Location: profile.php?error=username_exists');
        } elseif (strpos($e->getMessage(), 'Email') !== false) {
            header('Location: profile.php?error=email_exists');
        } else {
            header('Location: profile.php?error=update_failed');
        }
        exit();
    }
} else {
    header('Location: profile.php');
    exit();
}
?>