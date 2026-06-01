<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'campaigns';
$flash = pull_flash();

if (is_mock_user()) {
    $campaigns = mock_campaigns();
} else {
    $db = Database::get();
    $statement = $db->prepare('
    SELECT c.*,
      (SELECT COUNT(*) FROM feedbacks WHERE campaign_id = c.id) AS feedback_count,
      (SELECT COUNT(*) FROM invitations WHERE campaign_id = c.id AND used = FALSE AND expires_at > NOW()) AS active_links,
      (SELECT AVG(rating) FROM feedbacks WHERE campaign_id = c.id) AS average_rating
    FROM campaigns c
    WHERE c.user_id = :user_id
    ORDER BY c.created_at DESC
');
    $statement->execute(['user_id' => current_user_id()]);
    $campaigns = $statement->fetchAll();
}

$pageTitle = tr('Campaigns', 'Campagnes');
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Campaign library', 'Bibliothèque de campagnes') ?></div>
        <h1 style="margin-top:14px;"><?= tr('Manage every review campaign', 'Gérez toutes vos campagnes') ?></h1>
      </div>
      <a class="btn btn-primary" href="<?= base_url('campaigns/create.php') ?>"><?= tr('Create campaign', 'Créer une campagne') ?></a>
    </div>
    <?php include __DIR__ . '/../templates/flash.php'; ?>
    <?php if ($campaigns): ?>
      <div class="features-grid">
        <?php foreach ($campaigns as $campaign): ?>
          <article class="card">
            <div class="cover-frame" style="margin-bottom:18px;">
              <?php if (!empty($campaign['cover_image'])): ?>
                <img src="<?= upload_url($campaign['cover_image']) ?>" alt="<?= e($campaign['name']) ?>">
              <?php else: ?>
                <div style="height:100%; width:100%; display:grid; place-items:center; color:white; font-size:2rem; font-weight:800;"><?= e(strtoupper(substr($campaign['name'], 0, 1))) ?></div>
              <?php endif; ?>
            </div>
            <div class="badge"><?= e($campaign['status']) ?></div>
            <h3 style="margin-top:14px;"><?= e($campaign['name']) ?></h3>
            <p style="margin-top:10px;"><?= e(mb_strimwidth($campaign['description'] ?? '', 0, 120, '...')) ?></p>
            <div class="stats-grid campaign-metrics">
              <div class="stat-card"><div class="stat-label"><?= tr('Feedback', 'Retours') ?></div><div class="stat-value" style="font-size:1.4rem;"><?= e((string) $campaign['feedback_count']) ?></div></div>
              <div class="stat-card"><div class="stat-label"><?= tr('Links', 'Liens') ?></div><div class="stat-value" style="font-size:1.4rem;"><?= e((string) $campaign['active_links']) ?></div></div>
              <div class="stat-card"><div class="stat-label"><?= tr('Rating', 'Note') ?></div><div class="stat-value" style="font-size:1.4rem;"><?= e(number_format((float) ($campaign['average_rating'] ?? 0), 1)) ?></div></div>
            </div>
            <div class="hero-actions" style="margin-top:18px;">
              <a class="btn btn-secondary" href="<?= base_url('campaigns/view.php?id=' . urlencode($campaign['id'])) ?>"><?= tr('View', 'Voir') ?></a>
              <a class="btn btn-primary" href="<?= base_url('campaigns/invite.php?id=' . urlencode($campaign['id'])) ?>"><?= tr('Generate link', 'Générer un lien') ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state card"><div class="empty-icon">+</div><h3><?= tr('No campaigns yet', 'Aucune campagne pour le moment') ?></h3><p><?= tr('Create your first campaign to start collecting structured feedback.', 'Créez votre première campagne pour commencer à collecter des retours structurés.') ?></p></div>
    <?php endif; ?>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
