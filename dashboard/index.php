<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$db = Database::get();
$flash = pull_flash();
$activePage = 'dashboard';

$statsQuery = $db->prepare('
    SELECT
      (SELECT COUNT(*) FROM campaigns WHERE user_id = :user_id AND status = \'active\') AS active_campaigns,
      (SELECT COUNT(*) FROM campaigns WHERE user_id = :user_id_2) AS total_campaigns,
      (SELECT COUNT(*) FROM feedbacks f JOIN campaigns c ON c.id = f.campaign_id WHERE c.user_id = :user_id_3) AS total_feedbacks,
      (SELECT COUNT(*) FROM invitations i JOIN campaigns c ON c.id = i.campaign_id WHERE c.user_id = :user_id_4 AND i.used = FALSE AND i.expires_at > NOW()) AS active_links
');
$statsQuery->execute([
    'user_id' => current_user_id(),
    'user_id_2' => current_user_id(),
    'user_id_3' => current_user_id(),
    'user_id_4' => current_user_id(),
]);
$stats = $statsQuery->fetch();

$campaignsQuery = $db->prepare('
    SELECT c.*,
      (SELECT COUNT(*) FROM feedbacks WHERE campaign_id = c.id) AS feedback_count,
      (SELECT COUNT(*) FROM invitations WHERE campaign_id = c.id AND used = FALSE AND expires_at > NOW()) AS active_links
    FROM campaigns c
    WHERE c.user_id = :user_id
    ORDER BY c.created_at DESC
    LIMIT 6
');
$campaignsQuery->execute(['user_id' => current_user_id()]);
$campaigns = $campaignsQuery->fetchAll();

$feedbackQuery = $db->prepare('
    SELECT f.*, c.name AS campaign_name
    FROM feedbacks f
    JOIN campaigns c ON c.id = f.campaign_id
    WHERE c.user_id = :user_id
    ORDER BY f.submitted_at DESC
    LIMIT 6
');
$feedbackQuery->execute(['user_id' => current_user_id()]);
$feedbacks = $feedbackQuery->fetchAll();

$pageTitle = tr('Dashboard', 'Tableau de bord');
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Overview', 'Aperçu') ?></div>
        <h1 style="margin-top:14px;"><?= tr('Your Forge workspace', 'Votre espace Forge') ?></h1>
        <p style="margin-top:12px;"><?= tr('Track activity, open evaluation links, and response trends from one dashboard.', 'Suivez l’activité, les liens d’évaluation ouverts et les tendances des réponses depuis un seul tableau de bord.') ?></p>
      </div>
      <a class="btn btn-primary" href="<?= base_url('campaigns/create.php') ?>"><?= tr('Create campaign', 'Créer une campagne') ?></a>
    </div>
    <?php include __DIR__ . '/../templates/flash.php'; ?>
    <section class="stats-grid">
      <article class="stat-card"><div class="stat-label"><?= tr('Active campaigns', 'Campagnes actives') ?></div><div class="stat-value"><?= e((string) ($stats['active_campaigns'] ?? 0)) ?></div></article>
      <article class="stat-card"><div class="stat-label"><?= tr('Total campaigns', 'Campagnes totales') ?></div><div class="stat-value"><?= e((string) ($stats['total_campaigns'] ?? 0)) ?></div></article>
      <article class="stat-card"><div class="stat-label"><?= tr('Feedback received', 'Retours reçus') ?></div><div class="stat-value"><?= e((string) ($stats['total_feedbacks'] ?? 0)) ?></div></article>
      <article class="stat-card"><div class="stat-label"><?= tr('Active links', 'Liens actifs') ?></div><div class="stat-value"><?= e((string) ($stats['active_links'] ?? 0)) ?></div></article>
    </section>
    <section class="dashboard-grid" style="margin-top:24px;">
      <div class="table-shell">
        <div class="table-header">
          <h3><?= tr('Recent campaigns', 'Campagnes récentes') ?></h3>
          <a href="<?= base_url('campaigns/index.php') ?>"><?= tr('View all', 'Voir tout') ?></a>
        </div>
        <?php if ($campaigns): ?>
          <table>
            <thead><tr><th><?= tr('Campaign', 'Campagne') ?></th><th><?= tr('Feedback', 'Retours') ?></th><th><?= tr('Links', 'Liens') ?></th></tr></thead>
            <tbody>
              <?php foreach ($campaigns as $campaign): ?>
                <tr>
                  <td><a href="<?= base_url('campaigns/view.php?id=' . urlencode($campaign['id'])) ?>"><strong><?= e($campaign['name']) ?></strong><br><span class="small-note"><?= e(format_datetime($campaign['created_at'])) ?></span></a></td>
                  <td><?= e((string) $campaign['feedback_count']) ?></td>
                  <td><?= e((string) $campaign['active_links']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state"><div class="empty-icon">+</div><h3><?= tr('No campaigns yet', 'Aucune campagne pour le moment') ?></h3><p><?= tr('Create your first campaign to start collecting feedback.', 'Créez votre première campagne pour commencer à collecter des retours.') ?></p></div>
        <?php endif; ?>
      </div>
      <div class="table-shell">
        <div class="table-header">
          <h3><?= tr('Latest feedback', 'Derniers retours') ?></h3>
          <a href="<?= base_url('dashboard/feedbacks.php') ?>"><?= tr('View all', 'Voir tout') ?></a>
        </div>
        <?php if ($feedbacks): ?>
          <table>
            <thead><tr><th><?= tr('Tester', 'Testeur') ?></th><th><?= tr('Campaign', 'Campagne') ?></th><th><?= tr('Rating', 'Note') ?></th></tr></thead>
            <tbody>
              <?php foreach ($feedbacks as $feedback): ?>
                <tr>
                  <td><strong><?= e($feedback['firstname'] . ' ' . $feedback['lastname']) ?></strong><br><span class="small-note"><?= e(format_datetime($feedback['submitted_at'])) ?></span></td>
                  <td><?= e($feedback['campaign_name']) ?></td>
                  <td><?= e((string) ($feedback['rating'] ?? '-')) ?>/5</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state"><div class="empty-icon">+</div><h3><?= tr('No feedback yet', 'Aucun retour pour le moment') ?></h3><p><?= tr('Responses will appear here as soon as the first evaluation is submitted.', 'Les retours apparaîtront ici dès la première évaluation soumise.') ?></p></div>
        <?php endif; ?>
      </div>
    </section>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
