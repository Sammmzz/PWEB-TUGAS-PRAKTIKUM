<?php
require_once('../config/Auth.php');

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($password !== $confirmPassword) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.location.href='register.php';</script>";
        exit;
    }

    // Default level = 1 (user)
    $result = $auth->register($username, $password, 1);

    if ($result['status']) {
        $message = addslashes($result['message']);
        echo "<script>alert('{$message}'); window.location.href='login.php';</script>";
        exit;
    } else {
        $message = addslashes($result['message']);
        echo "<script>alert('{$message}'); window.location.href='register.php';</script>";
        exit;
    }
} else {
    header('Location: register.php');
    exit;
}