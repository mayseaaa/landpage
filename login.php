<?php
session_start();

// Koneksi database (sesuaikan dengan config Anda)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sekola";

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

$error = '';
$default_username = 'admin';
$default_password = 'admin123';

// Buat data admin default jika tabel kosong
function createDefaultAdmins($conn) {
    // Cek apakah tabel admin ada
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'admin'");
    
    if (mysqli_num_rows($table_check) == 0) {
        // Buat tabel admin
        $create_table = "CREATE TABLE admin (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255),
            nama_lengkap VARCHAR(100),
            last_login DATETIME,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        mysqli_query($conn, $create_table);
    }
    
    // Cek apakah ada data admin
    $check_admin = mysqli_query($conn, "SELECT COUNT(*) as total FROM admin");
    $row = mysqli_fetch_assoc($check_admin);
    
    if ($row['total'] == 0) {
        // Buat 3 user admin default dengan password yang sudah di-hash
        $admins = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator Utama'
            ],
        ];
        
        foreach ($admins as $admin) {
            $sql = "INSERT INTO admin (username, password, nama_lengkap, created_at) 
                   VALUES ('{$admin['username']}', '{$admin['password']}', '{$admin['nama_lengkap']}', NOW())";
            mysqli_query($conn, $sql);
        }
        
        return true;
    }
    
    return false;
}

// Panggil fungsi untuk buat admin default
createDefaultAdmins($conn);

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Query untuk cek user
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        $error = 'Error database: ' . mysqli_error($conn);
    } 
    elseif (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // CEK 1: Jika password kosong atau null
        if (empty($user['password']) || $user['password'] == '') {
            // Gunakan password default berdasarkan username
            $default_passwords = [
                'admin' => 'admin123',
            ];
            
            $expected_password = $default_passwords[$username] ?? 'admin123';
            
            if ($password === $expected_password) {
                // Set session
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_nama'] = $user['nama_lengkap'];
                
                // Hash password dan simpan ke database
                $hashed_password = password_hash($expected_password, PASSWORD_DEFAULT);
                $update_query = "UPDATE admin SET password = '$hashed_password', last_login = NOW() WHERE id = {$user['id']}";
                mysqli_query($conn, $update_query);
                
                header('Location: index.php');
                exit();
            } else {
                $error = 'Password salah!';
            }
        }
        // CEK 2: Jika password sudah di-hash
        elseif (password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_nama'] = $user['nama_lengkap'];
            
            // Update last login
            $update_query = "UPDATE admin SET last_login = NOW() WHERE id = {$user['id']}";
            mysqli_query($conn, $update_query);
            
            header('Location: index.php');
            exit();
        }
        // CEK 3: Jika password masih plain text
        elseif ($user['password'] === $password) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_nama'] = $user['nama_lengkap'];
            
            // Konversi ke hash
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_query = "UPDATE admin SET password = '$hashed_password', last_login = NOW() WHERE id = {$user['id']}";
            mysqli_query($conn, $update_query);
            
            header('Location: index.php');
            exit();
        }
        // CEK 4: Password salah
        else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Username tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Sekolah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1);
        }
        
        .logo {
            font-size: 50px;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .login-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        
        .login-header p {
            font-size: 15px;
            opacity: 0.9;
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .alert-box {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c53030;
            font-size: 14px;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .alert-box i {
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .form-control {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: #f8fafc;
            transition: all 0.3s;
            color: #2d3748;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .form-control:focus + .input-icon {
            color: #667eea;
        }
        
        .show-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            font-size: 18px;
            padding: 5px;
            transition: color 0.3s;
        }
        
        .show-password:hover {
            color: #667eea;
        }
        
        .btn-login {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(-1px);
        }
        
        .user-options {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .user-list {
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            margin-top: 15px;
        }
        
        .user-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .user-item:last-child {
            border-bottom: none;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 3px;
        }
        
        .user-cred {
            font-size: 13px;
            color: #718096;
            background: #edf2f7;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 5px;
        }
        
        .user-role {
            font-size: 12px;
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .back-home {
            text-align: center;
            margin-top: 25px;
        }
        
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #a0aec0;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                max-width: 100%;
            }
            
            .login-header, .login-body {
                padding: 30px 20px;
            }
            
            .logo {
                font-size: 40px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1>Login Admin</h1>
            <p>Sistem Manajemen Sekolah Digital</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
            <div class="alert-box">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="username">
                        <i class="fas fa-user-tie"></i> Username
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               class="form-control" 
                               required 
                               placeholder="Masukkan username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'admin'; ?>"
                               autocomplete="username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-key input-icon"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control" 
                               required 
                               placeholder="Masukkan password"
                               autocomplete="current-password">
                        <button type="button" class="show-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
            
            <div class="user-options">
                <h4 style="color: #4a5568; margin-bottom: 15px; font-size: 16px;">
                    <i class="fas fa-users"></i> Akun Tersedia:
                </h4>
                <div class="user-list">
                    <div class="user-item">
                        <div class="user-info">
                            <div class="user-name">Administrator Utama</div>
                            <div class="user-cred">admin / admin123</div>
                        </div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
            
            <div class="back-home">
                <a href="../index.php" class="back-link">
                    <i class="fas fa-home"></i>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>
            
            <div class="footer">
                &copy; <?php echo date('Y'); ?> Sekolah Digital | v1.0
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                this.setAttribute('title', 'Sembunyikan password');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                this.setAttribute('title', 'Tampilkan password');
            }
        });
        
        // Form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            const icon = loginBtn.querySelector('i');
            const text = loginBtn.querySelector('span');
            
            // Validasi
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Harap isi username dan password!');
                return false;
            }
            
            // Ubah tampilan tombol saat loading
            icon.className = 'fas fa-spinner fa-spin';
            text.textContent = 'Memproses...';
            loginBtn.disabled = true;
            
            return true;
        });
        
        // Quick fill credentials
        document.querySelectorAll('.user-cred').forEach(item => {
            item.addEventListener('click', function() {
                const creds = this.textContent.split(' / ');
                if (creds.length === 2) {
                    document.getElementById('username').value = creds[0].trim();
                    document.getElementById('password').value = creds[1].trim();
                    document.getElementById('password').focus();
                    
                    // Highlight input
                    const inputs = document.querySelectorAll('.form-control');
                    inputs.forEach(input => {
                        input.style.borderColor = '#667eea';
                        input.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.2)';
                        
                        setTimeout(() => {
                            input.style.borderColor = '';
                            input.style.boxShadow = '';
                        }, 1500);
                    });
                }
            });
        });
        
        // Auto focus on page load
        document.getElementById('username').focus();
        
        // Enter key to submit
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && document.activeElement.id === 'password') {
                document.getElementById('loginForm').submit();
            }
        });
    </script>
</body>
</html>
<?php 
// Tutup koneksi
mysqli_close($conn); 
?>