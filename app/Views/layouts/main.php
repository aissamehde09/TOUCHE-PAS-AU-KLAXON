<?php
declare(strict_types=1);
use App\Core\Auth;
use App\Core\Csrf;
use function App\Core\e;
/** @var string $content */
/** @var string|null $title */
/** @var array{id:int,nom:string,prenom:string,email:string,telephone:string,role:string}|null $currentUser */
/** @var array<string,string> $flashMessages */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Covoiturage inter-agences Touche Pas Au Klaxon">
    <title><?= e(($title ?? 'Accueil') . ' - Touche Pas Au Klaxon') ?></title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
    <link href="/assets/css/theme.css" rel="stylesheet">
</head>
<body>
<header class="container py-3">
    <nav class="navbar navbar-expand-lg bg-white px-3 app-navbar" aria-label="Navigation principale">
        <a class="navbar-brand brand-mark" href="<?= Auth::isAdmin() ? '/admin' : '/' ?>">Touche Pas Au Klaxon</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Ouvrir la navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2 py-2 py-lg-0">
                <?php if ($currentUser === null): ?>
                    <a class="btn btn-dark" href="/login"><i class="bi bi-box-arrow-in-right me-1"></i> Connexion</a>
                <?php elseif (Auth::isAdmin()): ?>
                    <a class="nav-link" href="/admin/users">Utilisateurs</a>
                    <a class="nav-link" href="/admin/agencies">Agences</a>
                    <a class="nav-link" href="/admin/trips">Trajets</a>
                    <span class="navbar-text px-lg-2">Bonjour <?= e($currentUser['prenom'] . ' ' . $currentUser['nom']) ?></span>
                    <form action="/logout" method="post"><input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>"><button class="btn btn-dark" type="submit">Déconnexion</button></form>
                <?php else: ?>
                    <a class="btn btn-primary" href="/trips/create"><i class="bi bi-plus-lg me-1"></i> Créer un trajet</a>
                    <span class="navbar-text px-lg-2">Bonjour <?= e($currentUser['prenom'] . ' ' . $currentUser['nom']) ?></span>
                    <form action="/logout" method="post"><input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>"><button class="btn btn-dark" type="submit">Déconnexion</button></form>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4 site-main">
    <?php foreach ($flashMessages as $type => $message): ?>
        <div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="alert"><?= e($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<footer class="container py-4 text-center text-secondary border-top">&copy; <?= date('Y') ?> - Touche Pas Au Klaxon</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
