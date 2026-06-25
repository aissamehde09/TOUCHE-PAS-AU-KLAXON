<?php
declare(strict_types=1);
namespace Tests\Models;
use App\Models\Trip;
use Tests\DatabaseTestCase;

/** Vérifie les écritures liées aux trajets. */
final class TripTest extends DatabaseTestCase
{
    /** Vérifie la création complète d'un trajet. */
    public function testTripCanBeCreated(): void
    {
        $id = (new Trip($this->db))->create($this->tripData());
        $row = $this->db->query('SELECT * FROM trajets WHERE id = ' . $id)->fetch();
        self::assertIsArray($row);
        self::assertSame('2027-01-10 08:00:00', $row['date_depart']);
        self::assertSame(3, (int) $row['places_disponibles']);
    }

    /** Vérifie la modification des données métier. */
    public function testTripCanBeUpdated(): void
    {
        $model = new Trip($this->db);
        $id = $model->create($this->tripData());
        $updated = $model->update($id, [
            'agence_depart_id' => 2, 'agence_arrivee_id' => 3,
            'date_depart' => '2027-02-01 09:00:00', 'date_arrivee' => '2027-02-01 13:00:00',
            'places_totales' => 5, 'places_disponibles' => 2,
        ]);
        self::assertTrue($updated);
        self::assertSame(2, (int) $this->db->query("SELECT places_disponibles FROM trajets WHERE id = $id")->fetchColumn());
    }

    /** Vérifie la suppression d'un trajet. */
    public function testTripCanBeDeleted(): void
    {
        $model = new Trip($this->db);
        $id = $model->create($this->tripData());
        self::assertTrue($model->delete($id));
        self::assertSame(0, (int) $this->db->query('SELECT COUNT(*) FROM trajets')->fetchColumn());
    }

    /** @return array{agence_depart_id:int,agence_arrivee_id:int,date_depart:string,date_arrivee:string,places_totales:int,places_disponibles:int,utilisateur_id:int} */
    private function tripData(): array
    {
        return ['agence_depart_id' => 1, 'agence_arrivee_id' => 2, 'date_depart' => '2027-01-10 08:00:00', 'date_arrivee' => '2027-01-10 12:00:00', 'places_totales' => 4, 'places_disponibles' => 3, 'utilisateur_id' => 1];
    }
}
