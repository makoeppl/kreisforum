<?php
session_start();
require __DIR__ . '/../config/database.php';

// Alle Kategorien aus der Datenbank holen
$pdo = getDbVerbindung();
$kategorien = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kreisforum</title>
</head>
<body>
    <h1>Kreisforum</h1>

    <?php if (isset($_SESSION['benutzername'])): ?>
        <p>Angemeldet als <strong><?= htmlspecialchars($_SESSION['benutzername']) ?></strong>
           (Rolle: <?= htmlspecialchars($_SESSION['rolle']) ?>)</p>
        <p><a href="logout.php">Logout</a></p>
        <?php if (in_array($_SESSION['rolle'] ?? '', ['moderator', 'admin'])): ?>
            <p><a href="verwaltung.php">Zur Verwaltung</a></p>
        <?php endif; ?>
    <?php else: ?>
        <p>Nicht angemeldet.</p>
        <p><a href="login.php">Login</a> | <a href="registrieren.php">Registrieren</a></p>
    <?php endif; ?>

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