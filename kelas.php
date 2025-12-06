<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Manajemen Kelas";

// Search functionality
$search = '';
$where = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE k.nama_kelas LIKE '%$search%' OR j.nama_jurusan LIKE '%$search%' 
              OR g.nama_guru LIKE '%$search%'";
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$count_query = "SELECT COUNT(*) as total FROM kelas k
                LEFT JOIN jurusan j ON k.id_jurusan = j.id
                LEFT JOIN guru g ON k.id_wali_kelas = g.id $where";
$count_result = mysqli_query($conn, $count_query);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $limit);

// Get kelas data with jurusan and wali kelas info
$query = "SELECT k.*, j.nama_jurusan, g.nama_guru as wali_kelas,
          (SELECT COUNT(*) FROM siswa s WHERE s.id_kelas = k.id) as jumlah_siswa
          FROM kelas k
          LEFT JOIN jurusan j ON k.id_jurusan = j.id
          LEFT JOIN guru g ON k.id_wali_kelas = g.id
          $where 
          ORDER BY k.tingkat, k.nama_kelas 
          LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-add {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .btn-add:hover {
            background-color: #0da271;
        }
        
        .search-box {
            position: relative;
            width: 300px;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: #f8fafc;
        }
        
        th {
            padding: 15px;
            text-align: left;
            color: #475569;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }
        
        tr:hover {
            background-color: #f8fafc;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .badge-primary {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-secondary {
            background-color: #e2e8f0;
            color: #475569;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #2563eb;
        }
        
        .btn-delete {
            background-color: #ef4444;
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #dc2626;
        }
        
        .btn-view {
            background-color: #8b5cf6;
            color: white;
        }
        
        .btn-view:hover {
            background-color: #7c3aed;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            padding: 20px;
            gap: 5px;
        }
        
        .page-link {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            color: #475569;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .page-link:hover {
            background-color: #f1f5f9;
        }
        
        .page-link.active {
            background-color: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }
        
        .alert-warning {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        
        .student-count {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .student-count i {
            color: #3b82f6;
        }
        
        .class-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .class-name {
            font-weight: 600;
            color: #1e293b;
        }
        
        .class-details {
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-school"></i> <?php echo $page_title; ?></h1>
                <p>Kelola data kelas sekolah</p>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php
                switch ($_GET['success']) {
                    case 'add': echo 'Data kelas berhasil ditambahkan!'; break;
                    case 'edit': echo 'Data kelas berhasil diupdate!'; break;
                    case 'delete': echo 'Data kelas berhasil dihapus!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php
                switch ($_GET['error']) {
                    case 'add': echo 'Gagal menambahkan data kelas!'; break;
                    case 'edit': echo 'Gagal mengupdate data kelas!'; break;
                    case 'delete': echo 'Gagal menghapus data kelas!'; break;
                    case 'notfound': echo 'Data kelas tidak ditemukan!'; break;
                    case 'wali': echo 'Guru masih menjadi wali kelas!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <!-- Table Section -->
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3>Daftar Kelas</h3>
                        <p>Total <?php echo $total_records; ?> kelas terdaftar</p>
                    </div>
                    <div class="table-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <form method="GET" action="" style="display: inline;">
                                <input type="text" name="search" placeholder="Cari kelas..." 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       onkeyup="this.form.submit()">
                            </form>
                        </div>
                        <a href="kelas_tambah.php" class="btn-add">
                            <i class="fas fa-plus-circle"></i> Tambah Kelas
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>Jumlah Siswa</th>
                                <th>Tingkat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($kelas = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <div class="class-info">
                                        <span class="class-name"><?php echo htmlspecialchars($kelas['nama_kelas']); ?></span>
                                        <span class="class-details">Kode: <?php echo htmlspecialchars($kelas['kode_kelas']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($kelas['nama_jurusan'])): ?>
                                    <span class="badge badge-primary">
                                        <?php echo htmlspecialchars($kelas['nama_jurusan']); ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-secondary">Umum</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($kelas['wali_kelas'])): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($kelas['wali_kelas']); ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-warning">Belum ada wali kelas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="student-count">
                                        <i class="fas fa-users"></i>
                                        <span><?php echo $kelas['jumlah_siswa']; ?> siswa</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge 
                                        <?php echo $kelas['tingkat'] == '10' ? 'badge-primary' : 
                                               ($kelas['tingkat'] == '11' ? 'badge-success' : 'badge-warning'); ?>">
                                        Kelas <?php echo $kelas['tingkat']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="kelas_edit.php?id=<?php echo $kelas['id']; ?>" 
                                           class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="siswa.php?kelas=<?php echo $kelas['id']; ?>" 
                                           class="btn-action btn-view">
                                            <i class="fas fa-eye"></i> Lihat Siswa
                                        </a>
                                        <a href="kelas_hapus.php?id=<?php echo $kelas['id']; ?>" 
                                           class="btn-action btn-delete"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Perhatikan: Semua siswa dalam kelas ini akan kehilangan data kelas mereka.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-school" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                        <h3>Tidak ada data kelas</h3>
                        <p><?php echo $search ? 'Hasil pencarian tidak ditemukan' : 'Belum ada data kelas yang terdaftar'; ?></p>
                        <a href="kelas_tambah.php" class="btn-add" style="margin-top: 15px;">
                            <i class="fas fa-plus-circle"></i> Tambah Kelas Pertama
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>" 
                       class="page-link">
                        <i class="fas fa-chevron-left"></i> Prev
                    </a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == 1 || $i == $total_pages || ($i >= $page-2 && $i <= $page+2)): ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                           class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                        <?php elseif ($i == $page-3 || $i == $page+3): ?>
                        <span class="page-link">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>" 
                       class="page-link">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Auto submit search on enter
        document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    </script>
</body>
</html>
<?php 
mysqli_free_result($result);
mysqli_close($conn);
?>