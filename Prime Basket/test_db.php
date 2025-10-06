<?php
// test_db.php - diagnostic script to check DB connectivity and INSERT/SELECT
declare(strict_types=1);
require_once __DIR__ . '/db.php';

header('Content-Type: text/plain; charset=utf-8');

echo "DB diagnostic - " . date('c') . "\n\n";

$pdo = db_connect();
if (!$pdo) {
    echo "ERROR: Could not connect to database using settings in db.php.\n";
    echo "Check that MySQL is running in XAMPP and that credentials in db.php are correct.\n";
    echo "If you are using a non-default root password, update db.php accordingly.\n";
    exit(1);
}

try {
    // show current DB
    $stmt = $pdo->query('SELECT DATABASE() AS db');
    $row = $stmt->fetch();
    echo "Connected to database: " . ($row['db'] ?? '(unknown)') . "\n\n";

    // try to insert a test event
    $title = 'DIAG TEST ' . bin2hex(random_bytes(4));
    $details = 'Inserted at ' . date('c');
    $ins = $pdo->prepare('INSERT INTO events (title, details) VALUES (:t, :d)');
    $ins->execute([':t'=>$title, ':d'=>$details]);
    $lastId = $pdo->lastInsertId();
    echo "Inserted test event with id: $lastId\n";

    // fetch latest 5
    $q = $pdo->query('SELECT id, ts, title, details FROM events ORDER BY ts DESC LIMIT 5');
    $rows = $q->fetchAll(PDO::FETCH_ASSOC);
    echo "\nLatest events (top 5):\n";
    foreach ($rows as $r) {
        echo sprintf("%s | %s | %s\n", $r['id'], $r['ts'], $r['title']);
    }

    echo "\nIf the INSERT above succeeded but you don't see the row in phpMyAdmin, check which DB phpMyAdmin is showing and whether you imported sql/init.sql into the same server instance.\n";

} catch (Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "Trace: \n" . $e->getTraceAsString() . "\n";
    exit(2);
}

?>
