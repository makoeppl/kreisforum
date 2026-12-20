<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Erzeugt (einmalig pro Session) ein Token und gibt es zurück
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Prüft bei POST das mitgesendete Token gegen das Session-Token
function csrf_pruefen(): void {
    $token        = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    // Ohne Token in der Session ist keine Anfrage gültig (sonst wäre '' === '' erlaubt)
    if ($sessionToken === '' || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit('Ungültige Anfrage (CSRF-Schutz).');
    }
}