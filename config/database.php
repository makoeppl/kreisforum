<?php
// zentrale Datenverbindung für das gesamte Projekt

function getDbVerbindung(): PDO 
{
  $dbPfad = __DIR__ . '/../database/forum.sqlite';

  $pdo = new PDO ('sqlite:' . $dbPfad);

  //Fehler als Exception melden, damit Probleme sichtbar werden
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
  //Fremdschlüssel in SQLite aktivieren
  $pdo->exec('PRAGMA foreign_keys = ON');

  return $pdo;

}