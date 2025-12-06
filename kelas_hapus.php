<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: kelas.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Check if kelas exists
$check_query = "SELECT * FROM kelas WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) == 0) {
    header('Location: kelas.php?error=notfound');
    exit();
}

$kelas = mysqli_fetch_assoc($check_result);

// Check if kelas has students
$siswa_query = "SELECT COUNT(*) as total FROM siswa WHERE id_kelas = $id";
$siswa_result = mysqli_query($conn, $siswa_query);
$siswa_count = mysqli_fetch_assoc($siswa_result)['total'];

// Update all students in this kelas to have no kelas (set id_kelas = NULL)
if ($siswa_count > 0) {
    $update_query = "UPDATE siswa SET id_kelas = NULL WHERE id_kelas = $id";
    mysqli_query($conn, $update_query);
}

// Delete kelas
$delete_query = "DELETE FROM kelas WHERE id = $id";

if (mysqli_query($conn, $delete_query)) {
    header('Location: kelas.php?success=delete');
} else {
    header('Location: kelas.php?error=delete');
}

mysqli_close($conn);
exit();
?>