<nav class="navbar marketing-navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="<?= base_url() ?>" class="logo">
        <span class="logo-mark">F</span>
        <span><?= e(APP_NAME) ?></span>
      </a>

      <div class="nav-links" id="marketing-nav-links">
        <a href="#product"><?= tr('Product', 'Produit') ?></a>
        <a href="#workflow"><?= tr('Workflow', 'Parcours') ?></a>
        <a href="#proof"><?= tr('Outputs', 'Livrables') ?></a>
        <a href="#pricing"><?= tr('Pricing', 'Tarifs') ?></a>

        <div class="nav-links-mobile-actions">
          <div class="nav-mobile-utility">
            <div class="lang-switcher">
              <?php foreach (supported_locales() as $locale): ?>
                <a class="lang-link <?= app_locale() === $locale ? 'active' : '' ?>" href="<?= e(locale_switch_url($locale)) ?>"><?= e(locale_label($locale)) ?></a>
              <?php endforeach; ?>
            </div>

            <button class="theme-toggle" type="button" aria-label="<?= tr('Toggle theme', 'Changer le theme') ?>">
              <span class="theme-toggle-icon"></span>
            </button>
          </div>

          <?php if (is_logged_in()): ?>
            <a href="<?= base_url('dashboard/index.php') ?>" class="btn btn-primary"><?= tr('Open dashboard', 'Ouvrir le tableau de bord') ?></a>
            <a href="<?= base_url('campaigns/create.php') ?>" class="btn btn-secondary"><?= tr('Create campaign', 'Creer une campagne') ?></a>
          <?php else: ?>
            <a href="<?= base_url('auth/login.php') ?>" class="btn btn-secondary"><?= tr('Log in', 'Se connecter') ?></a>
            <a href="<?= mock_auth_enabled() ? base_url('auth/login.php') : base_url('auth/register.php') ?>" class="btn btn-primary"><?= mock_auth_enabled() ? tr('Try demo', 'Tester la demo') : tr('Start free', 'Commencer gratuitement') ?></a>
          <?php endif; ?>
        </div>
      </div>

      <div class="nav-actions">
        <div class="nav-controls nav-desktop-only">
          <div class="lang-switcher" aria-label="<?= tr('Language', 'Langue') ?>">
            <?php foreach (supported_locales() as $locale): ?>
              <a class="lang-link <?= app_locale() === $locale ? 'active' : '' ?>" href="<?= e(locale_switch_url($locale)) ?>"><?= e(locale_label($locale)) ?></a>
            <?php endforeach; ?>
          </div>
          <button class="theme-toggle" type="button" aria-label="<?= tr('Toggle theme', 'Changer le theme') ?>">
            <span class="theme-toggle-icon"></span>
          </button>
        </div>

        <?php if (is_logged_in()): ?>
          <a href="<?= base_url('dashboard/index.php') ?>" class="btn btn-primary nav-desktop-only"><?= tr('Dashboard', 'Tableau de bord') ?></a>
        <?php else: ?>
          <a href="<?= base_url('auth/login.php') ?>" class="nav-utility-link nav-desktop-only"><?= tr('Log in', 'Se connecter') ?></a>
          <a href="<?= mock_auth_enabled() ? base_url('auth/login.php') : base_url('auth/register.php') ?>" class="btn btn-primary nav-desktop-only"><?= mock_auth_enabled() ? tr('Try demo', 'Tester la demo') : tr('Start free', 'Commencer gratuitement') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" type="button" data-mobile-nav="marketing-nav-links" aria-controls="marketing-nav-links" aria-label="<?= tr('Open navigation', 'Ouvrir la navigation') ?>">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </div>
</nav>
