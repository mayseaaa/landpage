<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$page_title = "Edit Guru";

// Get guru ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: guru.php?error=notfound');
    exit();
}

$id = (int)$_GET['id'];

// Get guru data
$query = "SELECT * FROM guru WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: guru.php?error=notfound');
    exit();
}

$guru = mysqli_fetch_assoc($result);

// Get mata pelajaran list
$mapel_query = "SELECT id, kode_mapel, nama_mapel FROM mata_pelajaran ORDER BY nama_mapel";
$mapel_result = mysqli_query($conn, $mapel_query);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama_guru = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $mapel1_id = mysqli_real_escape_string($conn, $_POST['mapel1_id']);
    $mapel2_id = mysqli_real_escape_string($conn, $_POST['mapel2_id']);
    
    // Validate NIP uniqueness (except current guru)
    $check_query = "SELECT id FROM guru WHERE nip = '$nip' AND id != $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'NIP sudah digunakan oleh guru lain!';
    } else {
        // Handle file upload
        $foto = $guru['foto'];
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
        $query = "UPDATE guru SET 
                  nip = '$nip',
                  nama_guru = '$nama_guru',
                  jenis_kelamin = '$jenis_kelamin',
                  telepon = '$telepon',
                  mapel1_id = '$mapel1_id',
                  mapel2_id = '$mapel2_id',
                  foto = '$foto'
                  WHERE id = $id";
        
        if (mysqli_query($conn, $query)) {
            header('Location: guru.php?success=edit');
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
        
        .mapel-selection {
            background-color: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .mapel-selection h4 {
            color: #475569;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .mapel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/admin_header.php'; ?>
        
        <div class="admin-content">
            <div class="content-header">
                <h1><i class="fas fa-user-edit"></i> <?php echo $page_title; ?></h1>
                <p>Edit data guru</p>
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
                            <label for="nip" class="form-label">
                                NIP <span class="required">*</span>
                            </label>
                            <input type="text" id="nip" name="nip" class="form-control" 
                                   placeholder="Masukkan NIP" required
                                   value="<?php echo htmlspecialchars($guru['nip']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_guru" class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" id="nama_guru" name="nama_guru" class="form-control" 
                                   placeholder="Masukkan nama lengkap" required
                                   value="<?php echo htmlspecialchars($guru['nama_guru']); ?>">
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
                                           <?php echo $guru['jenis_kelamin'] == 'L' ? 'checked' : ''; ?>>
                                    <i class="fas fa-mars" style="color: #3b82f6;"></i> Laki-laki
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="jenis_kelamin" value="P" class="radio-input"
                                           <?php echo $guru['jenis_kelamin'] == 'P' ? 'checked' : ''; ?>>
                                    <i class="fas fa-venus" style="color: #ec4899;"></i> Perempuan
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="telepon" class="form-label">Nomor Telepon</label>
                            <input type="text" id="telepon" name="telepon" class="form-control" 
                                   placeholder="Masukkan nomor telepon"
                                   value="<?php echo htmlspecialchars($guru['telepon']); ?>">
                        </div>
                    </div>
                    
                    <!-- Mata Pelajaran Selection -->
                    <div class="mapel-selection">
                        <h4><i class="fas fa-book"></i> Mata Pelajaran yang Diampu</h4>
                        <div class="mapel-grid">
                            <div class="form-group">
                                <label for="mapel1_id" class="form-label">Mata Pelajaran 1</label>
                                <select id="mapel1_id" name="mapel1_id" class="form-control">
                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                    <?php while($mapel = mysqli_fetch_assoc($mapel_result)): ?>
                                    <option value="<?php echo $mapel['id']; ?>"
                                        <?php echo $guru['mapel1_id'] == $mapel['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($mapel['nama_mapel']); ?> (<?php echo $mapel['kode_mapel']; ?>)
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="mapel2_id" class="form-label">Mata Pelajaran 2</label>
                                <?php mysqli_data_seek($mapel_result, 0); ?>
                                <select id="mapel2_id" name="mapel2_id" class="form-control">
                                    <option value="">-- Pilih Mata Pelajaran (Opsional) --</option>
                                    <?php while($mapel = mysqli_fetch_assoc($mapel_result)): ?>
                                    <option value="<?php echo $mapel['id']; ?>"
                                        <?php echo $guru['mapel2_id'] == $mapel['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($mapel['nama_mapel']); ?> (<?php echo $mapel['kode_mapel']; ?>)
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Foto Guru</label>
                        
                        <?php if (!empty($guru['foto'])): ?>
                        <div class="current-photo">
                            <p><strong>Foto saat ini:</strong></p>
                            <img src="../assets/images/uploads/<?php echo $guru['foto']; ?>" 
                                 alt="Foto guru" class="preview-image">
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
                        <a href="guru.php" class="btn-back">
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
        
        // Prevent selecting same mapel for both fields
        document.getElementById('mapel1_id').addEventListener('change', function() {
            const mapel2 = document.getElementById('mapel2_id');
            if (this.value === mapel2.value && this.value !== '') {
                alert('Mata pelajaran tidak boleh sama!');
                mapel2.value = '';
            }
        });
        
        document.getElementById('mapel2_id').addEventListener('change', function() {
            const mapel1 = document.getElementById('mapel1_id');
            if (this.value === mapel1.value && this.value !== '') {
                alert('Mata pelajaran tidak boleh sama!');
                this.value = '';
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