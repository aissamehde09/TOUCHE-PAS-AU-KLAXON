<?php
declare(strict_types=1);
return [
    'name' => 'Touche Pas Au Klaxon',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL),
    'url' => rtrim((string) ($_ENV['APP_URL'] ?? 'http://localhost:8000'), '/'),
    'session_name' => $_ENV['SESSION_NAME'] ?? 'tpak_session',
];
