# Quellen-Zuordnung (Arbeitshilfe für den Bericht)

Zitierstil: APA 7 nach IU-Zitierleitfaden. php.net mit eigenem Abrufdatum.
Stack Overflow NICHT als Quelle (ggf. dort verlinkte Originalquelle nutzen).

## Quellen im Überblick
- PHP-Handbuch (php.net) – Sprache, PDO, password_hash/verify, Sessions (Primärquelle/offizielle Doku)
- OWASP Top 10 – Websicherheit: SQL-Injection, XSS, CSRF (Industriestandard)
- Beneken, Hummel & Kucich (2022) – Versions-/Konfigurationsmanagement, Git (Fachbuch)
- Karayiannis (2019) – Umsetzung von Webprojekten, MVP (Fachbuch)
- Meinel & Sack (2012) – Internetworking, HTTP-/Web-Grundlagen (Fachbuch)

## Einordnung der Quellen (für die Methodik)
- Fachbücher (Beneken, Karayiannis, Meinel & Sack): für theoretische Konzepte verwenden.
- Offizielle Doku (php.net) und Standard (OWASP): für technische Umsetzungsdetails verwenden.
- Mischung aus beidem ist für einen praxisnahen Projektbericht angemessen und methodisch sauber.
- NICHT zitieren: Blogs, Stack Overflow, Tutorials, KI-Ausgaben.

## Zuordnung Berichtsteil → Quelle

| Berichtsteil / Aussage | Passende Quelle |
|---|---|
| Warum PHP für Webentwicklung, Sprachgrundlagen | PHP-Handbuch |
| HTTP ist zustandslos, Sessions als Gedächtnis | Meinel & Sack (2012); PHP-Handbuch (Sessions) |
| Passwort-Hashing mit Salt (password_hash/verify) | PHP-Handbuch |
| Datenbankzugriff über PDO, Prepared Statements | PHP-Handbuch |
| SQL-Injection als Risiko und Schutz dagegen | OWASP Top 10; PHP-Handbuch (PDO) |
| XSS und htmlspecialchars | OWASP Top 10; PHP-Handbuch |
| CSRF und Token-Schutz | OWASP Top 10 |
| Git, iteratives Vorgehen, Versionsmanagement | Beneken et al. (2022) |
| Vorgehen beim Aufbau eines Webprojekts, MVP | Karayiannis (2019) |
| MVC-Prinzip (Trennung der Zuständigkeiten) | Karayiannis (2019) prüfen; sonst eigene Quelle oder selbst erläutern |

## Offene Punkte (beim Schreiben prüfen, NICHT vorher)
- MVC: Prüfen, ob Karayiannis das MVC-Muster abdeckt. Falls nicht: eine zusätzliche Quelle zu Software-Architektur suchen ODER MVC als anerkanntes Entwurfsmuster selbst beschreiben. Keine Quelle erfinden.
- Usability: Steht in den Bewertungskriterien, ist bisher nicht durch eine Quelle abgedeckt. Falls im Bericht etwas zur Benutzerfreundlichkeit geschrieben wird, eventuell eine Quelle zu Usability-Grundlagen ergänzen.
- Grundsatz: Quellen erst suchen, wenn die Stelle im Bericht sie wirklich braucht. Keine Quellen horten, die nicht zitiert werden.

## To-do beim Schreiben
- Jede fremde Aussage direkt im Text belegen, nicht am Ende sammeln.
- Eigene Entscheidungen/Begründungen brauchen KEINE Quelle (das ist die eigene Leistung).
- Abrufdatum für php.net und OWASP notieren, sobald zitiert.
- Literaturverzeichnis nach APA 7 formatieren (Zotero spart Arbeit).