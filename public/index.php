<?php
session_start();
require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/rechte.php';

// Alle Kategorien aus der Datenbank holen
$pdo = getDbVerbindung();
$kategorien = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <?php if (isset($_SESSION['benutzername'])): ?>
            Angemeldet als <strong><?= htmlspecialchars($_SESSION['benutzername']) ?></strong>
            (<?= htmlspecialchars($_SESSION['rolle']) ?>)
            &nbsp;·&nbsp; <a href="logout.php">Logout</a>
            <?php if (darfModerieren()): ?>
                &nbsp;·&nbsp; <a href="verwaltung.php">Verwaltung</a>
            <?php endif; ?>
        <?php else: ?>
            Nicht angemeldet &nbsp;·&nbsp;
            <a href="login.php">Login</a> &nbsp;·&nbsp;
            <a href="registrieren.php">Registrieren</a>
        <?php endif; ?>
    </div>

    <h1>Kreisforum</h1>

    <h2>Kategorien</h2>
    <ul>
        <?php foreach ($kategorien as $kategorie): ?>
            <li>
                <a href="kategorie.php?id=<?= (int) $kategorie['id'] ?>">
                    <?= htmlspecialchars($kategorie['name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>