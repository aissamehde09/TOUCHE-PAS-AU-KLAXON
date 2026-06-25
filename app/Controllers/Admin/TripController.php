<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Session;
use App\Core\View;
use App\Models\Trip;

/** Administre l'ensemble des trajets. */
final class TripController extends Controller
{
    /** Liste tous les trajets. */
    public function index(): void
    {
        View::render('admin/trips/index', ['title' => 'Trajets', 'trips' => (new Trip())->all()]);
    }

    /** Supprime un trajet. */
    public function delete(string $id): void
    {
        $this->requireCsrf();
        $deleted = (new Trip())->delete((int) $id);
        Session::flash($deleted ? 'success' : 'warning', $deleted ? 'Le trajet a été supprimé.' : 'Trajet déjà absent.');
        $this->redirect('/admin/trips');
    }
}
