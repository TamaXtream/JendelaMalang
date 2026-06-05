<?php
function uploadGambar($file_key, $module = 'kuliner')
{
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'error' => 'Tidak ada file', 'filename' => null];
    }

    $file = $_FILES[$file_key];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error', 'filename' => null];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File terlalu besar (max 2MB)', 'filename' => null];
    }

    $mime = mime_content_type($file['tmp_name']);
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];

    if (!in_array($mime, $allowed)) {
        return ['success' => false, 'error' => 'Format tidak valid', 'filename' => null];
    }

    // WHITELIST FOLDER 
    $allowedFolders = [
        'kuliner',
        'wisata',
        'sejarah',
        'budaya',
        'kuliner_tempat'
    ];

    if (!in_array($module, $allowedFolders)) {
        return ['success' => false, 'error' => 'Folder upload tidak diizinkan', 'filename' => null];
    }



    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid($module . '_', true) . '.' . strtolower($ext);

    $uploadDir = __DIR__ . '/../../src/assets/uploads/' . $module . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $fullPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        return [
            'success' => true,
            'error' => null,
            'filename' => $module . '/' . $filename
        ];
    }

    return ['success' => false, 'error' => 'Gagal upload', 'filename' => null];
}

function deleteGambar($filename) {
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        unlink(UPLOAD_DIR . $filename);
    }
}

function getGambarUrl($filename) {
    if (!$filename) return BASE_URL . 'assets/img/no-image.svg';
    return UPLOAD_URL . $filename;
}

function makeSlug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}

function truncate($str, $len = 80) {
    if (strlen($str) <= $len) return $str;
    return substr($str, 0, $len) . '...';
}

function starRating($rating) {
    $rating = floatval($rating);
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $stars .= '<i class="bi bi-star-fill text-warning"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $stars .= '<i class="bi bi-star-half text-warning"></i>';
        } else {
            $stars .= '<i class="bi bi-star text-warning"></i>';
        }
    }
    return $stars . ' <small class="text-muted">' . number_format($rating, 1) . '</small>';
}

function getPaginationData($conn, $table, $where = '1') {
    $result = $conn->query("SELECT COUNT(*) as total FROM $table WHERE $where");
    return $result->fetch_assoc()['total'];
}

function buildPagination($total, $page, $per_page, $url_params = '') {
    $total_pages = ceil($total / $per_page);
    if ($total_pages <= 1) return '';

    $html = '<nav><ul class="pagination pagination-sm mb-0 gap-1">';

    // Prev
    $html .= '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '">';
    $html .= '<a class="page-link rounded-3" href="?' . $url_params . 'page=' . ($page - 1) . '"><i class="bi bi-chevron-left"></i></a>';
    $html .= '</li>';

    // Pages
    $start = max(1, $page - 2);
    $end = min($total_pages, $page + 2);

    if ($start > 1) {
        $html .= '<li class="page-item"><a class="page-link rounded-3" href="?' . $url_params . 'page=1">1</a></li>';
        if ($start > 2) $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i == $page ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '">';
        $html .= '<a class="page-link rounded-3" href="?' . $url_params . 'page=' . $i . '">' . $i . '</a>';
        $html .= '</li>';
    }

    if ($end < $total_pages) {
        if ($end < $total_pages - 1) $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        $html .= '<li class="page-item"><a class="page-link rounded-3" href="?' . $url_params . 'page=' . $total_pages . '">' . $total_pages . '</a></li>';
    }

    // Next
    $html .= '<li class="page-item ' . ($page >= $total_pages ? 'disabled' : '') . '">';
    $html .= '<a class="page-link rounded-3" href="?' . $url_params . 'page=' . ($page + 1) . '"><i class="bi bi-chevron-right"></i></a>';
    $html .= '</li>';

    $html .= '</ul></nav>';
    return $html;
}