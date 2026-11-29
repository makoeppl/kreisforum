<?php
session_start();

// Alle Session-Daten löschen
$_SESSION = [];

// Session komplett beenden
session_destroy();

// Zurück zur Startseite
header('Location: index.php');
exit;