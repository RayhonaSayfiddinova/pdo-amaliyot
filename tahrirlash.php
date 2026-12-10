<?php
require_once 'config.php';
$pdo = ulanish();

$xato = '';
$muvaffaqiyat = '';

// ID ni olish
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Talabani topish
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$talaba = $stmt->fetch();

if (!$talaba) {
    die("Talaba topilmadi!");
}

// Tahrirlash
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ism      = trim($_POST['ism']);
    $familiya = trim($_POST['familiya']);
    $yosh     = trim($_POST['yosh']);
    $guruh    = trim($_POST['guruh']);

    if (empty($ism) || empty($familiya) || empty($yosh) || empty($guruh)) {
        $xato = "⚠️ Barcha maydonlarni to'ldiring!";
    } else {
        $stmt = $pdo->prepare("UPDATE students SET ism=:ism, familiya=:familiya, yosh=:yosh, guruh=:guruh WHERE id=:id");
        $stmt->execute([
            ':ism'      => $ism,
            ':familiya' => $familiya,
            ':yosh'     => (int)$yosh,
            ':guruh'    => $guruh,
            ':id'       => $id
        ]);
        $muvaffaqiyat = "✅ Ma'lumotlar yangilandi!";
        // Yangilangan ma'lumotni olish
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $talaba = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talabani tahrirlash</title>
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
        <a href="qoshish.php">➕ Talaba qo'shish</a>
    </nav>

    <main class="main-content">

        <div class="card form-card">
            <div class="card-header">
                <h2>✏️ Talabani tahrirlash</h2>
            </div>

            <?php if ($xato): ?>
                <div class="alert alert-error"><?= $xato ?></div>
            <?php endif; ?>

            <?php if ($muvaffaqiyat): ?>
                <div class="alert alert-success"><?= $muvaffaqiyat ?></div>
            <?php endif; ?>

            <form method="POST" action="tahrirlash.php?id=<?= $id ?>" class="form">
                <div class="form-group">
                    <label for="ism">👤 Ism</label>
                    <input type="text" id="ism" name="ism" value="<?= htmlspecialchars($talaba['ism']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="familiya">👤 Familiya</label>
                    <input type="text" id="familiya" name="familiya" value="<?= htmlspecialchars($talaba['familiya']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="yosh">🎂 Yosh</label>
                    <input type="number" id="yosh" name="yosh" value="<?= $talaba['yosh'] ?>" min="16" max="40" required>
                </div>
                <div class="form-group">
                    <label for="guruh">🏫 Guruh</label>
                    <input type="text" id="guruh" name="guruh" value="<?= htmlspecialchars($talaba['guruh']) ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Saqlash</button>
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
