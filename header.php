<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekolah Kejuruan Terpadu</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">Sekolah<span>Ku</span></a>
                
                <div class="menu-toggle" id="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
                
                <ul class="nav-links" id="nav-links">
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="#fasilitas">Fasilitas</a></li>
                    <li><a href="#jurusan">Jurusan</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                    <li><a href="admin/login.php" class="btn-secondary">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu').addEventListener('click', function() {
            document.getElementById('nav-links').classList.toggle('active');
        });
    </script>