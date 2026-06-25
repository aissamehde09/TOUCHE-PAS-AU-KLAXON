<?php
declare(strict_types=1);
use App\Core\Csrf;
use function App\Core\e;
/** @var list<array<string,mixed>> $trips */
?>
<h1 class="h2 mb-4">Tous les trajets</h1>
<?php if ($trips === []): ?><div class="alert alert-info">Aucun trajet enregistré.</div><?php else: ?>
<div class="table-responsive rounded-4 overflow-hidden border"><table class="table table-striped table-app mb-0"><thead><tr><th>Départ</th><th>Arrivée</th><th>Date de départ</th><th>Conducteur</th><th>Places</th><th class="text-end">Action</th></tr></thead><tbody>
<?php foreach ($trips as $trip): ?><tr><td><?= e($trip['ville_depart']) ?></td><td><?= e($trip['ville_arrivee']) ?></td><td><?= e((new DateTimeImmutable((string) $trip['date_depart']))->format('d/m/Y H:i')) ?></td><td><?= e($trip['prenom'] . ' ' . $trip['nom']) ?></td><td><?= e($trip['places_disponibles'] . ' / ' . $trip['places_totales']) ?></td><td class="text-end"><form method="post" action="/admin/trips/<?= e($trip['id']) ?>/delete" onsubmit="return confirm('Supprimer définitivement ce trajet ?')"><input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i> Supprimer</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
