<?php
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($amount)
{
    return 'Rp ' . number_format((int) $amount, 0, ',', '.');
}

function imageUrl($path, $prefix = '')
{
    if (!empty($path) && file_exists(__DIR__ . '/' . ltrim($path, '/'))) {
        return $prefix . ltrim($path, '/');
    }
    return $prefix . 'assets/img/placeholder.svg';
}

function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function uploadImage($file, $folder)
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'error' => 'File gambar belum dipilih.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'error' => 'Upload gambar gagal, silakan coba lagi.'];
    }

    $maxSize = 2 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return ['ok' => false, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($extension, $allowedExtensions, true)) {
        return ['ok' => false, 'error' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mimeType]) || @getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'error' => 'File yang diupload bukan gambar yang valid.'];
    }

    $targetDir = __DIR__ . '/uploads/' . $folder;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $newFileName = uniqid('img_', true) . '.' . $allowedMimes[$mimeType];
    $targetFile = $targetDir . '/' . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar.'];
    }

    return [
        'ok' => true,
        'path' => 'uploads/' . $folder . '/' . $newFileName,
    ];
}

function deleteImage($path)
{
    if (empty($path) || strpos($path, 'uploads/') !== 0) {
        return;
    }
    $fullPath = __DIR__ . '/' . $path;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}
