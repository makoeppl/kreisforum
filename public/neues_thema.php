<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/rechte.php';

$kategorieId = (int) ($_GET['id'] ?? 0);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Nur freigeschaltete Nutzer (Vereinsvertreter, Moderator, Admin) dürfen Themen anlegen
if (!darfSchreiben()) {
    header('Location: kategorie.php?id=' . $kategorieId);
    exit;
}

$pdo = getDbVerbindung();

$stmt = $pdo->prepare('SELECT id, name FROM categories WHERE id = ?');
$stmt->execute([$kategorieId]);
$kategorie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kategorie) {
    header('Location: index.php');
    exit;
}

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_pruefen();
    $titel = trim($_POST['titel'] ?? '');

    if ($titel === '') {
        $fehler = 'Bitte einen Titel eingeben.';
    } elseif (mb_strlen($titel) > 120) {
        $fehler = 'Der Titel darf höchstens 120 Zeichen lang sein.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO topics (titel, category_id, user_id) VALUES (?, ?, ?)');
        $stmt->execute([$titel, $kategorieId, $_SESSION['user_id']]);
        header('Location: kategorie.php?id=' . $kategorieId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Neues Thema – <?= htmlspecialchars($kategorie['name']) ?></title>
</head>
<body>
    <div class="kopf">
        <a href="kategorie.php?id=<?= (int) $kategorieId ?>">← Zurück</a>
    </div>

    <h1>Neues Thema in „<?= htmlspecialchars($kategorie['name']) ?>“</h1>

    <?php if ($fehler !== ''): ?>
        <p class="fehler"><?= htmlspecialchars($fehler) ?></p>
    <?php endif; ?>

    <form method="post" action="neues_thema.php?id=<?= (int) $kategorieId ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <p>
            <label>Titel:<br>
                <input type="text" name="titel" maxlength="120" required>
            </label>
        </p>
        <p>
            <button type="submit">Thema erstellen</button>
        </p>
    </form>
</body>
</html>