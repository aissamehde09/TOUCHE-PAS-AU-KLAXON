<?php
declare(strict_types=1);
namespace App\Core;

/** Échappe une valeur destinée à être affichée en HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
