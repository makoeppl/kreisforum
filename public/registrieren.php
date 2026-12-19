<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';

$fehler = '';
$erfolg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen();
    $benutzername = trim($_POST['benutzername'] ?? '');
    $passwort     = $_POST['passwort'] ?? '';
    $verein       = trim($_POST['verein'] ?? '');

    if ($benutzername === '' || $passwort === '' || $verein === '') {
        $fehler = 'Bitte alle Felder ausfüllen.';
    } elseif (mb_strlen($passwort) < 8) {
        $fehler = 'Das Passwort muss mindestens 8 Zeichen lang sein.';
    } else {
        $pdo = getDbVerbindung();

        $stmt = $pdo->prepare('SELECT id FROM users WHERE benutzername = ?');
        $stmt->execute([$benutzername]);

        if ($stmt->fetch()) {
            $fehler = 'Dieser Benutzername ist bereits vergeben.';
        } else {
            $hash = password_hash($passwort, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (benutzername, passwort_hash, rolle, verein) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$benutzername, $hash, 'mitglied', $verein]);
            $erfolg = 'Registrierung erfolgreich. Ein Moderator schaltet dich frei.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Registrieren – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="index.php">← Zurück zur Startseite</a>
    </div>

    <h1>Registrieren</h1>

    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <?php if ($erfolg !== ''): ?>
        <p class="erfolg"><?= htmlspecialchars($erfolg) ?></p>
    <?php endif; ?>

    <form method="post" action="registrieren.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <p>
            <label>Benutzername:<br>
                <input type="text" name="benutzername" required>
            </label>
        </p>
        <p>
            <label>Passwort:<br>
                <input type="password" name="passwort" required>
            </label>
        </p>
        <p>
            <label>Verein:<br>
                <input type="text" name="verein" required>
            </label>
        </p>
        <p>
            <button type="submit">Registrieren</button>
        </p>
    </form>
</body>
</html>