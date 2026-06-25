<?php
declare(strict_types=1);
namespace App\Core;
use PDO;

/** Base commune des modèles reposant sur PDO. */
abstract class Model
{
    protected PDO $db;

    /** Initialise le modèle avec la connexion fournie ou celle de l'application. */
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }
}
