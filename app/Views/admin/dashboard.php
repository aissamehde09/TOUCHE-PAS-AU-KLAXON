<?php
declare(strict_types=1);
use function App\Core\e;
/** @var int $userCount */
/** @var int $agencyCount */
/** @var int $tripCount */
?>
<h1 class="h2 mb-4">Tableau de bord</h1><div class="row g-4">
<?php foreach ([['Utilisateurs',$userCount,'bi-people','/admin/users'],['Agences',$agencyCount,'bi-buildings','/admin/agencies'],['Trajets',$tripCount,'bi-car-front','/admin/trips']] as [$label,$count,$icon,$link]): ?>
<div class="col-md-4"><a class="text-decoration-none" href="<?= e($link) ?>"><div class="card metric-card h-100"><div class="card-body p-4"><i class="bi <?= e($icon) ?> fs-2 text-primary"></i><div class="display-5 fw-bold mt-3"><?= e($count) ?></div><div class="text-secondary"><?= e($label) ?></div></div></div></a></div>
<?php endforeach; ?></div>
