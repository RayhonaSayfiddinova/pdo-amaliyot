<?php
require_once 'config.php';
$pdo = ulanish();

// Barcha talabalarni olish
$stmt = $pdo->query("SELECT * FROM students ORDER BY id ASC");
$talabalar = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP PDO — Talabalar Tizimi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <header class="site-header">
        <div class="header-inner">
            <h1>🎓 Talabalar Tizimi</h1>
            <p>PHP PDO yordamida ma'lumotlar bazasi bilan ishlash</p>
        </div>
    </header>

    <nav class="navbar">
        <a href="index.php" class="active">🏠 Bosh sahifa</a>
        <a href="qoshish.php">➕ Talaba qo'shish</a>
    </nav>

    <main class="main-content">

        <div class="card">
            <div class="card-header">
                <h2>📋 Talabalar ro'yxati</h2>
                <span class="badge"><?= count($talabalar) ?> ta talaba</span>
            </div>

            <?php if (count($talabalar) > 0): ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ism</th>
                            <th>Familiya</th>
                            <th>Yosh</th>
                            <th>Guruh</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($talabalar as $talaba): ?>
                        <tr>
                            <td><?= $talaba['id'] ?></td>
                            <td><?= htmlspecialchars($talaba['ism']) ?></td>
                            <td><?= htmlspecialchars($talaba['familiya']) ?></td>
                            <td><?= $talaba['yosh'] ?></td>
                            <td><span class="guruh-badge"><?= htmlspecialchars($talaba['guruh']) ?></span></td>
                            <td class="actions">
                                <a href="tahrirlash.php?id=<?= $talaba['id'] ?>" class="btn btn-edit">✏️ Tahrir</a>
                                <a href="ochirish.php?id=<?= $talaba['id'] ?>" class="btn btn-delete" onclick="return confirm('Haqiqatan ham o\'chirmoqchimisiz?')">🗑️ O'chir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <p>😕 Hozircha talabalar yo'q.</p>
                <a href="qoshish.php" class="btn btn-primary">➕ Birinchi talabani qo'shing</a>
            </div>
            <?php endif; ?>
        </div>

    </main>

    <footer class="site-footer">
        <p>PHP PDO Amaliyoti &copy; 2024 — TUIT Multimedia texnologiyalari kafedrasi</p>
    </footer>

</div>

</body>
</html>
