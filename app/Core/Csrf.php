<?php

declare(strict_types=1);

namespace App\Core;

/** Génère et vérifie les jetons CSRF. */
final class Csrf
{
    /** Retourne le jeton CSRF de la session. */
    public static function token(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['_csrf'];
    }

    /** Vérifie un jeton en comparaison constante. */
    public static function verify(?string $token): bool
    {
        return is_string($token)
            && isset($_SESSION['_csrf'])
            && hash_equals((string) $_SESSION['_csrf'], $token);
    }
}
