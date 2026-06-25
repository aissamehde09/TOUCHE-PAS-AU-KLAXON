<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;
use RuntimeException;

/** Accède aux utilisateurs synchronisés depuis le système RH. */
final class User extends Model
{
    /** @return array{id:int,nom:string,prenom:string,email:string,telephone:string,password:string,role:string}|null */
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT id, nom, prenom, email, telephone, password, role FROM utilisateurs WHERE email = :email LIMIT 1');
        $statement->execute(['email' => mb_strtolower(trim($email))]);
        $user = $statement->fetch();
        if (!is_array($user)) { return null; }
        return [
            'id' => (int) $user['id'], 'nom' => (string) $user['nom'], 'prenom' => (string) $user['prenom'],
            'email' => (string) $user['email'], 'telephone' => (string) $user['telephone'],
            'password' => (string) $user['password'], 'role' => (string) $user['role'],
        ];
    }

    /** @return list<array{id:int,nom:string,prenom:string,email:string,telephone:string,role:string}> */
    public function all(): array
    {
        $statement = $this->db->query('SELECT id, nom, prenom, email, telephone, role FROM utilisateurs ORDER BY nom, prenom');
        if ($statement === false) { throw new RuntimeException('Lecture des utilisateurs impossible.'); }
        return array_values(array_map(static fn (array $row): array => [
            'id' => (int) $row['id'], 'nom' => (string) $row['nom'], 'prenom' => (string) $row['prenom'],
            'email' => (string) $row['email'], 'telephone' => (string) $row['telephone'], 'role' => (string) $row['role'],
        ], $statement->fetchAll()));
    }
}
