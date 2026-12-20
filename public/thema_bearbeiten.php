<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/rechte.php';

// Nur angemeldete Nutzer
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$themaId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

// Das Thema laden
$stmt = $pdo->prepare('SELECT id, titel, user_id FROM topics WHERE id = ?');
$stmt->execute([$themaId]);
$thema = $stmt->fetch(PDO::FETCH_ASSOC);

// Gibt es das Thema nicht, zurück zur Startseite
if (!$thema) {
    header('Location: index.php');
    exit;
}

// Rechteprüfung: Nur der Verfasser darf den Titel ändern.
// Moderatoren dürfen fremde Themen löschen, aber nicht verändern.
if (!istVerfasser((int) $thema['user_id']) || !darfSchreiben()) {
    header('Location: thema.php?id=' . $themaId);
    exit;
}

$fehler = '';

// Speichern, wenn das Formular abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen();
    $titel = trim($_POST['titel'] ?? '');

    if ($titel === '') {
        $fehler = 'Bitte einen Titel eingeben.';
    } elseif (mb_strlen($titel) > 120) {
        $fehler = 'Der Titel darf höchstens 120 Zeichen lang sein.';
    } else {
        $stmt = $pdo->prepare('UPDATE topics SET titel = ? WHERE id = ?');
        $stmt->execute([$titel, $themaId]);
        header('Location: thema.php?id=' . $themaId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Thema bearbeiten – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="thema.php?id=<?= (int) $themaId ?>">← Zurück</a>
    </div>

    <h1>Thema bearbeiten</h1>

    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="thema_bearbeiten.php?id=<?= (int) $themaId ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <p>
            <label>Titel:<br>
                <input type="text" name="titel" maxlength="120" required
                       value="<?= htmlspecialchars($thema['titel']) ?>">
            </label>
        </p>
        <p>
            <button type="submit">Änderungen speichern</button>
        </p>
    </form>
</body>
</html>