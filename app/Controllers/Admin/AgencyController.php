<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Agency;
use PDOException;

/** Gère le référentiel des agences côté administration. */
final class AgencyController extends Controller
{
    /** Liste les agences. */
    public function index(): void
    {
        View::render('admin/agencies/index', ['title' => 'Agences', 'agencies' => (new Agency())->all()]);
    }

    /** Affiche le formulaire de création. */
    public function create(): void
    {
        View::render('admin/agencies/form', ['title' => 'Ajouter une agence', 'agency' => null, 'errors' => []]);
    }

    /** Crée une agence. */
    public function store(): void
    {
        $this->requireCsrf();
        $errors = Validator::agency($_POST);
        if ($errors !== []) { View::render('admin/agencies/form', ['title' => 'Ajouter une agence', 'agency' => $_POST, 'errors' => $errors]); return; }
        try { (new Agency())->create((string) $_POST['ville']); }
        catch (PDOException) { View::render('admin/agencies/form', ['title' => 'Ajouter une agence', 'agency' => $_POST, 'errors' => ['ville' => 'Cette agence existe déjà.']]); return; }
        Session::flash('success', 'L’agence a été créée.');
        $this->redirect('/admin/agencies');
    }

    /** Affiche le formulaire de modification. */
    public function edit(string $id): void
    {
        $agency = (new Agency())->find((int) $id);
        if ($agency === null) { $this->abort(404, 'Agence introuvable.'); }
        View::render('admin/agencies/form', ['title' => 'Modifier l’agence', 'agency' => $agency, 'errors' => []]);
    }

    /** Modifie une agence. */
    public function update(string $id): void
    {
        $this->requireCsrf();
        $agencyModel = new Agency();
        if ($agencyModel->find((int) $id) === null) { $this->abort(404, 'Agence introuvable.'); }
        $errors = Validator::agency($_POST);
        if ($errors !== []) { View::render('admin/agencies/form', ['title' => 'Modifier l’agence', 'agency' => ['id' => (int) $id, ...$_POST], 'errors' => $errors]); return; }
        try { $agencyModel->update((int) $id, (string) $_POST['ville']); }
        catch (PDOException) { View::render('admin/agencies/form', ['title' => 'Modifier l’agence', 'agency' => ['id' => (int) $id, ...$_POST], 'errors' => ['ville' => 'Cette agence existe déjà.']]); return; }
        Session::flash('success', 'L’agence a été modifiée.');
        $this->redirect('/admin/agencies');
    }

    /** Supprime une agence inutilisée. */
    public function delete(string $id): void
    {
        $this->requireCsrf();
        $deleted = (new Agency())->delete((int) $id);
        Session::flash($deleted ? 'success' : 'danger', $deleted ? 'L’agence a été supprimée.' : 'Cette agence est utilisée par un trajet et ne peut pas être supprimée.');
        $this->redirect('/admin/agencies');
    }
}
