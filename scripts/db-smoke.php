<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

try {
    $db = Database::get();
} catch (Throwable $exception) {
    fwrite(STDERR, 'Database smoke failed. ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
$tables = ['users', 'campaigns', 'invitations', 'feedbacks'];
$missing = [];

foreach ($tables as $table) {
    $statement = $db->prepare('SELECT to_regclass(:table_name) AS table_name');
    $statement->execute(['table_name' => 'public.' . $table]);

    if (!$statement->fetchColumn()) {
        $missing[] = $table;
    }
}

$index = $db->prepare('SELECT to_regclass(:index_name) AS index_name');
$index->execute(['index_name' => 'public.idx_feedbacks_invitation_id_unique']);

if (!$index->fetchColumn()) {
    $missing[] = 'idx_feedbacks_invitation_id_unique';
}

if ($missing !== []) {
    fwrite(STDERR, 'Database smoke failed. Missing: ' . implode(', ', $missing) . PHP_EOL);
    exit(1);
}

echo 'Database smoke checks passed.' . PHP_EOL;
