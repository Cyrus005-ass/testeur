<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/pdf.php';

if (PHP_SAPI !== 'cli') {
    set_exception_handler(static function (Throwable $exception): void {
        http_response_code(500);

        $title = APP_NAME . ' - Error';
        $message = $exception instanceof RuntimeException
            ? $exception->getMessage()
            : tr('An unexpected error occurred. Please try again.', 'Une erreur inattendue est survenue. Veuillez reessayer.');

        echo '<!DOCTYPE html><html lang="' . e(APP_LOCALE) . '"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . e($title) . '</title><style>body{margin:0;font-family:Geist,system-ui,sans-serif;background:#0b1120;color:#e5e7eb;display:grid;place-items:center;min-height:100vh;padding:24px} .card{max-width:760px;width:100%;background:rgba(15,23,42,.92);border:1px solid rgba(148,163,184,.18);border-radius:24px;padding:32px;box-shadow:0 24px 80px rgba(0,0,0,.35)} h1{margin:0 0 14px;font-size:28px;line-height:1.1} p{margin:0;color:#cbd5e1;line-height:1.7} a{display:inline-flex;margin-top:22px;color:#93c5fd;text-decoration:none;font-weight:600}</style></head><body><main class="card"><h1>' . e(APP_NAME) . '</h1><p>' . e($message) . '</p><a href="' . e(base_url()) . '">' . e(tr('Back to home', 'Retour à l’accueil')) . '</a></main></body></html>';
        exit;
    });
}

$autoload = APP_ROOT . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

start_secure_session();
set_locale_from_request();
