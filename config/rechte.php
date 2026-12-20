<?php
// Zentrale Rechteprüfung: Hier ist an genau einer Stelle festgelegt,
// welche Rolle was darf. Alle Seiten nutzen diese Funktionen.

// Rollen, die Themen und Beiträge verfassen dürfen (freigeschaltete Nutzer)
const SCHREIB_ROLLEN = ['vereinsvertreter', 'moderator', 'admin'];

// Rollen mit Moderationsrechten (Mitglieder freischalten, fremde Inhalte löschen)
const MODERATIONS_ROLLEN = ['moderator', 'admin'];

// Darf die angemeldete Person Themen und Beiträge verfassen?
function darfSchreiben(): bool
{
    return in_array($_SESSION['rolle'] ?? '', SCHREIB_ROLLEN, true);
}

// Hat die angemeldete Person Moderationsrechte?
function darfModerieren(): bool
{
    return in_array($_SESSION['rolle'] ?? '', MODERATIONS_ROLLEN, true);
}

// Ist die angemeldete Person die Verfasserin bzw. der Verfasser des Inhalts?
function istVerfasser(int $userId): bool
{
    return isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $userId;
}