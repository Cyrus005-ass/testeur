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
        <a class="btn btn-secondary" href="<?= base_url('auth/logout.php') ?>"><?= tr('Log out', 'Se déconnecter') ?></a>
      </div>
    </div>
  </div>
</nav>
