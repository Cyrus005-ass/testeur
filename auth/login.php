<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_guest();

$errors = [];
$notice = pull_flash();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? '', 'login')) {
        $errors[] = tr('Your session expired. Please try again.', 'Votre session a expiré. Veuillez réessayer.');
    }

    $email = sanitize_text($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!validate_email_address($email)) {
        $errors[] = tr('Please provide a valid email address.', 'Veuillez fournir une adresse email valide.');
    }
    if ($password === '') {
        $errors[] = tr('Password is required.', 'Le mot de passe est obligatoire.');
    }
    if (!$errors && is_login_rate_limited($email)) {
        $errors[] = tr('Too many login attempts. Please wait before trying again.', 'Trop de tentatives de connexion. Veuillez patienter avant de réessayer.');
    }

    if (!$errors) {
        if (mock_auth_enabled() && hash_equals(strtolower(MOCK_USER_EMAIL), strtolower($email)) && hash_equals(MOCK_USER_PASSWORD, $password)) {
            clear_login_rate_limit($email);
            login_user(MOCK_USER_ID);
            flash('success', tr('Demo account loaded.', 'Compte demo charge.'));
            redirect_to('dashboard/index.php');
        }

        try {
            $db = Database::get();
            $statement = $db->prepare('SELECT id, password_hash FROM users WHERE email = :email LIMIT 1');
            $statement->execute(['email' => $email]);
            $user = $statement->fetch();
        } catch (RuntimeException $exception) {
            $user = null;

            if (mock_auth_enabled()) {
                $errors[] = tr('Database is unavailable. Use the demo account shown above.', 'La base est indisponible. Utilisez le compte demo affiche ci-dessus.');
            } else {
                throw $exception;
            }
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            clear_login_rate_limit($email);
            login_user($user['id']);
            flash('success', tr('Welcome back.', 'Bon retour.'));
            redirect_to('dashboard/index.php');
        }

        if (!$errors) {
            record_failed_login($email);
            $errors[] = tr('Incorrect email or password.', 'Email ou mot de passe incorrect.');
        }
    }
}

$pageTitle = tr('Log in', 'Connexion');
$pageDescription = tr('Log in to Forge.', 'Connexion à Forge.');
$bodyClass = 'auth-fixed-page auth-nav-page';
include __DIR__ . '/../templates/header.php';
$flash = $errors ? ['type' => 'error', 'message' => implode(' ', $errors)] : ($notice ?? ['type' => '', 'message' => '']);
?>

<?php include __DIR__ . '/../templates/auth-nav.php'; ?>

<div class="auth-shell">
  <div class="container-sm">
    <div class="auth-panel" style="max-width:560px; margin:0 auto;">
      <div class="eyebrow"><?= tr('Secure sign in', 'Connexion sécurisée') ?></div>
      <h1 style="margin-top:16px;"><?= tr('Welcome back to Forge', 'Bon retour sur Forge') ?></h1>
      <p style="margin-top:12px;"><?= tr('Access your campaigns, secure links, tester submissions, and PDF reports.', 'Retrouvez vos campagnes, liens sécurisés, retours testeurs et rapports PDF.') ?></p>
      <?php if (mock_auth_enabled()): ?>
        <div class="alert alert-success" style="margin-top:18px; margin-bottom:0;">
          <?= tr('Demo login:', 'Connexion demo :') ?> <strong><?= e(MOCK_USER_EMAIL) ?></strong> / <strong><?= e(MOCK_USER_PASSWORD) ?></strong>
        </div>
      <?php endif; ?>
      <?php include __DIR__ . '/../templates/flash.php'; ?>
      <form method="post" class="form-grid" style="margin-top:22px;">
        <?= csrf_field('login') ?>
        <label class="form-group">
          <span class="form-label"><?= tr('Email', 'Email') ?></span>
          <input class="form-input" type="email" name="email" value="<?= old('email') ?>" required>
        </label>
        <label class="form-group">
          <span class="form-label"><?= tr('Password', 'Mot de passe') ?></span>
          <input class="form-input" type="password" name="password" required>
        </label>
        <button class="btn btn-primary btn-block" type="submit"><?= tr('Log in', 'Connexion') ?></button>
      </form>
      <div class="auth-footnote">
        <?= tr('Need an account?', 'Besoin d’un compte ?') ?> <a href="<?= base_url('auth/register.php') ?>" style="color:var(--brand-700); font-weight:700;"><?= tr('Create one', 'Créer un compte') ?></a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
