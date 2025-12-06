<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Manajemen Siswa";

// Search functionality
$search = '';
$where = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE s.nis LIKE '%$search%' OR s.nama_siswa LIKE '%$search%' OR k.nama_kelas LIKE '%$search%'";
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$count_query = "SELECT COUNT(*) as total FROM siswa s 
                LEFT JOIN kelas k ON s.id_kelas = k.id $where";
$count_result = mysqli_query($conn, $count_query);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $limit);

// Get siswa data with kelas info
$query = "SELECT s.*, k.nama_kelas, k.tingkat 
          FROM siswa s 
          LEFT JOIN kelas k ON s.id_kelas = k.id 
          $where 
          ORDER BY s.created_at DESC 
          LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $query);

// Get kelas list for filter (optional)
$kelas_query = "SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas";
$kelas_result = mysqli_query($conn, $kelas_query);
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
        
        .gender-icon {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }
        
        .gender-icon.male {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .gender-icon.female {
            background-color: #fce7f3;
            color: #be185d;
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
        
        .filter-section {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #475569;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        
        .btn-filter {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            align-self: flex-end;
        }
        
        .btn-reset {
            background-color: #64748b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            align-self: flex-end;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-users"></i> <?php echo $page_title; ?></h1>
                <p>Kelola data siswa sekolah</p>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php
                switch ($_GET['success']) {
                    case 'add': echo 'Data siswa berhasil ditambahkan!'; break;
                    case 'edit': echo 'Data siswa berhasil diupdate!'; break;
                    case 'delete': echo 'Data siswa berhasil dihapus!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php
                switch ($_GET['error']) {
                    case 'add': echo 'Gagal menambahkan data siswa!'; break;
                    case 'edit': echo 'Gagal mengupdate data siswa!'; break;
                    case 'delete': echo 'Gagal menghapus data siswa!'; break;
                    case 'notfound': echo 'Data siswa tidak ditemukan!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <div class="form-group">
                        <label for="search"><i class="fas fa-search"></i> Cari Siswa</label>
                        <input type="text" id="search" name="search" class="form-control" 
                               placeholder="Cari berdasarkan NIS, nama, atau kelas..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="kelas"><i class="fas fa-school"></i> Filter Kelas</label>
                        <select id="kelas" name="kelas" class="form-control">
                            <option value="">Semua Kelas</option>
                            <?php while($kelas = mysqli_fetch_assoc($kelas_result)): ?>
                            <option value="<?php echo $kelas['id']; ?>" 
                                <?php echo (isset($_GET['kelas']) && $_GET['kelas'] == $kelas['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kelas['nama_kelas']); ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    
                    <a href="siswa.php" class="btn-reset">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </form>
            </div>
            
            <!-- Table Section -->
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3>Daftar Siswa</h3>
                        <p>Total <?php echo $total_records; ?> siswa terdaftar</p>
                    </div>
                    <div class="table-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <form method="GET" action="" style="display: inline;">
                                <input type="text" name="search" placeholder="Cari siswa..." 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       onkeyup="this.form.submit()">
                            </form>
                        </div>
                        <a href="siswa_tambah.php" class="btn-add">
                            <i class="fas fa-user-plus"></i> Tambah Siswa
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Kelas</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($siswa = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($siswa['nis']); ?></strong>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <?php if (!empty($siswa['foto'])): ?>
                                        <img src="../assets/images/uploads/<?php echo $siswa['foto']; ?>" 
                                             alt="<?php echo htmlspecialchars($siswa['nama_siswa']); ?>"
                                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <?php else: ?>
                                        <div class="gender-icon <?php echo $siswa['jenis_kelamin'] == 'L' ? 'male' : 'female'; ?>">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($siswa['nama_siswa']); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($siswa['jenis_kelamin'] == 'L'): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-mars"></i> Laki-laki
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-warning">
                                        <i class="fas fa-venus"></i> Perempuan
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($siswa['nama_kelas']): ?>
                                    <span class="badge badge-secondary">
                                        <?php echo htmlspecialchars($siswa['nama_kelas']); ?> (<?php echo $siswa['tingkat']; ?>)
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-secondary">Belum ada kelas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($siswa['created_at'])); ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="siswa_edit.php?id=<?php echo $siswa['id']; ?>" 
                                           class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="siswa_hapus.php?id=<?php echo $siswa['id']; ?>" 
                                           class="btn-action btn-delete"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">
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
                        <i class="fas fa-user-slash" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                        <h3>Tidak ada data siswa</h3>
                        <p><?php echo $search ? 'Hasil pencarian tidak ditemukan' : 'Belum ada data siswa yang terdaftar'; ?></p>
                        <a href="siswa_tambah.php" class="btn-add" style="margin-top: 15px;">
                            <i class="fas fa-user-plus"></i> Tambah Siswa Pertama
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
        // Confirm delete
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus siswa ini?')) {
                window.location.href = 'siswa_hapus.php?id=' + id;
            }
        }
        
        // Auto submit search on enter
        document.getElementById('search').addEventListener('keypress', function(e) {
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