<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen();
    $benutzername = trim($_POST['benutzername'] ?? '');
    $passwort     = $_POST['passwort'] ?? '';

    if ($benutzername === '' || $passwort === '') {
        $fehler = 'Bitte Benutzername und Passwort eingeben.';
    } else {
        $pdo = getDbVerbindung();
        $stmt = $pdo->prepare('SELECT id, benutzername, passwort_hash, rolle FROM users WHERE benutzername = ?');
        $stmt->execute([$benutzername]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($passwort, $user['passwort_hash'])) {
            session_start();
            session_regenerate_id(true);
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['benutzername'] = $user['benutzername'];
            $_SESSION['rolle']        = $user['rolle'];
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
    <link rel="stylesheet" href="css/style.css">
    <title>Login – Kreisforum</title>
</head>
<body>
    <div class="kopf">
        <a href="index.php">← Zurück zur Startseite</a>
    </div>

    <h1>Login</h1>

    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <p>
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