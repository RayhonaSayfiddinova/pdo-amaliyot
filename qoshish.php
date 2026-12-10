<?php
require_once 'config.php';
$pdo = ulanish();

$xato = '';
$muvaffaqiyat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Foydalanuvchi kiritgan ma'lumotlarni tozalash
    $ism      = trim($_POST['ism']);
    $familiya = trim($_POST['familiya']);
    $yosh     = trim($_POST['yosh']);
    $guruh    = trim($_POST['guruh']);

    // Tekshirish
    if (empty($ism) || empty($familiya) || empty($yosh) || empty($guruh)) {
        $xato = "⚠️ Barcha maydonlarni to'ldiring!";
    } elseif (!is_numeric($yosh) || $yosh < 16 || $yosh > 40) {
        $xato = "⚠️ Yosh 16 dan 40 gacha bo'lishi kerak!";
    } else {
        // PDO Prepared Statement — xavfsiz kiritish
        $stmt = $pdo->prepare("INSERT INTO students (ism, familiya, yosh, guruh) VALUES (:ism, :familiya, :yosh, :guruh)");
        $stmt->execute([
            ':ism'      => $ism,
            ':familiya' => $familiya,
            ':yosh'     => (int)$yosh,
            ':guruh'    => $guruh
        ]);
        $muvaffaqiyat = "✅ Talaba muvaffaqiyatli qo'shildi!";
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talaba qo'shish</title>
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
        <a href="index.php">🏠 Bosh sahifa</a>
        <a href="qoshish.php" class="active">➕ Talaba qo'shish</a>
    </nav>

    <main class="main-content">

        <div class="card form-card">
            <div class="card-header">
                <h2>➕ Yangi talaba qo'shish</h2>
            </div>

            <?php if ($xato): ?>
                <div class="alert alert-error"><?= $xato ?></div>
            <?php endif; ?>

            <?php if ($muvaffaqiyat): ?>
                <div class="alert alert-success"><?= $muvaffaqiyat ?></div>
            <?php endif; ?>

            <form method="POST" action="qoshish.php" class="form">
                <div class="form-group">
                    <label for="ism">👤 Ism</label>
                    <input type="text" id="ism" name="ism" placeholder="Masalan: Rayhona" required>
                </div>
                <div class="form-group">
                    <label for="familiya">👤 Familiya</label>
                    <input type="text" id="familiya" name="familiya" placeholder="Masalan: Sayfiddinova" required>
                </div>
                <div class="form-group">
                    <label for="yosh">🎂 Yosh</label>
                    <input type="number" id="yosh" name="yosh" min="16" max="40" placeholder="Masalan: 20" required>
                </div>
                <div class="form-group">
                    <label for="guruh">🏫 Guruh</label>
                    <input type="text" id="guruh" name="guruh" placeholder="Masalan: KI-21" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">➕ Qo'shish</button>
                    <a href="index.php" class="btn btn-secondary">← Orqaga</a>
                </div>
            </form>
        </div>

    </main>

    <footer class="site-footer">
        <p>PHP PDO Amaliyoti &copy; 2024 — TUIT Multimedia texnologiyalari kafedrasi</p>
    </footer>

</div>

</body>
</html>
