<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// … deine beiden Funktionen bleiben unverändert darunter

// Erzeugt (einmalig pro Session) ein Token und gibt es zurück
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Prüft bei POST das mitgesendete Token gegen das Session-Token
function csrf_pruefen(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Ungültige Anfrage (CSRF-Schutz).');
    }
}