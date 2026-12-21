# Konzept: Zielgruppe, Rollen und Zugriffsregeln

## Zielgruppe und Zweck

Das Kreisforum ist der zentrale Treffpunkt für alle, die den Spielbetrieb der Herrenmannschaften im Kreis gemeinsam organisieren. Hier tauschen sich die Kreisverwaltung, die Staffelleitung und die Vertreter der Vereine aus – vor allem dann, wenn etwas vom normalen Ablauf abweicht.

Typische Themen sind:
- **Spielbetrieb** – Spielverlegungen, Ansetzungen, kurzfristige Absagen
- **Schiedsrichterwesen** – Besetzungen, Ausfälle, Rückfragen
- **Sportstätten** – Platzsperren, Ausweichplätze, Platzvergaben
- **Mitteilungen der Kreisverwaltung** – wichtige Informationen für alle Vereine

## Rollen

| Rolle | Wer? | Was macht diese Rolle aus? |
|---|---|---|
| **Gast** | nicht angemeldet | Schaut sich die öffentlichen Themen an, ohne sich zu registrieren. |
| **Mitglied** | registriert, noch nicht freigeschaltet | Hat sich angemeldet und kann bereits alle Themen lesen, aber noch nichts schreiben. |
| **Vereinsvertreter** | freigeschaltet und einem Verein zugeordnet | Bringt sich aktiv ein, eröffnet Themen und schreibt Beiträge für seinen Verein. |
| **Moderator** | Staffelleitung | Sorgt für Ordnung im Forum und entscheidet über die Freischaltung neuer Nutzer. |
| **Admin** | Kreisverwaltung | Hat den Überblick über das gesamte Forum und verwaltet Nutzer, Rollen und Kategorien. |

## Rechtematrix

| Aktion | Gast | Mitglied | Vereinsvertreter | Moderator | Admin |
|---|---|---|---|---|---|
| Öffentliche Themen lesen | ✓ | ✓ | ✓ | ✓ | ✓ |
| Interne Themen lesen | – | ✓ | ✓ | ✓ | ✓ |
| Thema / Beitrag erstellen | – | – | ✓ | ✓ | ✓ |
| Eigene Beiträge bearbeiten/löschen | – | – | ✓ | ✓ | ✓ |
| Fremde Beiträge löschen | – | – | – | ✓ | ✓ |
| Eigenen Thementitel bearbeiten | – | – | ✓ | ✓ | ✓ |
| Thema löschen (mit allen Beiträgen) | – | – | – | ✓ | ✓ |
| Thema sperren | – | – | – | ✓ | ✓ |
| Nutzer freischalten | – | – | – | ✓ | ✓ |
| Rollen vergeben, Nutzer sperren | – | – | – | – | ✓ |
| Kategorien verwalten | – | – | – | – | ✓ |

## Freischaltung

Nicht jeder, der sich registriert, soll sofort im Namen eines Vereins schreiben dürfen. Sonst könnte sich jeder als Vertreter eines Vereins ausgeben oder Fantasie-Konten anlegen. Deshalb läuft die Freischaltung in drei Schritten:

1. Eine Person registriert sich und gibt dabei an, zu welchem Verein sie gehört. Sie ist zunächst **Mitglied** und kann nur mitlesen.
2. Ein Moderator oder Admin prüft, ob die Angaben plausibel sind.
3. Passt alles, wird die Person zum **Vereinsvertreter** und darf nach der nächsten Anmeldung Themen  und Beiträge verfassen.

## Entscheidungen

**Fremde Beiträge werden nur gelöscht, nicht bearbeitet.**
Würden Moderatoren oder Admins die Texte anderer verändern können, stünden am Ende Aussagen unter einem Namen, die diese Person so nie getroffen hat. Das untergräbt das Vertrauen ins Forum. Ein unpassender Beitrag wird deshalb lieber vollständig entfernt.

**„Mitglied“ ist eine eigene Rolle.**
Jeder Nutzer hat genau eine Rolle. Die Freischaltung bedeutet dann einfach, dass die Rolle von „Mitglied“ auf „Vereinsvertreter“ wechselt. Das hält sowohl das Datenmodell als auch die Rechteprüfung übersichtlich.

## Abgrenzung

Das Forum konzentriert sich bewusst auf den Austausch. Folgende Funktionen gehören nicht zum MVP, kommen aber als mögliche Erweiterungen in Frage:
- Verwaltung des Spielbetriebs (Spieler, Ergebnisse, Tabellen, Statistiken)
- Vereinseigene Admins, die selbst Rechte vergeben
- Vereinsinterne Bereiche
- Private Nachrichten zwischen Nutzern

Ursprünglich war eine umfassendere Ligaverwaltung angedacht. Der Umfang wurde bewusst auf ein Forum reduziert, um im Rahmen des Projekts ein vollständiges und sauber umgesetztes MVP zu erreichen.

## Funktionsumfang (MoSCoW)

Die Funktionen wurden nach der MoSCoW-Methode priorisiert. **Must** umfasst alles, ohne das das Forum unbrauchbar wäre oder die Aufgabenstellung nicht erfüllt wäre. Alles Weitere wird schrittweise ergänzt, sofern die Zeit es zulässt.

### Must – unverzichtbar für das MVP
- Registrierung
- Login und Logout
- Kategorien und Themen anzeigen
- Thema erstellen, eigenen Titel bearbeiten, Themen löschen (Moderation)
- Beitrag erstellen
- Eigene Beiträge bearbeiten und löschen
- Nutzer freischalten oder ablehnen (Verwaltungsfunktion)

### Should – wichtig, wird nach dem Must umgesetzt
- Eigenes Passwort ändern
- Fremde Beiträge löschen – damit Moderatoren bei unpassenden Inhalten eingreifen können (umgesetzt) 
- Themen als öffentlich oder intern kennzeichnen – Grundlage für den Unterschied zwischen Gast und Mitglied
- Seitenweise Anzeige bei vielen Beiträgen – damit lange Themen übersichtlich und schnell bleiben
- Rollen vergeben und Nutzer sperren

### Could – wenn Zeit bleibt
- Thema sperren
- Kategorien verwalten (bis dahin werden die Kategorien beim Anlegen der Datenbank fest eingetragen)
- Suche nach Stichwörtern
- Protokoll der Moderationsaktionen

### Won't – bewusst nicht im MVP
- Passwort zurücksetzen per E-Mail – erfordert einen Mailversand, der in der lokalen Umgebung nicht vorhanden ist
- Regionale Bereiche (z. B. Staffel Süd/West)
- Verwaltung des Spielbetriebs (Spieler, Ergebnisse, Tabellen, Statistiken)
- Vereinsinterne Bereiche und vereinseigene Admins
- Private Nachrichten
- Datei-Uploads und Bilder
- E-Mail-Benachrichtigungen

## Sicherheitskonzept

Die Maßnahmen orientieren sich an den häufigsten Risiken für Webanwendungen laut OWASP Top 10. Grundsatz: Sicherheit entsteht durch mehrere Schichten, nicht durch eine einzelne Maßnahme. Alle Prüfungen erfolgen serverseitig – Prüfungen im Browser lassen sich umgehen.

| Risiko | Schutzmaßnahme | Umsetzung in PHP | Priorität |
|---|---|---|---|
| Passwort-Diebstahl bei Datenleck | Passwörter nur als Hash mit zufälligem Salt und absichtlich hohem Rechenaufwand speichern | `password_hash()` beim Speichern, `password_verify()` beim Login | Must |
| SQL-Injection | SQL-Befehl und Nutzereingaben getrennt an die Datenbank senden | PDO mit Prepared Statements (`prepare()`, `execute()`) | Must |
| Cross-Site Scripting (XSS) | Alle Nutzerdaten bei der Ausgabe entschärfen | `htmlspecialchars()` direkt bei jeder dynamischen Ausgabe | Must |
| Übernahme der Sitzung | Neue Session-ID nach dem Login, Session beim Logout vollständig beenden | `session_regenerate_id(true)` nach dem Login, `session_destroy()` beim Logout | Must |
| Unberechtigte Aktionen | Bei jeder Aktion serverseitig prüfen, ob die Rolle sie ausführen darf | Rechteprüfung vor jeder Aktion, nicht nur Ausblenden von Buttons | Must |
| Ungültige oder schädliche Eingaben | Pflichtfelder und Längen prüfen | Serverseitige Validierung mit `trim()` und `mb_strlen()` | Must |
| Cross-Site Request Forgery (CSRF) | Geheimes Zufallstoken in jedem Formular | `random_bytes()` erzeugen, in der Session speichern, mit `hash_equals()` bei jeder POST-Anfrage prüfen | Must |
| Brute-Force beim Login | Fehlversuche begrenzen, z. B. kurze Sperre nach mehreren Fehlversuchen | Zähler für Fehlversuche pro Konto | Should |
| Abgreifen von Daten während der Übertragung | Verschlüsselte Verbindung und geschützte Cookies | HTTPS im Produktivbetrieb (lokal nicht erforderlich), Cookie-Optionen `HttpOnly`, `SameSite` und `Secure` | Ausblick |
| Erratene oder gestohlene Passwörter | Zweiter Faktor beim Login | Zwei-Faktor-Authentifizierung, vor allem für Moderator- und Admin-Konten | Won't |

### Begründete Abwägungen

**CSRF:** Moderne Browser setzen `SameSite` inzwischen standardmäßig, wodurch das Risiko gesunken ist. Das Token wird trotzdem umgesetzt, da ältere Browser und Sonderfälle eine Lücke darstellen, besonders Aktionen von Moderatoren und Admins schützenswert sind und der Aufwand gering ist.

**Zwei-Faktor-Authentifizierung:** Sehr wirksam, aber für ein MVP zu aufwendig. Sie ist der naheliegende nächste Ausbauschritt.

## Datenschutz

- **Datensparsamkeit:** Gespeichert werden nur Daten, die für das Forum nötig sind – Benutzername, Vereinszugehörigkeit, Rolle und Passwort-Hash.
- **Keine echten Daten:** Alle Vereine, Personen und Inhalte sind frei erfunden.
- **Kein Klartext:** Passwörter sind zu keinem Zeitpunkt im Klartext gespeichert.
- **Nur lokaler Betrieb:** Die Anwendung läuft ausschließlich auf `localhost` und ist nicht aus dem Internet erreichbar.
- **Ausblick Produktivbetrieb:** Für einen echten Betrieb wären zusätzlich eine Datenschutzerklärung, ein Impressum, HTTPS sowie eine Möglichkeit zum Löschen des eigenen Kontos erforderlich (DSGVO).

## Technologiewahl

### Programmiersprache: PHP

Für PHP habe ich mich entschieden, weil es speziell für Webseiten gemacht ist. Logik und HTML passen hier gut zusammen und lassen sich direkt miteinander verbinden. Ein weiterer großer Vorteil ist, dass alles Notwendige bereits enthalten ist: Sessions, Passwort-Hashing und auch PDO sind ohne Zusatzpakete vorhanden. Außerdem habe ich bisher wenig Erfahrung in diesem Bereich und möchte meine vorhandenen Kenntnisse vertiefen, um ein besseres Verständnis für die Entwicklung von Webseiten mit ihren Vor- und Nachteilen zu bekommen.

Java habe ich bewusst nicht gewählt, da es für ein so kleines Projekt überdimensioniert und mit einem für mich erheblichen Mehraufwand verbunden ist. Vor allem das Buildsystem als Grundgerüst bringt einen Aufwand mit sich, der hier nicht gerechtfertigt wäre. Python wäre eine geeignete Alternative gewesen, bräuchte für eine Webanwendung allerdings zusätzlich ein Framework wie Django oder Flask. Auch dieser Mehraufwand ist für ein MVP nicht notwendig.

### Ohne Framework

Da ich bisher nicht viel Erfahrung habe, verzichte ich bewusst auf ein Framework wie Laravel, damit mein eigener Lerngewinn höher ausfällt – und darum geht es in einem Studium. Mein Ziel ist es vor allem, die Hintergrundprozesse zu verstehen und anwenden zu können. So habe ich im späteren Verlauf, falls doch Fehler auftreten, ein deutlich besseres Verständnis. Mit einem Framework würden Routing, Datenbankzugriff und sicherheitsrelevante Prozesse automatisch im Hintergrund laufen, ohne dass ich sie begriffen habe. Für mein Verständnis wäre das der falsche Weg. Nicht ohne Grund heißt dieser Kurs „Einstieg in die Web-Programmierung“, und genau diesen Einstieg möchte ich mir erarbeiten.

In der Praxis und für Personen, die diese Prozesse bereits verstehen, sind Frameworks natürlich ein Gewinn, da sie die genannten Abläufe automatisiert nutzen können, ohne das Rad neu zu erfinden. Diese Entwickler sind mir diesen Schritt jedoch voraus – daher lerne ich zuerst das Laufen.

### Datenbank: SQLite

Der große Vorteil von SQLite ist, dass sie keinen eigenen Datenbankserver benötigt. Da ich an verschiedenen Rechnern arbeite, macht mir das die Arbeit deutlich einfacher: Ich habe eine einzige Datei im Projektordner und kann so ohne Installieren und Einrichten unabhängig arbeiten. Beruflich wie privat bin ich viel unterwegs, und damit ist diese Lösung für mich deutlich praktikabler. Mit MySQL oder PostgreSQL wäre es über deren eigenen Serverdienst grundsätzlich auch möglich. Diese sind aber eher von Nutzen, wenn viele Nutzer und größere Datenmengen zu verwalten sind, und bringen höheren Aufwand bei Installation und Wartung mit. Für mein kleines, lokales MVP mit wenigen Testnutzern ist SQLite vollkommen ausreichend.

Da der Datenbankzugriff über PDO erfolgt, wäre ein späterer Wechsel auf MySQL oder PostgreSQL mit überschaubarem Aufwand möglich. Die Wahl von SQLite schränkt die spätere Entwicklung also nicht ein.

### Webserver: PHP-Built-in-Server

Der große Vorteil des PHP-Built-in-Servers gegenüber XAMPP ist, dass der Server in PHP bereits enthalten ist. Ein einfacher Befehl mit `php -S` startet ihn, eine Installation ist nicht notwendig, und so erfüllt er meinen Zweck des örtlich unabhängigen Arbeitens. XAMPP ist natürlich mächtiger und bündelt Apache, MySQL und viele weitere Dienste. Das geht hier allerdings über die Anforderungen hinaus: Ein eigener Datenbankserver wird nicht gebraucht, was mir wie beschrieben wichtig war, und Apache wird ebenfalls nicht benötigt.

Für eine lokale Entwicklungs- und Testumgebung reicht der Built-in-Server damit aus. XAMPP und Laragon wären geprüfte Alternativen. Außerdem ist klar festzuhalten, dass diese Lösung nicht für den Produktivbetrieb gedacht ist, sondern allein für Entwicklung und Lernen.

## Server- und Testumgebung

### Entwicklungsumgebung

- **Betriebssystem:** Windows (privater Laptop und zusätzlicher PC)
- **Laufzeitumgebung:** PHP 8 (konkret 8.5 auf dem Laptop, 8.6 auf dem PC), gestartet über den integrierten Webserver mit `php -S localhost:8000 -t public`. Beide Versionen sind kompatibel.
- **Datenbank:** SQLite als einzelne Datei (`database/forum.sqlite`), die über ein Initialisierungsskript mit Tabellen und synthetischen Testdaten erzeugt wird
- **Editor und Werkzeuge:** Visual Studio Code, Git und GitHub zur Versionsverwaltung, draw.io für Mockups und Diagramme
- **Betrieb:** ausschließlich lokal (`localhost`), nicht aus dem Internet erreichbar

### Teststrategie

Für das MVP wird manuell im Browser getestet. Jede Funktion wird gezielt durchgespielt und das Ergebnis in einer Testtabelle festgehalten. Automatisierte Tests sind für den Umfang dieses Projekts nicht erforderlich.

Getestet wird in drei Kategorien:
- **Positivtests:** Die Funktion verhält sich bei gültigen Eingaben wie erwartet.
- **Negativtests:** Ungültige oder unerlaubte Eingaben werden korrekt abgewiesen.
- **Sicherheitstests:** Die geplanten Schutzmaßnahmen greifen nachweislich.

Die Ergebnisse werden mit Screenshots belegt und in den Anhang aufgenommen.

### Testtabelle

| Nr. | Kategorie | Testfall | Erwartetes Ergebnis |
|---|---|---|---|
| 1 | Positiv | Registrierung mit gültigen Daten | Konto wird angelegt, Rolle „Mitglied“ |
| 2 | Positiv | Login mit korrekten Daten | Anmeldung erfolgreich, Weiterleitung ins Forum |
| 3 | Positiv | Vereinsvertreter erstellt ein Thema | Thema erscheint in der Kategorie |
| 4 | Positiv | Eigenen Beitrag bearbeiten und löschen | Änderung bzw. Löschung wird übernommen |
| 5 | Negativ | Login mit falschem Passwort | Fehlermeldung, kein Login |
| 6 | Negativ | Gast versucht, einen Beitrag zu schreiben | Zugriff verweigert |
| 7 | Negativ | Mitglied (nicht freigeschaltet) versucht zu schreiben | Zugriff verweigert |
| 8 | Negativ | Nutzer versucht, einen fremden Beitrag zu löschen | Zugriff verweigert |
| 9 | Sicherheit | `<script>`-Code in einem Beitrag | Code wird als Text angezeigt, nicht ausgeführt (XSS-Schutz) |
| 10 | Sicherheit | SQL-Zeichen wie `' OR '1'='1` im Login | kein Login, Eingabe wird nur als Text behandelt (SQL-Injection-Schutz) |
| 11 | Sicherheit | POST-Formular ohne gültiges CSRF-Token absenden | Anfrage wird mit Status 403 abgewiesen (CSRF-Schutz) |
| 12 | Negativ | Mitglied ruft `neues_thema.php` direkt per URL auf | Weiterleitung, kein Thema angelegt |
| 13 | Negativ | Moderator ruft die Bearbeiten-Seite eines fremden Beitrags per URL auf | Weiterleitung, Beitrag unverändert |
| 14 | Positiv | Verfasser ändert den Titel seines Themas | neuer Titel wird angezeigt |
| 15 | Positiv | Moderator löscht ein Thema | Thema und zugehörige Beiträge sind entfernt |
| 16 | Positiv | Freigeschaltetes Mitglied meldet sich neu an und antwortet | Beitrag erscheint; neue Rechte gelten nach der nächsten Anmeldung |

## Architektur

Die Anwendung folgt einer **seitenbasierten Architektur**. Jede Funktion des Forums ist in einer eigenen PHP-Seite im Ordner `public/` abgebildet (z. B. `login.php`, `thema.php`, `verwaltung.php`), die sowohl die Verarbeitung der Anfrage als auch die Ausgabe des HTML übernimmt.

Die ursprünglich angedachte strikte Trennung nach dem MVC-Muster (Model-View-Controller) wurde bewusst nicht umgesetzt: Für den Umfang des MVP hätte sie einen unverhältnismäßigen Strukturaufwand bedeutet, und die grundlegenden Abläufe sollten im Rahmen des Lernziels selbst nachvollzogen werden. Wiederkehrende Bestandteile werden stattdessen zentral ausgelagert – die Datenbankverbindung in `config/database.php`, die CSRF-Funktionen in `config/csrf.php`, die Rechteprüfung in `config/rechte.php` und das Design in einer zentralen CSS-Datei.

### Ordnerstruktur

```
kreisforum/
├── public/              Einziger vom Browser erreichbarer Ordner (Document Root)
│   ├── index.php            Startseite mit Kategorien
│   ├── registrieren.php     Registrierung
│   ├── login.php            Login
│   ├── logout.php           Logout
│   ├── kategorie.php        Themen einer Kategorie
│   ├── thema.php            Thema mit Beiträgen
│   ├── thema_bearbeiten.php Thementitel bearbeiten
│   ├── neues_thema.php      Thema erstellen
│   ├── beitrag_bearbeiten.php  Beitrag bearbeiten
│   ├── verwaltung.php       Freischaltung (Moderator/Admin)
│   └── css/style.css        Design
├── config/
│   ├── database.php         zentrale Datenbankverbindung (PDO)
│   ├── csrf.php             CSRF-Token erzeugen und prüfen
│   └── rechte.php           zentrale Rechteprüfung (wer darf schreiben, wer moderieren)
├── database/
│   ├── init.sql             Tabellen und synthetische Testdaten
│   ├── setup.php            erzeugt die Datenbank aus init.sql
│   └── check.php            gibt Kategorien und Nutzer zur Kontrolle aus
├── docs/                    Konzept, Umsetzung, Diagramme, Mockups, Screenshots
└── README.md
```

Code und Datenbank liegen bewusst außerhalb von `public/`, damit sie nicht direkt über den Browser abrufbar sind.

### Ablauf einer Anfrage

1. Der Browser ruft eine Seite im Ordner `public/` auf (z. B. `thema.php`).
2. Die Seite prüft serverseitig anhand der in der Session gespeicherten Rolle, ob der Nutzer die gewünschte Aktion ausführen darf. Fehlt das Recht, wird der Vorgang abgebrochen bzw. weitergeleitet.
3. Bei schreibenden Anfragen (POST) wird zusätzlich das CSRF-Token zentral über `config/csrf.php` geprüft.
4. Ist der Zugriff erlaubt, erfolgt der Datenbankzugriff über die zentrale PDO-Verbindung (`config/database.php`) mit Prepared Statements.
5. Das Ergebnis wird als HTML ausgegeben, wobei dynamische Inhalte mit `htmlspecialchars()` maskiert werden.

Welche Rolle was darf, steht zentral in `config/rechte.php`. Jede Seite ruft diese Prüfung serverseitig auf, bevor sie Daten liest oder schreibt.

### Qualitätskriterien

**Wartbarkeit**
Durch die klare Ordnerstruktur, die zentrale Datenbankverbindung, das zentrale Stylesheet und die Abbildung jeder Funktion in einer eigenen Seite lassen sich Fehler leicht lokalisieren, und Änderungen müssen jeweils nur an einer Stelle vorgenommen werden. Der Kopfbereich steht noch in jeder Seite; eine gemeinsame Include-Datei ist als Ausbaustufe vorgesehen.

**Sicherheit**
Nur der Ordner `public/` ist über den Browser erreichbar; Datenbank und Code liegen außerhalb. Zusätzlich greifen bei jeder Anfrage die serverseitige Rechteprüfung, Prepared Statements, die Maskierung mit `htmlspecialchars()` und bei schreibenden Anfragen die CSRF-Token-Prüfung.

**Performance**
Für die geringe Nutzerzahl ist SQLite mit seiner lokalen Datei vollkommen ausreichend, und die schlanke Struktur ohne Framework-Overhead hält die Auslieferung schnell. Für größere Datenmengen ist eine seitenweise Anzeige (Pagination) als Ausbaustufe vorgesehen; ein Wechsel auf MySQL oder PostgreSQL wäre durch die Nutzung von PDO mit wenig Aufwand möglich.