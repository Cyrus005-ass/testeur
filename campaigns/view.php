<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'campaigns';
$campaign = owned_campaign($_GET['id'] ?? '');

if (!$campaign) {
    flash('error', tr('Campaign not found.', 'Campagne introuvable.'));
    redirect_to('campaigns/index.php');
}

if (is_mock_user()) {
    $invitations = array_slice(mock_invitations($campaign['id']), 0, 6);
    $feedbacks = mock_feedbacks($campaign['id']);
} else {
    $db = Database::get();
    $links = $db->prepare('SELECT * FROM invitations WHERE campaign_id = :campaign_id ORDER BY created_at DESC LIMIT 6');
    $links->execute(['campaign_id' => $campaign['id']]);
    $invitations = $links->fetchAll();

    $feedbackQuery = $db->prepare('SELECT * FROM feedbacks WHERE campaign_id = :campaign_id ORDER BY submitted_at DESC');
    $feedbackQuery->execute(['campaign_id' => $campaign['id']]);
    $feedbacks = $feedbackQuery->fetchAll();
}

$pageTitle = $campaign['name'];
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Campaign detail', 'Détail de la campagne') ?></div>
        <h1 style="margin-top:14px;"><?= e($campaign['name']) ?></h1>
        <p style="margin-top:12px;"><?= e($campaign['description'] ?? '') ?></p>
      </div>
      <div class="hero-actions" style="margin-top:0;">
        <a class="btn btn-secondary" href="<?= base_url('campaigns/invite.php?id=' . urlencode($campaign['id'])) ?>"><?= tr('Generate links', 'Générer des liens') ?></a>
        <a class="btn btn-primary" href="<?= base_url('exports/pdf.php?campaign_id=' . urlencode($campaign['id'])) ?>"><?= tr('Export PDF', 'Exporter PDF') ?></a>
      </div>
    </div>
    <div class="dashboard-grid">
      <section class="card">
        <div class="cover-frame">
          <?php if (!empty($campaign['cover_image'])): ?>
            <img src="<?= upload_url($campaign['cover_image']) ?>" alt="<?= e($campaign['name']) ?>">
          <?php else: ?>
            <div style="height:100%; display:grid; place-items:center; color:white; font-size:2rem; font-weight:800;"><?= e(strtoupper(substr($campaign['name'], 0, 1))) ?></div>
          <?php endif; ?>
        </div>
        <div class="form-grid two">
          <div><div class="small-note"><?= tr('Demo URL', 'URL de démo') ?></div><strong><?= $campaign['demo_url'] ? '<a href="' . e($campaign['demo_url']) . '" target="_blank" rel="noreferrer">' . e($campaign['demo_url']) . '</a>' : '-' ?></strong></div>
          <div><div class="small-note"><?= tr('Link lifetime', 'Durée du lien') ?></div><strong><?= e((string) $campaign['link_expiration_hours']) ?>h</strong></div>
        </div>
      </section>
      <section class="card">
        <h3><?= tr('Quick summary', 'Résumé') ?></h3>
        <ul class="clean-list" style="margin-top:18px;">
          <li><span>+</span><span><?= tr('Feedback submissions: ', 'Retours soumis : ') . count($feedbacks) ?></span></li>
          <li><span>+</span><span><?= tr('Recent secure links: ', 'Liens récents : ') . count($invitations) ?></span></li>
          <li><span>+</span><span><?= tr('Campaign status: ', 'Statut de la campagne : ') . e($campaign['status']) ?></span></li>
        </ul>
      </section>
    </div>
    <section class="table-shell" style="margin-top:24px;">
      <div class="table-header"><h3><?= tr('Recent links', 'Liens récents') ?></h3></div>
      <?php if ($invitations): ?>
        <table>
          <thead><tr><th><?= tr('Token', 'Token') ?></th><th><?= tr('Status', 'Statut') ?></th><th><?= tr('Expires', 'Expire') ?></th></tr></thead>
          <tbody><?php foreach ($invitations as $invitation): ?><tr><td><?= e($invitation['token']) ?></td><td><?= e(invitation_status($invitation)) ?></td><td><?= e(format_datetime($invitation['expires_at'])) ?></td></tr><?php endforeach; ?></tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><div class="empty-icon">+</div><p><?= tr('No secure links have been generated yet.', 'Aucun lien sécurisé n’a encore été généré.') ?></p></div>
      <?php endif; ?>
    </section>
    <section class="table-shell" style="margin-top:24px;">
      <div class="table-header"><h3><?= tr('Collected feedback', 'Retours collectés') ?></h3></div>
      <?php if ($feedbacks): ?>
        <table>
          <thead><tr><th><?= tr('Tester', 'Testeur') ?></th><th><?= tr('Rating', 'Note') ?></th><th><?= tr('Overall feedback', 'Retour global') ?></th></tr></thead>
          <tbody><?php foreach ($feedbacks as $feedback): ?><tr><td><?= e($feedback['firstname'] . ' ' . $feedback['lastname']) ?></td><td><?= e((string) ($feedback['rating'] ?? '-')) ?>/5</td><td><?= e(mb_strimwidth($feedback['overall_feedback'], 0, 120, '...')) ?></td></tr><?php endforeach; ?></tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><div class="empty-icon">+</div><p><?= tr('No feedback has been submitted yet.', 'Aucun retour n’a encore été soumis.') ?></p></div>
      <?php endif; ?>
    </section>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
