<?php
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json');
echo json_encode([
    'app' => APP_NAME,
    'status' => 'ok',
    'time' => date('c'),
], JSON_PRETTY_PRINT);
