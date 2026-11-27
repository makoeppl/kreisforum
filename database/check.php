<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/forum.sqlite');

// Alle Tabellen auflisten
$tabellen = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);

echo "Gefundene Tabellen:\n";
foreach ($tabellen as $t) {
    echo "- $t\n";
}