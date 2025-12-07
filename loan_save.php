<?php
require 'config.php';
require_role(['admin','member']);

$book_id   = (int)($_POST['book_id'] ?? 0);
$member_id = (int)($_POST['member_id'] ?? 0);
$from      = $_POST['from'] ?? '';

if (current_role()==='member') {
    $member_id = $_SESSION['member_id'] ?? 0;
}

if (!$book_id || !$member_id) die('Data tidak lengkap');

$stmt = $pdo->prepare("SELECT stock FROM books WHERE id=:id");
$stmt->execute([':id'=>$book_id]);
$b = $stmt->fetch();
if (!$b) die('Buku tidak ditemukan');
if ($b['stock'] <= 0) {
    echo "<script>alert('Buku tidak tersedia');window.history.back();</script>";
    exit;
}

$loan_date = date('Y-m-d');
$due_date  = date('Y-m-d', strtotime('+7 days'));

$stmt = $pdo->prepare("INSERT INTO loans (member_id,book_id,loan_date,due_date,status)
                       VALUES (:m,:b,:ld,:dd,'dipinjam')");
$stmt->execute([':m'=>$member_id,':b'=>$book_id,':ld'=>$loan_date,':dd'=>$due_date]);

$stmt = $pdo->prepare("UPDATE books SET stock=stock-1 WHERE id=:id");
$stmt->execute([':id'=>$book_id]);

if ($from==='index') header('Location: index.php#books');
elseif ($from==='member') header('Location: dashboard_member.php');
else header('Location: dashboard_admin.php');
exit;
