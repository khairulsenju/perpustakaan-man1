<?php
$pageTitle = "Dashboard Member";
require 'config.php';
require_role(['member']);
require 'header.php';

$member_id = $_SESSION['member_id'] ?? 0;
if (!$member_id) die('Session member tidak valid, silakan login ulang.');

$stmt = $pdo->prepare("SELECT * FROM members WHERE id=:id LIMIT 1");
$stmt->execute([':id'=>$member_id]);
$member = $stmt->fetch();
if (!$member) die('Data member tidak ditemukan, hubungi admin.');

$stmt = $pdo->prepare("SELECT l.*, b.book_code, b.title 
                       FROM loans l 
                       JOIN books b ON b.id=l.book_id
                       WHERE l.member_id=:m ORDER BY l.id DESC");
$stmt->execute([':m'=>$member['id']]);
$loans = $stmt->fetchAll();

$notifsStmt = $pdo->prepare("SELECT * FROM notifications WHERE member_id=:m ORDER BY id DESC");
$notifsStmt->execute([':m'=>$member['id']]);
$notifs = $notifsStmt->fetchAll();

$books = $pdo->query("SELECT * FROM books ORDER BY title ASC")->fetchAll();
?>
<section class="section">
    <div class="panel">
        <h2>Dashboard Member</h2>
        <p>Halo, <?= htmlspecialchars($_SESSION['name']) ?> (<?= $member['member_code'] ?>)</p>
        <p class="tiny">Anda dapat melakukan peminjaman & pengembalian buku serta melihat riwayat.</p>
    </div>

    <div class="panel panel-grid">
        <div>
            <h3>Peminjaman Buku</h3>
            <form action="loan_save.php" method="post">
                <input type="hidden" name="from" value="member">
                <label>Pilih Buku</label>
                <select name="book_id">
                    <?php foreach ($books as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= $b['book_code'] ?> - <?= $b['title'] ?> (stok: <?= $b['stock'] ?>)</option>
                    <?php endforeach; ?>
                </select>
                <button class="btn primary" type="submit">Pinjam</button>
            </form>

            <h3 style="margin-top:1rem;">Pengembalian Buku</h3>
            <form action="return_save.php" method="post">
                <label>Pilih Peminjaman Aktif</label>
                <select name="loan_id">
                    <?php foreach ($loans as $l):
                        if (in_array($l['status'],['dipinjam','terlambat'])): ?>
                            <option value="<?= $l['id'] ?>">#<?= $l['id'] ?> - <?= $l['book_code'] ?> (<?= $l['status'] ?>)</option>
                        <?php endif; endforeach; ?>
                </select>
                <button class="btn primary" type="submit">Kembalikan</button>
            </form>
        </div>
        <div>
            <h3>Riwayat Peminjaman & Pengembalian</h3>
            <table class="table">
                <thead><tr><th>ID</th><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($loans as $l): ?>
                    <tr>
                        <td><?= $l['id'] ?></td>
                        <td><?= $l['book_code'] ?> - <?= htmlspecialchars($l['title']) ?></td>
                        <td><?= $l['loan_date'] ?></td>
                        <td><?= $l['due_date'] ?></td>
                        <td><?= $l['return_date'] ?: '-' ?></td>
                        <td><?= $l['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <h3 style="margin-top:1rem;">Notifikasi</h3>
            <?php if (!$notifs): ?>
                <p>Tidak ada notifikasi.</p>
            <?php else: ?>
                <ul class="notif-list">
                    <?php foreach ($notifs as $n): ?>
                        <li>#<?= $n['loan_id'] ?> - <?= htmlspecialchars($n['message']) ?><br>
                            <span class="tiny"><?= $n['created_at'] ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel">
        <h3>Lihat Buku</h3>
        <p class="tiny">Untuk melihat semua buku, buka menu "Beranda → Daftar Buku". Anda juga bisa meminjam dari sana.</p>
        <a href="index.php#books" class="btn outline">Pergi ke Daftar Buku</a>
    </div>
</section>
<?php require 'footer.php'; ?>
