<?php
declare(strict_types=1);
use App\Core\Auth;
use App\Core\Csrf;
use function App\Core\e;
/** @var list<array<string,mixed>> $trips */
$user = Auth::user();
?>
<section class="hero-panel rounded-4 p-4 mb-4">
    <h1 class="h2 mb-2">Trajets proposés</h1>
    <p class="mb-0 text-secondary"><?= $user === null ? 'Connectez-vous pour consulter les coordonnées des conducteurs et proposer un trajet.' : 'Retrouvez les prochains trajets disposant encore de places.' ?></p>
</section>
<?php if ($trips === []): ?>
    <div class="alert alert-info">Aucun trajet disponible pour le moment.</div>
<?php else: ?>
<div class="table-responsive rounded-4 overflow-hidden border">
    <table class="table table-striped table-hover table-app mb-0">
        <thead><tr><th>Départ</th><th>Date</th><th>Heure</th><th>Destination</th><th>Date</th><th>Heure</th><th class="text-center">Places</th><?php if ($user !== null): ?><th class="text-end">Actions</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($trips as $trip): $departure = new DateTimeImmutable((string) $trip['date_depart']); $arrival = new DateTimeImmutable((string) $trip['date_arrivee']); ?>
            <tr>
                <td class="fw-semibold"><?= e($trip['ville_depart']) ?></td><td><?= e($departure->format('d/m/Y')) ?></td><td><?= e($departure->format('H:i')) ?></td>
                <td class="fw-semibold"><?= e($trip['ville_arrivee']) ?></td><td><?= e($arrival->format('d/m/Y')) ?></td><td><?= e($arrival->format('H:i')) ?></td>
                <td class="text-center"><span class="badge text-bg-success"><?= e($trip['places_disponibles']) ?></span></td>
                <?php if ($user !== null): ?>
                <td class="text-end action-group">
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#tripModal<?= e($trip['id']) ?>" aria-label="Détails du trajet"><i class="bi bi-eye"></i></button>
                    <?php if ((int) $trip['utilisateur_id'] === (int) $user['id']): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="/trips/<?= e($trip['id']) ?>/edit" aria-label="Modifier"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" action="/trips/<?= e($trip['id']) ?>/delete" method="post" onsubmit="return confirm('Supprimer définitivement ce trajet ?')"><input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>"><button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Supprimer"><i class="bi bi-trash"></i></button></form>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if ($user !== null): foreach ($trips as $trip): ?>
<div class="modal fade" id="tripModal<?= e($trip['id']) ?>" tabindex="-1" aria-labelledby="tripModalLabel<?= e($trip['id']) ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5" id="tripModalLabel<?= e($trip['id']) ?>">Détails du trajet</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div><div class="modal-body">
        <dl class="row mb-0"><dt class="col-sm-4">Conducteur</dt><dd class="col-sm-8"><?= e($trip['prenom'] . ' ' . $trip['nom']) ?></dd><dt class="col-sm-4">Téléphone</dt><dd class="col-sm-8"><a href="tel:<?= e($trip['telephone']) ?>"><?= e($trip['telephone']) ?></a></dd><dt class="col-sm-4">Email</dt><dd class="col-sm-8"><a href="mailto:<?= e($trip['email']) ?>"><?= e($trip['email']) ?></a></dd><dt class="col-sm-4">Places totales</dt><dd class="col-sm-8"><?= e($trip['places_totales']) ?></dd></dl>
    </div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button></div></div></div>
</div>
<?php endforeach; endif; endif; ?>
