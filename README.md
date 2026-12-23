# Kreisforum

Webforum für die Herrenmannschaften mehrerer Amateur-Fußballvereine einer fiktiven Kreis-/Staffelverwaltung.
Entstanden im IU-Modul DLBITPEWP01-01 „Projekt: Einstieg in die Web-Programmierung“.
Schwerpunkte: Rollenkonzept (Gast, Mitglied, Vereinsvertreter, Moderator, Admin) und Sicherheit (Passwort-Hashing, Session-Management, Schutz vor XSS, CSRF und SQL-Injection).

> Alle Vereine, Personen und Inhalte sind frei erfunden und dienen nur zu Testzwecken. Bezüge zu realen Vereinen oder Personen sind nicht beabsichtigt.

## Funktionsumfang

- Registrierung, Login und Logout
- Kategorien und Themen anzeigen
- Themen erstellen, eigene Thementitel bearbeiten, Themen löschen (Moderator/Admin)
- Beiträge erstellen und anzeigen, eigene Beiträge bearbeiten, Beiträge löschen (eigene bzw. als Moderator/Admin)
- Rollenbasierte Rechte zentral in `config/rechte.php`: Schreiben erst nach der Freischaltung, fremde Inhalte werden nur gelöscht, nie verändert
- Freischaltung neuer Mitglieder durch Moderatoren und Admins

## Technologie

| Komponente | Wahl |
|---|---|
| Sprache | PHP 8 (ohne Framework, seitenbasierte Struktur) |
| Datenbank | SQLite über PDO |
| Webserver | PHP-Built-in-Server (nur lokale Entwicklung) |
| Frontend | HTML, CSS, wenig JavaScript |
| Versionsverwaltung | Git + GitHub |

## Voraussetzungen

- Windows 10/11 (x64)
- PHP 8.5 oder 8.6, Variante **VS17 x64 Non Thread Safe** (ZIP) von https://windows.php.net/download
- Microsoft Visual C++ Redistributable 2015–2022 (x64), wird von PHP benötigt
- Git 2.x von https://git-scm.com
- Empfohlen: Visual Studio Code

## Einrichtung

### 1. PHP entpacken

ZIP nach `C:\php` entpacken, sodass `C:\php\php.exe` existiert.

### 2. php.ini anlegen

`C:\php\php.ini-development` kopieren und in `php.ini` umbenennen. Folgende Zeilen aktivieren (führendes `;` entfernen):

```ini
extension_dir = "ext"
extension=pdo_sqlite
extension=sqlite3
extension=mbstring
```

### 3. PHP in den Benutzer-PATH aufnehmen

In einer normalen PowerShell (nicht als Administrator):

```powershell
[Environment]::SetEnvironmentVariable("Path", [Environment]::GetEnvironmentVariable("Path","User") + ";C:\php", "User")
```

PowerShell danach neu öffnen.

### 4. Installation prüfen

```powershell
php -v    # erwartet: PHP 8.x ... NTS
php -m    # muss pdo_sqlite, sqlite3 und mbstring enthalten
```

### 5. Repository klonen

```powershell
mkdir C:\dev
cd C:\dev
git clone https://github.com/makoeppl/kreisforum.git
```

Hinweis: Projekt nicht in einem OneDrive-synchronisierten Ordner ablegen, da sonst Sync-Konflikte entstehen können.

### 6. Datenbank erzeugen

Die SQLite-Datenbank wird nicht mitgeliefert, sondern per Skript erzeugt (siehe `.gitignore`). Im Projektordner ausführen:

```powershell
cd C:\dev\kreisforum
php database/setup.php
```

Dadurch entsteht die Datei `database/forum.sqlite` mit allen Tabellen, vier Kategorien und drei vordefinierten Testnutzern.

Zum Zurücksetzen `database\forum.sqlite` löschen und `php database/setup.php` erneut ausführen. Das Skript bricht ab, wenn die Tabellen schon existieren.


## Starten

```powershell
php -S localhost:8000 -t public
```

Anschließend im Browser öffnen: http://localhost:8000

Server beenden: `Strg + C` im Terminal.

Der Server ist an `localhost` gebunden und damit nur auf dem eigenen Rechner erreichbar. Er ist ausschließlich für die Entwicklung gedacht, nicht für den Produktivbetrieb.

## Testzugänge

Alle vordefinierten Nutzer verwenden das Passwort `test1234`:

| Benutzername | Rolle | Verein |
|---|---|---|
| admin_kreis | admin | Kreisverwaltung |
| mod_staffel | moderator | Staffelleitung |
| sv_nord | vereinsvertreter | SV Nord |

Neu registrierte Nutzer erhalten zunächst die Rolle „mitglied“ und müssen von einem Moderator oder Admin freigeschaltet werden. Nach der Freischaltung muss sich das Mitglied neu anmelden, weil die Rolle beim Login in die Session übernommen wird.

## Projektstruktur

```
kreisforum/
├── public/              # Einziger vom Browser erreichbarer Ordner (Document Root)
│   ├── index.php            # Startseite mit Kategorien
│   ├── registrieren.php     # Registrierung
│   ├── login.php            # Login
│   ├── logout.php           # Logout
│   ├── kategorie.php        # Themen einer Kategorie
│   ├── thema.php            # Thema mit Beiträgen
│   ├── thema_bearbeiten.php # Thementitel bearbeiten
│   ├── neues_thema.php      # Thema erstellen
│   ├── beitrag_bearbeiten.php  # Beitrag bearbeiten
│   ├── verwaltung.php       # Freischaltung (Moderator/Admin)
│   └── css/style.css        # Design
├── config/
│   ├── database.php         # zentrale Datenbankverbindung (PDO)
│   ├── csrf.php             # CSRF-Token erzeugen und prüfen
│   └── rechte.php           # zentrale Rechteprüfung (wer darf schreiben, wer moderieren)
├── database/
│   ├── init.sql             # Tabellen und synthetische Testdaten
│   ├── setup.php            # erzeugt die Datenbank aus init.sql
│   └── check.php            # gibt Kategorien und Nutzer zur Kontrolle aus
├── docs/                    # Konzept, Umsetzung, Diagramme, Mockups, Screenshots
├── .gitignore               # schließt u. a. die SQLite-Datenbank aus
└── README.md
```

Code und Datenbank liegen bewusst außerhalb von `public/`, damit sie nicht direkt über den Browser abrufbar sind.

## Arbeitsablauf (mehrere Rechner)

```powershell
git pull                  # zu Beginn: aktuellen Stand holen
git add .
git commit -m "..."       # Änderungen speichern
git push                  # am Ende: Stand zu GitHub hochladen
```