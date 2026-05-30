<?php

declare(strict_types=1);

function supported_locales(): array
{
    return ['en', 'fr'];
}

function app_locale(): string
{
    return $_SESSION['locale'] ?? APP_LOCALE;
}

function set_locale_from_request(): void
{
    if (isset($_GET['lang']) && in_array($_GET['lang'], supported_locales(), true)) {
        $_SESSION['locale'] = $_GET['lang'];
    }

    if (!in_array(app_locale(), supported_locales(), true)) {
        $_SESSION['locale'] = APP_FALLBACK_LOCALE;
    }
}

function tr(string $english, string $french): string
{
    return app_locale() === 'fr' ? $french : $english;
}

function locale_switch_url(string $locale): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($uri);
    $path = $parts['path'] ?? '/';
    parse_str($parts['query'] ?? '', $query);
    $query['lang'] = $locale;

    return $path . '?' . http_build_query($query);
}

function locale_label(string $locale): string
{
    return strtoupper($locale);
}
