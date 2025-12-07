<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Perpustakaan SMP' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="logo">📚 Perpustakaan <span></span>MAN 1 Bengkulu</div>
    <nav class="nav">
        <a href="index.php" class="nav-link">Beranda</a>
        <a href="index.php#books" class="nav-link">Daftar Buku</a>
        <?php if (!is_logged_in()): ?>
            <a href="login.php" class="nav-link">Login</a>
        <?php else: ?>
            <?php if (current_role() === 'admin'): ?>
                <a href="dashboard_admin.php" class="nav-link">Dashboard Admin</a>
            <?php elseif (current_role() === 'member'): ?>
                <a href="dashboard_member.php" class="nav-link">Dashboard Member</a>
            <?php else: ?>
                <a href="dashboard_kepsek.php" class="nav-link">Dashboard Kepsek</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-link">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
