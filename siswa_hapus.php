<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: siswa.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Check if siswa exists
$check_query = "SELECT foto FROM siswa WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    header('Location: siswa.php?error=notfound');
    exit();
}

$siswa = mysqli_fetch_assoc($check_result);

// Delete photo if exists
if (!empty($siswa['foto']) && file_exists("../assets/images/uploads/{$siswa['foto']}")) {
    unlink("../assets/images/uploads/{$siswa['foto']}");
}

// Delete siswa
$delete_query = "DELETE FROM siswa WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    header('Location: siswa.php?success=delete');
} else {
    header('Location: siswa.php?error=delete');
}

mysqli_close($conn);
exit();
?>