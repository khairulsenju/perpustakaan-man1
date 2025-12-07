<?php
$pageTitle = "Dashboard Kepala Sekolah";
require 'config.php';
require_role(['kepsek']);
require 'header.php';

$loans = $pdo->query("SELECT * FROM loans")->fetchAll();
$books = $pdo->query("SELECT COUNT(*) c FROM books")->fetch()['c'];
$members = $pdo->query("SELECT COUNT(*) c FROM members")->fetch()['c'];

$total = count($loans);
$aktif = $telat = $kembali = 0;
foreach ($loans as $l) {
    if ($l['status']==='dipinjam') $aktif++;
    elseif ($l['status']==='terlambat') $telat++;
    else $kembali++;
}
?>
<section class="section">
    <div class="panel">
        <h2>Laporan Perpustakaan untuk Kepala Sekolah</h2>
        <p class="tiny">Kepala Sekolah dapat mencetak laporan Perpustakaan.</p>
    </div>

    <div class="panel">
        <h3>Ringkasan Statistik</h3>
        <table class="table">
            <thead><tr><th>Indikator</th><th>Nilai</th></tr></thead>
            <tbody>
            <tr><td>Total Buku</td><td><?= $books ?></td></tr>
            <tr><td>Total Member</td><td><?= $members ?></td></tr>
            <tr><td>Total Peminjaman</td><td><?= $total ?></td></tr>
            <tr><td>Peminjaman Aktif</td><td><?= $aktif ?></td></tr>
            <tr><td>Peminjaman Terlambat</td><td><?= $telat ?></td></tr>
            <tr><td>Peminjaman Selesai</td><td><?= $kembali ?></td></tr>
            </tbody>
        </table>
        <button class="btn primary" onclick="window.print()">Cetak Laporan</button>
    </div>
</section>
<?php require 'footer.php'; ?>
