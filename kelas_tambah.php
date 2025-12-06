<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Tambah Kelas";

// Get jurusan list for dropdown
$jurusan_query = "SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan";
$jurusan_result = mysqli_query($conn, $jurusan_query);

// Get guru list for wali kelas (only teachers not already wali kelas for 5+ classes)
$guru_query = "SELECT g.id, g.nama_guru, 
               (SELECT COUNT(*) FROM kelas WHERE id_wali_kelas = g.id) as jumlah_kelas
               FROM guru g 
               HAVING jumlah_kelas < 5
               ORDER BY g.nama_guru";
$guru_result = mysqli_query($conn, $guru_query);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_kelas = mysqli_real_escape_string($conn, $_POST['kode_kelas']);
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $tingkat = mysqli_real_escape_string($conn, $_POST['tingkat']);
    $id_jurusan = mysqli_real_escape_string($conn, $_POST['id_jurusan']);
    $id_wali_kelas = mysqli_real_escape_string($conn, $_POST['id_wali_kelas']);
    
    // Validate kode_kelas uniqueness
    $check_query = "SELECT id FROM kelas WHERE kode_kelas = '$kode_kelas'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'Kode kelas sudah digunakan!';
    } else {
        // Check if wali kelas already has 5 classes
        if (!empty($id_wali_kelas)) {
            $wali_check = "SELECT COUNT(*) as total FROM kelas WHERE id_wali_kelas = '$id_wali_kelas'";
            $wali_result = mysqli_query($conn, $wali_check);
            $wali_count = mysqli_fetch_assoc($wali_result)['total'];
            
            if ($wali_count >= 5) {
                $error = 'Guru ini sudah menjadi wali kelas untuk 5 kelas! Maksimal 5 kelas per guru.';
            }
        }
        
        if (!$error) {
            // Insert query
            $query = "INSERT INTO kelas (kode_kelas, nama_kelas, tingkat, id_jurusan, id_wali_kelas) 
                      VALUES ('$kode_kelas', '$nama_kelas', '$tingkat', 
                              '$id_jurusan', '$id_wali_kelas')";
            
            if (mysqli_query($conn, $query)) {
                header('Location: kelas.php?success=add');
                exit();
            } else {
                $error = 'Gagal menambahkan data: ' . mysqli_error($conn);
            }
        }
    }
}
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
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #475569;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .btn-submit {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.3s;
        }
        
        .btn-submit:hover {
            background-color: #0da271;
        }
        
        .btn-back {
            background-color: #64748b;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.3s;
        }
        
        .btn-back:hover {
            background-color: #475569;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }
        
        .required {
            color: #ef4444;
        }
        
        .info-box {
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #3b82f6;
        }
        
        .info-box h4 {
            color: #1e293b;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-box ul {
            color: #475569;
            margin-left: 20px;
            margin-bottom: 10px;
        }
        
        .info-box li {
            margin-bottom: 5px;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .radio-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .radio-label:hover {
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }
        
        .radio-label input:checked + .radio-content {
            color: #2563eb;
        }
        
        .radio-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .radio-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .tingkat-10 .radio-icon {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .tingkat-11 .radio-icon {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .tingkat-12 .radio-icon {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .radio-text h4 {
            margin: 0;
            font-size: 1rem;
        }
        
        .radio-text p {
            margin: 0;
            font-size: 0.85rem;
            color: #64748b;
        }
        
        .input-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .prefix {
            padding: 12px 15px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-plus-circle"></i> <?php echo $page_title; ?></h1>
                <p>Tambah data kelas baru</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <div class="info-box">
                <h4><i class="fas fa-info-circle"></i> Informasi Penting</h4>
                <ul>
                    <li>Kode kelas harus unik dan tidak boleh sama dengan kelas lain</li>
                    <li>Format kode kelas: X-[Jurusan]-[Nomor], contoh: X-PPLG-1</li>
                    <li>Satu guru maksimal menjadi wali kelas untuk 5 kelas</li>
                    <li>Jika tidak memilih jurusan, kelas akan dianggap kelas umum</li>
                </ul>
            </div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="kode_kelas" class="form-label">
                                Kode Kelas <span class="required">*</span>
                            </label>
                            <input type="text" id="kode_kelas" name="kode_kelas" class="form-control" 
                                   placeholder="Contoh: X-PPLG-1" required
                                   value="<?php echo isset($_POST['kode_kelas']) ? htmlspecialchars($_POST['kode_kelas']) : ''; ?>">
                            <small style="color: #64748b; font-size: 0.85rem;">Harus unik dan tidak boleh ada spasi</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_kelas" class="form-label">
                                Nama Kelas <span class="required">*</span>
                            </label>
                            <input type="text" id="nama_kelas" name="nama_kelas" class="form-control" 
                                   placeholder="Contoh: X PPLG 1" required
                                   value="<?php echo isset($_POST['nama_kelas']) ? htmlspecialchars($_POST['nama_kelas']) : ''; ?>">
                            <small style="color: #64748b; font-size: 0.85rem;">Nama lengkap kelas</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            Tingkat Kelas <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <label class="radio-label tingkat-10">
                                <input type="radio" name="tingkat" value="10" class="radio-input" 
                                       <?php echo (isset($_POST['tingkat']) && $_POST['tingkat'] == '10') ? 'checked' : 'checked'; ?>>
                                <div class="radio-content">
                                    <div class="radio-icon">
                                        <i class="fas fa-1"></i>
                                    </div>
                                    <div class="radio-text">
                                        <h4>Kelas 10</h4>
                                        <p>Tingkat dasar</p>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="radio-label tingkat-11">
                                <input type="radio" name="tingkat" value="11" class="radio-input"
                                       <?php echo (isset($_POST['tingkat']) && $_POST['tingkat'] == '11') ? 'checked' : ''; ?>>
                                <div class="radio-content">
                                    <div class="radio-icon">
                                        <i class="fas fa-2"></i>
                                    </div>
                                    <div class="radio-text">
                                        <h4>Kelas 11</h4>
                                        <p>Tingkat menengah</p>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="radio-label tingkat-12">
                                <input type="radio" name="tingkat" value="12" class="radio-input"
                                       <?php echo (isset($_POST['tingkat']) && $_POST['tingkat'] == '12') ? 'checked' : ''; ?>>
                                <div class="radio-content">
                                    <div class="radio-icon">
                                        <i class="fas fa-3"></i>
                                    </div>
                                    <div class="radio-text">
                                        <h4>Kelas 12</h4>
                                        <p>Tingkat akhir</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_jurusan" class="form-label">Jurusan</label>
                            <select id="id_jurusan" name="id_jurusan" class="form-control">
                                <option value="">-- Pilih Jurusan (Opsional) --</option>
                                <?php while($jurusan = mysqli_fetch_assoc($jurusan_result)): ?>
                                <option value="<?php echo $jurusan['id']; ?>"
                                    <?php echo (isset($_POST['id_jurusan']) && $_POST['id_jurusan'] == $jurusan['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <small style="color: #64748b; font-size: 0.85rem;">Kosongkan untuk kelas umum</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_wali_kelas" class="form-label">Wali Kelas</label>
                            <select id="id_wali_kelas" name="id_wali_kelas" class="form-control">
                                <option value="">-- Pilih Wali Kelas (Opsional) --</option>
                                <?php while($guru = mysqli_fetch_assoc($guru_result)): ?>
                                <option value="<?php echo $guru['id']; ?>"
                                    <?php echo (isset($_POST['id_wali_kelas']) && $_POST['id_wali_kelas'] == $guru['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($guru['nama_guru']); ?>
                                    <?php echo $guru['jumlah_kelas'] > 0 ? " (sudah {$guru['jumlah_kelas']} kelas)" : ""; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <small style="color: #64748b; font-size: 0.85rem;">Maksimal 5 kelas per guru</small>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="kelas.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Auto generate kode kelas based on inputs
        document.getElementById('nama_kelas').addEventListener('input', function() {
            const nama = this.value.toUpperCase();
            const tingkat = document.querySelector('input[name="tingkat"]:checked')?.value || 'X';
            
            // Generate kode from nama (remove spaces, take first part)
            let kode = tingkat + '-' + nama.replace(/\s+/g, '-').substring(0, 15);
            document.getElementById('kode_kelas').value = kode;
        });
        
        document.querySelectorAll('input[name="tingkat"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const tingkat = this.value;
                const nama = document.getElementById('nama_kelas').value.toUpperCase();
                const namaKelas = document.getElementById('nama_kelas');
                
                if (namaKelas.value) {
                    let kode = tingkat + '-' + nama.replace(/\s+/g, '-').substring(0, 15);
                    document.getElementById('kode_kelas').value = kode;
                }
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>