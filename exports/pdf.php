<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_auth();

$campaign = owned_campaign($_GET['campaign_id'] ?? '');
if (!$campaign) {
    flash('error', tr('Campaign not found.', 'Campagne introuvable.'));
    redirect_to('exports/index.php');
}

if (is_mock_user()) {
    $feedbacks = mock_feedbacks($campaign['id']);
} else {
    $db = Database::get();
    $feedbackQuery = $db->prepare('SELECT * FROM feedbacks WHERE campaign_id = :campaign_id ORDER BY submitted_at DESC');
    $feedbackQuery->execute(['campaign_id' => $campaign['id']]);
    $feedbacks = $feedbackQuery->fetchAll();
}

if (!$feedbacks) {
    flash('error', tr('At least one submitted feedback is required before exporting.', 'Au moins un feedback soumis est nécessaire avant l’export.'));
    redirect_to('exports/index.php');
}

export_campaign_pdf($campaign, current_user() ?? [], $feedbacks);
