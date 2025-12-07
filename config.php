<?php
session_start();

$host = 'localhost';
$db   = 'perpustakaan_smp';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function is_logged_in() {
    return isset($_SESSION['role']);
}
function current_role() {
    return $_SESSION['role'] ?? null;
}
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
function require_role($roles = []) {
    require_login();
    if (!in_array(current_role(), $roles)) {
        die('Akses ditolak');
    }
}
