<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'exports';

if (is_mock_user()) {
    $campaigns = mock_campaigns();
} else {
    $db = Database::get();
    $statement = $db->prepare('
    SELECT c.*, (SELECT COUNT(*) FROM feedbacks WHERE campaign_id = c.id) AS feedback_count
    FROM campaigns c
    WHERE c.user_id = :user_id
    ORDER BY c.created_at DESC
');
    $statement->execute(['user_id' => current_user_id()]);
    $campaigns = $statement->fetchAll();
}

$pageTitle = tr('PDF exports', 'Exports PDF');
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Exports', 'Exports') ?></div>
        <h1 style="margin-top:14px;"><?= tr('Professional proof reports', 'Rapports professionnels') ?></h1>
      </div>
    </div>
    <div class="table-shell">
      <?php if ($campaigns): ?>
        <table>
          <thead><tr><th><?= tr('Campaign', 'Campagne') ?></th><th><?= tr('Feedback count', 'Nombre de retours') ?></th><th><?= tr('Action', 'Action') ?></th></tr></thead>
          <tbody>
            <?php foreach ($campaigns as $campaign): ?>
              <tr>
                <td><strong><?= e($campaign['name']) ?></strong><br><span class="small-note"><?= e(format_datetime($campaign['created_at'])) ?></span></td>
                <td><?= e((string) $campaign['feedback_count']) ?></td>
                <td>
                  <?php if ((int) $campaign['feedback_count'] > 0): ?>
                    <a class="btn btn-primary" href="<?= base_url('exports/pdf.php?campaign_id=' . urlencode($campaign['id'])) ?>"><?= tr('Export PDF', 'Exporter PDF') ?></a>
                  <?php else: ?>
                    <span class="small-note"><?= tr('No feedback yet', 'Pas encore de retour') ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><div class="empty-icon">+</div><p><?= tr('Create a campaign first to unlock exports.', 'Créez d’abord une campagne pour activer les exports.') ?></p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
