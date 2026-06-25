<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Agency;
use App\Models\Trip;
use DateTimeImmutable;

/** Gère les trajets des utilisateurs connectés. */
final class TripController extends Controller
{
    /** Affiche le formulaire de création. */
    public function create(): void
    {
        View::render('trips/form', ['title' => 'Créer un trajet', 'agencies' => (new Agency())->all(), 'trip' => null, 'errors' => []]);
    }

    /** Enregistre un nouveau trajet. */
    public function store(): void
    {
        $this->requireCsrf();
        $errors = Validator::trip($_POST);
        if ($errors !== []) {
            View::render('trips/form', ['title' => 'Créer un trajet', 'agencies' => (new Agency())->all(), 'trip' => $_POST, 'errors' => $errors]);
            return;
        }
        $user = Auth::user();
        if ($user === null) { $this->abort(401, 'Authentification requise.'); }
        (new Trip())->create($this->creationPayload((int) $user['id']));
        Session::flash('success', 'Le trajet a été créé.');
        $this->redirect('/');
    }

    /** Affiche le formulaire de modification d'un trajet autorisé. */
    public function edit(string $id): void
    {
        $trip = $this->authorizedTrip((int) $id);
        View::render('trips/form', ['title' => 'Modifier le trajet', 'agencies' => (new Agency())->all(), 'trip' => $trip, 'errors' => []]);
    }

    /** Met à jour le trajet autorisé. */
    public function update(string $id): void
    {
        $this->requireCsrf();
        $trip = $this->authorizedTrip((int) $id);
        $errors = Validator::trip($_POST);
        if ($errors !== []) {
            View::render('trips/form', ['title' => 'Modifier le trajet', 'agencies' => (new Agency())->all(), 'trip' => [...$trip, ...$_POST], 'errors' => $errors]);
            return;
        }
        (new Trip())->update((int) $trip['id'], $this->updatePayload());
        Session::flash('success', 'Le trajet a été modifié.');
        $this->redirect('/');
    }

    /** Supprime le trajet autorisé. */
    public function delete(string $id): void
    {
        $this->requireCsrf();
        $trip = $this->authorizedTrip((int) $id);
        (new Trip())->delete((int) $trip['id']);
        Session::flash('success', 'Le trajet a été supprimé.');
        $this->redirect('/');
    }

    /** @return array<string,mixed> */
    private function authorizedTrip(int $id): array
    {
        $trip = (new Trip())->find($id);
        $user = Auth::user();
        if ($trip === null) { $this->abort(404, 'Trajet introuvable.'); }
        if ($user === null || (!Auth::isAdmin() && (int) $trip['utilisateur_id'] !== (int) $user['id'])) { $this->abort(403, 'Vous ne pouvez pas modifier ce trajet.'); }
        return $trip;
    }

    /** @return array{agence_depart_id:int,agence_arrivee_id:int,date_depart:string,date_arrivee:string,places_totales:int,places_disponibles:int} */
    private function updatePayload(): array
    {
        return [
            'agence_depart_id' => (int) $_POST['agence_depart_id'],
            'agence_arrivee_id' => (int) $_POST['agence_arrivee_id'],
            'date_depart' => (new DateTimeImmutable((string) $_POST['date_depart']))->format('Y-m-d H:i:s'),
            'date_arrivee' => (new DateTimeImmutable((string) $_POST['date_arrivee']))->format('Y-m-d H:i:s'),
            'places_totales' => (int) $_POST['places_totales'],
            'places_disponibles' => (int) $_POST['places_disponibles'],
        ];
    }

    /** @return array{agence_depart_id:int,agence_arrivee_id:int,date_depart:string,date_arrivee:string,places_totales:int,places_disponibles:int,utilisateur_id:int} */
    private function creationPayload(int $userId): array
    {
        return [...$this->updatePayload(), 'utilisateur_id' => $userId];
    }
}
