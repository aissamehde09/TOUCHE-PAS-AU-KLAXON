<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\View;

/** Traite la connexion et la déconnexion. */
final class AuthController extends Controller
{
    /** Affiche le formulaire de connexion. */
    public function showLogin(): void
    {
        if (Auth::check()) { $this->redirect(Auth::isAdmin() ? '/admin' : '/'); }
        View::render('auth/login', ['title' => 'Connexion']);
    }

    /** Authentifie les identifiants soumis. */
    public function login(): void
    {
        $this->requireCsrf();
        $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');
        if (!is_string($email) || $password === '' || !Auth::attempt($email, $password)) {
            Session::flash('danger', 'Adresse email ou mot de passe incorrect.');
            $this->redirect('/login');
        }
        Session::flash('success', 'Connexion réussie.');
        $this->redirect(Auth::isAdmin() ? '/admin' : '/');
    }

    /** Détruit la session courante. */
    public function logout(): void
    {
        $this->requireCsrf();
        Auth::logout();
        header('Location: /', true, 302);
        exit;
    }
}
