<?php
session_start();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kreisforum</title>
</head>
<body>
    <h1>Kreisforum</h1>

    <?php if (isset($_SESSION['benutzername'])): ?>
        <p>Angemeldet als <strong><?= htmlspecialchars($_SESSION['benutzername']) ?></strong>
           (Rolle: <?= htmlspecialchars($_SESSION['rolle']) ?>)</p>
        <p><a href="logout.php">Logout</a></p>
    <?php else: ?>
        <p>Nicht angemeldet.</p>
        <p><a href="login.php">Login</a> | <a href="registrieren.php">Registrieren</a></p>
    <?php endif; ?>

</body>
</html>