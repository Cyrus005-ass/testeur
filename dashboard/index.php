<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$flash = pull_flash();
$activePage = 'dashboard';

if (is_mock_user()) {
    $stats = mock_stats();
    $campaigns = array_slice(mock_campaigns(), 0, 6);
    $feedbacks = array_slice(mock_feedbacks(), 0, 6);
} else {
    $db = Database::get();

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
}

$totalFeedbacks = (int) ($stats['total_feedbacks'] ?? 0);
$activeLinks = (int) ($stats['active_links'] ?? 0);
$recentRatings = array_values(array_filter(array_map(static fn ($feedback) => isset($feedback['rating']) ? (float) $feedback['rating'] : null, $feedbacks)));
$averageRating = $recentRatings ? array_sum($recentRatings) / count($recentRatings) : 0;
$formattedAverageRating = $averageRating > 0 ? number_format($averageRating, 1) . '/5' : '0.0/5';
$feedbackStart = max(0, $totalFeedbacks - 7);
$ratingStart = max(0, $averageRating - 0.5);
$linkStart = max(0, $activeLinks - 3);
$dashboardCharts = [
    [
        'title' => tr('Feedback curve', 'Courbe des retours'),
        'value' => (string) $totalFeedbacks,
        'meta' => tr('Recent review submissions', 'Soumissions récentes'),
        'class' => 'is-wide is-up',
        'trend' => 'is-up',
        'trend_value' => '+' . max(1, min(8, max(1, $totalFeedbacks))),
        'trend_label' => tr('Progression', 'Progression'),
        'insight' => tr('Submission volume is moving up after a short dip.', 'Le volume des soumissions remonte après une courte baisse.'),
        'line' => 'M24 126 C68 108, 82 118, 118 88 S188 74, 226 58 S292 56, 338 28',
        'fill' => 'M24 126 C68 108, 82 118, 118 88 S188 74, 226 58 S292 56, 338 28 L338 150 L24 150 Z',
        'dot_y' => '28',
        'points' => [
            ['label' => 'S-5', 'value' => (string) $feedbackStart, 'change' => '+2', 'trend' => 'is-up', 'height' => 34, 'insight' => tr('First review answers started coming in.', 'Les premières réponses de revue sont arrivées.')],
            ['label' => 'S-4', 'value' => (string) max(0, $totalFeedbacks - 5), 'change' => '+3', 'trend' => 'is-up', 'height' => 52, 'insight' => tr('Invite activity improved the response count.', 'Les invitations ont amélioré le nombre de réponses.')],
            ['label' => 'S-3', 'value' => (string) max(0, $totalFeedbacks - 6), 'change' => '-1', 'trend' => 'is-down', 'height' => 45, 'insight' => tr('Small drop after the first review wave.', 'Petite baisse après la première vague de revue.')],
            ['label' => 'S-2', 'value' => (string) max(0, $totalFeedbacks - 2), 'change' => '+4', 'trend' => 'is-up', 'height' => 70, 'insight' => tr('Second wave brought stronger completion.', 'La deuxième vague a apporté plus de complétions.')],
            ['label' => tr('Now', 'Maint.'), 'value' => (string) $totalFeedbacks, 'change' => '+' . max(1, min(5, max(1, $totalFeedbacks))), 'trend' => 'is-up', 'height' => 88, 'insight' => tr('Current total is ahead of the previous checkpoint.', 'Le total actuel dépasse le point précédent.')],
        ],
    ],
    [
        'title' => tr('Average rating', 'Note moyenne'),
        'value' => $formattedAverageRating,
        'meta' => tr('Quality signal', 'Signal qualité'),
        'class' => 'is-up',
        'trend' => 'is-up',
        'trend_value' => '+0.4',
        'trend_label' => tr('Quality up', 'Qualité en hausse'),
        'insight' => tr('Ratings improved after the latest corrections.', 'Les notes montent après les dernières corrections.'),
        'line' => 'M24 112 C72 84, 108 92, 146 76 S214 72, 252 46 S302 34, 338 42',
        'fill' => 'M24 112 C72 84, 108 92, 146 76 S214 72, 252 46 S302 34, 338 42 L338 150 L24 150 Z',
        'dot_y' => '42',
        'points' => [
            ['label' => 'S-5', 'value' => number_format($ratingStart, 1) . '/5', 'change' => '+0.2', 'trend' => 'is-up', 'height' => 48, 'insight' => tr('First testers rated the base experience.', 'Les premiers testeurs ont noté l’expérience de base.')],
            ['label' => 'S-4', 'value' => number_format(max(0, $averageRating - 0.3), 1) . '/5', 'change' => '-0.3', 'trend' => 'is-down', 'height' => 40, 'insight' => tr('A usability issue pulled the score down.', 'Un point d’usage a fait baisser la note.')],
            ['label' => 'S-3', 'value' => number_format(max(0, $averageRating - 0.1), 1) . '/5', 'change' => '+0.2', 'trend' => 'is-up', 'height' => 56, 'insight' => tr('Small recovery after the first adjustments.', 'Reprise légère après les premiers ajustements.')],
            ['label' => 'S-2', 'value' => number_format(min(5, max(0, $averageRating + 0.2)), 1) . '/5', 'change' => '+0.3', 'trend' => 'is-up', 'height' => 74, 'insight' => tr('Latest version scored better with testers.', 'La dernière version a mieux performé auprès des testeurs.')],
            ['label' => tr('Now', 'Maint.'), 'value' => $formattedAverageRating, 'change' => '+0.4', 'trend' => 'is-up', 'height' => 82, 'insight' => tr('Current rating trend is positive.', 'La tendance actuelle des notes est positive.')],
        ],
    ],
    [
        'title' => tr('Active links', 'Liens actifs'),
        'value' => (string) $activeLinks,
        'meta' => tr('Open review access', 'Accès revue ouvert'),
        'class' => 'is-down',
        'trend' => 'is-down',
        'trend_value' => '-2',
        'trend_label' => tr('Links closing', 'Liens en baisse'),
        'insight' => tr('Open links are dropping as testers complete their reviews.', 'Les liens ouverts baissent à mesure que les testeurs terminent leurs revues.'),
        'line' => 'M24 118 C62 116, 92 88, 128 92 S190 126, 228 82 S292 60, 338 66',
        'fill' => 'M24 118 C62 116, 92 88, 128 92 S190 126, 228 82 S292 60, 338 66 L338 150 L24 150 Z',
        'dot_y' => '66',
        'points' => [
            ['label' => 'S-5', 'value' => (string) $linkStart, 'change' => '+3', 'trend' => 'is-up', 'height' => 44, 'insight' => tr('New invitations increased open access.', 'Les nouvelles invitations ont augmenté les accès ouverts.')],
            ['label' => 'S-4', 'value' => (string) max(0, $activeLinks + 2), 'change' => '+2', 'trend' => 'is-up', 'height' => 68, 'insight' => tr('Campaign links reached their peak.', 'Les liens de campagne ont atteint leur pic.')],
            ['label' => 'S-3', 'value' => (string) max(0, $activeLinks + 1), 'change' => '-1', 'trend' => 'is-down', 'height' => 58, 'insight' => tr('Some links were used or expired.', 'Certains liens ont été utilisés ou expirés.')],
            ['label' => 'S-2', 'value' => (string) max(0, $activeLinks + 2), 'change' => '+1', 'trend' => 'is-up', 'height' => 64, 'insight' => tr('A short invite push reopened access.', 'Une relance d’invitation a rouvert des accès.')],
            ['label' => tr('Now', 'Maint.'), 'value' => (string) $activeLinks, 'change' => '-2', 'trend' => 'is-down', 'height' => 50, 'insight' => tr('Current drop suggests reviews are being completed.', 'La baisse actuelle indique que les revues se complètent.')],
        ],
    ],
];

$pageTitle = tr('Dashboard', 'Tableau de bord');
$bodyClass = 'dashboard-page';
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
    <section class="dashboard-charts" aria-label="<?= tr('Workspace charts', 'Graphiques de l’espace') ?>">
      <?php foreach ($dashboardCharts as $chart): ?>
        <article class="chart-card <?= e($chart['class']) ?>" data-reactive-chart>
          <div class="chart-card-head">
            <div>
              <span><?= e($chart['meta']) ?></span>
              <h3><?= e($chart['title']) ?></h3>
            </div>
            <div class="chart-metric">
              <strong class="chart-live-value"><?= e($chart['value']) ?></strong>
              <span class="chart-trend-pill chart-live-change <?= e($chart['trend']) ?>"><?= e($chart['trend_value']) ?></span>
            </div>
          </div>
          <svg class="line-chart" viewBox="0 0 360 160" role="img" aria-label="<?= e($chart['title']) ?>">
            <path class="chart-grid" d="M20 40H340M20 80H340M20 120H340"></path>
            <path class="chart-fill" d="<?= e($chart['fill']) ?>"></path>
            <path class="chart-line" d="<?= e($chart['line']) ?>"></path>
            <circle class="chart-dot" cx="338" cy="<?= e($chart['dot_y']) ?>" r="5"></circle>
          </svg>
          <div class="chart-insight" data-chart-insight><?= e($chart['insight']) ?></div>
          <div class="trend-points" role="list" aria-label="<?= e($chart['trend_label']) ?>">
            <?php foreach ($chart['points'] as $pointIndex => $point): ?>
              <?php $isActivePoint = $pointIndex === count($chart['points']) - 1; ?>
              <button
                class="trend-point <?= e($point['trend']) ?> <?= $isActivePoint ? 'is-active' : '' ?>"
                type="button"
                role="listitem"
                style="--point-height: <?= e((string) $point['height']) ?>%;"
                data-chart-point
                data-value="<?= e($point['value']) ?>"
                data-change="<?= e($point['change']) ?>"
                data-trend="<?= e($point['trend']) ?>"
                data-insight="<?= e($point['insight']) ?>"
                aria-label="<?= e($point['label'] . ' ' . $point['change'] . ' ' . $point['value']) ?>"
              >
                <span class="trend-point-bar" aria-hidden="true"></span>
                <span class="trend-point-label"><?= e($point['label']) ?></span>
                <span class="trend-point-change"><?= e($point['change']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
          <div class="chart-caption">
            <span><?= tr('Last review rounds', 'Derniers cycles') ?></span>
            <span><?= tr('Current workspace', 'Espace actuel') ?></span>
          </div>
        </article>
      <?php endforeach; ?>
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
