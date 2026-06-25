<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;
use PDOException;
use RuntimeException;

/** Gère le référentiel des agences. */
final class Agency extends Model
{
    /** @return list<array{id:int,ville:string}> */
    public function all(): array
    {
        $statement = $this->db->query('SELECT id, ville FROM agences ORDER BY ville');
        if ($statement === false) { throw new RuntimeException('Lecture des agences impossible.'); }
        return array_values(array_map(
            static fn (array $row): array => ['id' => (int) $row['id'], 'ville' => (string) $row['ville']],
            $statement->fetchAll()
        ));
    }

    /** @return array{id:int,ville:string}|null */
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, ville FROM agences WHERE id = :id');
        $statement->execute(['id' => $id]);
        $agency = $statement->fetch();
        return is_array($agency) ? ['id' => (int) $agency['id'], 'ville' => (string) $agency['ville']] : null;
    }

    /** Crée une agence et retourne son identifiant. */
    public function create(string $city): int
    {
        $statement = $this->db->prepare('INSERT INTO agences (ville) VALUES (:ville)');
        $statement->execute(['ville' => trim($city)]);
        return (int) $this->db->lastInsertId();
    }

    /** Modifie le nom d'une agence. */
    public function update(int $id, string $city): bool
    {
        $statement = $this->db->prepare('UPDATE agences SET ville = :ville WHERE id = :id');
        $statement->execute(['id' => $id, 'ville' => trim($city)]);
        return $statement->rowCount() > 0;
    }

    /** Supprime une agence non utilisée par un trajet. */
    public function delete(int $id): bool
    {
        try {
            $statement = $this->db->prepare('DELETE FROM agences WHERE id = :id');
            $statement->execute(['id' => $id]);
            return $statement->rowCount() > 0;
        } catch (PDOException $exception) {
            if ((string) $exception->getCode() === '23000') { return false; }
            throw $exception;
        }
    }
}
