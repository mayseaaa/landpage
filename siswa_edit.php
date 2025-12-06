<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Edit Siswa";

// Get siswa ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: siswa.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Get siswa data
$query = "SELECT * FROM siswa WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: siswa.php?error=notfound');
    exit();
}

$siswa = mysqli_fetch_assoc($result);

// Get kelas list
$kelas_query = "SELECT id, nama_kelas, tingkat FROM kelas ORDER BY tingkat, nama_kelas";
$kelas_result = mysqli_query($conn, $kelas_query);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $id_kelas = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    
    // Validate NIS uniqueness (except current siswa)
    $check_query = "SELECT id FROM siswa WHERE nis = '$nis' AND id != $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'NIS sudah digunakan oleh siswa lain!';
    } else {
        // Handle file upload
        $foto = $siswa['foto'];
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['foto']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_ext)) {
                // Delete old photo if exists
                if (!empty($foto) && file_exists("../assets/images/uploads/$foto")) {
                    unlink("../assets/images/uploads/$foto");
                }
                
                $new_filename = uniqid() . '.' . $file_ext;
                $upload_path = '../assets/images/uploads/' . $new_filename;
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                    $foto = $new_filename;
                }
            }
        }
        
        // If remove photo is checked
        if (isset($_POST['remove_photo']) && $_POST['remove_photo'] == '1') {
            if (!empty($foto) && file_exists("../assets/images/uploads/$foto")) {
                unlink("../assets/images/uploads/$foto");
            }
            $foto = '';
        }
        
        // Update query
        $query = "UPDATE siswa SET 
                  nis = '$nis',
                  nama_siswa = '$nama_siswa',
                  jenis_kelamin = '$jenis_kelamin',
                  id_kelas = '$id_kelas',
                  foto = '$foto'
                  WHERE id = $id";
        
        if (mysqli_query($conn, $query)) {
            header('Location: siswa.php?success=edit');
            exit();
        } else {
            $error = 'Gagal mengupdate data: ' . mysqli_error($conn);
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
        /* Same styles as siswa_tambah.php */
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
        }
        
        .current-photo {
            margin-top: 15px;
        }
        
        .remove-photo {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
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
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-user-edit"></i> <?php echo $page_title; ?></h1>
                <p>Edit data siswa</p>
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
                                   value="<?php echo htmlspecialchars($siswa['nis']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_siswa" class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" 
                                   placeholder="Masukkan nama lengkap" required
                                   value="<?php echo htmlspecialchars($siswa['nama_siswa']); ?>">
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
                                           <?php echo $siswa['jenis_kelamin'] == 'L' ? 'checked' : ''; ?>>
                                    <i class="fas fa-mars" style="color: #3b82f6;"></i> Laki-laki
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="jenis_kelamin" value="P" class="radio-input"
                                           <?php echo $siswa['jenis_kelamin'] == 'P' ? 'checked' : ''; ?>>
                                    <i class="fas fa-venus" style="color: #ec4899;"></i> Perempuan
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_kelas" class="form-label">Kelas</label>
                            <select id="id_kelas" name="id_kelas" class="form-control">
                                <option value="">-- Pilih Kelas --</option>
                                <?php 
                                mysqli_data_seek($kelas_result, 0);
                                while($kelas = mysqli_fetch_assoc($kelas_result)): 
                                ?>
                                <option value="<?php echo $kelas['id']; ?>"
                                    <?php echo $siswa['id_kelas'] == $kelas['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kelas['nama_kelas']); ?> (Kelas <?php echo $kelas['tingkat']; ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Foto Siswa</label>
                        
                        <?php if (!empty($siswa['foto'])): ?>
                        <div class="current-photo">
                            <p><strong>Foto saat ini:</strong></p>
                            <img src="../assets/images/uploads/<?php echo $siswa['foto']; ?>" 
                                 alt="Foto siswa" class="preview-image">
                            <div class="remove-photo">
                                <input type="checkbox" id="remove_photo" name="remove_photo" value="1">
                                <label for="remove_photo">Hapus foto saat ini</label>
                            </div>
                        </div>
                        <p style="margin-top: 15px; color: #64748b;">Atau upload foto baru:</p>
                        <?php endif; ?>
                        
                        <div class="file-upload">
                            <input type="file" id="foto" name="foto" class="file-input" 
                                   accept="image/*" onchange="previewImage(event)">
                            <label for="foto" class="file-label">
                                <i class="fas fa-cloud-upload-alt"></i> 
                                <span id="file-text">Pilih file foto baru (max 2MB)</span>
                            </label>
                            <div id="file-name" class="file-name"></div>
                            <img id="preview" class="preview-image" alt="Preview" style="display: none;">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="siswa.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Update Data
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
                fileText.textContent = 'Pilih file foto baru (max 2MB)';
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
                document.getElementById('file-text').textContent = 'Pilih file foto baru (max 2MB)';
            }
        });
        
        // Remove photo checkbox
        document.getElementById('remove_photo')?.addEventListener('change', function() {
            if (this.checked) {
                alert('Foto saat ini akan dihapus setelah data disimpan.');
            }
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>