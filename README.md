# Kreisforum

Webforum für die Herrenmannschaften mehrerer Amateur-Fußballvereine einer fiktiven Kreis-/Staffelverwaltung.
Entstanden im IU-Modul DLBITPEWP01-01 „Projekt: Einstieg in die Web-Programmierung“.
Schwerpunkte: Rollenkonzept (Gast, Vereinsvertreter, Moderator, Admin) und Sicherheit (Passwort-Hashing, Session-Management, Schutz vor XSS, CSRF und SQL-Injection).

> Alle Vereine, Personen und Inhalte sind frei erfunden und dienen nur zu Testzwecken. Bezüge zu realen Vereinen oder Personen sind nicht beabsichtigt.

## Status

In Entwicklung – aktuell: Grundgerüst (Hallo-Welt-Seite).

## Technologie

| Komponente | Wahl |
|---|---|
| Sprache | PHP 8.5 (ohne Framework, einfache MVC-Struktur) |
| Datenbank | SQLite über PDO |
| Webserver | PHP-Built-in-Server (nur lokale Entwicklung) |
| Frontend | HTML, CSS, wenig JavaScript |
| Versionsverwaltung | Git + GitHub |

## Voraussetzungen

- Windows 10/11 (x64)
- PHP 8.5.x, Variante **VS17 x64 Non Thread Safe** (ZIP) von https://windows.php.net/download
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
php -v    # erwartet: PHP 8.5.x ... NTS
php -m    # muss pdo_sqlite, sqlite3 und mbstring enthalten
```

### 5. Repository klonen

```powershell
mkdir C:\dev
cd C:\dev
git clone https://github.com/makoeppl/kreisforum.git
```

Hinweis: Projekt nicht in einem OneDrive-synchronisierten Ordner ablegen, da sonst Sync-Konflikte entstehen können.

## Starten

Im Projektordner:

```powershell
cd C:\dev\kreisforum
php -S localhost:8000 -t public
```

Anschließend im Browser öffnen: http://localhost:8000

Server beenden: `Strg + C` im Terminal.

Der Server ist an `localhost` gebunden und damit nur auf dem eigenen Rechner erreichbar. Er ist ausschließlich für die Entwicklung gedacht, nicht für den Produktivbetrieb.

## Projektstruktur

```
kreisforum/
├── public/        # Einziger vom Browser erreichbarer Ordner (Document Root)
│   └── index.php
├── .gitignore     # Schließt u. a. Datenbankdateien aus
└── README.md
```

Code und Datenbank liegen bewusst außerhalb von `public/`, damit sie nicht direkt über den Browser abrufbar sind.

## Datenbank

Die SQLite-Datei wird nicht versioniert (siehe `.gitignore`). Ein Skript zum Erzeugen von Tabellen und synthetischen Testdaten folgt.

## Arbeitsablauf (mehrere Rechner)

```powershell
git pull                  # zu Beginn: aktuellen Stand holen
git add .
git commit -m "..."       # Änderungen als Momentaufnahme speichern
git push                  # am Ende: Stand zu GitHub hochladen
```