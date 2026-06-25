<?php
declare(strict_types=1);
namespace App\Middleware;

/** Contrat des contrôles exécutés avant un contrôleur. */
interface Middleware
{
    /** Autorise la requête ou interrompt son traitement. */
    public function handle(): void;
}
