<?php
require 'config.php';

$role     = $_POST['role'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$role || !$username || !$password) {
    $_SESSION['login_error'] = 'Lengkapi semua data login.';
    header('Location: login.php');
    exit;
}

if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username=:u LIMIT 1");
    $stmt->execute([':u'=>$username]);
    $row = $stmt->fetch();
    if ($row && $row['password'] === $password) {
        $_SESSION['role'] = 'admin';
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['name'] = $row['nama_admin'];
        header('Location: dashboard_admin.php');
        exit;
    }
} elseif ($role === 'member') {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE username=:u LIMIT 1");
    $stmt->execute([':u'=>$username]);
    $row = $stmt->fetch();
    if ($row && $row['password'] === $password) {
        $_SESSION['role'] = 'member';
        $_SESSION['member_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        header('Location: dashboard_member.php');
        exit;
    }
} elseif ($role === 'kepsek') {
    $stmt = $pdo->prepare("SELECT * FROM kepsek WHERE username=:u LIMIT 1");
    $stmt->execute([':u'=>$username]);
    $row = $stmt->fetch();
    if ($row && $row['password'] === $password) {
        $_SESSION['role'] = 'kepsek';
        $_SESSION['kepsek_id'] = $row['id'];
        $_SESSION['name'] = $row['nama_kepsek'];
        header('Location: dashboard_kepsek.php');
        exit;
    }
}

$_SESSION['login_error'] = 'Username / password / peran tidak cocok.';
header('Location: login.php');
exit;
