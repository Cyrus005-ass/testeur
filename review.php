<?php
require_once __DIR__ . '/includes/bootstrap.php';

$token = sanitize_text($_GET['token'] ?? '');
$errors = [];
$submitted = false;

if (mock_auth_enabled() && str_starts_with($token, 'mock-')) {
    $invitation = null;

    foreach (mock_invitations() as $mockInvitation) {
        if ($mockInvitation['token'] === $token) {
            $campaign = mock_campaign($mockInvitation['campaign_id']);
            $owner = mock_user();
            $invitation = array_merge($mockInvitation, [
                'name' => $campaign['name'] ?? '',
                'description' => $campaign['description'] ?? '',
                'demo_url' => $campaign['demo_url'] ?? null,
                'cover_image' => $campaign['cover_image'] ?? null,
                'link_expiration_hours' => $campaign['link_expiration_hours'] ?? LINK_EXPIRY_HOURS,
                'owner_firstname' => $owner['firstname'],
                'owner_lastname' => $owner['lastname'],
                'owner_email' => $owner['email'],
            ]);
            break;
        }
    }
} else {
    $db = Database::get();
    $statement = $db->prepare('
    SELECT i.*, c.name, c.description, c.demo_url, c.cover_image, c.link_expiration_hours, u.firstname AS owner_firstname, u.lastname AS owner_lastname, u.email AS owner_email
    FROM invitations i
    JOIN campaigns c ON c.id = i.campaign_id
    JOIN users u ON u.id = c.user_id
    WHERE i.token = :token
    LIMIT 1
');
    $statement->execute(['token' => $token]);
    $invitation = $statement->fetch();
}

$isInvalid = !$invitation;
$isExpired = $invitation && strtotime((string) $invitation['expires_at']) < time();
$isUsed = $invitation && !empty($invitation['used']);

if (is_post() && !$isInvalid && !$isExpired && !$isUsed) {
    if (!verify_csrf($_POST['csrf_token'] ?? '', 'review-submit')) {
        $errors[] = tr('Your session expired. Please try again.', 'Votre session a expiré. Veuillez réessayer.');
    }

    $firstname = sanitize_text($_POST['firstname'] ?? '');
    $lastname = sanitize_text($_POST['lastname'] ?? '');
    $email = sanitize_text($_POST['email'] ?? '');
    $overall = sanitize_textarea($_POST['overall_feedback'] ?? '');
    $missing = sanitize_textarea($_POST['missing_features'] ?? '');
    $improvements = sanitize_textarea($_POST['improvements'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);

    if ($firstname === '' || $lastname === '' || $overall === '') {
        $errors[] = tr('Please complete all required fields.', 'Veuillez remplir tous les champs obligatoires.');
    }
    if ($email !== '' && !validate_email_address($email)) {
        $errors[] = tr('Please provide a valid email address.', 'Veuillez fournir une adresse email valide.');
    }
    if ($rating < 1 || $rating > 5) {
        $errors[] = tr('Please choose a rating between 1 and 5.', 'Veuillez choisir une note entre 1 et 5.');
    }

    if (!$errors) {
        if (mock_auth_enabled() && str_starts_with($token, 'mock-')) {
            $submitted = true;
            $isUsed = true;
        } else {
        $db->beginTransaction();
        try {
            $claim = $db->prepare('
                UPDATE invitations
                SET used = TRUE, used_at = NOW(), tester_email = :tester_email
                WHERE id = :id AND used = FALSE AND expires_at > NOW()
                RETURNING id
            ');
            $claim->execute([
                'tester_email' => $email !== '' ? $email : null,
                'id' => $invitation['id'],
            ]);

            if (!$claim->fetch()) {
                $db->rollBack();
                $isUsed = true;
                $errors[] = tr('This evaluation link is no longer available.', 'Ce lien d’évaluation n’est plus disponible.');
            } else {
                $insert = $db->prepare('INSERT INTO feedbacks (invitation_id, campaign_id, firstname, lastname, email, overall_feedback, missing_features, improvements, rating) VALUES (:invitation_id, :campaign_id, :firstname, :lastname, :email, :overall_feedback, :missing_features, :improvements, :rating) RETURNING *');
                $insert->execute([
                    'invitation_id' => $invitation['id'],
                    'campaign_id' => $invitation['campaign_id'],
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'email' => $email !== '' ? $email : null,
                    'overall_feedback' => $overall,
                    'missing_features' => $missing !== '' ? $missing : null,
                    'improvements' => $improvements !== '' ? $improvements : null,
                    'rating' => $rating,
                ]);
                $feedback = $insert->fetch();
                $db->commit();

                send_feedback_notification([
                    'firstname' => $invitation['owner_firstname'],
                    'lastname' => $invitation['owner_lastname'],
                    'email' => $invitation['owner_email'],
                ], $invitation, $feedback ?: []);

                $submitted = true;
                $isUsed = true;
            }
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $errors[] = tr('We could not save your feedback. Please try again.', 'Nous n’avons pas pu enregistrer votre retour. Veuillez réessayer.');
        }
        }
    }
}

$pageTitle = tr('Evaluation portal', 'Portail d’évaluation');
include __DIR__ . '/templates/header.php';
$flash = ['type' => 'error', 'message' => implode(' ', $errors)];
?>

<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="<?= base_url() ?>" class="logo"><span class="logo-mark">F</span><span><?= e(APP_NAME) ?></span></a>
      <div class="nav-actions">
        <div class="lang-switcher">
          <?php foreach (supported_locales() as $locale): ?>
            <a class="lang-link <?= app_locale() === $locale ? 'active' : '' ?>" href="<?= e(locale_switch_url($locale)) ?>"><?= e(locale_label($locale)) ?></a>
          <?php endforeach; ?>
        </div>
        <button class="theme-toggle" type="button" aria-label="<?= tr('Toggle theme', 'Changer le thème') ?>"><span class="theme-toggle-icon"></span></button>
      </div>
    </div>
  </div>
</nav>

<div class="review-shell">
  <div class="container">
    <?php if ($isInvalid || $isExpired || $isUsed && !$submitted): ?>
      <div class="card" style="max-width:760px; margin:0 auto; text-align:center;">
        <div class="empty-icon" style="margin:0 auto 18px;">!</div>
        <h1><?= $isInvalid ? tr('This evaluation link is invalid.', 'Ce lien d’évaluation est invalide.') : ($isExpired ? tr('This evaluation link expired.', 'Ce lien d’évaluation a expiré.') : tr('This evaluation link has already been used.', 'Ce lien d’évaluation a déjà été utilisé.')) ?></h1>
        <p style="margin-top:14px;"><?= tr('Please contact the campaign owner if you need a fresh evaluation link.', 'Veuillez contacter le responsable de la campagne si vous avez besoin d’un nouveau lien d’évaluation.') ?></p>
      </div>
    <?php else: ?>
      <div class="review-grid">
        <section class="review-side card">
          <div class="eyebrow"><?= tr('Project preview', 'Aperçu du projet') ?></div>
          <div class="cover-frame" style="margin-top:18px;">
            <?php if (!empty($invitation['cover_image'])): ?>
              <img src="<?= upload_url($invitation['cover_image']) ?>" alt="<?= e($invitation['name']) ?>">
            <?php else: ?>
              <div style="height:100%; display:grid; place-items:center; color:white; font-size:2rem; font-weight:800;"><?= e(strtoupper(substr($invitation['name'], 0, 1))) ?></div>
            <?php endif; ?>
          </div>
          <h2><?= e($invitation['name']) ?></h2>
          <p style="margin-top:14px;"><?= e($invitation['description'] ?? '') ?></p>
          <?php if (!empty($invitation['demo_url'])): ?>
            <a class="btn btn-secondary" style="margin-top:20px;" href="<?= e($invitation['demo_url']) ?>" target="_blank" rel="noreferrer"><?= tr('Open demo', 'Ouvrir la démo') ?></a>
          <?php endif; ?>
          <div class="small-note" style="margin-top:20px;"><?= tr('This secure evaluation link expires after one submission or at the configured time limit.', 'Ce lien sécurisé expire après une soumission ou à la limite de temps définie.') ?></div>
        </section>
        <section class="review-side review-panel">
          <?php if ($submitted): ?>
            <div class="empty-state">
              <div class="empty-icon">+</div>
              <h2><?= tr('Thank you for your feedback.', 'Merci pour votre retour.') ?></h2>
              <p><?= tr('Your evaluation was recorded successfully and the link has now been closed.', 'Votre évaluation a bien été enregistrée et le lien est maintenant fermé.') ?></p>
            </div>
          <?php else: ?>
            <div class="eyebrow"><?= tr('Structured evaluation form', 'Formulaire d’évaluation structuré') ?></div>
            <h2 style="margin-top:16px;"><?= tr('Share your tester feedback', 'Partagez votre retour testeur') ?></h2>
            <p style="margin-top:10px;"><?= tr('Leave clear, practical feedback the product team can act on immediately.', 'Laissez un retour clair et concret que l’équipe produit peut exploiter sans attendre.') ?></p>
            <?php if ($errors): ?>
              <?php include __DIR__ . '/templates/flash.php'; ?>
            <?php endif; ?>
            <form method="post" class="form-grid" style="margin-top:20px;">
              <?= csrf_field('review-submit') ?>
              <div class="form-grid two">
                <label class="form-group"><span class="form-label"><?= tr('First name', 'Prénom') ?></span><input class="form-input" type="text" name="firstname" value="<?= old('firstname') ?>" required></label>
                <label class="form-group"><span class="form-label"><?= tr('Last name', 'Nom') ?></span><input class="form-input" type="text" name="lastname" value="<?= old('lastname') ?>" required></label>
              </div>
              <label class="form-group"><span class="form-label"><?= tr('Email (optional)', 'Email (optionnel)') ?></span><input class="form-input" type="email" name="email" value="<?= old('email') ?>"></label>
              <label class="form-group"><span class="form-label"><?= tr('Overall feedback', 'Retour global') ?></span><textarea class="form-textarea" name="overall_feedback" required><?= old('overall_feedback') ?></textarea></label>
              <label class="form-group"><span class="form-label"><?= tr('Missing features', 'Fonctionnalités manquantes') ?></span><textarea class="form-textarea" name="missing_features"><?= old('missing_features') ?></textarea></label>
              <label class="form-group"><span class="form-label"><?= tr('Improvement suggestions', 'Suggestions d’amélioration') ?></span><textarea class="form-textarea" name="improvements"><?= old('improvements') ?></textarea></label>
              <div class="form-group">
                <span class="form-label"><?= tr('Rating', 'Note') ?></span>
                <input type="hidden" id="rating_input" name="rating" value="<?= old('rating', '0') ?>">
                <div class="rating-stars" data-input="rating_input">
                  <button class="star" type="button">1</button>
                  <button class="star" type="button">2</button>
                  <button class="star" type="button">3</button>
                  <button class="star" type="button">4</button>
                  <button class="star" type="button">5</button>
                </div>
              </div>
              <button class="btn btn-primary" type="submit"><?= tr('Submit feedback', 'Envoyer le retour') ?></button>
            </form>
          <?php endif; ?>
        </section>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>
