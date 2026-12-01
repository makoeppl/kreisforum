<?php
session_start();
require __DIR__ . '/../config/database.php';

// Themen-id aus der URL holen
$themaId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

// Das Thema selbst holen
$stmt = $pdo->prepare('SELECT id, titel, category_id FROM topics WHERE id = ?');
$stmt->execute([$themaId]);
$thema = $stmt->fetch(PDO::FETCH_ASSOC);

// Gibt es das Thema nicht, zurück zur Startseite
if (!$thema) {
    header('Location: index.php');
    exit;
}

// Die Beiträge des Themas holen, inklusive Autorname (JOIN auf users)
$stmt = $pdo->prepare(
    'SELECT posts.inhalt, posts.erstellt_am, users.benutzername
     FROM posts
     JOIN users ON users.id = posts.user_id
     WHERE posts.topic_id = ?
     ORDER BY posts.erstellt_am'
);
$stmt->execute([$themaId]);
$beitraege = $stmt->fetchAll(PDO::FETCH_ASSOC);

$fehler = '';

// Nur eingeloggte Nutzer dürfen antworten
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {

    $inhalt = trim($_POST['inhalt'] ?? '');

    if ($inhalt === '') {
        $fehler = 'Bitte einen Text eingeben.';
    } else {
        // Neuen Beitrag speichern
        $stmt = $pdo->prepare('INSERT INTO posts (inhalt, topic_id, user_id) VALUES (?, ?, ?)');
        $stmt->execute([$inhalt, $themaId, $_SESSION['user_id']]);

        // Zur selben Seite zurück (damit der neue Beitrag erscheint)
        header('Location: thema.php?id=' . $themaId);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($thema['titel']) ?> – Kreisforum</title>
</head>
<body>
    <p><a href="kategorie.php?id=<?= (int) $thema['category_id'] ?>">&larr; Zurück</a></p>

    <h1><?= htmlspecialchars($thema['titel']) ?></h1>

    <?php if (count($beitraege) === 0): ?>
        <p>Noch keine Beiträge. Sei der Erste!</p>
    <?php else: ?>
        <?php foreach ($beitraege as $beitrag): ?>
            <div style="border: 1px solid #ccc; margin: 8px 0; padding: 8px;">
                <p><strong><?= htmlspecialchars($beitrag['benutzername']) ?></strong>
                   am <?= htmlspecialchars($beitrag['erstellt_am']) ?></p>
                <p><?= nl2br(htmlspecialchars($beitrag['inhalt'])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Antworten</h2>

        <?php if ($fehler !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($fehler) ?></p>
        <?php endif; ?>

        <form method="post" action="thema.php?id=<?= (int) $themaId ?>">
            <p>
                <textarea name="inhalt" rows="4" cols="50" required></textarea>
            </p>
            <p>
                <button type="submit">Beitrag absenden</button>
            </p>
        </form>
    <?php else: ?>
        <p><a href="login.php">Zum Antworten bitte anmelden.</a></p>
    <?php endif; ?>

</body>
</html>