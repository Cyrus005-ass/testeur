<?php $user = current_user(); ?>
<nav class="navbar dashboard-nav">
  <div class="container dashboard-nav-inner">
    <div class="navbar-inner">
      <a href="<?= base_url('dashboard/index.php') ?>" class="logo">
        <span class="logo-mark">F</span>
        <span><?= e(APP_NAME) ?></span>
      </a>
      <div class="nav-actions">
        <div class="lang-switcher">
          <?php foreach (supported_locales() as $locale): ?>
            <a class="lang-link <?= app_locale() === $locale ? 'active' : '' ?>" href="<?= e(locale_switch_url($locale)) ?>"><?= e(locale_label($locale)) ?></a>
          <?php endforeach; ?>
        </div>
        <button class="theme-toggle" type="button" aria-label="<?= tr('Toggle theme', 'Changer le thème') ?>"><span class="theme-toggle-icon"></span></button>
        <div class="profile-pill">
          <span class="profile-avatar"><?= e(strtoupper(substr((string) ($user['firstname'] ?? 'P'), 0, 1))) ?></span>
          <span><?= e(trim((string) (($user['firstname'] ?? 'Profile') . ' ' . ($user['lastname'] ?? '')))) ?></span>
        </div>
        <form class="logout-form" method="post" action="<?= base_url('auth/logout.php') ?>">
          <?= csrf_field('logout') ?>
          <button class="btn btn-secondary" type="submit"><?= tr('Log out', 'Se déconnecter') ?></button>
        </form>
        <button class="mobile-menu-toggle dashboard-menu-toggle" type="button" data-mobile-nav="dashboard-mobile-menu" aria-controls="dashboard-mobile-menu" aria-label="<?= tr('Open dashboard menu', 'Ouvrir le menu dashboard') ?>">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
      <div class="dashboard-mobile-menu" id="dashboard-mobile-menu">
        <div class="profile-pill dashboard-mobile-profile">
          <span class="profile-avatar"><?= e(strtoupper(substr((string) ($user['firstname'] ?? 'P'), 0, 1))) ?></span>
          <span><?= e(trim((string) (($user['firstname'] ?? 'Profile') . ' ' . ($user['lastname'] ?? '')))) ?></span>
        </div>
        <div class="nav-mobile-utility">
          <div class="lang-switcher" aria-label="<?= tr('Language', 'Langue') ?>">
            <?php foreach (supported_locales() as $locale): ?>
              <a class="lang-link <?= app_locale() === $locale ? 'active' : '' ?>" href="<?= e(locale_switch_url($locale)) ?>"><?= e(locale_label($locale)) ?></a>
            <?php endforeach; ?>
          </div>
          <button class="theme-toggle" type="button" aria-label="<?= tr('Toggle theme', 'Changer le thème') ?>"><span class="theme-toggle-icon"></span></button>
        </div>
        <div class="dashboard-mobile-links">
          <a href="<?= base_url('dashboard/index.php') ?>"><?= tr('Overview', 'Vue d’ensemble') ?></a>
          <a href="<?= base_url('campaigns/index.php') ?>"><?= tr('Campaigns', 'Campagnes') ?></a>
          <a href="<?= base_url('campaigns/create.php') ?>"><?= tr('Create campaign', 'Nouvelle campagne') ?></a>
          <a href="<?= base_url('dashboard/feedbacks.php') ?>"><?= tr('Feedback', 'Retours') ?></a>
          <a href="<?= base_url('exports/index.php') ?>"><?= tr('PDF exports', 'Exports PDF') ?></a>
        </div>
        <form class="logout-form dashboard-mobile-logout" method="post" action="<?= base_url('auth/logout.php') ?>">
          <?= csrf_field('logout') ?>
          <button class="btn btn-secondary btn-block" type="submit"><?= tr('Log out', 'Se déconnecter') ?></button>
        </form>
      </div>
    </div>
  </div>
</nav>
