<?php
session_start();
require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rechte.php';

$kategorieId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

$stmt = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
$stmt->execute([$kategorieId]);
$kategorie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kategorie) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, titel, erstellt_am FROM topics WHERE category_id = ? ORDER BY erstellt_am DESC');
$stmt->execute([$kategorieId]);
$themen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title><?= htmlspecialchars($kategorie['name']) ?> – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="index.php">← Zurück zur Startseite</a>
    </div>

    <h1><?= htmlspecialchars($kategorie['name']) ?></h1>

    <?php if (darfSchreiben()): ?>
        <p><a href="neues_thema.php?id=<?= (int) $kategorieId ?>">+ Neues Thema erstellen</a></p>
    <?php elseif (isset($_SESSION['user_id'])): ?>
        <p>Neue Themen können nach der Freischaltung durch einen Moderator erstellt werden.</p>
    <?php endif; ?>

    <?php if (count($themen) === 0): ?>
        <p>In dieser Kategorie gibt es noch keine Themen.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($themen as $thema): ?>
                <li>
                    <a href="thema.php?id=<?= (int) $thema['id'] ?>">
                        <?= htmlspecialchars($thema['titel']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>