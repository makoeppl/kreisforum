<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/rechte.php';

// Nur eingeloggte Nutzer
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$beitragId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

// Den Beitrag laden
$stmt = $pdo->prepare('SELECT id, inhalt, topic_id, user_id FROM posts WHERE id = ?');
$stmt->execute([$beitragId]);
$beitrag = $stmt->fetch(PDO::FETCH_ASSOC);

// Gibt es den Beitrag nicht, zurück zur Startseite
if (!$beitrag) {
    header('Location: index.php');
    exit;
}

// Rechteprüfung: Nur der Verfasser darf seinen Beitrag bearbeiten.
// Moderatoren dürfen fremde Beiträge löschen, aber nicht verändern.
if (!istVerfasser((int) $beitrag['user_id']) || !darfSchreiben()) {
    header('Location: thema.php?id=' . $beitrag['topic_id']);
    exit;
}

$fehler = '';

// Speichern, wenn das Formular abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen();
    $inhalt = trim($_POST['inhalt'] ?? '');

    if ($inhalt === '') {
        $fehler = 'Bitte einen Text eingeben.';
    } else {
        $stmt = $pdo->prepare('UPDATE posts SET inhalt = ? WHERE id = ?');
        $stmt->execute([$inhalt, $beitragId]);
        header('Location: thema.php?id=' . $beitrag['topic_id']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Beitrag bearbeiten – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="thema.php?id=<?= (int) $beitrag['topic_id'] ?>">← Zurück</a>
    </div>

    <h1>Beitrag bearbeiten</h1>

    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="beitrag_bearbeiten.php?id=<?= (int) $beitragId ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <p>
            <textarea name="inhalt" rows="5" required aria-label="Beitragstext"><?= htmlspecialchars($beitrag['inhalt']) ?></textarea>
        </p>
        <p>
            <button type="submit">Änderungen speichern</button>
        </p>
    </form>
</body>
</html>