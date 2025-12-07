<?php
$pageTitle = "Dashboard Admin";
require 'config.php';
require_role(['admin']);
require 'header.php';

$books   = $pdo->query("SELECT * FROM books ORDER BY book_code ASC")->fetchAll();
$members = $pdo->query("SELECT * FROM members ORDER BY member_code ASC")->fetchAll();
$loans   = $pdo->query("SELECT l.*, b.book_code, b.title, m.member_code 
                        FROM loans l
                        JOIN books b ON b.id=l.book_id
                        JOIN members m ON m.id=l.member_id
                        ORDER BY l.id DESC")->fetchAll();
$notifs  = $pdo->query("SELECT n.*, m.member_code FROM notifications n
                        JOIN members m ON m.id=n.member_id
                        ORDER BY n.id DESC")->fetchAll();
?>
<section class="section">
    <div class="panel">
        <h2>Dashboard Admin</h2>
        <p class="tiny">
            Admin dapat mengelola data buku, anggota, peminjaman, pengembalian, dan laporan.
    </div>

    <div class="panel panel-grid">
        <div>
            <h3>Kelola Data Buku</h3>
            <form action="book_save.php" method="post">
                <label>Kode Buku</label>
                <input name="book_code" required>
                <label>Judul</label>
                <input name="title" required>
                <label>Penulis</label>
                <input name="author">
                <label>Kategori</label>
                <input name="category">
                <label>Stok</label>
                <input type="number" name="stock" value="1" min="0">
                <button class="btn primary" type="submit">Tambah Buku</button>
            </form>
        </div>
        <div>
            <h3>Daftar Buku</h3>
            <table class="table">
                <thead><tr><th>Kode</th><th>Judul</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($books as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['book_code']) ?></td>
                        <td><?= htmlspecialchars($b['title']) ?></td>
                        <td><?= (int)$b['stock'] ?></td>
                        <td>
                            <form action="book_delete.php" method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <button class="btn small" onclick="return confirm('Hapus buku ini?')" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-grid">
        <div>
            <h3>Tambah Anggota / Member</h3>
            <form action="member_save.php" method="post">
                <label>Nama Lengkap</label>
                <input name="name" required>

                <label>Username Login</label>
                <input name="username" required>

                <label>Password Login</label>
                <input type="text" name="password" required>

                <label>Kode Member</label>
                <input name="member_code" required>

                <label>Jenis Member</label>
                <select name="member_type">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="pengunjung">Pengunjung</option>
                </select>
                <label>Kelas</label>
                <input name="class">
                <label>Alamat</label>
                <input name="address">
                <label>No. HP</label>
                <input name="phone">
                <button class="btn primary" type="submit">Tambah Anggota</button>
            </form>
        </div>
        <div>
            <h3>Daftar Anggota</h3>
            <table class="table">
                <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Kelas</th><th>HP</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($members as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['member_code']) ?></td>
                        <td><?= htmlspecialchars($m['name']) ?></td>
                        <td><?= htmlspecialchars($m['member_type']) ?></td>
                        <td><?= htmlspecialchars($m['class']) ?></td>
                        <td><?= htmlspecialchars($m['phone']) ?></td>
                        <td>
                            <form action="member_delete.php" method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                <button class="btn small" onclick="return confirm('Hapus anggota?')" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-grid">
        <div>
            <h3>Catat Peminjaman</h3>
            <form action="loan_save.php" method="post">
                <label>Pilih Member</label>
                <select name="member_id">
                    <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= $m['member_code'] ?> - <?= $m['name'] ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Pilih Buku</label>
                <select name="book_id">
                    <?php foreach ($books as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= $b['book_code'] ?> - <?= $b['title'] ?> (stok: <?= $b['stock'] ?>)</option>
                    <?php endforeach; ?>
                </select>
                <button class="btn primary" type="submit">Simpan Peminjaman</button>
            </form>
            <p class="tiny">Sistem otomatis mengurangi stok buku dan membuat transaksi peminjaman baru.</p>
        </div>
        <div>
            <h3>Peminjaman Aktif & Riwayat</h3>
            <table class="table">
                <thead><tr><th>ID</th><th>Member</th><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($loans as $l): ?>
                    <tr>
                        <td><?= $l['id'] ?></td>
                        <td><?= $l['member_code'] ?></td>
                        <td><?= $l['book_code'] ?> - <?= htmlspecialchars($l['title']) ?></td>
                        <td><?= $l['loan_date'] ?></td>
                        <td><?= $l['due_date'] ?></td>
                        <td><?= $l['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel panel-grid">
        <div>
            <h3>Catat Pengembalian</h3>
            <form action="return_save.php" method="post">
                <label>Pilih Peminjaman</label>
                <select name="loan_id">
                    <?php foreach ($loans as $l):
                        if (in_array($l['status'], ['dipinjam','terlambat'])): ?>
                            <option value="<?= $l['id'] ?>">#<?= $l['id'] ?> - <?= $l['book_code'] ?> (<?= $l['member_code'] ?>)</option>
                        <?php endif; endforeach; ?>
                </select>
                <button class="btn primary" type="submit">Proses Pengembalian</button>
            </form>
            <p class="tiny">Jika terlambat, sistem akan mengirim notifikasi keterlambatan ke member.</p>
        </div>
        <div>
            <h3>Notifikasi Sistem</h3>
            <?php if (!$notifs): ?>
                <p>Tidak ada notifikasi.</p>
            <?php else: ?>
                <ul class="notif-list">
                    <?php foreach ($notifs as $n): ?>
                        <li>#<?= $n['loan_id'] ?> (<?= $n['member_code'] ?>) - <?= htmlspecialchars($n['message']) ?><br>
                            <span class="tiny"><?= $n['created_at'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel">
        <h3>Laporan Peminjaman</h3>
        <?php
        $total   = count($loans);
        $aktif   = 0; $telat = 0; $kembali = 0;
        foreach ($loans as $l) {
            if ($l['status']==='dipinjam') $aktif++;
            elseif ($l['status']==='terlambat') $telat++;
            else $kembali++;
        }
        ?>
        <table class="table">
            <thead><tr><th>Total Peminjaman</th><th>Aktif</th><th>Terlambat</th><th>Selesai</th></tr></thead>
            <tbody><tr><td><?= $total ?></td><td><?= $aktif ?></td><td><?= $telat ?></td><td><?= $kembali ?></td></tr></tbody>
        </table>
        <button class="btn primary" onclick="window.print()">Cetak Laporan (Print)</button>
    </div>
</section>
<?php require 'footer.php'; ?>
