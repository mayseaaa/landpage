<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect ke login jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        // Path untuk halaman admin yang dipanggil dari folder admin
        if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
            header('Location: login.php');
        } else {
            header('Location: admin/login.php');
        }
        exit();
    }
}

// Redirect ke dashboard jika sudah login
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        // Path untuk halaman login
        if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
            header('Location: index.php');
        } else {
            header('Location: admin/index.php');
        }
        exit();
    }
}

// Logout
function logout() {
    session_destroy();
    // Redirect ke halaman login
    if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
        header('Location: login.php');
    } else {
        header('Location: admin/login.php');
    }
    exit();
}
?>