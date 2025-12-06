<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Manajemen Guru";

// Search functionality
$search = '';
$where = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE g.nip LIKE '%$search%' OR g.nama_guru LIKE '%$search%' 
              OR m1.nama_mapel LIKE '%$search%' OR m2.nama_mapel LIKE '%$search%'";
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$count_query = "SELECT COUNT(*) as total FROM guru g
                LEFT JOIN mata_pelajaran m1 ON g.mapel1_id = m1.id
                LEFT JOIN mata_pelajaran m2 ON g.mapel2_id = m2.id $where";
$count_result = mysqli_query($conn, $count_query);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $limit);

// Get guru data with mapel info
$query = "SELECT g.*, m1.nama_mapel as mapel1, m2.nama_mapel as mapel2 
          FROM guru g
          LEFT JOIN mata_pelajaran m1 ON g.mapel1_id = m1.id
          LEFT JOIN mata_pelajaran m2 ON g.mapel2_id = m2.id
          $where 
          ORDER BY g.created_at DESC 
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
        
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-info {
            background-color: #dbeafe;
            color: #1d4ed8;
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
        
        .mapel-badges {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .mapel-badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #f1f5f9;
            border-radius: 4px;
            font-size: 0.8rem;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-chalkboard-teacher"></i> <?php echo $page_title; ?></h1>
                <p>Kelola data guru sekolah</p>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php
                switch ($_GET['success']) {
                    case 'add': echo 'Data guru berhasil ditambahkan!'; break;
                    case 'edit': echo 'Data guru berhasil diupdate!'; break;
                    case 'delete': echo 'Data guru berhasil dihapus!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php
                switch ($_GET['error']) {
                    case 'add': echo 'Gagal menambahkan data guru!'; break;
                    case 'edit': echo 'Gagal mengupdate data guru!'; break;
                    case 'delete': echo 'Gagal menghapus data guru!'; break;
                    case 'notfound': echo 'Data guru tidak ditemukan!'; break;
                }
                ?>
            </div>
            <?php endif; ?>
            
            <!-- Table Section -->
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3>Daftar Guru</h3>
                        <p>Total <?php echo $total_records; ?> guru terdaftar</p>
                    </div>
                    <div class="table-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <form method="GET" action="" style="display: inline;">
                                <input type="text" name="search" placeholder="Cari guru..." 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       onkeyup="this.form.submit()">
                            </form>
                        </div>
                        <a href="guru_tambah.php" class="btn-add">
                            <i class="fas fa-user-plus"></i> Tambah Guru
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>NIP</th>
                                <th>Nama Guru</th>
                                <th>Jenis Kelamin</th>
                                <th>Mata Pelajaran</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($guru = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($guru['nip']); ?></strong>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <?php if (!empty($guru['foto'])): ?>
                                        <img src="../assets/images/uploads/<?php echo $guru['foto']; ?>" 
                                             alt="<?php echo htmlspecialchars($guru['nama_guru']); ?>"
                                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <?php else: ?>
                                        <div class="gender-icon <?php echo $guru['jenis_kelamin'] == 'L' ? 'male' : 'female'; ?>">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($guru['nama_guru']); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($guru['jenis_kelamin'] == 'L'): ?>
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
                                    <div class="mapel-badges">
                                        <?php if (!empty($guru['mapel1'])): ?>
                                        <span class="mapel-badge"><?php echo htmlspecialchars($guru['mapel1']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($guru['mapel2'])): ?>
                                        <span class="mapel-badge"><?php echo htmlspecialchars($guru['mapel2']); ?></span>
                                        <?php endif; ?>
                                        <?php if (empty($guru['mapel1']) && empty($guru['mapel2'])): ?>
                                        <span class="badge badge-secondary">Belum ada mapel</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php echo !empty($guru['telepon']) ? htmlspecialchars($guru['telepon']) : 
                                    '<span style="color: #94a3b8;">-</span>'; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="guru_edit.php?id=<?php echo $guru['id']; ?>" 
                                           class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="guru_hapus.php?id=<?php echo $guru['id']; ?>" 
                                           class="btn-action btn-delete"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus guru ini?')">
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
                        <i class="fas fa-chalkboard-teacher" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                        <h3>Tidak ada data guru</h3>
                        <p><?php echo $search ? 'Hasil pencarian tidak ditemukan' : 'Belum ada data guru yang terdaftar'; ?></p>
                        <a href="guru_tambah.php" class="btn-add" style="margin-top: 15px;">
                            <i class="fas fa-user-plus"></i> Tambah Guru Pertama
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