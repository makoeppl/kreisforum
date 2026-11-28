# Umsetzung – Entwicklungstagebuch

## 27.11.2026 – Datenbank und Testdaten

### Gebaut
- Datenbankschema mit vier Tabellen (users, categories, topics, posts) in init.sql
- Setup-Skript setup.php, das die Datenbank per PDO aus init.sql erzeugt
- Synthetische Testdaten: vier Kategorien und drei Nutzer (Admin, Moderator, Vereinsvertreter)
- Prüfskript check.php zur Kontrolle von Tabellen und Inhalten

### Entscheidungen
- Die Datenbank wird per Skript erzeugt statt von Hand, damit sie auf jedem Rechner reproduzierbar ist.
- Die Testnutzer-Passwörter wurden mit password_hash() gehasht und nie im Klartext gespeichert.
- Die Hashes wurden einmalig über ein kurzes Hilfsskript erzeugt und in init.sql eingetragen, da SQL selbst nicht hashen kann. Das Hilfsskript wurde danach gelöscht.
- Als Testpasswort für alle drei Nutzer dient einheitlich „test1234“, da es nur eine lokale Testumgebung ist.

### Stolpersteine
- Das Kommandozeilenprogramm sqlite3 war auf dem PC nicht installiert. Gelöst über das PHP-Setup-Skript, das ohnehin besser zum Projekt passt.
- In check.php war versehentlich ein zweites <?php enthalten, was einen Parse-Fehler auslöste. Datei bereinigt, sodass sie nur einmal mit <?php öffnet.
- Dateien und Ordner wurden zunächst im falschen Verzeichnis (public bzw. docs) angelegt und mussten in VS Code an die richtige Stelle verschoben werden.
- Das Terminal startete mehrfach im falschen Ordner. Gelöst, indem in VS Code direkt der Projektordner geöffnet wurde.

### Umgebung
- Heute am PC gearbeitet (PHP 8.6.0). Setup wie am Laptop nachgezogen: PHP, Git, Repo geklont.


## 28.11.2026 – Zentrale DB-Verbindung und Registrierung

### Gebaut
- config/database.php mit zentraler Funktion getDbVerbindung(), die eine fertige PDO-Verbindung zurückgibt (inkl. Fehler als Exceptions und aktivierten Fremdschlüsseln)
- check.php auf die zentrale Verbindung umgestellt (require + getDbVerbindung statt eigenem new PDO)
- public/registrieren.php: Formular (Benutzername, Passwort, Verein) plus serverseitige Verarbeitung
- Verarbeitung: Eingaben prüfen (Pflichtfelder, Passwortlänge), Benutzername auf Dopplung prüfen, Passwort mit password_hash() hashen, neuen Nutzer mit Rolle "mitglied" speichern

### Entscheidungen
- Datenbankverbindung zentral in einer Datei, damit sie nur an einer Stelle definiert ist und überall mit einer Zeile genutzt werden kann
- Alle Nutzereingaben gehen über Prepared Statements (prepare + execute) in die Datenbank – Schutz vor SQL-Injection
- Neue Nutzer erhalten automatisch die Rolle "mitglied" und müssen erst freigeschaltet werden (entspricht dem Rollenkonzept)
- Validierung erfolgt serverseitig, nicht nur über das required im Browser
- Auch die Meldungen werden mit htmlspecialchars() ausgegeben (XSS-Schutz)

### Getestet
- Gültige Registrierung → Nutzer tsv_sued mit Rolle "mitglied" angelegt (per check.php bestätigt)
- Doppelter Benutzername → Meldung "bereits vergeben", keine Anlage
- Zu kurzes Passwort → Meldung "mindestens 8 Zeichen"

### Stolpersteine / Gelernt
- Prepared Statements (prepare/execute mit Platzhalter ?) als SQL-Injection-Schutz verstanden
- Unterschied fetch (eine Zeile) vs. fetchAll (alle Zeilen)
- trim() entfernt Leerzeichen am Rand der Eingabe; beim Passwort bewusst nicht
- PHP nutzt elseif (nicht elif wie Python)