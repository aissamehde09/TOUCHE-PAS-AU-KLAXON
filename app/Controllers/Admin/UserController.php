<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\View;
use App\Models\User;

/** Présente les utilisateurs en lecture seule. */
final class UserController extends Controller
{
    /** Liste les utilisateurs existants. */
    public function index(): void
    {
        View::render('admin/users/index', ['title' => 'Utilisateurs', 'users' => (new User())->all()]);
    }
}
