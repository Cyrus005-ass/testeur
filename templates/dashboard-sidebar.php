<?php $activePage = $activePage ?? 'dashboard'; ?>
<aside class="sidebar" id="sidebar">
  <a href="<?= base_url('dashboard/index.php') ?>" class="sidebar-link <?= active_class($activePage, 'dashboard') ?>"><?= tr('Overview', 'Vue d’ensemble') ?></a>
  <a href="<?= base_url('campaigns/index.php') ?>" class="sidebar-link <?= active_class($activePage, 'campaigns') ?>"><?= tr('Campaigns', 'Campagnes') ?></a>
  <a href="<?= base_url('campaigns/create.php') ?>" class="sidebar-link <?= active_class($activePage, 'create') ?>"><?= tr('Create campaign', 'Nouvelle campagne') ?></a>
  <a href="<?= base_url('dashboard/feedbacks.php') ?>" class="sidebar-link <?= active_class($activePage, 'feedbacks') ?>"><?= tr('Feedback', 'Retours') ?></a>
  <a href="<?= base_url('exports/index.php') ?>" class="sidebar-link <?= active_class($activePage, 'exports') ?>"><?= tr('PDF exports', 'Exports PDF') ?></a>
  <a href="<?= base_url('auth/logout.php') ?>" class="sidebar-link sidebar-link-muted"><?= tr('Log out', 'Se déconnecter') ?></a>
</aside>
