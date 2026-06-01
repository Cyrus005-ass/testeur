<?php
$activePage = $activePage ?? 'dashboard';
$sidebarItems = [
    ['key' => 'dashboard', 'href' => base_url('dashboard/index.php'), 'label' => tr('Overview', 'Vue d’ensemble'), 'meta' => tr('Metrics and trends', 'Indicateurs et courbes')],
    ['key' => 'campaigns', 'href' => base_url('campaigns/index.php'), 'label' => tr('Campaigns', 'Campagnes'), 'meta' => tr('Review library', 'Bibliothèque de revues')],
    ['key' => 'create', 'href' => base_url('campaigns/create.php'), 'label' => tr('Create campaign', 'Nouvelle campagne'), 'meta' => tr('Setup and demo URL', 'Configuration et URL demo')],
    ['key' => 'feedbacks', 'href' => base_url('dashboard/feedbacks.php'), 'label' => tr('Feedback', 'Retours'), 'meta' => tr('Tester answers', 'Réponses testeurs')],
    ['key' => 'exports', 'href' => base_url('exports/index.php'), 'label' => tr('PDF exports', 'Exports PDF'), 'meta' => tr('Reports to share', 'Rapports à partager')],
];
?>
<aside class="sidebar dashboard-sidebar" id="sidebar" aria-label="<?= tr('Dashboard navigation', 'Navigation du dashboard') ?>">
  <div class="sidebar-panel">
    <div class="sidebar-heading">
      <span><?= tr('Workspace', 'Espace') ?></span>
      <strong><?= tr('Review operations', 'Pilotage des revues') ?></strong>
    </div>
    <nav class="sidebar-nav">
      <?php foreach ($sidebarItems as $item): ?>
        <a href="<?= e($item['href']) ?>" class="sidebar-link <?= active_class($activePage, $item['key']) ?>">
          <span class="sidebar-link-mark" aria-hidden="true"></span>
          <span class="sidebar-link-copy">
            <strong><?= e($item['label']) ?></strong>
            <small><?= e($item['meta']) ?></small>
          </span>
        </a>
      <?php endforeach; ?>
    </nav>
    <form class="sidebar-logout-form sidebar-bottom" method="post" action="<?= base_url('auth/logout.php') ?>">
      <?= csrf_field('logout') ?>
      <button class="sidebar-link sidebar-link-muted" type="submit">
        <span class="sidebar-link-mark" aria-hidden="true"></span>
        <span class="sidebar-link-copy">
          <strong><?= tr('Log out', 'Se déconnecter') ?></strong>
          <small><?= tr('Close session', 'Fermer la session') ?></small>
        </span>
      </button>
    </form>
  </div>
</aside>
