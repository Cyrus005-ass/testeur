<footer class="site-footer site-footer-forge">
  <div class="container">
    <div class="footer-shell footer-shell-forge">
      <div class="footer-brand">
        <span class="footer-kicker"><?= tr('Product review workspace', 'Espace de revue produit') ?></span>
        <a href="<?= base_url() ?>" class="logo footer-logo">
          <span class="logo-mark">F</span>
          <span><?= e(APP_NAME) ?></span>
        </a>
        <p class="footer-note"><?= tr('Secure review links, structured answers, and client-ready PDF reports in one clean workflow.', 'Liens de revue securises, reponses structurees et rapports PDF prets pour le client dans un workflow net.') ?></p>
      </div>

      <div class="footer-column">
        <strong><?= tr('Explore', 'Explorer') ?></strong>
        <div class="footer-links">
          <a href="<?= base_url() ?>#features"><?= tr('Product', 'Produit') ?></a>
          <a href="<?= base_url() ?>#workflow"><?= tr('Workflow', 'Parcours') ?></a>
          <a href="<?= base_url() ?>#proof"><?= tr('Outputs', 'Livrables') ?></a>
          <a href="<?= base_url() ?>#pricing"><?= tr('Pricing', 'Tarifs') ?></a>
        </div>
      </div>

      <div class="footer-column">
        <strong><?= tr('Access', 'Acces') ?></strong>
        <div class="footer-links">
          <?php if (is_logged_in()): ?>
            <a href="<?= base_url('dashboard/index.php') ?>"><?= tr('Dashboard', 'Tableau de bord') ?></a>
            <a href="<?= base_url('campaigns/create.php') ?>"><?= tr('Create campaign', 'Creer une campagne') ?></a>
          <?php else: ?>
            <a href="<?= base_url('auth/register.php') ?>"><?= tr('Create account', 'Creer un compte') ?></a>
            <a href="<?= base_url('auth/login.php') ?>"><?= tr('Log in', 'Se connecter') ?></a>
          <?php endif; ?>
          <a href="<?= base_url('exports/index.php') ?>"><?= tr('PDF exports', 'Exports PDF') ?></a>
        </div>
      </div>
    </div>

    <div class="footer-meta">
      <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></span>
      <span><?= tr('Structured product reviews. C-Y', 'Revues produit structurees. C-Y') ?></span>
    </div>
  </div>
</footer>
