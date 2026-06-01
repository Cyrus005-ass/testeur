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

function mock_auth_enabled(): bool
{
    return MOCK_AUTH_ENABLED && APP_ENV !== 'production';
}

function is_mock_user(): bool
{
    return mock_auth_enabled() && current_user_id() === MOCK_USER_ID;
}

function mock_user(): array
{
    return [
        'id' => MOCK_USER_ID,
        'firstname' => 'Demo',
        'lastname' => 'Owner',
        'email' => MOCK_USER_EMAIL,
        'company' => 'Forge Demo Studio',
        'plan' => 'free',
        'email_notifications' => true,
        'created_at' => date('Y-m-d H:i:sP', strtotime('-14 days')),
    ];
}

function mock_campaigns(): array
{
    return [
        [
            'id' => 'mock-campaign-spring',
            'user_id' => MOCK_USER_ID,
            'name' => tr('Spring launch review', 'Revue lancement printemps'),
            'description' => tr('Landing page, onboarding, and checkout review before public release.', 'Revue landing page, onboarding et paiement avant sortie publique.'),
            'demo_url' => 'https://example.com/demo',
            'cover_image' => null,
            'link_expiration_hours' => 48,
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:sP', strtotime('-2 days')),
            'updated_at' => date('Y-m-d H:i:sP', strtotime('-1 day')),
            'feedback_count' => 3,
            'active_links' => 2,
            'average_rating' => 4.7,
        ],
        [
            'id' => 'mock-campaign-mobile',
            'user_id' => MOCK_USER_ID,
            'name' => tr('Mobile beta feedback', 'Retours beta mobile'),
            'description' => tr('Focused review for navigation clarity, missing states, and tester confidence.', 'Revue ciblee sur la navigation, les etats manquants et la confiance testeur.'),
            'demo_url' => 'https://example.com/mobile',
            'cover_image' => null,
            'link_expiration_hours' => 72,
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:sP', strtotime('-6 days')),
            'updated_at' => date('Y-m-d H:i:sP', strtotime('-4 days')),
            'feedback_count' => 2,
            'active_links' => 1,
            'average_rating' => 4.2,
        ],
    ];
}

function mock_campaign(?string $campaignId): ?array
{
    foreach (mock_campaigns() as $campaign) {
        if ($campaign['id'] === $campaignId) {
            return $campaign;
        }
    }

    return null;
}

function mock_invitations(?string $campaignId = null): array
{
    $rows = [
        ['id' => 'mock-invite-1', 'campaign_id' => 'mock-campaign-spring', 'token' => 'mock-spring-active', 'expires_at' => date('Y-m-d H:i:sP', strtotime('+20 hours')), 'used' => false, 'used_at' => null, 'tester_email' => null, 'created_at' => date('Y-m-d H:i:sP', strtotime('-8 hours'))],
        ['id' => 'mock-invite-2', 'campaign_id' => 'mock-campaign-spring', 'token' => 'mock-spring-used', 'expires_at' => date('Y-m-d H:i:sP', strtotime('+12 hours')), 'used' => true, 'used_at' => date('Y-m-d H:i:sP', strtotime('-2 hours')), 'tester_email' => 'tester.one@example.com', 'created_at' => date('Y-m-d H:i:sP', strtotime('-1 day'))],
        ['id' => 'mock-invite-3', 'campaign_id' => 'mock-campaign-mobile', 'token' => 'mock-mobile-active', 'expires_at' => date('Y-m-d H:i:sP', strtotime('+2 days')), 'used' => false, 'used_at' => null, 'tester_email' => null, 'created_at' => date('Y-m-d H:i:sP', strtotime('-3 days'))],
    ];

    if ($campaignId === null) {
        return $rows;
    }

    return array_values(array_filter($rows, static fn (array $row): bool => $row['campaign_id'] === $campaignId));
}

function mock_feedbacks(?string $campaignId = null): array
{
    $rows = [
        ['id' => 'mock-feedback-1', 'invitation_id' => 'mock-invite-2', 'campaign_id' => 'mock-campaign-spring', 'campaign_name' => tr('Spring launch review', 'Revue lancement printemps'), 'firstname' => 'Amina', 'lastname' => 'Diallo', 'email' => 'amina@example.com', 'overall_feedback' => tr('The main value is clear. The onboarding needs one shorter step before asking for account details.', 'La valeur principale est claire. L onboarding doit avoir une etape plus courte avant la creation de compte.'), 'missing_features' => tr('A visible progress indicator during setup.', 'Un indicateur de progression visible pendant la configuration.'), 'improvements' => tr('Make the first CTA more direct and repeat the demo link after submission.', 'Rendre le premier CTA plus direct et repeter le lien demo apres soumission.'), 'rating' => 5, 'submitted_at' => date('Y-m-d H:i:sP', strtotime('-2 hours'))],
        ['id' => 'mock-feedback-2', 'invitation_id' => 'mock-invite-4', 'campaign_id' => 'mock-campaign-spring', 'campaign_name' => tr('Spring launch review', 'Revue lancement printemps'), 'firstname' => 'Noah', 'lastname' => 'Martin', 'email' => 'noah@example.com', 'overall_feedback' => tr('The report export is useful for client follow-up. I would add a stronger summary at the top.', 'L export rapport est utile pour le suivi client. J ajouterais un resume plus fort en haut.'), 'missing_features' => tr('Export filters by rating.', 'Filtres d export par note.'), 'improvements' => tr('Group repeated feedback by topic.', 'Regrouper les retours repetes par theme.'), 'rating' => 4, 'submitted_at' => date('Y-m-d H:i:sP', strtotime('-1 day'))],
        ['id' => 'mock-feedback-3', 'invitation_id' => 'mock-invite-5', 'campaign_id' => 'mock-campaign-mobile', 'campaign_name' => tr('Mobile beta feedback', 'Retours beta mobile'), 'firstname' => 'Sarah', 'lastname' => 'Kouassi', 'email' => 'sarah@example.com', 'overall_feedback' => tr('The mobile navigation is simple, but the empty states need more guidance.', 'La navigation mobile est simple, mais les etats vides doivent mieux guider.'), 'missing_features' => tr('Offline state and retry button.', 'Etat hors ligne et bouton reessayer.'), 'improvements' => tr('Use clearer labels on the feedback archive.', 'Utiliser des libelles plus clairs sur l archive des retours.'), 'rating' => 4, 'submitted_at' => date('Y-m-d H:i:sP', strtotime('-3 days'))],
    ];

    if ($campaignId === null) {
        return $rows;
    }

    return array_values(array_filter($rows, static fn (array $row): bool => $row['campaign_id'] === $campaignId));
}

function mock_stats(): array
{
    return [
        'active_campaigns' => 2,
        'total_campaigns' => count(mock_campaigns()),
        'total_feedbacks' => count(mock_feedbacks()),
        'active_links' => 3,
    ];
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

    if (is_mock_user()) {
        $user = mock_user();
        return $user;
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

function client_ip_address(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function login_rate_key(string $email): string
{
    return hash('sha256', strtolower(trim($email)) . '|' . client_ip_address());
}

function prune_login_rate_limits(): void
{
    $now = time();

    foreach ($_SESSION['login_rate'] ?? [] as $key => $state) {
        if (($state['reset_at'] ?? 0) <= $now) {
            unset($_SESSION['login_rate'][$key]);
        }
    }
}

function is_login_rate_limited(string $email): bool
{
    prune_login_rate_limits();

    $state = $_SESSION['login_rate'][login_rate_key($email)] ?? null;

    return is_array($state) && (int) ($state['attempts'] ?? 0) >= LOGIN_MAX_ATTEMPTS;
}

function record_failed_login(string $email): void
{
    prune_login_rate_limits();

    $key = login_rate_key($email);
    $state = $_SESSION['login_rate'][$key] ?? [
        'attempts' => 0,
        'reset_at' => time() + LOGIN_DECAY_SECONDS,
    ];

    $state['attempts'] = (int) ($state['attempts'] ?? 0) + 1;
    $state['reset_at'] = (int) ($state['reset_at'] ?? (time() + LOGIN_DECAY_SECONDS));
    $_SESSION['login_rate'][$key] = $state;
}

function clear_login_rate_limit(string $email): void
{
    unset($_SESSION['login_rate'][login_rate_key($email)]);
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
    if (is_mock_user()) {
        return mock_campaign($campaignId);
    }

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
