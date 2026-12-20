<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/rechte.php';

$themaId = (int) ($_GET['id'] ?? 0);

$pdo = getDbVerbindung();

// Das Thema laden
$stmt = $pdo->prepare('SELECT id, titel, category_id, user_id FROM topics WHERE id = ?');
$stmt->execute([$themaId]);
$thema = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$thema) {
    header('Location: index.php');
    exit;
}

$fehler = '';

// Alle schreibenden Aktionen dieser Seite kommen per POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen(); // gilt für alle Formulare dieser Seite

    // 1) Neuen Beitrag speichern: nur freigeschaltete Nutzer
    if (isset($_POST['inhalt'])) {
        if (!darfSchreiben()) {
            header('Location: thema.php?id=' . $themaId);
            exit;
        }
        $inhalt = trim($_POST['inhalt']);
        if ($inhalt === '') {
            $fehler = 'Bitte einen Text eingeben.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO posts (inhalt, topic_id, user_id) VALUES (?, ?, ?)');
            $stmt->execute([$inhalt, $themaId, $_SESSION['user_id']]);
            header('Location: thema.php?id=' . $themaId);
            exit;
        }
    }

    // 2) Beitrag löschen: Verfasser oder Moderator/Admin
    if (isset($_POST['beitrag_loeschen'])) {
        $beitragId = (int) ($_POST['beitrag_id'] ?? 0);
        $stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = ? AND topic_id = ?');
        $stmt->execute([$beitragId, $themaId]);
        $beitrag = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($beitrag && (istVerfasser((int) $beitrag['user_id']) || darfModerieren())) {
            $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
            $stmt->execute([$beitragId]);
        }
        header('Location: thema.php?id=' . $themaId);
        exit;
    }

    // 3) Thema löschen: nur Moderator/Admin, zusammen mit allen Beiträgen
    if (isset($_POST['thema_loeschen'])) {
        if (darfModerieren()) {
            // Erst die Beiträge, dann das Thema (Fremdschlüssel!), beides oder nichts
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('DELETE FROM posts WHERE topic_id = ?');
                $stmt->execute([$themaId]);
                $stmt = $pdo->prepare('DELETE FROM topics WHERE id = ?');
                $stmt->execute([$themaId]);
                $pdo->commit();
            } catch (PDOException $e) {
                $pdo->rollBack();
                throw $e;
            }
            header('Location: kategorie.php?id=' . (int) $thema['category_id']);
            exit;
        }
        header('Location: thema.php?id=' . $themaId);
        exit;
    }
}

// Beiträge laden (erst nach der Verarbeitung, damit Änderungen sofort sichtbar sind)
$stmt = $pdo->prepare(
    'SELECT posts.id, posts.user_id, posts.inhalt, posts.erstellt_am, users.benutzername
     FROM posts
     JOIN users ON users.id = posts.user_id
     WHERE posts.topic_id = ?
     ORDER BY posts.erstellt_am'
);
$stmt->execute([$themaId]);
$beitraege = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    <?php if (istVerfasser((int) $thema['user_id']) && darfSchreiben()): ?>
        <p><a href="thema_bearbeiten.php?id=<?= (int) $themaId ?>">Titel bearbeiten</a></p>
    <?php endif; ?>

    <?php if (darfModerieren()): ?>
        <form method="post" action="thema.php?id=<?= (int) $themaId ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <button type="submit" name="thema_loeschen"
                    onclick="return confirm('Thema mit allen Beiträgen wirklich löschen?');">
                Thema löschen
            </button>
        </form>
    <?php endif; ?>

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

                <?php if (istVerfasser((int) $beitrag['user_id']) && darfSchreiben()): ?>
                    <p style="margin-top:8px;">
                        <a href="beitrag_bearbeiten.php?id=<?= (int) $beitrag['id'] ?>">Bearbeiten</a>
                    </p>
                <?php endif; ?>

                <?php if (istVerfasser((int) $beitrag['user_id']) || darfModerieren()): ?>
                    <form method="post" action="thema.php?id=<?= (int) $themaId ?>" style="margin-top:4px;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                        <input type="hidden" name="beitrag_id" value="<?= (int) $beitrag['id'] ?>">
                        <button type="submit" name="beitrag_loeschen"
                                onclick="return confirm('Beitrag wirklich löschen?');">
                            Löschen
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (darfSchreiben()): ?>
        <h2>Antworten</h2>

        <?php if ($fehler !== ''): ?>
            <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
        <?php endif; ?>

        <form method="post" action="thema.php?id=<?= (int) $themaId ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <p>
                <textarea name="inhalt" rows="4" required aria-label="Antwort"></textarea>
            </p>
            <p>
                <button type="submit">Beitrag absenden</button>
            </p>
        </form>
    <?php elseif (isset($_SESSION['user_id'])): ?>
        <p>Dein Konto wartet noch auf die Freischaltung durch einen Moderator. Danach kannst du hier antworten.</p>
    <?php else: ?>
        <p><a href="login.php">Zum Antworten bitte anmelden.</a></p>
    <?php endif; ?>
</body>
</html>