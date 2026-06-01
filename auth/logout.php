<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!is_post() || !verify_csrf($_POST['csrf_token'] ?? '', 'logout')) {
    flash('error', tr('Logout request expired. Please try again.', 'La demande de déconnexion a expiré. Veuillez réessayer.'));
    redirect_to(is_logged_in() ? 'dashboard/index.php' : 'auth/login.php');
}

$locale = app_locale();
logout_user();
start_secure_session();
$_SESSION['locale'] = $locale;
flash('success', tr('You have been logged out.', 'Vous avez été déconnecté.'));
redirect_to('auth/login.php');
