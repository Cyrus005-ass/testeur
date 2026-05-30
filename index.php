<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = APP_NAME;
$pageDescription = tr(
    'Forge helps product teams run secure review rounds with structured feedback and clean PDF reports.',
    'Forge aide les equipes produit a piloter des cycles de revue securises avec des retours structures et des rapports PDF propres.'
);
$bodyClass = 'landing-page';

$primaryCtaUrl = is_logged_in() ? base_url('dashboard/index.php') : base_url('auth/register.php');
$primaryCtaLabel = is_logged_in() ? tr('Open dashboard', 'Ouvrir le tableau de bord') : tr('Start free', 'Commencer gratuitement');
$pricingPrimaryLabel = is_logged_in() ? tr('Open dashboard', 'Ouvrir le tableau de bord') : tr('Start free', 'Commencer gratuitement');
$supportCtaUrl = is_logged_in() ? base_url('campaigns/create.php') : base_url('auth/login.php');
$supportCtaLabel = is_logged_in() ? tr('Create a campaign', 'Creer une campagne') : tr('Log in', 'Se connecter');

$benefits = [
    [
        'title' => tr('Secure review links', 'Liens de revue securises'),
        'text' => tr('Create expiring access links for every review round.', 'Creez des liens a expiration pour chaque cycle de revue.'),
    ],
    [
        'title' => tr('Structured answers', 'Reponses structurees'),
        'text' => tr('Collect feedback, missing features, suggestions, and rating in one form.', 'Collectez retour, manques, suggestions et note dans un seul formulaire.'),
    ],
    [
        'title' => tr('Clean PDF export', 'Export PDF propre'),
        'text' => tr('Share a readable report with clients and stakeholders.', 'Partagez un rapport lisible avec clients et decideurs.'),
    ],
];

$heroSignals = [
    tr('Secure links', 'Liens securises'),
    tr('Structured feedback', 'Retours structures'),
    tr('Client-ready PDF', 'PDF pret a envoyer'),
];

$features = [
    [
        'icon' => '<path d="M12 2l8 4v6c0 5-3.5 8.7-8 10-4.5-1.3-8-5-8-10V6l8-4Z"/><path d="m9 12 2 2 4-4"/>',
        'title' => tr('Control every invitation', 'Controlez chaque invitation'),
        'text' => tr('Set a review window, send one secure link per tester, and keep access under control.', 'Definissez une fenetre de revue, envoyez un lien securise par testeur et gardez l acces sous controle.'),
        'items' => [
            tr('Expiring links for each campaign.', 'Liens a expiration pour chaque campagne.'),
            tr('Cleaner follow-up with fewer manual checks.', 'Suivi plus propre avec moins de verifications manuelles.'),
            tr('A tighter frame for founders, product teams, and studios.', 'Un cadre plus net pour fondateurs, equipes produit et studios.'),
        ],
    ],
    [
        'icon' => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h10"/>',
        'title' => tr('Standardize each response', 'Standardisez chaque retour'),
        'text' => tr('Keep every tester on the same structure so your team can compare signals faster.', 'Gardez chaque testeur sur la meme structure pour comparer les signaux plus vite.'),
        'items' => [
            tr('Overall feedback, gaps, ideas, and rating.', 'Retour global, manques, idees et note.'),
            tr('Less scattered comments in chats and docs.', 'Moins de commentaires disperses dans chats et docs.'),
            tr('A cleaner review history in the dashboard.', 'Un historique plus propre dans le tableau de bord.'),
        ],
    ],
    [
        'icon' => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6"/><path d="M10 17h6"/>',
        'title' => tr('Deliver a clearer report', 'Livrez un rapport plus clair'),
        'text' => tr('Turn submissions into a PDF that is ready to read, present, or hand off to a client.', 'Transformez les soumissions en PDF pret a lire, presenter ou transmettre a un client.'),
        'items' => [
            tr('Readable export for clients and stakeholders.', 'Export lisible pour clients et decideurs.'),
            tr('One file instead of improvised summaries.', 'Un seul fichier au lieu de resumes improvises.'),
            tr('All tied back to the original campaign.', 'Le tout rattache a la campagne d origine.'),
        ],
    ],
];

$workflow = [
    [
        'step' => '01',
        'title' => tr('Create a campaign', 'Creer une campagne'),
        'text' => tr('Add the product name, context, demo URL, and review window in a few guided fields.', 'Ajoutez le nom du produit, le contexte, l URL de demo et la fenetre de revue dans quelques champs guides.'),
    ],
    [
        'step' => '02',
        'title' => tr('Invite testers', 'Inviter les testeurs'),
        'text' => tr('Generate secure links and keep each invitation tied to a defined access period.', 'Generez des liens securises et gardez chaque invitation liee a une periode d acces definie.'),
    ],
    [
        'step' => '03',
        'title' => tr('Collect structured answers', 'Collecter des retours structures'),
        'text' => tr('Capture the same critical inputs each time so your team can review faster.', 'Capturez les memes signaux critiques a chaque cycle pour permettre une relecture plus rapide.'),
    ],
    [
        'step' => '04',
        'title' => tr('Export the final report', 'Exporter le rapport final'),
        'text' => tr('Share a clean PDF when the review round is complete.', 'Partagez un PDF propre quand le cycle de revue est termine.'),
    ],
];

$showcaseChips = [
    tr('Secure link', 'Lien securise'),
    tr('24h window', 'Fenetre 24h'),
    tr('One response', 'Une reponse'),
];

$showcaseStats = [
    [
        'label' => tr('Active links', 'Liens actifs'),
        'value' => '12',
    ],
    [
        'label' => tr('Responses', 'Reponses'),
        'value' => '48',
    ],
    [
        'label' => tr('Average rating', 'Note moyenne'),
        'value' => '4.8',
    ],
];

$showcaseRows = [
    tr('Project summary ready', 'Resume projet pret'),
    tr('Missing features grouped', 'Fonctionnalites manquantes groupees'),
    tr('Next actions prepared', 'Prochaines actions preparees'),
];

$proofCards = [
    [
        'eyebrow' => tr('Workspace', 'Workspace'),
        'title' => tr('Keep invitation, response, and export in one place.', 'Gardez invitation, reponse et export au meme endroit.'),
        'text' => tr('Each campaign stays readable from the first link to the final report.', 'Chaque campagne reste lisible du premier lien jusqu au rapport final.'),
    ],
    [
        'eyebrow' => tr('Review quality', 'Qualite de revue'),
        'title' => tr('Reduce scattered feedback loops.', 'Reduisez les boucles de retour dispersees.'),
        'text' => tr('Testers answer inside one frame, and your team reviews cleaner inputs.', 'Les testeurs repondent dans un seul cadre et votre equipe relit des retours plus propres.'),
    ],
    [
        'eyebrow' => tr('Client handoff', 'Transmission client'),
        'title' => tr('Share a report that looks presentation-ready.', 'Partagez un rapport pret a etre presente.'),
        'text' => tr('Forge helps you close the loop with a PDF that is easy to read and easy to send.', 'Forge vous aide a cloturer le cycle avec un PDF simple a lire et simple a envoyer.'),
    ],
];

$pricing = [
    [
        'name' => tr('Free', 'Gratuit'),
        'price' => '0',
        'suffix' => tr('/month', '/mois'),
        'featured' => true,
        'available' => true,
        'items' => [
            tr('3 active campaigns', '3 campagnes actives'),
            tr('Secure review links', 'Liens de revue securises'),
            tr('Structured responses', 'Reponses structurees'),
            tr('PDF export with C-Y watermark', 'Export PDF avec filigrane C-Y'),
        ],
    ],
    [
        'name' => 'Pro',
        'price' => '19',
        'suffix' => tr('/month', '/mois'),
        'featured' => false,
        'available' => false,
        'items' => [
            tr('Unlimited campaigns', 'Campagnes illimitees'),
            tr('Unlimited responses', 'Reponses illimitees'),
            tr('Priority notifications', 'Notifications prioritaires'),
            tr('Advanced export options', 'Options d export avancees'),
        ],
    ],
    [
        'name' => tr('Studio', 'Studio'),
        'price' => '49',
        'suffix' => tr('/month', '/mois'),
        'featured' => false,
        'available' => false,
        'items' => [
            tr('Everything in Pro', 'Tout le plan Pro'),
            tr('Multi-client workflow', 'Parcours multi-client'),
            tr('Team access', 'Acces equipe'),
            tr('Priority support', 'Support prioritaire'),
        ],
    ],
];

include __DIR__ . '/templates/header.php';
?>

<?php include __DIR__ . '/templates/marketing-nav.php'; ?>

<section class="hero hero-centered">
  <div class="container">
    <div class="hero-stage reveal visible">
      <div class="hero-copy hero-copy-pro">
        <a class="hero-badge" href="#features"><?= tr('Secure product review workspace', 'Espace de revue produit securise') ?></a>
        <h1><?= tr('RUN PRODUCT REVIEWS WITH <span class="accent-word">CLARITY</span>', 'PILOTEZ VOS REVUES PRODUIT AVEC <span class="accent-word">CLARTE</span>') ?></h1>
        <p class="hero-subcopy">
          <?= tr('Forge helps product teams, founders, and studios invite testers, collect structured answers, and hand off a clean PDF report.', 'Forge aide les equipes produit, fondateurs et studios a inviter des testeurs, recueillir des reponses structurees et transmettre un PDF propre.') ?>
        </p>
        <div class="hero-actions hero-actions-centered">
          <a class="btn btn-primary" href="<?= e($primaryCtaUrl) ?>"><?= e($primaryCtaLabel) ?></a>
          <a class="btn btn-secondary" href="#workflow"><?= tr('See workflow', 'Voir le parcours') ?></a>
        </div>
        <div class='hero-proof-inline' aria-label='<?= tr('Key benefits', 'Benefices cles') ?>'>
          <?php foreach ($heroSignals as $signal): ?>
            <span><?= e($signal) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="benefit-strip">
  <div class="container">
    <div class="benefit-grid">
      <?php foreach ($benefits as $benefit): ?>
        <article class="benefit-card reveal">
          <strong><?= e($benefit['title']) ?></strong>
          <p><?= e($benefit['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="features" class="section feature-section">
  <div class="container">
    <div class="section-lead reveal">
      <span class="eyebrow"><?= tr('Product', 'Produit') ?></span>
      <h2><?= tr('ONE WORKSPACE FOR <span class="accent-word">REVIEWS</span>', 'UN SEUL ESPACE POUR VOS <span class="accent-word">REVUES</span>') ?></h2>
      <p>
        <?= tr('Forge keeps the product review cycle simple: controlled access, structured answers, readable exports.', 'Forge garde le cycle de revue produit simple : acces controle, reponses structurees et exports lisibles.') ?>
      </p>
    </div>

    <div class="feature-grid-landing">
      <?php foreach ($features as $feature): ?>
        <article class="feature-card-landing reveal">
          <div class="feature-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $feature['icon'] ?></svg>
          </div>
          <h3><?= e($feature['title']) ?></h3>
          <p><?= e($feature['text']) ?></p>
          <ul class="feature-list">
            <?php foreach ($feature['items'] as $item): ?>
              <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="workflow" class="section workflow-section section-dark">
  <div class="container">
    <div class="workflow-shell reveal">
      <div class="section-lead section-lead-dark">
        <span class="eyebrow"><?= tr('Workflow', 'Parcours') ?></span>
        <h2><?= tr('ONE REVIEW LOOP. <span class="accent-word">FOUR STEPS.</span>', 'UN CYCLE DE REVUE. <span class="accent-word">QUATRE ETAPES.</span>') ?></h2>
        <p><?= tr('From the first invitation to the final PDF, each part of the process has a clear place.', 'De la premiere invitation au PDF final, chaque partie du processus a une place claire.') ?></p>
      </div>

      <div class="workflow-grid">
        <?php foreach ($workflow as $item): ?>
          <article class="workflow-card reveal">
            <div class="workflow-step-number"><?= e($item['step']) ?></div>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section id="proof" class="section showcase-section">
  <div class="container">
    <div class="section-lead reveal">
      <span class="eyebrow"><?= tr('Outputs', 'Livrables') ?></span>
      <h2><?= tr('KEEP THE WORKSPACE CLEAN. SHARE THE <span class="accent-word">REPORT</span>.', 'GARDEZ L ESPACE NET. PARTAGEZ LE <span class="accent-word">RAPPORT</span>.') ?></h2>
      <p><?= tr('Forge is built to help teams review faster and close the loop with a report that feels ready to send.', 'Forge est construit pour aider les equipes a relire plus vite et a cloturer le cycle avec un rapport pret a envoyer.') ?></p>
    </div>

    <div class="showcase-layout">
      <article class="showcase-panel reveal">
        <div class="showcase-header">
          <span class="showcase-kicker"><?= tr('Forge workspace', 'Workspace Forge') ?></span>
          <strong><?= tr('One campaign, one source of truth', 'Une campagne, une seule source fiable') ?></strong>
        </div>

        <div class="workspace-preview">
          <div class="workspace-topbar" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </div>
          <div class="workspace-url">forge.app/review/spring-launch</div>

          <div class="workspace-body">
            <div class="workspace-main">
              <div class="workspace-badge-row">
                <?php foreach ($showcaseChips as $chip): ?>
                  <span class="workspace-badge"><?= e($chip) ?></span>
                <?php endforeach; ?>
              </div>

              <div class="workspace-stat-grid">
                <?php foreach ($showcaseStats as $stat): ?>
                  <div class="workspace-stat">
                    <span><?= e($stat['label']) ?></span>
                    <strong><?= e($stat['value']) ?></strong>
                  </div>
                <?php endforeach; ?>
              </div>

              <div class="workspace-list">
                <?php foreach ($showcaseRows as $row): ?>
                  <div class="workspace-list-row">
                    <span><?= e($row) ?></span>
                    <strong><?= tr('Ready', 'Pret') ?></strong>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="workspace-sheet">
              <span class="workspace-sheet-kicker"><?= tr('PDF report', 'Rapport PDF') ?></span>
              <strong><?= tr('Client-ready summary', 'Resume pret pour le client') ?></strong>
              <div class="workspace-sheet-lines" aria-hidden="true">
                <span class="workspace-sheet-line is-long"></span>
                <span class="workspace-sheet-line"></span>
                <span class="workspace-sheet-line"></span>
                <span class="workspace-sheet-line is-short"></span>
              </div>
              <div class="workspace-watermark">F</div>
            </div>
          </div>
        </div>
      </article>

      <div class="proof-stack">
        <?php foreach ($proofCards as $card): ?>
          <article class="proof-card reveal">
            <span class="proof-card-kicker"><?= e($card['eyebrow']) ?></span>
            <h3><?= e($card['title']) ?></h3>
            <p><?= e($card['text']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section id="pricing" class="section pricing-section">
  <div class="container">
    <div class="section-lead section-lead-pricing reveal">
      <span class="eyebrow"><?= tr('Pricing', 'Tarifs') ?></span>
      <h2><?= tr('START WITH FORGE. SCALE WHEN <span class="accent-word">YOU NEED MORE.</span>', 'COMMENCEZ AVEC FORGE. EVOLUEZ QUAND <span class="accent-word">IL LE FAUT.</span>') ?></h2>
      <p><?= tr('The free workspace is ready today. Pro and Studio stay prepared until they open publicly.', 'L espace gratuit est pret des aujourd hui. Pro et Studio restent prets jusqu a leur ouverture publique.') ?></p>
    </div>

    <div class="pricing-grid pricing-grid-editorial">
      <?php foreach ($pricing as $plan): ?>
        <?php $isAvailable = !empty($plan['available']); ?>
        <article class="pricing-card pricing-card-editorial <?= $plan['featured'] ? 'featured' : '' ?> reveal">
          <div class="pricing-top">
            <span class="badge"><?= e($plan['name']) ?></span>
            <span class="pricing-status <?= $isAvailable ? 'is-open' : 'is-locked' ?>">
              <?= $isAvailable ? tr('Open now', 'Ouverte') : tr('Locked', 'Verrouillee') ?>
            </span>
          </div>

          <div class="pricing-price-row">
            <span class="price">$<?= e($plan['price']) ?></span>
            <span class="price-subtle"><?= e($plan['suffix']) ?></span>
          </div>

          <ul class="pricing-list">
            <?php foreach ($plan['items'] as $item): ?>
              <li><span>+</span><span><?= e($item) ?></span></li>
            <?php endforeach; ?>
          </ul>

          <?php if ($isAvailable): ?>
            <a class="btn btn-primary btn-block" href="<?= e($primaryCtaUrl) ?>"><?= e($pricingPrimaryLabel) ?></a>
            <p class="pricing-lock-note small-note"><?= tr('Available today.', 'Disponible des aujourd hui.') ?></p>
          <?php else: ?>
            <button class="btn btn-secondary btn-block is-disabled" type="button" disabled aria-disabled="true"><?= tr('Coming soon', 'Bientot disponible') ?></button>
            <p class="pricing-lock-note small-note"><?= tr('This offer will open later.', 'Cette offre sera ouverte plus tard.') ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section final-cta-section">
  <div class="container">
    <div class="framed-cta reveal">
      <div class="framed-cta-content">
        <span class="eyebrow"><?= tr('Start with Forge', 'Commencer avec Forge') ?></span>
        <h2><?= tr('SET UP YOUR NEXT <span class="accent-word">REVIEW</span> IN MINUTES.', 'LANCEZ VOTRE PROCHAINE <span class="accent-word">REVUE</span> EN QUELQUES MINUTES.') ?></h2>
        <p><?= tr('Open your workspace, invite testers, and keep the whole review cycle organized from the first link to the final report.', 'Ouvrez votre espace, invitez des testeurs et gardez tout le cycle de revue organise du premier lien jusqu au rapport final.') ?></p>
        <div class="hero-actions hero-actions-centered">
          <a class="btn btn-primary" href="<?= e($primaryCtaUrl) ?>"><?= e($primaryCtaLabel) ?></a>
          <a class="btn btn-secondary" href="<?= e($supportCtaUrl) ?>"><?= e($supportCtaLabel) ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
