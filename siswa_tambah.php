<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Tambah Siswa";

// Get kelas list for dropdown
$kelas_query = "SELECT id, nama_kelas, tingkat FROM kelas ORDER BY tingkat, nama_kelas";
$kelas_result = mysqli_query($conn, $kelas_query);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $id_kelas = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    
    // FIX 1: Validasi jika kelas tidak dipilih
    if ($id_kelas == '') {
        $id_kelas = 'NULL'; // akan menjadi NULL di SQL
    } else {
        // FIX 2: Validasi apakah kelas ada di database
        $check_kelas_query = "SELECT id FROM kelas WHERE id = '$id_kelas'";
        $check_kelas_result = mysqli_query($conn, $check_kelas_query);
        
        if (mysqli_num_rows($check_kelas_result) == 0) {
            $error = 'Kelas yang dipilih tidak valid!';
        }
    }
    
    // Validate NIS uniqueness
    $check_query = "SELECT id FROM siswa WHERE nis = '$nis'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'NIS sudah terdaftar!';
    } elseif (empty($error)) {
        // Handle file upload
        $foto = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['foto']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_ext)) {
                $new_filename = uniqid() . '.' . $file_ext;
                $upload_path = '../assets/images/uploads/' . $new_filename;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                    $foto = $new_filename;
                }
            }
        }
        
        // FIX 3: Perbaiki query SQL untuk menangani NULL
        if ($id_kelas == 'NULL') {
            $query = "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, foto) 
                      VALUES ('$nis', '$nama_siswa', '$jenis_kelamin', " . 
                      ($foto ? "'$foto'" : "NULL") . ")";
        } else {
            $query = "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, id_kelas, foto) 
                      VALUES ('$nis', '$nama_siswa', '$jenis_kelamin', '$id_kelas', " . 
                      ($foto ? "'$foto'" : "NULL") . ")";
        }
        
        if (mysqli_query($conn, $query)) {
            header('Location: siswa.php?success=add');
            exit();
        } else {
            $error = 'Gagal menambahkan data: ' . mysqli_error($conn);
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }
        
        .radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        
        .radio-input {
            width: 18px;
            height: 18px;
        }
        
        .file-upload {
            position: relative;
            margin-top: 5px;
        }
        
        .file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
        
        .file-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            width: 100%;
            transition: all 0.3s;
        }
        
        .file-label:hover {
            background-color: #e2e8f0;
            border-color: #94a3b8;
        }
        
        .file-name {
            margin-top: 10px;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .preview-image {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            margin-top: 10px;
            border: 2px solid #e2e8f0;
            display: none;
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
        
        /* FIX: Hapus opsi X, XI, XII yang salah */
        .invalid-option {
            display: none;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-user-plus"></i> <?php echo $page_title; ?></h1>
                <p>Tambah data siswa baru</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nis" class="form-label">
                                NIS <span class="required">*</span>
                            </label>
                            <input type="text" id="nis" name="nis" class="form-control" 
                                   placeholder="Masukkan NIS" required
                                   value="<?php echo isset($_POST['nis']) ? htmlspecialchars($_POST['nis']) : ''; ?>">
                            <small style="color: #64748b; font-size: 0.85rem;">Nomor Induk Siswa</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_siswa" class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" 
                                   placeholder="Masukkan nama lengkap" required
                                   value="<?php echo isset($_POST['nama_siswa']) ? htmlspecialchars($_POST['nama_siswa']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Jenis Kelamin <span class="required">*</span>
                            </label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="jenis_kelamin" value="L" class="radio-input" 
                                           <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'L') ? 'checked' : 'checked'; ?>>
                                    <i class="fas fa-mars" style="color: #3b82f6;"></i> Laki-laki
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="jenis_kelamin" value="P" class="radio-input"
                                           <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>>
                                    <i class="fas fa-venus" style="color: #ec4899;"></i> Perempuan
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_kelas" class="form-label">Kelas</label>
                            <select id="id_kelas" name="id_kelas" class="form-control">
                                <option value="">-- Pilih Kelas --</option>
                                <?php 
                                // Reset pointer untuk looping kedua kali
                                mysqli_data_seek($kelas_result, 0);
                                while($kelas = mysqli_fetch_assoc($kelas_result)): 
                                ?>
                                <option value="<?php echo $kelas['id']; ?>"
                                    <?php echo (isset($_POST['id_kelas']) && $_POST['id_kelas'] == $kelas['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kelas['nama_kelas']); ?> (Kelas <?php echo $kelas['tingkat']; ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <small style="color: #64748b; font-size: 0.85rem;">Kosongkan jika belum ada kelas</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Foto Siswa</label>
                        <div class="file-upload">
                            <input type="file" id="foto" name="foto" class="file-input" 
                                   accept="image/*" onchange="previewImage(event)">
                            <label for="foto" class="file-label">
                                <i class="fas fa-cloud-upload-alt"></i> 
                                <span id="file-text">Pilih file foto (max 2MB)</span>
                            </label>
                            <div id="file-name" class="file-name"></div>
                            <img id="preview" class="preview-image" alt="Preview">
                        </div>
                        <small style="color: #64748b; font-size: 0.85rem;">Format: JPG, PNG, GIF. Ukuran maksimal 2MB</small>
                    </div>
                    
                    <div class="form-actions">
                        <a href="siswa.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            const fileName = document.getElementById('file-name');
            const fileText = document.getElementById('file-text');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
                fileName.textContent = 'File: ' + file.name;
                fileText.textContent = 'Ganti file';
            } else {
                preview.style.display = 'none';
                fileName.textContent = '';
                fileText.textContent = 'Pilih file foto (max 2MB)';
            }
        }
        
        // File size validation
        document.getElementById('foto').addEventListener('change', function() {
            const file = this.files[0];
            const maxSize = 2 * 1024 * 1024; // 2MB
            
            if (file && file.size > maxSize) {
                alert('Ukuran file terlalu besar! Maksimal 2MB.');
                this.value = '';
                document.getElementById('preview').style.display = 'none';
                document.getElementById('file-name').textContent = '';
                document.getElementById('file-text').textContent = 'Pilih file foto (max 2MB)';
            }
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const nis = document.getElementById('nis').value.trim();
            const nama = document.getElementById('nama_siswa').value.trim();
            
            if (!nis || !nama) {
                e.preventDefault();
                alert('Harap isi NIS dan Nama Lengkap!');
                return false;
            }
            
            // NIS harus angka
            if (!/^\d+$/.test(nis)) {
                e.preventDefault();
                alert('NIS harus berupa angka!');
                return false;
            }
        });
    </script>
</body>
</html>
<?php 
// Reset pointer untuk digunakan di tempat lain jika perlu
mysqli_data_seek($kelas_result, 0);
mysqli_close($conn); 
?>