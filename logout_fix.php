<?php
// LOGOUT DEFINITIVO 100% FUNCIONAL
session_start();

// Destruir completamente a sessão
session_unset();
session_destroy();

// Destruir o cookie de sessão
if (isset($_COOKIE[session_name()])) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'] ?: '/',
        'domain' => $params['domain'] ?: '',
        'secure' => (bool) $params['secure'],
        'httponly' => (bool) $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
    unset($_COOKIE[session_name()]);
}

// Limpar buffer de saída
if (ob_get_level()) {
    ob_end_clean();
}

// Redirecionar para login
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Location: /login');
exit;
?>
