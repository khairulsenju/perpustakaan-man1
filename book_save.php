<?php
require 'config.php';
require_role(['admin']);

$code = $_POST['book_code'] ?? '';
$title = $_POST['title'] ?? '';
$author = $_POST['author'] ?? '';
$category = $_POST['category'] ?? '';
$stock = (int)($_POST['stock'] ?? 0);

$sql = "INSERT INTO books (book_code,title,author,category,stock)
        VALUES (:c,:t,:a,:cat,:s)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':c'=>$code,':t'=>$title,':a'=>$author,':cat'=>$category,':s'=>$stock
]);

header('Location: dashboard_admin.php');
exit;
