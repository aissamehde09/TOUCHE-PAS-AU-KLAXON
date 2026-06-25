<?php

declare(strict_types=1);

namespace App\Core;

/** Base commune des contrôleurs HTTP. */
abstract class Controller
{
    /** Effectue une redirection interne. */
    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 302);
        exit;
    }

    /** Interrompt la requête avec un statut HTTP. */
    protected function abort(int $status, string $message): never
    {
        http_response_code($status);
        echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        exit;
    }

    /** Valide le jeton CSRF d'une écriture. */
    protected function requireCsrf(): void
    {
        $token = filter_input(INPUT_POST, '_token');
        if (!Csrf::verify(is_string($token) ? $token : null)) {
            $this->abort(419, 'Jeton de sécurité invalide ou expiré.');
        }
    }
}
