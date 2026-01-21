<?php
require 'init.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM employees WHERE id=?");
$stmt->execute([$id]);

set_flash('Đã xóa nhân viên');
header('Location: index.php');
exit;
