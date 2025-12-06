<?php
// Sidebar navigation items
$nav_items = [
    ['icon' => 'fas fa-tachometer-alt', 'label' => 'Dashboard', 'link' => 'index.php'],
    ['icon' => 'fas fa-users', 'label' => 'Siswa', 'link' => 'siswa.php'],
    ['icon' => 'fas fa-chalkboard-teacher', 'label' => 'Guru', 'link' => 'guru.php'],
    ['icon' => 'fas fa-school', 'label' => 'Kelas', 'link' => 'kelas.php'],
    ['icon' => 'fas fa-cog', 'label' => 'Pengaturan', 'link' => '#', 'subitems' => [
        ['icon' => 'fas fa-user-cog', 'label' => 'Profil Admin', 'link' => 'profile.php'],
        ['icon' => 'fas fa-key', 'label' => 'Ubah Password', 'link' => 'change_password.php'],
    ]],
    ['icon' => 'fas fa-sign-out-alt', 'label' => 'Logout', 'link' => 'logout.php'],
];
?>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-school"></i> Admin Panel</h3>
        <p>Sekolah Kejuruan Terpadu</p>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <?php foreach ($nav_items as $item): ?>
            <li>
                <a href="<?php echo $item['link']; ?>" 
                   class="<?php echo basename($_SERVER['PHP_SELF']) == $item['link'] ? 'active' : ''; ?>">
                    <i class="<?php echo $item['icon']; ?>"></i>
                    <span><?php echo $item['label']; ?></span>
                </a>
                <?php if (isset($item['subitems'])): ?>
                <ul class="submenu">
                    <?php foreach ($item['subitems'] as $subitem): ?>
                    <li>
                        <a href="<?php echo $subitem['link']; ?>">
                            <i class="<?php echo $subitem['icon']; ?>"></i>
                            <span><?php echo $subitem['label']; ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="user-details">
                <strong><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></strong>
                <small>Administrator</small>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content Wrapper -->
<div class="main-wrapper">
    <!-- Top Header -->
    <header class="top-header">
        <div class="header-left">
            <button class="menu-toggle" id="mobile-menu">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
            </div>
        </div>
        
        <div class="header-right">
            <div class="notification">
                <a href="#" class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </a>
            </div>
            <div class="user-dropdown">
                <button class="user-btn">
                    <div class="user-avatar-sm">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="profile.php"><i class="fas fa-user"></i> Profil</a>
                    <a href="change_password.php"><i class="fas fa-key"></i> Ubah Password</a>
                    <div class="divider"></div>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </header>