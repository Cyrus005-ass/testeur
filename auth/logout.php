<?php
require_once __DIR__ . '/../includes/bootstrap.php';

logout_user();
start_secure_session();
set_locale_from_request();
flash('success', tr('You have been logged out.', 'Vous avez été déconnecté.'));
redirect_to('auth/login.php');
