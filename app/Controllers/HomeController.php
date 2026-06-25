<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\View;
use App\Models\Trip;

/** Affiche la liste publique des trajets disponibles. */
final class HomeController extends Controller
{
    /** Affiche la page d'accueil. */
    public function index(): void
    {
        View::render('home/index', ['title' => 'Trajets proposés', 'trips' => (new Trip())->futureAvailable()]);
    }
}
