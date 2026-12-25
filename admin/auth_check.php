<?php
require_once '../db.php';
require_once '../helpers.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    setFlash('danger', 'Anda harus login sebagai admin untuk mengakses halaman ini.');
    header('Location: ../login.php');
    exit;
}
