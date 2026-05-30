<?php

declare(strict_types=1);

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user_id(): ?string
{
    return $_SESSION['user_id'] ?? null;
}

function current_user(): ?array
{
    static $user = false;

    if ($user !== false) {
        return $user;
    }

    if (!is_logged_in()) {
        $user = null;
        return null;
    }

    $statement = Database::get()->prepare('SELECT id, firstname, lastname, email, company, plan, email_notifications, created_at FROM users WHERE id = :id LIMIT 1');
    $statement->execute(['id' => current_user_id()]);
    $user = $statement->fetch() ?: null;

    return $user;
}

function login_user(string $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}

function require_auth(): void
{
    if (!is_logged_in()) {
        flash('error', tr('Please log in to continue.', 'Veuillez vous connecter pour continuer.'));
        redirect_to('auth/login.php');
    }
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect_to('dashboard/index.php');
    }
}

function owned_campaign(string $campaignId): ?array
{
    $statement = Database::get()->prepare('SELECT * FROM campaigns WHERE id = :id AND user_id = :user_id LIMIT 1');
    $statement->execute([
        'id' => $campaignId,
        'user_id' => current_user_id(),
    ]);

    return $statement->fetch() ?: null;
}

function generate_invitation_token(): string
{
    return substr(generate_token(24), 0, 32);
}
