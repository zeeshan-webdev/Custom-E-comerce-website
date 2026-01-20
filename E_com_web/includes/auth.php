<?php
session_start();
require_once 'db.php';

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Function to login admin
function loginAdmin($username, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $username;
        return true;
    }
    return false;
}

// Function to logout admin
function logoutAdmin() {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Function to require admin login
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}
?>