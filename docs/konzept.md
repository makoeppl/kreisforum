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
| Thema sperren | – | – | – | ✓ | ✓ |
| Nutzer freischalten | – | – | – | ✓ | ✓ |
| Rollen vergeben, Nutzer sperren | – | – | – | – | ✓ |
| Kategorien verwalten | – | – | – | – | ✓ |

## Freischaltung

Nicht jeder, der sich registriert, soll sofort im Namen eines Vereins schreiben dürfen. Sonst könnte sich jeder als Vertreter eines Vereins ausgeben oder Fantasie-Konten anlegen. Deshalb läuft die Freischaltung in drei Schritten:

1. Eine Person registriert sich und gibt dabei an, zu welchem Verein sie gehört. Sie ist zunächst **Mitglied** und kann nur mitlesen.
2. Ein Moderator oder Admin prüft, ob die Angaben plausibel sind.
3. Passt alles, wird die Person zum **Vereinsvertreter** und darf ab sofort Themen und Beiträge verfassen.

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
- Thema erstellen
- Beitrag erstellen
- Eigene Beiträge bearbeiten und löschen
- Nutzer freischalten oder ablehnen (Verwaltungsfunktion)

### Should – wichtig, wird nach dem Must umgesetzt
- Eigenes Passwort ändern
- Fremde Beiträge löschen – damit Moderatoren bei unpassenden Inhalten eingreifen können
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
| Cross-Site Scripting (XSS) | Alle Nutzerdaten bei der Ausgabe entschärfen | `htmlspecialchars()` über Hilfsfunktion `e()` | Must |
| Übernahme der Sitzung | Neue Session-ID nach dem Login, geschützte Cookies, Session beim Logout vollständig beenden | `session_regenerate_id(true)`, Cookie-Optionen `HttpOnly` und `SameSite`, `session_destroy()` | Must |
| Unberechtigte Aktionen | Bei jeder Aktion serverseitig prüfen, ob die Rolle sie ausführen darf | Rechteprüfung vor jeder Aktion, nicht nur Ausblenden von Buttons | Must |
| Ungültige oder schädliche Eingaben | Pflichtfelder, Längen und Formate prüfen | Serverseitige Validierung, z. B. `trim()`, `mb_strlen()`, `filter_var()` | Must |
| Cross-Site Request Forgery (CSRF) | Geheimes Zufallstoken in jedem Formular | `random_bytes()` erzeugen, in der Session speichern, mit `hash_equals()` prüfen | Must |
| Brute-Force beim Login | Fehlversuche begrenzen, z. B. kurze Sperre nach mehreren Fehlversuchen | Zähler für Fehlversuche pro Konto | Should |
| Abgreifen von Daten während der Übertragung | Verschlüsselte Verbindung | HTTPS im Produktivbetrieb (lokal nicht erforderlich), Cookie-Option `Secure` | Ausblick |
| Erratene oder gestohlene Passwörter | Zweiter Faktor beim Login | Zwei-Faktor-Authentifizierung, vor allem für Moderator- und Admin-Konten | Won't