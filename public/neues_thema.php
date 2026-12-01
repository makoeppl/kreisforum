<?php
session_start();
require __DIR__ . '/../config/database.php';

$kategorieId = (int)($_GET['id'] ?? 0);

// Nur eingeloggte Nutzer dürfen ein Thema erstellen
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = getDbVerbindung();

// Prüfen, ob die Kategorie existiert
$stmt = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
$stmt->execute([$kategorieId]);
$kategorie = $stmt->fetch(PDO::FETCH_ASSOC);

// Gibt es die Kategorie nicht, zurück zur Startseite
if (!$kategorie) {
    header('Location: index.php');
    exit;
}

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Titel holen und säubern
    $titel = trim($_POST['titel'] ?? '');

    // Prüfen, ob der Titel nicht leer ist
    if ($titel === '') {
        $fehler = 'Bitte einen Titel eingeben.';
    } else {
        // Neues Thema speichern
        $stmt = $pdo->prepare('INSERT INTO topics (titel, category_id, user_id) VALUES (?, ?, ?)');
        $stmt->execute([$titel, $kategorieId, $_SESSION['user_id']]);

        // Zurück zur Kategorie-Seite
        header('Location: kategorie.php?id=' . $kategorieId);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Neues Thema – <?= htmlspecialchars($kategorie['name']) ?></title>
</head>
<body>
    <p><a href="kategorie.php?id=<?= (int) $kategorieId ?>">&larr; Zurück</a></p>

    <h1>Neues Thema in „<?= htmlspecialchars($kategorie['name']) ?>“</h1>

    <?php if ($fehler !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="neues_thema.php?id=<?= (int) $kategorieId ?>">
        <p>
            <label>Titel:<br>
                <input type="text" name="titel" required>
            </label>
        </p>
        <p>
            <button type="submit">Thema erstellen</button>
        </p>
    </form>
</body>
</html>