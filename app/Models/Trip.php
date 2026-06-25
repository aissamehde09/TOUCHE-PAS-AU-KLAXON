<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;
use RuntimeException;

/** Gère les trajets et leurs règles de persistance. */
final class Trip extends Model
{
    private const SELECT_WITH_RELATIONS = <<<'SQL'
        SELECT t.id, t.agence_depart_id, t.agence_arrivee_id, t.date_depart, t.date_arrivee,
               t.places_totales, t.places_disponibles, t.utilisateur_id,
               dep.ville AS ville_depart, arr.ville AS ville_arrivee,
               u.nom, u.prenom, u.email, u.telephone
        FROM trajets t
        INNER JOIN agences dep ON dep.id = t.agence_depart_id
        INNER JOIN agences arr ON arr.id = t.agence_arrivee_id
        INNER JOIN utilisateurs u ON u.id = t.utilisateur_id
        SQL;

    /** @return list<array<string,mixed>> */
    public function futureAvailable(): array
    {
        $statement = $this->db->query(self::SELECT_WITH_RELATIONS . ' WHERE t.date_depart > CURRENT_TIMESTAMP AND t.places_disponibles > 0 ORDER BY t.date_depart ASC');
        if ($statement === false) { throw new RuntimeException('Lecture des trajets impossible.'); }
        /** @var list<array<string,mixed>> $trips */
        $trips = $statement->fetchAll();
        return $trips;
    }

    /** @return list<array<string,mixed>> */
    public function all(): array
    {
        $statement = $this->db->query(self::SELECT_WITH_RELATIONS . ' ORDER BY t.date_depart DESC');
        if ($statement === false) { throw new RuntimeException('Lecture des trajets impossible.'); }
        /** @var list<array<string,mixed>> $trips */
        $trips = $statement->fetchAll();
        return $trips;
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(self::SELECT_WITH_RELATIONS . ' WHERE t.id = :id');
        $statement->execute(['id' => $id]);
        $trip = $statement->fetch();
        return is_array($trip) ? $trip : null;
    }

    /** @param array{agence_depart_id:int,agence_arrivee_id:int,date_depart:string,date_arrivee:string,places_totales:int,places_disponibles:int,utilisateur_id:int} $data */
    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO trajets (agence_depart_id, agence_arrivee_id, date_depart, date_arrivee, places_totales, places_disponibles, utilisateur_id) VALUES (:agence_depart_id, :agence_arrivee_id, :date_depart, :date_arrivee, :places_totales, :places_disponibles, :utilisateur_id)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    /** @param array{agence_depart_id:int,agence_arrivee_id:int,date_depart:string,date_arrivee:string,places_totales:int,places_disponibles:int} $data */
    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare('UPDATE trajets SET agence_depart_id = :agence_depart_id, agence_arrivee_id = :agence_arrivee_id, date_depart = :date_depart, date_arrivee = :date_arrivee, places_totales = :places_totales, places_disponibles = :places_disponibles WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        return $statement->rowCount() > 0;
    }

    /** Supprime un trajet par identifiant. */
    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM trajets WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }
}
