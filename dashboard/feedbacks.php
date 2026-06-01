<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$activePage = 'feedbacks';

if (is_mock_user()) {
    $feedbacks = mock_feedbacks();
} else {
    $db = Database::get();
    $statement = $db->prepare('
    SELECT f.*, c.name AS campaign_name
    FROM feedbacks f
    JOIN campaigns c ON c.id = f.campaign_id
    WHERE c.user_id = :user_id
    ORDER BY f.submitted_at DESC
');
    $statement->execute(['user_id' => current_user_id()]);
    $feedbacks = $statement->fetchAll();
}

$pageTitle = tr('Feedback', 'Retours');
$bodyClass = 'dashboard-page';
include __DIR__ . '/../templates/header.php';
?>

<?php include __DIR__ . '/../templates/dashboard-topbar.php'; ?>
<div class="dashboard-layout">
  <?php include __DIR__ . '/../templates/dashboard-sidebar.php'; ?>
  <main class="dashboard-main">
    <div class="page-header">
      <div>
        <div class="eyebrow"><?= tr('Feedback archive', 'Archive des retours') ?></div>
        <h1 style="margin-top:14px;"><?= tr('All submitted tester feedback', 'Tous les retours testeurs soumis') ?></h1>
      </div>
      <a class="btn btn-secondary" href="<?= base_url('exports/index.php') ?>"><?= tr('Export PDF', 'Exporter PDF') ?></a>
    </div>
    <div class="table-shell">
      <?php if ($feedbacks): ?>
        <table>
          <thead><tr><th><?= tr('Tester', 'Testeur') ?></th><th><?= tr('Campaign', 'Campagne') ?></th><th><?= tr('Rating', 'Note') ?></th><th><?= tr('Summary', 'Résumé') ?></th></tr></thead>
          <tbody>
            <?php foreach ($feedbacks as $feedback): ?>
              <tr>
                <td><strong><?= e($feedback['firstname'] . ' ' . $feedback['lastname']) ?></strong><br><span class="small-note"><?= e(format_datetime($feedback['submitted_at'])) ?></span></td>
                <td><?= e($feedback['campaign_name']) ?></td>
                <td><?= e((string) ($feedback['rating'] ?? '-')) ?>/5</td>
                <td><?= e(mb_strimwidth($feedback['overall_feedback'], 0, 96, '...')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="empty-state"><div class="empty-icon">+</div><h3><?= tr('No feedback yet', 'Aucun retour pour le moment') ?></h3><p><?= tr('When testers complete an evaluation, it will appear here.', 'Quand un testeur complète une évaluation, elle apparaîtra ici.') ?></p></div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
