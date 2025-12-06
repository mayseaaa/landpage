<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Edit Kelas";

// Get kelas ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: kelas.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Get kelas data
$query = "SELECT * FROM kelas WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: kelas.php?error=notfound');
    exit();
}

$kelas = mysqli_fetch_assoc($result);

// Get jurusan list
$jurusan_query = "SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan";
$jurusan_result = mysqli_query($conn, $jurusan_query);

// Get guru list for wali kelas
$guru_query = "SELECT g.id, g.nama_guru, 
               (SELECT COUNT(*) FROM kelas WHERE id_wali_kelas = g.id) as jumlah_kelas
               FROM guru g 
               ORDER BY g.nama_guru";
$guru_result = mysqli_query($conn, $guru_query);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_kelas = mysqli_real_escape_string($conn, $_POST['kode_kelas']);
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    $tingkat = mysqli_real_escape_string($conn, $_POST['tingkat']);
    $id_jurusan = mysqli_real_escape_string($conn, $_POST['id_jurusan']);
    $id_wali_kelas = mysqli_real_escape_string($conn, $_POST['id_wali_kelas']);
    
    // Validate kode_kelas uniqueness (except current kelas)
    $check_query = "SELECT id FROM kelas WHERE kode_kelas = '$kode_kelas' AND id != $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'Kode kelas sudah digunakan!';
    } else {
        // Check if wali kelas already has 5 classes (excluding current class)
        if (!empty($id_wali_kelas) && $id_wali_kelas != $kelas['id_wali_kelas']) {
            $wali_check = "SELECT COUNT(*) as total FROM kelas WHERE id_wali_kelas = '$id_wali_kelas'";
            $wali_result = mysqli_query($conn, $wali_check);
            $wali_count = mysqli_fetch_assoc($wali_result)['total'];
            
            if ($wali_count >= 5) {
                $error = 'Guru ini sudah menjadi wali kelas untuk 5 kelas! Maksimal 5 kelas per guru.';
            }
        }
        
        if (!$error) {
            // Update query
            $query = "UPDATE kelas SET 
                      kode_kelas = '$kode_kelas',
                      nama_kelas = '$nama_kelas',
                      tingkat = '$tingkat',
                      id_jurusan = '$id_jurusan',
                      id_wali_kelas = '$id_wali_kelas'
                      WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                header('Location: kelas.php?success=edit');
                exit();
            } else {
                $error = 'Gagal mengupdate data: ' . mysqli_error($conn);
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
            background-color: #3b82f6;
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
            background-color: #2563eb;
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
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-edit"></i> <?php echo $page_title; ?></h1>
                <p>Edit data kelas</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="kode_kelas" class="form-label">
                                Kode Kelas <span class="required">*</span>
                            </label>
                            <input type="text" id="kode_kelas" name="kode_kelas" class="form-control" 
                                   placeholder="Contoh: X-PPLG-1" required
                                   value="<?php echo htmlspecialchars($kelas['kode_kelas']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_kelas" class="form-label">
                                Nama Kelas <span class="required">*</span>
                            </label>
                            <input type="text" id="nama_kelas" name="nama_kelas" class="form-control" 
                                   placeholder="Contoh: X PPLG 1" required
                                   value="<?php echo htmlspecialchars($kelas['nama_kelas']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            Tingkat Kelas <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <label class="radio-label tingkat-10">
                                <input type="radio" name="tingkat" value="10" class="radio-input" 
                                       <?php echo $kelas['tingkat'] == '10' ? 'checked' : ''; ?>>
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
                                       <?php echo $kelas['tingkat'] == '11' ? 'checked' : ''; ?>>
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
                                       <?php echo $kelas['tingkat'] == '12' ? 'checked' : ''; ?>>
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
                                    <?php echo $kelas['id_jurusan'] == $jurusan['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_wali_kelas" class="form-label">Wali Kelas</label>
                            <select id="id_wali_kelas" name="id_wali_kelas" class="form-control">
                                <option value="">-- Pilih Wali Kelas (Opsional) --</option>
                                <?php while($guru = mysqli_fetch_assoc($guru_result)): ?>
                                <option value="<?php echo $guru['id']; ?>"
                                    <?php echo $kelas['id_wali_kelas'] == $guru['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($guru['nama_guru']); ?>
                                    <?php echo $guru['jumlah_kelas'] > 0 ? " (sudah {$guru['jumlah_kelas']} kelas)" : ""; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="kelas.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Update Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>