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

## 29.11.2026 – Login, Logout und Session

### Gebaut
- public/login.php: Formular plus serverseitige Verarbeitung – Nutzer per Prepared Statement über den Benutzernamen holen, Passwort mit password_verify() gegen den gespeicherten Hash prüfen
- Bei erfolgreichem Login: Session starten, neue Session-ID vergeben (session_regenerate_id), Benutzer-id, Name und Rolle in der Session speichern, Weiterleitung auf index.php
- public/logout.php: Session-Daten leeren und mit session_destroy() vollständig beenden
- public/index.php umgebaut: erkennt über die Session, ob jemand eingeloggt ist, und zeigt entweder Name und Rolle mit Logout-Link oder Login/Registrieren-Links

### Entscheidungen
- Nutzer wird nur über den Benutzernamen geholt, das Passwort wird separat mit password_verify geprüft (das Passwort steht nie im Klartext in der Datenbank)
- Nach dem Login eine neue Session-ID, um Session-Übernahme zu erschweren (entspricht dem Sicherheitskonzept)
- Fehlermeldung beim Login bewusst neutral ("Benutzername oder Passwort ist falsch"), damit nicht verraten wird, ob ein Benutzername existiert
- Rolle wird in der Session gespeichert, damit spätere Seiten die Rechte prüfen können

### Getestet
- Gültiger Login (sv_nord / test1234) → Weiterleitung, Startseite zeigt Name und Rolle
- Falsches Passwort → neutrale Fehlermeldung, kein Login
- Logout → Startseite zeigt wieder "Nicht angemeldet"

### Gelernt
- password_verify als Gegenstück zu password_hash
- Sessions als serverseitiges Gedächtnis (HTTP ist zustandslos)
- Unterschied === (streng vergleichen) vs = (zuweisen); || (oder) vs && (und)
- isset() prüft, ob ein Wert in der Session vorhanden ist

## 30.11.2026 – Anzeige (Baustein 4)
- index.php listet Kategorien (query/fetchAll, foreach, Link mit id)
- kategorie.php zeigt Themen einer Kategorie (Parameter aus $_GET, (int)-Cast, Leer-Fall)
- docs/quellen.md als Zitier-Arbeitshilfe angelegt

## 01.12.2026 – Themen und Beiträge (Baustein 5)
- neues_thema.php: Thema erstellen (Rechteprüfung eingeloggt, INSERT per Prepared Statement, user_id aus Session)
- thema.php: Thema öffnen, Beiträge per JOIN mit Autorname anzeigen, antworten (INSERT in posts)
- Beiträge löschen mit Rechteprüfung: eigener Beitrag ODER Moderator/Admin (in_array auf Rolle), DELETE per Prepared Statement
- Löschbutton im HTML nur sichtbar, wenn erlaubt – echte Prüfung aber serverseitig
- Gelernt: JOIN in PHP anwenden, $_SERVER['REQUEST_METHOD'], hidden-Felder, confirm-Dialog

## 02.12.2026 – Freischaltung, Rollenrechte und Design (Baustein 6 + CSS)

### Gebaut
- verwaltung.php: Verwaltungsseite für Moderatoren und Admins
  - Zentrale Rollenprüfung am Seitenanfang: nur moderator/admin dürfen die Seite öffnen, sonst Weiterleitung zur Startseite
  - Freischaltung: UPDATE der Rolle von "mitglied" auf "vereinsvertreter"
  - Liste aller noch nicht freigeschalteten Mitglieder (Tabelle)
- index.php: Link "Zur Verwaltung" nur für moderator/admin sichtbar
- Gesamtes Design: zentrale css/style.css (dunkles, modernes Theme) in allen Seiten eingebunden
- Alle Seiten an das Design angepasst (Kopf-Leiste, Karten für Beiträge, gestylte Tabelle, Fehler-/Erfolgsboxen)
- kategorie.php: zusätzlich Link "Neues Thema erstellen" für eingeloggte Nutzer (Usability)

### Entscheidungen
- Rollenprüfung bewusst serverseitig ganz oben in verwaltung.php: Wer nicht berechtigt ist, kommt gar nicht erst in die Seite
- UPDATE mit Zusatzbedingung "AND rolle = 'mitglied'": So kann über eine manipulierte Anfrage kein Admin/Moderator versehentlich verändert werden
- Verwaltungs-Link und Lösch-Button werden im HTML nur angezeigt, wenn berechtigt – die eigentliche Sicherheit liegt aber immer in der serverseitigen Prüfung
- Design per zentraler CSS-Datei: einmal definiert, gilt für alle Seiten (wie bei der zentralen DB-Verbindung)
- Kein echtes Hintergrundbild, sondern CSS-Farbverlauf: keine Lizenzfragen, keine zusätzliche Datei

### Gelernt
- UPDATE als vierter SQL-Grundbefehl (zusammen mit SELECT, INSERT, DELETE = CRUD)
- in_array zur Prüfung, ob die Rolle in einer erlaubten Liste steht
- CSS-Grundlagen: Selektor und Eigenschaften, Klassen (.kopf, .beitrag) müssen im HTML gesetzt werden

## 19.12.2026 – CSRF-Schutz nachgerüstet

### Gebaut
- Zentrale config/csrf.php mit csrf_token() und csrf_pruefen()
- Session-Start zentral in csrf.php (session_status-Prüfung gegen Doppelstart)
- Token-Feld in alle POST-Formulare: login, registrieren, neues_thema,
  thema (Antwort + Löschen), beitrag_bearbeiten, verwaltung
- csrf_pruefen() in jeden POST-Block (bei thema in beide)
- Architektur-/Ablaufdiagramm erstellt (docs/diagramme):
  Browser → Seite in public/ → Rechteprüfung → CSRF-Prüfung → PDO → forum.sqlite → HTML-Ausgabe

### Entscheidungen
- Token pro Session, Vergleich mit hash_equals() (zeitkonstant, statt ==)
- Prüfung zentral ausgelagert statt pro Seite dupliziert

### Gelernt
- CSRF als dritte Säule neben XSS und SQL-Injection (Aufgabenstellung)
- Gegentest über Entwicklertools: Token entfernt → 403 statt Aktion

## 21.12.2026 – Korrektur nach der Endprüfung: Rechtelücken geschlossen, Themen bearbeiten und löschen

### Befund
- Bei einer KI-gestützten Endprüfung am 19.12.2026 fiel auf: neues_thema.php und thema.php prüften nur den Login, nicht die Rolle. Nicht freigeschaltete Mitglieder konnten Themen und Beiträge anlegen.
- Moderatoren konnten fremde Beiträge umschreiben – Widerspruch zur Konzeptentscheidung „fremde Beiträge nur löschen“.
- Themen ließen sich weder bearbeiten noch löschen.
- Der Passwort-Hash von admin_kreis passte nicht zu test1234.
- csrf_pruefen() ließ Anfragen durch, wenn in der Session noch kein Token lag.

### Gebaut
- config/rechte.php: zentrale Rechteprüfung (darfSchreiben, darfModerieren, istVerfasser)
- Rollenprüfung über rechte.php in neues_thema.php, thema.php, kategorie.php, beitrag_bearbeiten.php, verwaltung.php und index.php
- thema_bearbeiten.php: Titel ändern (nur Verfasser, 1–120 Zeichen)
- thema.php: Thema löschen (nur Moderation, Beiträge und Thema in einer Transaktion), eine CSRF-Prüfung für alle Formulare
- csrf_pruefen(): leeres Session-Token wird abgewiesen
- login.php: doppeltes session_start() und überzähliges <p> entfernt
- init.sql: Hash für admin_kreis neu erzeugt

### Entscheidungen
- Rollenlisten nur noch an einer Stelle, damit keine Seite eine Prüfung vergisst
- Thema löschen nur durch die Moderation, weil dabei auch Beiträge anderer entfernt werden
- Rolle bleibt in der Session: Nach der Freischaltung ist eine neue Anmeldung nötig (Ausbaustufe: Rolle bei jeder Anfrage aus der Datenbank lesen)
- Umsetzung in sechs kleinen Commits, jeweils mit Kurztest

### Getestet
- Negativtests: Mitglied ohne Link und Antwortformular, neues_thema.php per URL als Mitglied, Verwaltung per URL als Vereinsvertreter, fremder Beitrag per URL als Moderator, Login ohne CSRF-Token, SQL-Injection im Login
- Positivtests: Admin-Login, Thema und Beitrag anlegen, Beitrag und Titel bearbeiten, Freischaltung mit neuer Anmeldung, Thema löschen
- Kompletter Testlauf vom frischen Datenbankstand mit neuen Screenshots

### Gelernt
- Ein ausgeblendeter Link ist keine Rechteprüfung: Jede Seite muss die Rolle serverseitig prüfen
- Negativtests gehören von Anfang an in die Testplanung