<?php
declare(strict_types=1);
namespace App\Core;

/** Encapsule les sessions et les messages flash. */
final class Session
{
    /** Démarre une session avec des cookies sécurisés. */
    public static function start(string $name): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) { return; }
        session_name($name);
        session_set_cookie_params([
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
            'path' => '/',
        ]);
        session_start();
    }

    /** Enregistre un message flash. */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][$type] = $message;
    }

    /** @return array<string,string> Lit et supprime les messages flash. */
    public static function consumeFlash(): array
    {
        /** @var array<string,string> $messages */
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    /** Détruit proprement la session courante. */
    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            $name = session_name();
            if (is_string($name)) {
                setcookie($name, '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
        }
        session_destroy();
    }
}
