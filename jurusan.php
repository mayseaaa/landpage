<?php
require_once 'config/database.php';

// Get jurusan ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];

// Get jurusan data
$query = "SELECT * FROM jurusan WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit();
}

$jurusan = mysqli_fetch_assoc($result);

// Get kelas in this jurusan
$kelas_query = "SELECT k.*, g.nama_guru as wali_kelas,
                (SELECT COUNT(*) FROM siswa s WHERE s.id_kelas = k.id) as jumlah_siswa
                FROM kelas k
                LEFT JOIN guru g ON k.id_wali_kelas = g.id
                WHERE k.id_jurusan = $id
                ORDER BY k.tingkat, k.nama_kelas";
$kelas_result = mysqli_query($conn, $kelas_query);

// Get other jurusan for sidebar
$other_jurusan_query = "SELECT * FROM jurusan WHERE id != $id ORDER BY id LIMIT 4";
$other_jurusan_result = mysqli_query($conn, $other_jurusan_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?> - Sekolah Kejuruan Terpadu</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .jurusan-detail {
            padding: 80px 0;
            background-color: #f8fafc;
        }
        
        .jurusan-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .jurusan-header h1 {
            font-size: 3rem;
            color: #1e293b;
            margin-bottom: 15px;
        }
        
        .jurusan-code {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .jurusan-description {
            max-width: 800px;
            margin: 0 auto 40px;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #475569;
        }
        
        .content-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .main-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }
        
        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }
        
        .section-title {
            font-size: 1.8rem;
            color: #1e293b;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .kelas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .kelas-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 25px;
            transition: transform 0.3s;
            border: 1px solid #e2e8f0;
        }
        
        .kelas-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .kelas-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .kelas-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1e293b;
        }
        
        .kelas-tingkat {
            background-color: #dbeafe;
            color: #1d4ed8;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .kelas-info {
            margin-bottom: 15px;
        }
        
        .kelas-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            color: #475569;
        }
        
        .kelas-info-item i {
            color: #2563eb;
            width: 20px;
        }
        
        .kelas-stats {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2563eb;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
        }
        
        .jurusan-list {
            list-style: none;
            padding: 0;
        }
        
        .jurusan-list-item {
            margin-bottom: 15px;
        }
        
        .jurusan-list-item a {
            display: block;
            padding: 15px;
            background-color: #f8fafc;
            border-radius: 8px;
            text-decoration: none;
            color: #475569;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .jurusan-list-item a:hover {
            background-color: #e2e8f0;
            border-left-color: #2563eb;
            color: #1e293b;
        }
        
        .jurusan-list-item.active a {
            background-color: #dbeafe;
            border-left-color: #2563eb;
            color: #1d4ed8;
            font-weight: 500;
        }
        
        .jurusan-list-item h4 {
            margin: 0 0 5px 0;
            font-size: 1rem;
        }
        
        .jurusan-list-item p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .no-kelas {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
        
        .no-kelas i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #cbd5e1;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s;
            margin-bottom: 30px;
        }
        
        .back-button:hover {
            background-color: #1d4ed8;
        }
        
        @media (max-width: 768px) {
            .content-container {
                grid-template-columns: 1fr;
            }
            
            .jurusan-header h1 {
                font-size: 2.2rem;
            }
            
            .main-content, .sidebar {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="jurusan-detail">
        <div class="container">
            <a href="index.php#jurusan" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali ke Semua Jurusan
            </a>
            
            <div class="jurusan-header">
                <span class="jurusan-code"><?php echo htmlspecialchars($jurusan['kode_jurusan']); ?></span>
                <h1><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></h1>
                <div class="jurusan-description">
                    <?php echo nl2br(htmlspecialchars($jurusan['deskripsi'])); ?>
                </div>
            </div>
            
            <div class="content-container">
                <div class="main-content">
                    <h2 class="section-title">
                        <i class="fas fa-school"></i> Kelas di Jurusan Ini
                    </h2>
                    
                    <?php if (mysqli_num_rows($kelas_result) > 0): ?>
                    <div class="kelas-grid">
                        <?php while($kelas = mysqli_fetch_assoc($kelas_result)): ?>
                        <div class="kelas-card">
                            <div class="kelas-header">
                                <h3 class="kelas-name"><?php echo htmlspecialchars($kelas['nama_kelas']); ?></h3>
                                <span class="kelas-tingkat">Kelas <?php echo $kelas['tingkat']; ?></span>
                            </div>
                            
                            <div class="kelas-info">
                                <div class="kelas-info-item">
                                    <i class="fas fa-hashtag"></i>
                                    <span>Kode: <?php echo htmlspecialchars($kelas['kode_kelas']); ?></span>
                                </div>
                                
                                <?php if (!empty($kelas['wali_kelas'])): ?>
                                <div class="kelas-info-item">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Wali Kelas: <?php echo htmlspecialchars($kelas['wali_kelas']); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="kelas-stats">
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $kelas['jumlah_siswa']; ?></div>
                                    <div class="stat-label">Siswa</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $kelas['tingkat']; ?></div>
                                    <div class="stat-label">Tingkat</div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="no-kelas">
                        <i class="fas fa-school"></i>
                        <h3>Belum ada kelas untuk jurusan ini</h3>
                        <p>Kelas akan ditambahkan sesuai kebutuhan akademik</p>
                    </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #e2e8f0;">
                        <h2 class="section-title">
                            <i class="fas fa-graduation-cap"></i> Prospek Karir
                        </h2>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                            <?php
                            // Dynamic career prospects based on jurusan
                            $prospek = [];
                            switch($jurusan['kode_jurusan']) {
                                case 'KRK':
                                    $prospek = ['Pengrajin Kayu', 'Desainer Furniture', 'Kontraktor Interior', 'Pengusaha Mebel'];
                                    break;
                                case 'KRKER':
                                    $prospek = ['Pengrajin Keramik', 'Desainer Produk Keramik', 'Instruktur Seni Keramik', 'Pengusaha Kerajinan'];
                                    break;
                                case 'KRTEX':
                                    $prospek = ['Desainer Tekstil', 'Pengrajin Batik', 'Manajer Produksi Garmen', 'Pengusaha Fashion'];
                                    break;
                                case 'ANM':
                                    $prospek = ['Animator 2D/3D', 'Game Developer', 'Motion Designer', 'Video Editor'];
                                    break;
                                case 'BUSBAT':
                                    $prospek = ['Desainer Busana', 'Pengrajin Batik', 'Stylist Fashion', 'Pengusaha Konveksi'];
                                    break;
                                case 'TJKT':
                                    $prospek = ['Network Engineer', 'System Administrator', 'IT Support', 'Cybersecurity Specialist'];
                                    break;
                                case 'PPLG':
                                    $prospek = ['Software Developer', 'Web Developer', 'Mobile App Developer', 'Database Administrator'];
                                    break;
                                case 'DKV':
                                    $prospek = ['Graphic Designer', 'UI/UX Designer', 'Illustrator', 'Art Director'];
                                    break;
                                default:
                                    $prospek = ['Professional di bidang terkait', 'Wirausaha kreatif', 'Konsultan ahli', 'Instruktur/pengajar'];
                            }
                            
                            foreach($prospek as $karir):
                            ?>
                            <div style="background: #f1f5f9; padding: 15px; border-radius: 8px; text-align: center;">
                                <i class="fas fa-briefcase" style="color: #2563eb; margin-bottom: 10px; font-size: 1.5rem;"></i>
                                <h4 style="margin: 0; color: #1e293b;"><?php echo $karir; ?></h4>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i> Jurusan Lainnya
                    </h2>
                    
                    <ul class="jurusan-list">
                        <?php while($other = mysqli_fetch_assoc($other_jurusan_result)): ?>
                        <li class="jurusan-list-item">
                            <a href="jurusan.php?id=<?php echo $other['id']; ?>">
                                <h4><?php echo htmlspecialchars($other['nama_jurusan']); ?></h4>
                                <p><?php echo htmlspecialchars(substr($other['deskripsi'], 0, 80)) . '...'; ?></p>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    
                    <div style="margin-top: 30px; padding: 20px; background: linear-gradient(135deg, #2563eb, #10b981); border-radius: 10px; color: white;">
                        <h3 style="margin: 0 0 15px 0; font-size: 1.2rem;">
                            <i class="fas fa-info-circle"></i> Informasi Pendaftaran
                        </h3>
                        <p style="margin: 0 0 15px 0; font-size: 0.95rem;">
                            Tertarik dengan jurusan ini? Hubungi kami untuk informasi pendaftaran siswa baru.
                        </p>
                        <a href="#kontak" style="display: inline-block; background: white; color: #2563eb; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: 500;">
                            Kontak Sekolah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
<?php mysqli_close($conn); ?>