<?php
session_start();
include_once 'database.php';
include_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        if($user->login($username, $password)) {
            // Set session variables
            $_SESSION['user'] = [
                'id' => $user->id,
                'username' => $user->username,
                'full_name' => $user->full_name,
                'email' => $user->email
            ];
            
            // Redirect to profile page
            header('Location: profile.php');
            exit();
        } else {
            // Redirect back to login with error
            header('Location: index.php?error=invalid');
            exit();
        }
    } else {
        // Redirect back to login with error
        header('Location: index.php?error=empty');
        exit();
    }
} else {
    // If not POST, redirect to login
    header('Location: index.php');
    exit();
}
?>