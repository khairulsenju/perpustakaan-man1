<?php
require 'config.php';
require_role(['admin']);

$name   = $_POST['name'] ?? '';
$user   = $_POST['username'] ?? '';
$pass   = $_POST['password'] ?? '';
$code   = $_POST['member_code'] ?? '';
$type   = $_POST['member_type'] ?? 'siswa';
$class  = $_POST['class'] ?? null;
$addr   = $_POST['address'] ?? null;
$phone  = $_POST['phone'] ?? null;

$sql = "INSERT INTO members (username,password,name,member_code,member_type,class,address,phone)
        VALUES (:u,:p,:n,:c,:t,:cl,:a,:ph)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':u'=>$user, ':p'=>$pass, ':n'=>$name, ':c'=>$code,
    ':t'=>$type, ':cl'=>$class, ':a'=>$addr, ':ph'=>$phone
]);

header('Location: dashboard_admin.php');
exit;
