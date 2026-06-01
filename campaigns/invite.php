<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'campaigns';
$campaignId = $_GET['id'] ?? '';
$campaign = owned_campaign($campaignId);

if (!$campaign) {
    flash('error', tr('Campaign not found.', 'Campagne introuvable.'));
    redirect_to('campaigns/index.php');
}

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? '', 'invite-create')) {
        flash('error', tr('Your session expired. Please try again.', 'Votre session a expiré. Veuillez réessayer.'));
        redirect_to('campaigns/invite.php?id=' . urlencode($campaign['id']));
    }

    if (is_mock_user()) {
        flash('success', tr('Demo mode: secure link generated in the preview list.', 'Mode demo : lien securise genere dans la liste d apercu.'));
        redirect_to('campaigns/invite.php?id=' . urlencode($campaign['id']));
    }

    $db = Database::get();
    $token = generate_invitation_token();
    $expiresAt = date('Y-m-d H:i:sP', strtotime('+' . (int) $campaign['link_expiration_hours'] . ' hours'));
    $statement = $db->prepare('INSERT INTO invitations (campaign_id, token, expires_at) VALUES (:campaign_id, :token, :expires_at)');
    $statement->execute([
        'campaign_id' => $campaign['id'],
        'token' => $token,
        'expires_at' => $expiresAt,
    ]);
    flash('success', tr('Secure review link generated.', 'Lien d’évaluation sécurisé généré.'));
    redirect_to('campaigns/invite.php?id=' . urlencode($campaign['id']));
}

if (is_mock_user()) {
    $invitations = mock_invitations($campaign['id']);
} else {
    $db = Database::get();
    $list = $db->prepare('SELECT * FROM invitations WHERE campaign_id = :campaign_id ORDER BY created_at DESC');
    $list->execute(['campaign_id' => $campaign['id']]);
    $invitations = $list->fetchAll();
}
$flash = pull_flash();
$pageTitle = tr('Generate links', 'Générer des liens');
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Review links', 'Liens d’évaluation') ?></div>
        <h1 style="margin-top:14px;"><?= e($campaign['name']) ?></h1>
        <p style="margin-top:12px;"><?= tr('Generate temporary links that expire after the selected window or after a single submission.', 'Générez des liens temporaires qui expirent après la durée choisie ou après une seule soumission.') ?></p>
      </div>
      <form method="post">
        <?= csrf_field('invite-create') ?>
        <button class="btn btn-primary" type="submit"><?= tr('Generate secure link', 'Générer un lien sécurisé') ?></button>
      </form>
    </div>
    <?php include __DIR__ . '/../templates/flash.php'; ?>
    <div class="table-shell">
      <?php if ($invitations): ?>
        <table>
          <thead><tr><th><?= tr('Link', 'Lien') ?></th><th><?= tr('Status', 'Statut') ?></th><th><?= tr('Expires', 'Expire') ?></th><th><?= tr('Action', 'Action') ?></th></tr></thead>
          <tbody>
            <?php foreach ($invitations as $invitation): ?>
              <?php $reviewUrl = base_url('review.php?token=' . urlencode($invitation['token'])); ?>
              <tr>
                <td><span class="link-value"><?= e($reviewUrl) ?></span></td>
                <td><?= e(invitation_status($invitation)) ?></td>
                <td><?= e(format_datetime($invitation['expires_at'])) ?></td>
                <td>
                    <button class="btn btn-secondary" type="button" data-copy="<?= e($reviewUrl) ?>" data-label="<?= tr('Copy', 'Copier') ?>" data-copied-label="<?= tr('Copied', 'Copié') ?>" data-error-label="<?= tr('Error', 'Erreur') ?>"><?= tr('Copy', 'Copier') ?></button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><div class="empty-icon">+</div><h3><?= tr('No links generated yet', 'Aucun lien généré pour le moment') ?></h3><p><?= tr('Create your first temporary review link for this campaign.', 'Créez votre premier lien temporaire pour cette campagne.') ?></p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
