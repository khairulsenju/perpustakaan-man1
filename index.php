<?php
$pageTitle = "Beranda";
require 'header.php';

$q = $_GET['q'] ?? '';
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM books 
        WHERE title LIKE :q OR author LIKE :q OR category LIKE :q OR book_code LIKE :q
        ORDER BY title ASC");
    $stmt->execute([':q' => "%$q%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY title ASC");
}
$books = $stmt->fetchAll();

$totalBooks   = $pdo->query("SELECT COUNT(*) c FROM books")->fetch()['c'];
$totalMembers = $pdo->query("SELECT COUNT(*) c FROM members")->fetch()['c'];
$totalLoans   = $pdo->query("SELECT COUNT(*) c FROM loans WHERE status IN ('dipinjam','terlambat')")->fetch()['c'];
?>
<section class="section">
    <div class="hero">
        <div>
            <h1>Selamat Datang di<br><span>Sistem Perpustakaan MAN 1 Bengkulu</span></h1>
            <p>
                Member, Non-member, Admin, dan Kepala Sekolah dapat mengakses informasi buku,
                peminjaman, pengembalian, laporan, dan notifikasi keterlambatan secara terpusat.
            </p>
            <a href="#books" class="btn primary">Lihat Buku Sekarang</a>
        </div>
        <div class="hero-card">
            <h3>Statistik Singkat</h3>
            <div class="stats">
                <div class="stat">
                    <span><?= $totalBooks ?></span>
                    <small>Total Buku</small>
                </div>
                <div class="stat">
                    <span><?= $totalMembers ?></span>
                    <small>Member</small>
                </div>
                <div class="stat">
                    <span><?= $totalLoans ?></span>
                    <small>Peminjaman Aktif</small>
                </div>
    </div>
</section>

<section id="books" class="section">
    <h2>Daftar Buku</h2>

    <form method="get" class="search-row">
        <input type="text" name="q" placeholder="Cari buku (judul, penulis, kode, kategori)"
               value="<?= htmlspecialchars($q) ?>">
        <button class="btn outline" type="submit">Cari</button>
        <?php if ($q !== ''): ?>
            <a href="index.php#books" class="btn small outline">Reset</a>
        <?php endif; ?>
    </form>

    <table class="table">
        <thead>
        <tr>
            <th>Kode</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$books): ?>
            <tr><td colspan="6">Tidak ada buku yang cocok dengan pencarian.</td></tr>
        <?php else: ?>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['book_code']) ?></td>
                    <td><?= htmlspecialchars($b['title']) ?></td>
                    <td><?= htmlspecialchars($b['author']) ?></td>
                    <td><?= htmlspecialchars($b['category']) ?></td>
                    <td><?= (int)$b['stock'] ?></td>
                    <td>
                        <?php if (is_logged_in() && in_array(current_role(), ['member','admin'])): ?>
                            <form action="loan_save.php" method="post" style="display:inline;">
                                <input type="hidden" name="from" value="index">
                                <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
                                <?php if (current_role()==='admin'): ?>
                                    <select name="member_id" required>
                                        <?php
                                        $m = $pdo->query("SELECT id, member_code, member_type FROM members")->fetchAll();
                                        foreach ($m as $row) {
                                            echo '<option value="'.$row['id'].'">'.$row['member_code'].' ('.$row['member_type'].')</option>';
                                        }
                                        ?>
                                    </select>
                                <?php endif; ?>
                                <button class="btn small primary" type="submit">Pinjam</button>
                            </form>
                        <?php else: ?>
                            <span class="badge">Login sebagai Member untuk meminjam</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require 'footer.php'; ?>
