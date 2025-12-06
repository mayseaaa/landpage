<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

// Hitung total data
$query_siswa = "SELECT COUNT(*) as total FROM siswa";
$result_siswa = mysqli_query($conn, $query_siswa);
$total_siswa = mysqli_fetch_assoc($result_siswa)['total'];

$query_guru = "SELECT COUNT(*) as total FROM guru";
$result_guru = mysqli_query($conn, $query_guru);
$total_guru = mysqli_fetch_assoc($result_guru)['total'];

$query_kelas = "SELECT COUNT(*) as total FROM kelas";
$result_kelas = mysqli_query($conn, $query_kelas);
$total_kelas = mysqli_fetch_assoc($result_kelas)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekolah Ku</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #3b82f6;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_siswa; ?></h3>
                        <p>Total Siswa</p>
                    </div>
                    <a href="siswa.php" class="stat-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #10b981;">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_guru; ?></h3>
                        <p>Total Guru</p>
                    </div>
                    <a href="guru.php" class="stat-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #8b5cf6;">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_kelas; ?></h3>
                        <p>Total Kelas</p>
                    </div>
                    <a href="kelas.php" class="stat-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon" style="background-color: #f59e0b;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3>8</h3>
                        <p>Program Jurusan</p>
                    </div>
                    <a href="../index.php#jurusan" class="stat-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="siswa_tambah.php" class="quick-action">
                            <div class="action-icon" style="background-color: #3b82f6;">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span>Tambah Siswa</span>
                        </a>
                        
                        <a href="guru_tambah.php" class="quick-action">
                            <div class="action-icon" style="background-color: #10b981;">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <span>Tambah Guru</span>
                        </a>
                        
                        <a href="kelas_tambah.php" class="quick-action">
                            <div class="action-icon" style="background-color: #8b5cf6;">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <span>Tambah Kelas</span>
                        </a>
                        
                        <a href="../index.php" class="quick-action">
                            <div class="action-icon" style="background-color: #f59e0b;">
                                <i class="fas fa-home"></i>
                            </div>
                            <span>Lihat Website</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-history"></i> Aktivitas Terbaru</h2>
                </div>
                <div class="card-body">
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="activity-content">
                                <p><strong>Login berhasil</strong></p>
                                <small>Anda login ke sistem pada <?php echo date('d F Y H:i:s'); ?></small>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="activity-content">
                                <p>Total <?php echo $total_siswa; ?> siswa terdaftar dalam sistem</p>
                                <small>Data terakhir diupdate hari ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>