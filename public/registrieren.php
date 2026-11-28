<?php
require __DIR__ . '/../config/database.php';

$fehler = '';
$erfolg = '';

// Läuft nur, wenn das Formular wirklich per POST abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Eingaben holen und Leerzeichen am Rand entfernen
    $benutzername = trim($_POST['benutzername'] ?? '');
    $passwort     = $_POST['passwort'] ?? '';
    $verein       = trim($_POST['verein'] ?? '');

    // 2. Validierung
    if ($benutzername === '' || $passwort === '' || $verein === '') {
        $fehler = 'Bitte alle Felder ausfüllen.';
    } elseif (mb_strlen($passwort) < 8) {
        $fehler = 'Das Passwort muss mindestens 8 Zeichen lang sein.';
    } else {
        $pdo = getDbVerbindung();

        // 3. Prüfen, ob der Benutzername schon existiert
        $stmt = $pdo->prepare('SELECT id FROM users WHERE benutzername = ?');
        $stmt->execute([$benutzername]);

        if ($stmt->fetch()) {
            $fehler = 'Dieser Benutzername ist bereits vergeben.';
        } else {
            // 4. Passwort hashen
            $hash = password_hash($passwort, PASSWORD_DEFAULT);

            // 5. + 6. Mit Rolle "mitglied" speichern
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
    <title>Registrieren – Kreisforum</title>
</head>
<body>
    <h1>Registrieren</h1>

        <?php if ($fehler !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <?php if ($erfolg !== ''): ?>
        <p style="color: green;"><?= htmlspecialchars($erfolg) ?></p>
    <?php endif; ?>

    <form method="post" action="registrieren.php">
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