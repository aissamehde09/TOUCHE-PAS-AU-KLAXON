<?php
declare(strict_types=1);
use App\Core\Csrf;
use function App\Core\e;
?>
<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card form-card"><div class="card-body p-4 p-lg-5">
    <h1 class="h3 mb-4">Connexion</h1>
    <form action="/login" method="post">
        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
        <div class="mb-3"><label class="form-label required" for="email">Adresse email</label><input class="form-control" type="email" id="email" name="email" autocomplete="email" required autofocus></div>
        <div class="mb-4"><label class="form-label required" for="password">Mot de passe</label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div>
        <button class="btn btn-primary w-100" type="submit">Se connecter</button>
    </form>
</div></div></div></div>
