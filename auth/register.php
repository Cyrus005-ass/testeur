<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_guest();

$errors = [];
$notice = pull_flash();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? '', 'register')) {
        $errors[] = tr('Your session expired. Please try again.', 'Votre session a expiré. Veuillez réessayer.');
    }

    $firstname = sanitize_text($_POST['firstname'] ?? '');
    $lastname = sanitize_text($_POST['lastname'] ?? '');
    $email = sanitize_text($_POST['email'] ?? '');
    $company = sanitize_text($_POST['company'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
        $errors[] = tr('Please complete all required fields.', 'Veuillez remplir tous les champs obligatoires.');
    }
    if (!validate_email_address($email)) {
        $errors[] = tr('Please provide a valid email address.', 'Veuillez fournir une adresse email valide.');
    }
    if (strlen($password) < 8) {
        $errors[] = tr('Password must contain at least 8 characters.', 'Le mot de passe doit contenir au moins 8 caractères.');
    }
    if ($password !== $confirm) {
        $errors[] = tr('Passwords do not match.', 'Les mots de passe ne correspondent pas.');
    }

    if (!$errors) {
        if (mock_auth_enabled()) {
            flash('success', tr('Use the demo account to explore the local workspace.', 'Utilisez le compte demo pour explorer l espace local.'));
            redirect_to('auth/login.php');
        }

        $db = Database::get();
        $check = $db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $errors[] = tr('An account already exists with this email.', 'Un compte existe déjà avec cet email.');
        } else {
            $insert = $db->prepare('INSERT INTO users (firstname, lastname, email, password_hash, company) VALUES (:firstname, :lastname, :email, :password_hash, :company) RETURNING id');
            $insert->execute([
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                'company' => $company !== '' ? $company : null,
            ]);
            $user = $insert->fetch();
            login_user($user['id']);
            flash('success', tr('Welcome to Forge. Your account is ready.', 'Bienvenue sur Forge. Votre compte est prêt.'));
            redirect_to('dashboard/index.php');
        }
    }
}

$pageTitle = tr('Create account', 'Créer un compte');
$pageDescription = tr('Create a Forge account.', 'Créer un compte Forge.');
$bodyClass = 'auth-fixed-page auth-nav-page';
include __DIR__ . '/../templates/header.php';
$flash = $errors ? ['type' => 'error', 'message' => implode(' ', $errors)] : ($notice ?? ['type' => '', 'message' => '']);
?>

<?php include __DIR__ . '/../templates/auth-nav.php'; ?>

<div class="auth-shell">
  <div class="container">
    <div class="auth-grid">
      <aside class="auth-aside">
        <span class="eyebrow"><?= tr('Structured review platform', 'Plateforme de revue structurée') ?></span>
        <h1 style="margin-top:18px;"><?= tr('Collect clearer feedback. Deliver cleaner reports.', 'Collectez des retours plus clairs. Livrez des rapports plus propres.') ?></h1>
        <p style="margin-top:18px;"><?= tr('Forge gives every product review a calm, structured flow with secure links, focused forms, and polished PDF exports.', 'Forge donne à chaque revue produit un parcours clair avec liens sécurisés, formulaires ciblés et exports PDF soignés.') ?></p>
        <ul class="clean-list" style="margin-top:26px;">
          <li><span>+</span><span><?= tr('Secure links with automatic expiry', 'Liens sécurisés avec expiration automatique') ?></span></li>
          <li><span>+</span><span><?= tr('Professional PDF proof reports', 'Rapports PDF professionnels') ?></span></li>
          <li><span>+</span><span><?= tr('Email notifications for campaign owners', 'Notifications email pour les propriétaires') ?></span></li>
        </ul>
      </aside>
      <div class="auth-panel">
        <h2><?= tr('Create your account', 'Créer votre compte') ?></h2>
        <p style="margin-top:10px;"><?= tr('Start collecting structured tester feedback in minutes.', 'Commencez à collecter des retours testeurs structurés en quelques minutes.') ?></p>
        <?php if (mock_auth_enabled()): ?>
          <div class="alert alert-success" style="margin-top:18px; margin-bottom:0;">
            <?= tr('Local demo is available on the login page:', 'La demo locale est disponible sur la page connexion :') ?>
            <strong><?= e(MOCK_USER_EMAIL) ?></strong> / <strong><?= e(MOCK_USER_PASSWORD) ?></strong>
          </div>
        <?php endif; ?>
        <?php include __DIR__ . '/../templates/flash.php'; ?>
        <form method="post" class="form-grid" style="margin-top:22px;">
          <?= csrf_field('register') ?>
          <div class="form-grid two">
            <label class="form-group">
              <span class="form-label"><?= tr('First name', 'Prénom') ?></span>
              <input class="form-input" type="text" name="firstname" value="<?= old('firstname') ?>" required>
            </label>
            <label class="form-group">
              <span class="form-label"><?= tr('Last name', 'Nom') ?></span>
              <input class="form-input" type="text" name="lastname" value="<?= old('lastname') ?>" required>
            </label>
          </div>
          <label class="form-group">
            <span class="form-label"><?= tr('Email', 'Email') ?></span>
            <input class="form-input" type="email" name="email" value="<?= old('email') ?>" required>
          </label>
          <label class="form-group">
            <span class="form-label"><?= tr('Company or studio', 'Entreprise ou studio') ?></span>
            <input class="form-input" type="text" name="company" value="<?= old('company') ?>">
          </label>
          <div class="form-grid two">
            <label class="form-group">
              <span class="form-label"><?= tr('Password', 'Mot de passe') ?></span>
              <input class="form-input" type="password" name="password" required>
            </label>
            <label class="form-group">
              <span class="form-label"><?= tr('Confirm password', 'Confirmer le mot de passe') ?></span>
              <input class="form-input" type="password" name="confirm_password" required>
            </label>
          </div>
          <button class="btn btn-primary btn-block" type="submit"><?= tr('Create account', 'Créer le compte') ?></button>
        </form>
        <div class="auth-footnote">
          <?= tr('Already have an account?', 'Vous avez déjà un compte ?') ?> <a href="<?= base_url('auth/login.php') ?>" style="color:var(--brand-700); font-weight:700;"><?= tr('Log in', 'Connexion') ?></a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
