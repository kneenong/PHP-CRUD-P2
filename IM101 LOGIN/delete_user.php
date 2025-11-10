<?php
session_start();
include_once 'database.php';
include_once 'models/User.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $user->id = $_GET['id'];

    // Prevent user from deleting themselves
    if($user->id == $_SESSION['user']['id']) {
        header('Location: profile.php?error=cannot_delete_self');
        exit();
    }

    // Delete the user
    if($user->delete()) {
        header('Location: profile.php?message=deleted');
        exit();
    } else {
        header('Location: profile.php?error=delete_failed');
        exit();
    }
} else {
    header('Location: profile.php');
    exit();
}
?>