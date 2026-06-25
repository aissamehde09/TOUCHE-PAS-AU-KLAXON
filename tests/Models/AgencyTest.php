<?php
declare(strict_types=1);
namespace Tests\Models;
use App\Models\Agency;
use Tests\DatabaseTestCase;

/** Vérifie les écritures liées aux agences. */
final class AgencyTest extends DatabaseTestCase
{
    /** Vérifie la création d'une agence. */
    public function testAgencyCanBeCreated(): void
    {
        $id = (new Agency($this->db))->create('Bordeaux');
        self::assertGreaterThan(0, $id);
        self::assertSame('Bordeaux', $this->db->query("SELECT ville FROM agences WHERE id = $id")->fetchColumn());
    }

    /** Vérifie la suppression d'une agence non utilisée. */
    public function testAgencyCanBeDeleted(): void
    {
        $model = new Agency($this->db);
        $id = $model->create('Bordeaux');
        self::assertTrue($model->delete($id));
        self::assertNull($model->find($id));
    }
}
