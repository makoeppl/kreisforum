<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';

$themaId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

$stmt = $pdo->prepare('SELECT id, titel, category_id FROM topics WHERE id = ?');
$stmt->execute([$themaId]);
$thema = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$thema) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT posts.id, posts.user_id, posts.inhalt, posts.erstellt_am, users.benutzername
     FROM posts
     JOIN users ON users.id = posts.user_id
     WHERE posts.topic_id = ?
     ORDER BY posts.erstellt_am'
);
$stmt->execute([$themaId]);
$beitraege = $stmt->fetchAll(PDO::FETCH_ASSOC);

$fehler = '';

// Neuen Beitrag speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inhalt']) && isset($_SESSION['user_id'])) {
    csrf_pruefen();
    $inhalt = trim($_POST['inhalt'] ?? '');
    if ($inhalt === '') {
        $fehler = 'Bitte einen Text eingeben.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (inhalt, topic_id, user_id) VALUES (?, ?, ?)');
        $stmt->execute([$inhalt, $themaId, $_SESSION['user_id']]);
        header('Location: thema.php?id=' . $themaId);
        exit;
    }
}

// Beitrag löschen
if (isset($_POST['loeschen']) && isset($_SESSION['user_id'])) {
    csrf_pruefen();
    $beitragId = (int) $_POST['beitrag_id'];
    $stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = ?');
    $stmt->execute([$beitragId]);
    $beitrag = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($beitrag) {
        $istEigener   = ($beitrag['user_id'] == $_SESSION['user_id']);
        $istModerator = in_array($_SESSION['rolle'] ?? '', ['moderator', 'admin']);
        if ($istEigener || $istModerator) {
            $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
            $stmt->execute([$beitragId]);
        }
    }
    header('Location: thema.php?id=' . $themaId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title><?= htmlspecialchars($thema['titel']) ?> – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="kategorie.php?id=<?= (int) $thema['category_id'] ?>">← Zurück</a>
    </div>

    <h1><?= htmlspecialchars($thema['titel']) ?></h1>

    <?php if (count($beitraege) === 0): ?>
        <p>Noch keine Beiträge. Sei der Erste!</p>
    <?php else: ?>
        <?php foreach ($beitraege as $beitrag): ?>
            <div class="beitrag">
                <div class="meta">
                    <strong><?= htmlspecialchars($beitrag['benutzername']) ?></strong>
                    · <?= htmlspecialchars($beitrag['erstellt_am']) ?>
                </div>
                <div><?= nl2br(htmlspecialchars($beitrag['inhalt'])) ?></div>

                <?php
                $darfBearbeiten = isset($_SESSION['user_id']) && (
                    $beitrag['user_id'] == $_SESSION['user_id'] ||
                    in_array($_SESSION['rolle'] ?? '', ['moderator', 'admin'])
                );
                ?>
                <?php if ($darfBearbeiten): ?>
                    <p style="margin-top:8px;">
                        <a href="beitrag_bearbeiten.php?id=<?= (int) $beitrag['id'] ?>">Bearbeiten</a>
                    </p>
                    <form method="post" action="thema.php?id=<?= (int) $themaId ?>" style="margin-top:4px;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <input type="hidden" name="beitrag_id" value="<?= (int) $beitrag['id'] ?>">
                        <button type="submit" name="loeschen"
                                onclick="return confirm('Beitrag wirklich löschen?');">
                            Löschen
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Antworten</h2>

        <?php if ($fehler !== ''): ?>
            <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
        <?php endif; ?>

        <form method="post" action="thema.php?id=<?= (int) $themaId ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <p>
                <textarea name="inhalt" rows="4" required></textarea>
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