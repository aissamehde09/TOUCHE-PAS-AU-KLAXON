<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/** Gère l'identité de l'utilisateur en session. */
final class Auth
{
    /** Tente une authentification par email et mot de passe. */
    public static function attempt(string $email, string $password): bool
    {
        $user = (new User())->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;

        return true;
    }

    /** Retourne l'utilisateur connecté. */
    /** @return array{id:int,nom:string,prenom:string,email:string,telephone:string,role:string}|null */
    public static function user(): ?array
    {
        /** @var array{id:int,nom:string,prenom:string,email:string,telephone:string,role:string}|null $user */
        $user = $_SESSION['user'] ?? null;

        return $user;
    }

    /** Indique si une identité est présente en session. */
    public static function check(): bool
    {
        return self::user() !== null;
    }

    /** Indique si l'utilisateur courant est administrateur. */
    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'admin';
    }

    /** Déconnecte l'utilisateur. */
    public static function logout(): void
    {
        Session::destroy();
    }
}
