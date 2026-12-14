<?php
require_once('../config/Auth.php');

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $login = $auth->login($username, $password);

    if ($login) {
        // Sesuaikan jika $login berupa array ($login['level']) atau object ($login->level)
        $level = is_array($login) ? $login['level'] : $login->level;

        if ((int)$level === 0) {
            header('Location: adminDashboard.php');
            exit;
        } elseif ((int)$level === 1) {
            header('Location: userDashboard.php');
            exit;
        } else {
            header('Location: index.php');
            exit;
        }
    } else {
        echo "<script>alert('Invalid Login!'); window.location.href='login.php';</script>";
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}