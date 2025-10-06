<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
header('Content-Type: text/plain; charset=utf-8');

$pdo = db_connect();
if (!$pdo) {
    echo "No DB connection. Check db.php and that MySQL is running.\n";
    exit(1);
}

try {
    $stmt = $pdo->query('SELECT COUNT(*) AS c FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "users"');
    $has = $stmt->fetch();
    echo "Users table exists: " . ($has['c'] > 0 ? 'yes' : 'no') . "\n";

    if ($has['c'] > 0) {
        $rows = $pdo->query('SELECT id, created_at, username, email FROM users ORDER BY created_at DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
        echo "Top users:\n";
        foreach ($rows as $r) {
            echo sprintf("%s | %s | %s\n", $r['id'], $r['created_at'], $r['email']);
        }
    }
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
