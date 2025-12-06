<?php
// Format tanggal Indonesia
function formatTanggal($date) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($date);
    return date('d', $timestamp) . ' ' . $bulan[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp);
}

// Format nomor telepon
function formatTelepon($telepon) {
    if (empty($telepon)) return '-';
    return '0' . substr($telepon, 0, 3) . '-' . substr($telepon, 3, 4) . '-' . substr($telepon, 7);
}

// Generate pagination
function generatePagination($current_page, $total_pages, $url) {
    $pagination = '';
    
    if ($total_pages > 1) {
        $pagination .= '<div class="pagination">';
        
        // Previous button
        if ($current_page > 1) {
            $pagination .= '<a href="' . $url . 'page=' . ($current_page - 1) . '" class="page-link"><i class="fas fa-chevron-left"></i> Prev</a>';
        }
        
        // Page numbers
        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == 1 || $i == $total_pages || ($i >= $current_page - 2 && $i <= $current_page + 2)) {
                $active = ($i == $current_page) ? ' active' : '';
                $pagination .= '<a href="' . $url . 'page=' . $i . '" class="page-link' . $active . '">' . $i . '</a>';
            } elseif ($i == $current_page - 3 || $i == $current_page + 3) {
                $pagination .= '<span class="page-link">...</span>';
            }
        }
        
        // Next button
        if ($current_page < $total_pages) {
            $pagination .= '<a href="' . $url . 'page=' . ($current_page + 1) . '" class="page-link">Next <i class="fas fa-chevron-right"></i></a>';
        }
        
        $pagination .= '</div>';
    }
    
    return $pagination;
}

// Sanitize input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Upload file dengan validasi
function uploadFile($file, $allowed_types, $max_size, $upload_path) {
    $errors = [];
    $filename = '';
    
    if ($file['error'] == UPLOAD_ERR_OK) {
        // Check file type
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_types)) {
            $errors[] = "Tipe file tidak diizinkan. Hanya " . implode(', ', $allowed_types);
        }
        
        // Check file size
        if ($file['size'] > $max_size) {
            $errors[] = "Ukuran file terlalu besar. Maksimal " . ($max_size / 1024 / 1024) . " MB";
        }
        
        // Generate unique filename
        if (empty($errors)) {
            $filename = uniqid() . '.' . $file_ext;
            $destination = $upload_path . $filename;
            
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                $errors[] = "Gagal mengupload file";
                $filename = '';
            }
        }
    } elseif ($file['error'] != UPLOAD_ERR_NO_FILE) {
        $errors[] = "Error upload file: " . $file['error'];
    }
    
    return ['filename' => $filename, 'errors' => $errors];
}

// Get jenis kelamin text
function getJenisKelamin($kode) {
    return $kode == 'L' ? 'Laki-laki' : 'Perempuan';
}

// Get tingkat kelas text
function getTingkatKelas($tingkat) {
    $levels = [
        '10' => 'Sepuluh',
        '11' => 'Sebelas', 
        '12' => 'Dua Belas'
    ];
    return $levels[$tingkat] ?? $tingkat;
}
?>