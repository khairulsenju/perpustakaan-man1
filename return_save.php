<?php
require 'config.php';
require_role(['admin','member']);

$loan_id = (int)($_POST['loan_id'] ?? 0);
if (!$loan_id) die('ID peminjaman tidak valid');

$stmt = $pdo->prepare("SELECT * FROM loans WHERE id=:id");
$stmt->execute([':id'=>$loan_id]);
$loan = $stmt->fetch();
if (!$loan) die('Data peminjaman tidak ditemukan');

$today = date('Y-m-d');
$late  = (strtotime($today) > strtotime($loan['due_date']));

$status = $late ? 'terlambat' : 'dikembalikan';

$stmt = $pdo->prepare("UPDATE loans SET return_date=:r,status=:s WHERE id=:id");
$stmt->execute([':r'=>$today, ':s'=>$status, ':id'=>$loan_id]);

$stmt = $pdo->prepare("UPDATE books SET stock=stock+1 WHERE id=:id");
$stmt->execute([':id'=>$loan['book_id']]);

if ($late) {
    $msg = "Pengembalian buku ID {$loan['book_id']} terlambat.";
    $stmt = $pdo->prepare("INSERT INTO notifications (member_id,loan_id,message)
                           VALUES (:m,:l,:msg)");
    $stmt->execute([':m'=>$loan['member_id'], ':l'=>$loan_id, ':msg'=>$msg]);
}

if (current_role()==='member') header('Location: dashboard_member.php');
else header('Location: dashboard_admin.php');
exit;
