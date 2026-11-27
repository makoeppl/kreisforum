<?php
// Pfad zur Datenbankdatei (wird erzeugt, falls nicht vorhanden)
$dbPfad = __DIR__ . '/forum.sqlite';

// SQL-Skript einlesen
$sql = file_get_contents(__DIR__ . '/init.sql');

// Verbindung zur SQLite-Datenbank über PDO
$pdo = new PDO('sqlite:' . $dbPfad);

// SQL ausführen (erstellt die Tabellen)
$pdo->exec($sql);

echo "Datenbank erfolgreich erstellt.\n";