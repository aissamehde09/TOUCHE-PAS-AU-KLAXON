<?php
declare(strict_types=1);
namespace Tests;
use PDO;
use PHPUnit\Framework\TestCase;

/** Prépare une base SQLite isolée pour chaque test de modèle. */
abstract class DatabaseTestCase extends TestCase
{
    protected PDO $db;

    /** Crée le schéma et les données minimales. */
    protected function setUp(): void
    {
        parent::setUp();
        $this->db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $this->db->exec('PRAGMA foreign_keys = ON');
        $this->db->exec('CREATE TABLE utilisateurs (id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT NOT NULL, prenom TEXT NOT NULL, email TEXT NOT NULL UNIQUE, telephone TEXT NOT NULL, password TEXT NOT NULL, role TEXT NOT NULL)');
        $this->db->exec('CREATE TABLE agences (id INTEGER PRIMARY KEY AUTOINCREMENT, ville TEXT NOT NULL UNIQUE)');
        $this->db->exec('CREATE TABLE trajets (id INTEGER PRIMARY KEY AUTOINCREMENT, agence_depart_id INTEGER NOT NULL, agence_arrivee_id INTEGER NOT NULL, date_depart TEXT NOT NULL, date_arrivee TEXT NOT NULL, places_totales INTEGER NOT NULL, places_disponibles INTEGER NOT NULL, utilisateur_id INTEGER NOT NULL, FOREIGN KEY (agence_depart_id) REFERENCES agences(id), FOREIGN KEY (agence_arrivee_id) REFERENCES agences(id), FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id))');
        $this->db->exec("INSERT INTO utilisateurs (nom, prenom, email, telephone, password, role) VALUES ('Martin', 'Alexandre', 'alexandre@example.test', '0612345678', 'hash', 'user')");
        $this->db->exec("INSERT INTO agences (ville) VALUES ('Paris'), ('Lyon'), ('Nantes')");
    }
}
