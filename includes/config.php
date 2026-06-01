<?php

declare(strict_types=1);

if (!function_exists('proofloop_env')) {
    function proofloop_env(string $key, ?string $default = null): ?string
    {
        $value = getenv($key);

        if ($value === false || $value === '') {
            return $default;
        }

        return $value;
    }
}

$projectRoot = realpath(__DIR__ . '/..') ?: dirname(__DIR__);

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Forge');
    define('APP_ENV', proofloop_env('APP_ENV', 'local'));
    define('APP_VERSION', '1.0.0');
    define('APP_TIMEZONE', proofloop_env('APP_TIMEZONE', 'UTC'));
    define('APP_LOCALE', proofloop_env('APP_LOCALE', 'en'));
    define('APP_FALLBACK_LOCALE', 'en');
    define('APP_URL', proofloop_env('APP_URL', ''));
    define('APP_ROOT', $projectRoot);

    define('DB_HOST', proofloop_env('DB_HOST', '127.0.0.1'));
    define('DB_PORT', proofloop_env('DB_PORT', '5432'));
    define('DB_NAME', proofloop_env('DB_NAME', 'proofloop'));
    define('DB_USER', proofloop_env('DB_USER', 'postgres'));
    define('DB_PASS', proofloop_env('DB_PASS', ''));

    define('MAIL_HOST', proofloop_env('MAIL_HOST', 'smtp.gmail.com'));
    define('MAIL_PORT', (int) proofloop_env('MAIL_PORT', '587'));
    define('MAIL_USERNAME', proofloop_env('MAIL_USER', 'your@email.com'));
    define('MAIL_PASSWORD', proofloop_env('MAIL_PASS', 'your_app_password'));
    define('MAIL_FROM', proofloop_env('MAIL_FROM', 'noreply@forge.app'));
    define('MAIL_FROM_NAME', proofloop_env('MAIL_FROM_NAME', APP_NAME));
    define('MAIL_ENCRYPTION', proofloop_env('MAIL_ENCRYPTION', 'tls'));

    define('SESSION_NAME', 'proofloop_session');
    define('SESSION_LIFETIME', (int) proofloop_env('SESSION_LIFETIME', '7200'));
    define('CSRF_LIFETIME', (int) proofloop_env('CSRF_LIFETIME', '3600'));
    define('LINK_EXPIRY_HOURS', (int) proofloop_env('LINK_EXPIRY_HOURS', '24'));
    define('LOGIN_MAX_ATTEMPTS', (int) proofloop_env('LOGIN_MAX_ATTEMPTS', '5'));
    define('LOGIN_DECAY_SECONDS', (int) proofloop_env('LOGIN_DECAY_SECONDS', '900'));
    define('MOCK_AUTH_ENABLED', proofloop_env('MOCK_AUTH_ENABLED', APP_ENV === 'local' ? 'true' : 'false') === 'true');
    define('MOCK_USER_ID', '00000000-0000-0000-0000-000000000001');
    define('MOCK_USER_EMAIL', proofloop_env('MOCK_USER_EMAIL', 'demo@forge.test'));
    define('MOCK_USER_PASSWORD', proofloop_env('MOCK_USER_PASSWORD', 'password123'));

    define('UPLOAD_DIR', APP_ROOT . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
    define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024);
    define('ALLOWED_IMAGE_TYPES', [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ]);
}

if (APP_URL !== '') {
    $appUrlScheme = parse_url(APP_URL, PHP_URL_SCHEME);

    if (!filter_var(APP_URL, FILTER_VALIDATE_URL) || !in_array($appUrlScheme, ['http', 'https'], true)) {
        throw new RuntimeException('APP_URL must be a valid http or https URL.');
    }
}

if (APP_ENV === 'production' && APP_URL === '') {
    throw new RuntimeException('APP_URL must be set when APP_ENV=production.');
}

date_default_timezone_set(APP_TIMEZONE);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0775, true);
}
