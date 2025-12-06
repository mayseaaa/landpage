<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: guru.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Check if guru exists and is not a wali kelas
$check_query = "SELECT foto FROM guru WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    header('Location: guru.php?error=notfound');
    exit();
}

$guru = mysqli_fetch_assoc($check_result);

// Check if guru is wali kelas
$wali_query = "SELECT COUNT(*) as total FROM kelas WHERE id_wali_kelas = $id";
$wali_result = mysqli_query($conn, $wali_query);
$wali_count = mysqli_fetch_assoc($wali_result)['total'];

if ($wali_count > 0) {
    header('Location: guru.php?error=wali');
    exit();
}

// Delete photo if exists
if (!empty($guru['foto']) && file_exists("../assets/images/uploads/{$guru['foto']}")) {
    unlink("../assets/images/uploads/{$guru['foto']}");
}

// Delete guru
$delete_query = "DELETE FROM guru WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    header('Location: guru.php?success=delete');
} else {
    header('Location: guru.php?error=delete');
}

mysqli_close($conn);
exit();
?>