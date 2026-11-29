<?php
require __DIR__ . '/../config/database.php';

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Eingaben holen
    $benutzername = trim($_POST['benutzername'] ?? '');
    $passwort     = $_POST['passwort'] ?? '';

    // 2. Validierung
    if ($benutzername === '' || $passwort === '') {
        $fehler = 'Bitte Benutzername und Passwort eingeben.';
    } else {
        $pdo = getDbVerbindung();

        // 3. Nutzer über den Benutzernamen holen
        $stmt = $pdo->prepare('SELECT id, benutzername, passwort_hash, rolle FROM users WHERE benutzername = ?');
        $stmt->execute([$benutzername]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Passwort prüfen
        if ($user && password_verify($passwort, $user['passwort_hash'])) {
            // Login erfolgreich: Session starten und Daten merken
            session_start();
            session_regenerate_id(true);
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['benutzername'] = $user['benutzername'];
            $_SESSION['rolle']        = $user['rolle'];

            // Weiterleitung (vorerst zurück auf die Startseite)
            header('Location: index.php');
            exit;
        } else {
            $fehler = 'Benutzername oder Passwort ist falsch.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login – Kreisforum</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($fehler !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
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
            <button type="submit">Anmelden</button>
        </p>
    </form>
</body>
</html>