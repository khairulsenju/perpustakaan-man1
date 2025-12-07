<?php
require 'config.php';
require_role(['admin']);

$id = (int)($_POST['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM members WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}
header('Location: dashboard_admin.php');
exit;
