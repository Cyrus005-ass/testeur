<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'create';
$errors = [];
$selectedExpiration = sanitize_text($_POST['link_expiration_hours'] ?? (string) LINK_EXPIRY_HOURS);

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? '', 'campaign-create')) {
        $errors[] = tr('Your session expired. Please try again.', 'Votre session a expiré. Veuillez réessayer.');
    }

    $name = sanitize_text($_POST['name'] ?? '');
    $description = sanitize_textarea($_POST['description'] ?? '');
    $demoUrl = sanitize_text($_POST['demo_url'] ?? '');
    $expiration = (int) ($selectedExpiration !== '' ? $selectedExpiration : LINK_EXPIRY_HOURS);

    if ($name === '') {
        $errors[] = tr('Project name is required.', 'Le nom du projet est obligatoire.');
    }
    if (!validate_http_url($demoUrl)) {
        $errors[] = tr('Please provide a valid demo URL.', 'Veuillez fournir une URL de démo valide.');
    }

    $coverImage = null;
    if (!$errors) {
        try {
            $coverImage = store_uploaded_image($_FILES['cover_image'] ?? []);
        } catch (Throwable $exception) {
            $errors[] = tr('The cover image could not be uploaded.', 'L’image de couverture n’a pas pu être envoyée.');
        }
    }

    if (!$errors) {
        if (is_mock_user()) {
            flash('success', tr('Demo mode: campaign preview loaded.', 'Mode demo : apercu de campagne charge.'));
            redirect_to('campaigns/view.php?id=mock-campaign-spring');
        }

        $db = Database::get();
        $insert = $db->prepare('INSERT INTO campaigns (user_id, name, description, demo_url, cover_image, link_expiration_hours) VALUES (:user_id, :name, :description, :demo_url, :cover_image, :link_expiration_hours) RETURNING id');
        $insert->execute([
            'user_id' => current_user_id(),
            'name' => $name,
            'description' => $description !== '' ? $description : null,
            'demo_url' => $demoUrl !== '' ? $demoUrl : null,
            'cover_image' => $coverImage,
            'link_expiration_hours' => in_array($expiration, [24, 48, 72, 168], true) ? $expiration : LINK_EXPIRY_HOURS,
        ]);
        $campaign = $insert->fetch();
        flash('success', tr('Campaign created successfully.', 'Campagne créée avec succès.'));
        redirect_to('campaigns/view.php?id=' . urlencode($campaign['id']));
    }
}

$pageTitle = tr('Create campaign', 'Créer une campagne');
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
$flash = ['type' => 'error', 'message' => implode(' ', $errors)];
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Campaign setup', 'Paramètres de campagne') ?></div>
        <h1 style="margin-top:14px;"><?= tr('Create a new feedback campaign', 'Créer une nouvelle campagne de retours') ?></h1>
      </div>
    </div>
    <?php if ($errors): ?>
      <?php include __DIR__ . '/../templates/flash.php'; ?>
    <?php endif; ?>
    <div class="card">
      <form method="post" enctype="multipart/form-data" class="form-grid">
        <?= csrf_field('campaign-create') ?>
        <label class="form-group">
          <span class="form-label"><?= tr('Project name', 'Nom du projet') ?></span>
          <input class="form-input" type="text" name="name" value="<?= old('name') ?>" required>
        </label>
        <label class="form-group">
          <span class="form-label"><?= tr('Description', 'Description') ?></span>
          <textarea class="form-textarea" name="description"><?= old('description') ?></textarea>
        </label>
        <div class="form-grid two">
          <label class="form-group">
            <span class="form-label"><?= tr('Demo URL', 'URL de démo') ?></span>
            <input class="form-input" type="url" name="demo_url" value="<?= old('demo_url') ?>" placeholder="https://example.com/demo">
          </label>
          <label class="form-group">
            <span class="form-label"><?= tr('Link lifetime', 'Durée du lien') ?></span>
            <select class="form-select" name="link_expiration_hours">
              <option value="24" <?= $selectedExpiration === '24' ? 'selected' : '' ?>>24h</option>
              <option value="48" <?= $selectedExpiration === '48' ? 'selected' : '' ?>>48h</option>
              <option value="72" <?= $selectedExpiration === '72' ? 'selected' : '' ?>>72h</option>
              <option value="168" <?= $selectedExpiration === '168' ? 'selected' : '' ?>><?= tr('7 days', '7 jours') ?></option>
            </select>
          </label>
        </div>
        <label class="form-group">
          <span class="form-label"><?= tr('Cover image', 'Image de couverture') ?></span>
          <input class="form-input" type="file" name="cover_image" accept="image/*" data-preview-target="campaign_preview">
        </label>
        <img id="campaign_preview" hidden style="border-radius:20px; max-height:260px; object-fit:cover;" alt="Preview">
        <button class="btn btn-primary" type="submit"><?= tr('Publish campaign', 'Publier la campagne') ?></button>
      </form>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
