<?php
declare(strict_types=1);
use App\Core\Auth;
use App\Core\Csrf;
use function App\Core\e;
/** @var list<array{id:int,ville:string}> $agencies */
/** @var array<string,mixed>|null $trip */
/** @var array<string,string> $errors */
$user = Auth::user();
$editing = isset($trip['id']);
$value = static fn (string $key, string $default = ''): string => e($trip[$key] ?? $default);
$htmlDate = static function (mixed $date): string { if (!$date) { return ''; } return (new DateTimeImmutable((string) $date))->format('Y-m-d\TH:i'); };
?>
<div class="row justify-content-center"><div class="col-xl-9"><div class="card form-card"><div class="card-body p-4 p-lg-5">
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0"><?= $editing ? 'Modifier le trajet' : 'Créer un trajet' ?></h1><a class="btn btn-outline-secondary" href="/">Annuler</a></div>
<?php if ($errors !== []): ?><div class="alert alert-danger"><strong>Le formulaire contient des erreurs.</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form action="<?= $editing ? '/trips/' . e($trip['id']) . '/update' : '/trips' ?>" method="post">
<input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
<fieldset class="mb-4"><legend class="h5">Personne à contacter</legend><div class="row g-3">
    <div class="col-md-6"><label class="form-label" for="prenom">Prénom</label><input class="form-control" id="prenom" value="<?= e($user['prenom'] ?? '') ?>" readonly></div>
    <div class="col-md-6"><label class="form-label" for="nom">Nom</label><input class="form-control" id="nom" value="<?= e($user['nom'] ?? '') ?>" readonly></div>
    <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" id="email" value="<?= e($user['email'] ?? '') ?>" readonly></div>
    <div class="col-md-6"><label class="form-label" for="telephone">Téléphone</label><input class="form-control" id="telephone" value="<?= e($user['telephone'] ?? '') ?>" readonly></div>
</div></fieldset>
<fieldset><legend class="h5">Itinéraire</legend><div class="row g-3">
    <div class="col-md-6"><label class="form-label required" for="agence_depart_id">Agence de départ</label><select class="form-select" id="agence_depart_id" name="agence_depart_id" required><option value="">Sélectionner</option><?php foreach ($agencies as $agency): ?><option value="<?= e($agency['id']) ?>" <?= (string) ($trip['agence_depart_id'] ?? '') === (string) $agency['id'] ? 'selected' : '' ?>><?= e($agency['ville']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label required" for="agence_arrivee_id">Agence d’arrivée</label><select class="form-select" id="agence_arrivee_id" name="agence_arrivee_id" required><option value="">Sélectionner</option><?php foreach ($agencies as $agency): ?><option value="<?= e($agency['id']) ?>" <?= (string) ($trip['agence_arrivee_id'] ?? '') === (string) $agency['id'] ? 'selected' : '' ?>><?= e($agency['ville']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label required" for="date_depart">Départ</label><input class="form-control" type="datetime-local" id="date_depart" name="date_depart" value="<?= e($htmlDate($trip['date_depart'] ?? null)) ?>" required></div>
    <div class="col-md-6"><label class="form-label required" for="date_arrivee">Arrivée</label><input class="form-control" type="datetime-local" id="date_arrivee" name="date_arrivee" value="<?= e($htmlDate($trip['date_arrivee'] ?? null)) ?>" required></div>
    <div class="col-md-6"><label class="form-label required" for="places_totales">Places totales</label><input class="form-control" type="number" min="1" max="99" id="places_totales" name="places_totales" value="<?= $value('places_totales', '4') ?>" required></div>
    <div class="col-md-6"><label class="form-label required" for="places_disponibles">Places disponibles</label><input class="form-control" type="number" min="0" max="99" id="places_disponibles" name="places_disponibles" value="<?= $value('places_disponibles', '3') ?>" required></div>
    <div class="col-12 mt-4"><button class="btn btn-primary" type="submit"><?= $editing ? 'Enregistrer les modifications' : 'Créer le trajet' ?></button></div>
</div></fieldset></form></div></div></div></div>
