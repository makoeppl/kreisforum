<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/forum.sqlite');

echo "--- Kategorien ---\n";
$kategorien = $pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
foreach ($kategorien as $k) {
    echo $k['id'] . ": " . $k['name'] . "\n";
}

echo "\n--- Nutzer ---\n";
$nutzer = $pdo->query("SELECT id, benutzername, rolle, verein FROM users")->fetchAll(PDO::FETCH_ASSOC);
foreach ($nutzer as $u) {
    echo $u['id'] . ": " . $u['benutzername'] . " (" . $u['rolle'] . ", " . $u['verein'] . ")\n";
}