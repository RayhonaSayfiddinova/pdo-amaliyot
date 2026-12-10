<?php
require_once 'config.php';
$pdo = ulanish();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // PDO Prepared Statement — xavfsiz o'chirish
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

// Bosh sahifaga qaytish
header("Location: index.php");
exit;
?>
