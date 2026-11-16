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