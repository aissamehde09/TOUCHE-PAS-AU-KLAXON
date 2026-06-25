<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\View;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\User;

/** Affiche la synthèse du tableau de bord administrateur. */
final class DashboardController extends Controller
{
    /** Affiche les indicateurs principaux. */
    public function index(): void
    {
        View::render('admin/dashboard', [
            'title' => 'Tableau de bord',
            'userCount' => count((new User())->all()),
            'agencyCount' => count((new Agency())->all()),
            'tripCount' => count((new Trip())->all()),
        ]);
    }
}
