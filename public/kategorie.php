<?php
session_start();
require __DIR__ . '/../config/database.php';

// Die Kategorie-id aus der URL holen und in eine Ganzzahl umwandeln
$kategorieId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

// Die Kategorie selbst holen (für den Titel)
$stmt = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
$stmt->execute([$kategorieId]);
$kategorie = $stmt->fetch(PDO::FETCH_ASSOC);

// Gibt es die Kategorie nicht, zurück zur Startseite
if (!$kategorie) {
    header('Location: index.php');
    exit;
}

// Die Themen dieser Kategorie holen
$stmt = $pdo->prepare('SELECT id, titel, erstellt_am FROM topics WHERE category_id = ? ORDER BY erstellt_am DESC');
$stmt->execute([$kategorieId]);
$themen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($kategorie['name']) ?> – Kreisforum</title>
</head>
<body>
    <p><a href="index.php">&larr; Zurück zur Startseite</a></p>

    <h1><?= htmlspecialchars($kategorie['name']) ?></h1>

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