<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/i18n.php';

$checks = [
    'accepts https URLs' => validate_http_url('https://example.com/demo'),
    'accepts http URLs' => validate_http_url('http://example.com/demo'),
    'accepts empty optional URLs' => validate_http_url(''),
    'rejects javascript URLs' => !validate_http_url('javascript:alert(1)'),
    'rejects ftp URLs' => !validate_http_url('ftp://example.com/demo'),
    'feedback invitation uniqueness is declared' => str_contains(
        (string) file_get_contents(__DIR__ . '/../database/schema.sql'),
        'idx_feedbacks_invitation_id_unique'
    ),
];

$failed = [];

foreach ($checks as $label => $passed) {
    echo ($passed ? '[OK] ' : '[FAIL] ') . $label . PHP_EOL;

    if (!$passed) {
        $failed[] = $label;
    }
}

if ($failed !== []) {
    fwrite(STDERR, 'Smoke checks failed: ' . implode(', ', $failed) . PHP_EOL);
    exit(1);
}

echo 'Smoke checks passed.' . PHP_EOL;
