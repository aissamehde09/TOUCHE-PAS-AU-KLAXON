<?php
declare(strict_types=1);
namespace App\Middleware;
use App\Core\Auth;

/** Restreint une route au rôle administrateur. */
final class AdminMiddleware implements Middleware
{
    /** Refuse l'accès aux utilisateurs non administrateurs. */
    public function handle(): void
    {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo 'Accès interdit.';
            exit;
        }
    }
}
