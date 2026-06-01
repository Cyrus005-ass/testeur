<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = APP_NAME;
$pageDescription = tr(
    'Forge helps product teams collect structured tester feedback, control review links, and export client-ready reports.',
    'Forge aide les equipes produit a collecter des retours testeurs structures, controler les liens de revue et exporter des rapports prets pour le client.'
);
$bodyClass = 'landing-page landing-redesign';

$primaryCtaUrl = is_logged_in() ? base_url('dashboard/index.php') : (mock_auth_enabled() ? base_url('auth/login.php') : base_url('auth/register.php'));
$primaryCtaLabel = is_logged_in() ? tr('Open dashboard', 'Ouvrir le tableau de bord') : (mock_auth_enabled() ? tr('Try demo', 'Tester la demo') : tr('Start free', 'Commencer gratuitement'));
$supportCtaUrl = is_logged_in() ? base_url('campaigns/create.php') : base_url('auth/login.php');
$supportCtaLabel = is_logged_in() ? tr('Create campaign', 'Creer une campagne') : tr('Log in', 'Se connecter');

$heroSignals = [
    tr('Temporary review links', 'Liens de revue temporaires'),
    tr('One structured form', 'Un formulaire structure'),
    tr('PDF reports', 'Rapports PDF'),
    tr('Owner notifications', 'Notifications proprietaire'),
];

$painPoints = [
    [
        'label' => tr('Scattered answers', 'Retours disperses'),
        'title' => tr('Feedback arrives everywhere and loses context.', 'Les retours arrivent partout et perdent leur contexte.'),
        'text' => tr('Chats, emails, screenshots, and quick notes are hard to compare when every tester uses a different format.', 'Chats, emails, captures et notes rapides deviennent difficiles a comparer quand chaque testeur utilise un format different.'),
    ],
    [
        'label' => tr('Weak access control', 'Acces peu controle'),
        'title' => tr('Demo links stay open longer than planned.', 'Les liens de demo restent ouverts plus longtemps que prevu.'),
        'text' => tr('A review round needs a clear window, one response per tester, and a simple way to close the loop.', 'Un cycle de revue demande une fenetre claire, une reponse par testeur et une facon simple de cloturer.'),
    ],
    [
        'label' => tr('Manual reports', 'Rapports manuels'),
        'title' => tr('Teams rewrite the same summary after every test.', 'Les equipes reecrivent le meme resume apres chaque test.'),
        'text' => tr('Without an exportable record, useful feedback becomes a manual presentation task instead of a repeatable workflow.', 'Sans trace exportable, le feedback utile devient une tache de presentation manuelle au lieu d un workflow repetable.'),
    ],
];

$pillars = [
    [
        'number' => '01',
        'title' => tr('Create the campaign context', 'Creer le contexte de campagne'),
        'text' => tr('Add the project name, description, demo URL, cover image, and review lifetime so testers know exactly what to evaluate.', 'Ajoutez le nom du projet, la description, l URL de demo, l image et la duree de revue pour cadrer clairement le test.'),
    ],
    [
        'number' => '02',
        'title' => tr('Invite with secure links', 'Inviter avec des liens securises'),
        'text' => tr('Generate temporary review links that expire after the configured window or after the first submitted response.', 'Generez des liens temporaires qui expirent apres la duree configuree ou apres la premiere soumission.'),
    ],
    [
        'number' => '03',
        'title' => tr('Collect comparable answers', 'Collecter des reponses comparables'),
        'text' => tr('Every tester answers the same structured questions: overall feedback, missing features, improvements, and rating.', 'Chaque testeur repond aux memes questions : retour global, fonctionnalites manquantes, ameliorations et note.'),
    ],
    [
        'number' => '04',
        'title' => tr('Export the final proof', 'Exporter la preuve finale'),
        'text' => tr('Turn submissions into a clean PDF report that can be shared with clients, stakeholders, or the product team.', 'Transformez les soumissions en rapport PDF propre pour les clients, decideurs ou l equipe produit.'),
    ],
];

$dashboardStats = [
    ['value' => '12', 'label' => tr('Active links', 'Liens actifs')],
    ['value' => '48', 'label' => tr('Responses', 'Reponses')],
    ['value' => '4.8', 'label' => tr('Avg rating', 'Note moyenne')],
];

$reviewFields = [
    tr('First name and last name', 'Prenom et nom'),
    tr('Optional tester email', 'Email testeur optionnel'),
    tr('Overall feedback', 'Retour global'),
    tr('Missing features', 'Fonctionnalites manquantes'),
    tr('Improvement suggestions', 'Suggestions d amelioration'),
    tr('Rating from 1 to 5', 'Note de 1 a 5'),
];

$useCases = [
    [
        'role' => tr('Founders', 'Fondateurs'),
        'title' => tr('Validate a product idea without losing the signal.', 'Valider une idee produit sans perdre le signal.'),
        'text' => tr('Send one review link per tester, keep the answers in the same format, and compare objections before the next build.', 'Envoyez un lien par testeur, gardez les reponses au meme format et comparez les objections avant la prochaine version.'),
    ],
    [
        'role' => tr('Agencies', 'Agences'),
        'title' => tr('Collect client feedback before delivery.', 'Collecter les retours client avant livraison.'),
        'text' => tr('Frame the demo, collect structured comments, then export a clear report that documents the review round.', 'Cadrez la demo, collectez les commentaires structures puis exportez un rapport clair qui documente la revue.'),
    ],
    [
        'role' => tr('Product teams', 'Equipes produit'),
        'title' => tr('Turn review sessions into a repeatable routine.', 'Transformer les sessions de revue en routine repetable.'),
        'text' => tr('Use the same campaign flow for feature tests, beta reviews, internal QA, and stakeholder validation.', 'Utilisez le meme parcours pour les tests de fonctionnalites, betas, QA interne et validations metier.'),
    ],
];

$trustItems = [
    [
        'title' => tr('Prepared statements', 'Requetes preparees'),
        'text' => tr('Database writes and reads use prepared statements through PDO.', 'Les lectures et ecritures utilisent des requetes preparees via PDO.'),
    ],
    [
        'title' => tr('CSRF protection', 'Protection CSRF'),
        'text' => tr('Sensitive forms include server-side CSRF validation.', 'Les formulaires sensibles incluent une validation CSRF cote serveur.'),
    ],
    [
        'title' => tr('Single-use links', 'Liens a usage unique'),
        'text' => tr('Review links close after expiry or after the first successful submission.', 'Les liens se ferment apres expiration ou apres la premiere soumission reussie.'),
    ],
    [
        'title' => tr('Sanitized output', 'Sorties echappees'),
        'text' => tr('Displayed user content is escaped before rendering.', 'Les contenus utilisateurs affiches sont echappes avant rendu.'),
    ],
];

$reportItems = [
    tr('Campaign owner and project context', 'Responsable et contexte projet'),
    tr('Tester identity and rating', 'Identite testeur et note'),
    tr('Overall feedback and missing features', 'Retour global et fonctionnalites manquantes'),
    tr('Improvement suggestions ready for follow-up', 'Suggestions pretes pour le suivi'),
];

$pricing = [
    [
        'name' => tr('Free', 'Gratuit'),
        'price' => '0',
        'suffix' => tr('/month', '/mois'),
        'available' => true,
        'items' => [
            tr('Create review campaigns', 'Creer des campagnes de revue'),
            tr('Generate secure temporary links', 'Generer des liens temporaires securises'),
            tr('Collect structured feedback', 'Collecter des retours structures'),
            tr('Export PDF reports with C-Y watermark', 'Exporter des PDF avec filigrane C-Y'),
        ],
    ],
    [
        'name' => 'Pro',
        'price' => '19',
        'suffix' => tr('/month', '/mois'),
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
        'available' => false,
        'items' => [
            tr('Everything in Pro', 'Tout le plan Pro'),
            tr('Multi-client workflows', 'Parcours multi-client'),
            tr('Team access', 'Acces equipe'),
            tr('Priority support', 'Support prioritaire'),
        ],
    ],
];

$faqs = [
    [
        'question' => tr('What is Forge for?', 'A quoi sert Forge ?'),
        'answer' => tr('Forge is for structured product reviews: create a campaign, share secure links, collect comparable feedback, and export a PDF report.', 'Forge sert aux revues produit structurees : creer une campagne, partager des liens securises, collecter des retours comparables et exporter un rapport PDF.'),
    ],
    [
        'question' => tr('Can a tester submit twice?', 'Un testeur peut-il soumettre deux fois ?'),
        'answer' => tr('A review link is designed to close after a successful submission or after its expiration window.', 'Un lien de revue est concu pour se fermer apres une soumission reussie ou apres son expiration.'),
    ],
    [
        'question' => tr('Does Forge replace user research?', 'Forge remplace-t-il la recherche utilisateur ?'),
        'answer' => tr('No. It gives teams a cleaner operational layer for review rounds, beta feedback, client validation, and product handoff.', 'Non. Il donne aux equipes une couche operationnelle plus propre pour les revues, betas, validations client et transmissions produit.'),
    ],
];

include __DIR__ . '/templates/header.php';
?>

<?php include __DIR__ . '/templates/marketing-nav.php'; ?>

<section class="hero hero-redesign">
  <div class="container hero-redesign-container">
    <div class="hero-redesign-copy reveal visible">
      <a class="hero-badge" href="#product"><?= tr('Secure product review workspace', 'Espace securise de revue produit') ?></a>
      <h1 class="hero-title"><?= tr('RUN PRODUCT REVIEWS WITH CLARITY', 'PILOTEZ VOS REVUES PRODUIT AVEC CLARTE') ?></h1>
      <p class="hero-subcopy">
        <?= tr('Forge gives product teams one calm workflow to invite testers, guide the feedback format, protect review access, and turn submissions into a client-ready PDF report.', 'Forge donne aux equipes produit un workflow clair pour inviter des testeurs, guider le format des retours, proteger l acces aux revues et transformer les soumissions en rapport PDF pret pour le client.') ?>
      </p>
      <div class="hero-actions hero-actions-centered">
        <a class="btn btn-primary btn-glow" href="<?= e($primaryCtaUrl) ?>"><?= e($primaryCtaLabel) ?></a>
        <a class="btn btn-secondary btn-square" href="#workflow"><?= tr('See the workflow', 'Voir le workflow') ?></a>
      </div>
      <div class="hero-proof-inline" aria-label="<?= tr('Forge capabilities', 'Capacites Forge') ?>">
        <?php foreach ($heroSignals as $signal): ?>
          <span><?= e($signal) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hero-product-board reveal visible" aria-label="<?= tr('Product preview', 'Apercu produit') ?>">
      <div class="board-main">
        <div class="board-header">
          <span><?= tr('Campaign dashboard', 'Tableau de campagne') ?></span>
          <strong><?= tr('Spring launch review', 'Revue lancement printemps') ?></strong>
        </div>
        <div class="board-stats">
          <?php foreach ($dashboardStats as $stat): ?>
            <div><strong><?= e($stat['value']) ?></strong><span><?= e($stat['label']) ?></span></div>
          <?php endforeach; ?>
        </div>
        <div class="board-list">
          <div><span><?= tr('Secure link generated', 'Lien securise genere') ?></span><strong><?= tr('Active', 'Actif') ?></strong></div>
          <div><span><?= tr('Tester feedback received', 'Retour testeur recu') ?></span><strong><?= tr('Ready', 'Pret') ?></strong></div>
          <div><span><?= tr('PDF report export', 'Export rapport PDF') ?></span><strong><?= tr('Available', 'Disponible') ?></strong></div>
        </div>
      </div>
      <aside class="board-form">
        <span><?= tr('Review form', 'Formulaire de revue') ?></span>
        <strong><?= tr('Structured answers only', 'Reponses structurees uniquement') ?></strong>
        <div class="board-form-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <div class="board-rating" aria-hidden="true"><b></b><b></b><b></b><b></b><b></b></div>
      </aside>
    </div>
  </div>
</section>

<section class="section problem-section">
  <div class="container split-section">
    <div class="section-copy reveal">
      <span class="eyebrow"><?= tr('The problem', 'Le probleme') ?></span>
      <h2><?= tr('Product reviews become noisy when the process is not framed.', 'Les revues produit deviennent bruyantes quand le processus n est pas cadre.') ?></h2>
      <p><?= tr('Teams often ask for feedback too late, through too many channels, and without a stable structure. Forge turns that fragile moment into a controlled review round.', 'Les equipes demandent souvent des retours trop tard, sur trop de canaux et sans structure stable. Forge transforme ce moment fragile en cycle de revue controle.') ?></p>
    </div>
    <div class="problem-grid">
      <?php foreach ($painPoints as $point): ?>
        <article class="problem-card reveal">
          <span><?= e($point['label']) ?></span>
          <h3><?= e($point['title']) ?></h3>
          <p><?= e($point['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="product" class="section product-section">
  <div class="container">
    <div class="section-lead centered-lead reveal">
      <span class="eyebrow"><?= tr('What Forge does', 'Ce que fait Forge') ?></span>
      <h2><?= tr('One workspace for every review round.', 'Un seul espace pour chaque cycle de revue.') ?></h2>
      <p><?= tr('From campaign setup to final export, the product keeps the important parts connected: context, invitation, response, notification, and report.', 'De la creation de campagne a l export final, le produit garde les elements importants connectes : contexte, invitation, reponse, notification et rapport.') ?></p>
    </div>
    <div class="pillar-grid">
      <?php foreach ($pillars as $pillar): ?>
        <article class="pillar-card reveal">
          <span><?= e($pillar['number']) ?></span>
          <h3><?= e($pillar['title']) ?></h3>
          <p><?= e($pillar['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="workflow" class="section workflow-redesign-section">
  <div class="container workflow-redesign-shell reveal">
    <div class="workflow-redesign-copy">
      <span class="eyebrow"><?= tr('Workflow', 'Workflow') ?></span>
      <h2><?= tr('A clear path from first invite to final report.', 'Un parcours clair de la premiere invitation au rapport final.') ?></h2>
      <p><?= tr('Forge is intentionally linear. Each screen answers one question: what is being reviewed, who can access it, what did testers say, and what can be shared next.', 'Forge est volontairement lineaire. Chaque ecran repond a une question : que revise-t-on, qui peut y acceder, qu ont dit les testeurs et que peut-on partager ensuite.') ?></p>
    </div>
    <div class="workflow-lane">
      <?php foreach ($pillars as $pillar): ?>
        <article>
          <span><?= e($pillar['number']) ?></span>
          <strong><?= e($pillar['title']) ?></strong>
          <p><?= e($pillar['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section interface-section">
  <div class="container interface-grid">
    <div class="interface-panel reveal">
      <span class="eyebrow"><?= tr('Tester portal', 'Portail testeur') ?></span>
      <h2><?= tr('Every tester answers inside the same focused frame.', 'Chaque testeur repond dans le meme cadre concentre.') ?></h2>
      <p><?= tr('The public review page shows the project context and asks for practical feedback the product team can use immediately.', 'La page publique affiche le contexte projet et demande des retours pratiques que l equipe produit peut exploiter immediatement.') ?></p>
      <div class="field-list">
        <?php foreach ($reviewFields as $field): ?>
          <span><?= e($field) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="interface-panel dark-panel reveal">
      <span class="eyebrow"><?= tr('Owner dashboard', 'Dashboard proprietaire') ?></span>
      <h2><?= tr('Campaign owners see links, submissions, and exports in one place.', 'Les proprietaires voient liens, soumissions et exports au meme endroit.') ?></h2>
      <p><?= tr('The dashboard focuses on operational clarity: recent campaigns, active links, feedback count, ratings, and export actions.', 'Le dashboard privilegie la clarte operationnelle : campagnes recentes, liens actifs, nombre de retours, notes et exports.') ?></p>
      <div class="mini-dashboard">
        <?php foreach ($dashboardStats as $stat): ?>
          <div><strong><?= e($stat['value']) ?></strong><span><?= e($stat['label']) ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section use-case-section">
  <div class="container">
    <div class="section-lead reveal">
      <span class="eyebrow"><?= tr('Who it helps', 'Pour qui') ?></span>
      <h2><?= tr('Built for teams that need feedback they can actually compare.', 'Pense pour les equipes qui veulent des retours vraiment comparables.') ?></h2>
    </div>
    <div class="use-case-grid">
      <?php foreach ($useCases as $case): ?>
        <article class="use-case-card reveal">
          <span><?= e($case['role']) ?></span>
          <h3><?= e($case['title']) ?></h3>
          <p><?= e($case['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="proof" class="section report-section">
  <div class="container report-grid">
    <div class="report-copy reveal">
      <span class="eyebrow"><?= tr('PDF reports', 'Rapports PDF') ?></span>
      <h2><?= tr('Close the review round with a clean deliverable.', 'Cloturez la revue avec un livrable propre.') ?></h2>
      <p><?= tr('Instead of rewriting tester notes by hand, export a readable report that documents who responded, what they said, and what should be improved.', 'Au lieu de reecrire les notes testeurs a la main, exportez un rapport lisible qui documente qui a repondu, ce qui a ete dit et ce qui doit etre ameliore.') ?></p>
      <ul class="check-list">
        <?php foreach ($reportItems as $item): ?>
          <li><?= e($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="report-sheet reveal" aria-label="<?= tr('PDF report preview', 'Apercu rapport PDF') ?>">
      <span>Forge report</span>
      <h3><?= tr('Spring launch review', 'Revue lancement printemps') ?></h3>
      <div class="report-lines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
      <strong>C-Y</strong>
    </div>
  </div>
</section>

<section class="section trust-section">
  <div class="container">
    <div class="section-lead centered-lead reveal">
      <span class="eyebrow"><?= tr('Trust layer', 'Couche de confiance') ?></span>
      <h2><?= tr('The core workflow is designed around controlled access.', 'Le coeur du workflow est pense autour d un acces controle.') ?></h2>
    </div>
    <div class="trust-grid">
      <?php foreach ($trustItems as $item): ?>
        <article class="trust-card reveal">
          <h3><?= e($item['title']) ?></h3>
          <p><?= e($item['text']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="pricing" class="section pricing-redesign-section">
  <div class="container">
    <div class="section-lead centered-lead reveal">
      <span class="eyebrow"><?= tr('Pricing', 'Tarifs') ?></span>
      <h2><?= tr('Start free, then scale the review workflow.', 'Commencez gratuitement, puis faites evoluer le workflow.') ?></h2>
      <p><?= tr('The free workspace is available today. Pro and Studio are prepared for larger teams and heavier review operations.', 'L espace gratuit est disponible aujourd hui. Pro et Studio sont prevus pour les equipes plus larges et les revues plus intensives.') ?></p>
    </div>
    <div class="pricing-grid pricing-grid-editorial">
      <?php foreach ($pricing as $index => $plan): ?>
        <?php $isAvailable = !empty($plan['available']); ?>
        <article class="pricing-card pricing-card-editorial <?= $index === 0 ? 'featured' : '' ?> reveal">
          <div class="pricing-top">
            <span class="badge"><?= e($plan['name']) ?></span>
            <span class="pricing-status <?= $isAvailable ? 'is-open' : 'is-locked' ?>"><?= $isAvailable ? tr('Open now', 'Ouvert') : tr('Coming soon', 'Bientot') ?></span>
          </div>
          <div class="pricing-price-row"><span class="price">$<?= e($plan['price']) ?></span><span class="price-subtle"><?= e($plan['suffix']) ?></span></div>
          <ul class="pricing-list">
            <?php foreach ($plan['items'] as $item): ?>
              <li><span>+</span><span><?= e($item) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <?php if ($isAvailable): ?>
            <a class="btn btn-primary btn-block btn-glow" href="<?= e($primaryCtaUrl) ?>"><?= e($primaryCtaLabel) ?></a>
          <?php else: ?>
            <button class="btn btn-secondary btn-block" type="button" disabled><?= tr('Not open yet', 'Pas encore ouvert') ?></button>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section faq-section">
  <div class="container faq-grid">
    <div class="section-copy reveal">
      <span class="eyebrow"><?= tr('Questions', 'Questions') ?></span>
      <h2><?= tr('What visitors should understand before they start.', 'Ce que les visiteurs doivent comprendre avant de commencer.') ?></h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $faq): ?>
        <article class="faq-card reveal">
          <h3><?= e($faq['question']) ?></h3>
          <p><?= e($faq['answer']) ?></p>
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
        <h2><?= tr('Create your next review campaign in minutes.', 'Creez votre prochaine campagne de revue en quelques minutes.') ?></h2>
        <p><?= tr('Set the context, generate a secure link, collect structured feedback, and export the report when the round is complete.', 'Definissez le contexte, generez un lien securise, collectez des retours structures et exportez le rapport quand la revue est terminee.') ?></p>
        <div class="hero-actions hero-actions-centered">
          <a class="btn btn-primary btn-glow" href="<?= e($primaryCtaUrl) ?>"><?= e($primaryCtaLabel) ?></a>
          <a class="btn btn-secondary btn-square" href="<?= e($supportCtaUrl) ?>"><?= e($supportCtaLabel) ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
