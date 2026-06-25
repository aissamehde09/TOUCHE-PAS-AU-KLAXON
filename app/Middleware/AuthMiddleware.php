<?php
declare(strict_types=1);
namespace App\Middleware;
use App\Core\Auth;
use App\Core\Session;

/** Restreint une route aux utilisateurs connectés. */
final class AuthMiddleware implements Middleware
{
    /** Redirige les visiteurs vers la connexion. */
    public function handle(): void
    {
        if (!Auth::check()) {
            Session::flash('warning', 'Connectez-vous pour accéder à cette page.');
            header('Location: /login', true, 302);
            exit;
        }
    }
}
