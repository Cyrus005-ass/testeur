<?php

declare(strict_types=1);

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }

    return (string) ($_SERVER['SERVER_PORT'] ?? '') === '443';
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function app_base_path(): string
{
    if (APP_URL !== '') {
        return (string) parse_url(APP_URL, PHP_URL_PATH);
    }

    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    $root = realpath(APP_ROOT);

    if ($documentRoot && $root && str_starts_with(str_replace('\\', '/', $root), str_replace('\\', '/', $documentRoot))) {
        $relative = substr(str_replace('\\', '/', $root), strlen(str_replace('\\', '/', $documentRoot)));
        return $relative ? str_replace('\\', '/', $relative) : '';
    }

    return '';
}

function base_url(string $path = ''): string
{
    static $base;

    if ($base === null) {
        if (APP_URL !== '') {
            $base = rtrim(APP_URL, '/');
        } else {
            $scheme = is_https() ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $base = rtrim($scheme . '://' . $host . app_base_path(), '/');
        }
    }

    if ($path === '') {
        return $base;
    }

    return $base . '/' . ltrim($path, '/');
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string
{
    return base_url('uploads/' . ltrim($path, '/'));
}

function redirect_to(string $path): never
{
    header('Location: ' . (preg_match('/^https?:\/\//i', $path) ? $path : base_url($path)));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pull_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function generate_token(int $bytes = 32): string
{
    return bin2hex(random_bytes($bytes));
}

function csrf_token(string $context = 'default'): string
{
    if (!isset($_SESSION['csrf'][$context])) {
        $_SESSION['csrf'][$context] = generate_token(16);
    }

    return $_SESSION['csrf'][$context];
}

function csrf_field(string $context = 'default'): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token($context)) . '">';
}

function verify_csrf(?string $token, string $context = 'default'): bool
{
    $stored = $_SESSION['csrf'][$context] ?? null;
    unset($_SESSION['csrf'][$context]);

    return $stored !== null && $token !== null && hash_equals($stored, $token);
}

function sanitize_text(?string $value): string
{
    return trim((string) $value);
}

function sanitize_textarea(?string $value): string
{
    $value = trim((string) $value);
    return preg_replace('/\r\n?|\n/', PHP_EOL, $value) ?? $value;
}

function validate_email_address(?string $value): bool
{
    return filter_var((string) $value, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_http_url(?string $value): bool
{
    $url = trim((string) $value);

    if ($url === '') {
        return true;
    }

    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    $host = parse_url($url, PHP_URL_HOST);

    return in_array($scheme, ['http', 'https'], true) && is_string($host) && $host !== '';
}

function store_uploaded_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    if (($file['size'] ?? 0) > UPLOAD_MAX_SIZE) {
        throw new RuntimeException('Image exceeds maximum size.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        throw new RuntimeException('Unsupported image format.');
    }

    $fileName = 'cover-' . date('YmdHis') . '-' . substr(generate_token(8), 0, 10) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    $target = UPLOAD_DIR . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Unable to store image.');
    }

    return $fileName;
}

function active_class(string $current, string $expected): string
{
    return $current === $expected ? 'active' : '';
}

function format_datetime(?string $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return app_locale() === 'fr'
        ? date('d/m/Y H:i', strtotime($value))
        : date('Y-m-d H:i', strtotime($value));
}

function invitation_status(array $invitation): string
{
    if (!empty($invitation['used'])) {
        return tr('Used', 'Utilise');
    }

    if (strtotime((string) $invitation['expires_at']) < time()) {
        return tr('Expired', 'Expire');
    }

    return tr('Active', 'Actif');
}
