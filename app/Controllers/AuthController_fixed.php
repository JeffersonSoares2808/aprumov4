<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use RuntimeException;

final class AuthController_fixed extends Controller
{
    public function logout(Request $request): void
    {
        // Método simples e direto de logout
        session_start();
        
        // Destruir completamente a sessão
        session_unset();
        session_destroy();
        
        // Destruir o cookie de sessão
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?: '/',
                'domain' => $params['domain'] ?: '',
                'secure' => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        
        // Redirecionar para login
        header('Location: /login');
        exit;
    }
}
