<?php
declare(strict_types=1);
namespace App\Core;
use RuntimeException;

/** Rend une vue dans le layout principal. */
final class View
{
    /** @param array<string,mixed> $data */
    public static function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        $root = dirname(__DIR__) . '/Views/';
        $viewFile = $root . $view . '.php';
        $layoutFile = $root . $layout . '.php';
        if (!is_file($viewFile) || !is_file($layoutFile)) { throw new RuntimeException('Vue introuvable.'); }
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();
        $currentUser = Auth::user();
        $flashMessages = Session::consumeFlash();
        require $layoutFile;
    }
}
