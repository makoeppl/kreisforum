<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';

// Nur Moderatoren und Admins dürfen diese Seite sehen
if (!isset($_SESSION['rolle']) || !in_array($_SESSION['rolle'], ['moderator', 'admin'])) {
    header('Location: index.php');
    exit;
}

$pdo = getDbVerbindung();

// Freischaltung verarbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['freischalten'])) {
    csrf_pruefen();
    $userId = (int) $_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET rolle = 'vereinsvertreter' WHERE id = ? AND rolle = 'mitglied'");
    $stmt->execute([$userId]);
    header('Location: verwaltung.php');
    exit;
}

// Alle noch nicht freigeschalteten Mitglieder holen
$mitglieder = $pdo->query("SELECT id, benutzername, verein FROM users WHERE rolle = 'mitglied' ORDER BY benutzername")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Verwaltung – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="index.php">← Zurück zur Startseite</a>
    </div>

    <h1>Mitglieder freischalten</h1>

    <?php if (count($mitglieder) === 0): ?>
        <p>Aktuell gibt es keine Mitglieder, die auf Freischaltung warten.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Benutzername</th>
                <th>Verein</th>
                <th>Aktion</th>
            </tr>
            <?php foreach ($mitglieder as $mitglied): ?>
                <tr>
                    <td><?= htmlspecialchars($mitglied['benutzername']) ?></td>
                    <td><?= htmlspecialchars($mitglied['verein']) ?></td>
                    <td>
                        <form method="post" action="verwaltung.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                            <input type="hidden" name="user_id" value="<?= (int) $mitglied['id'] ?>">
                            <button type="submit" name="freischalten">Freischalten</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>