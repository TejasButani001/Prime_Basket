<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$pdo = db_connect();
if (!$pdo) {
    // fallback: read events.csv
    $csv = __DIR__ . DIRECTORY_SEPARATOR . 'events.csv';
    $rows = [];
    if (is_readable($csv)) {
        $fp = fopen($csv, 'r');
        while (($r = fgetcsv($fp)) !== false) {
            if (count($r) < 3) continue;
            [$id,$ts,$title,$details] = array_merge([$r[0] ?? '', $r[1] ?? '', $r[2] ?? '', $r[3] ?? '']);
            $rows[] = ['id'=>$id,'ts'=>$ts,'title'=>$title,'details'=>$details];
        }
        fclose($fp);
    }
    echo json_encode(['data'=>array_slice(array_reverse($rows),0,5)], JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
    exit;
}

$action = $_GET['action'] ?? 'list';
if ($action === 'add' && $_SERVER['REQUEST_METHOD']==='POST') {
    $title = $_POST['title'] ?? '';
    $details = $_POST['details'] ?? '';
    
    // Log the event addition as a system event
    log_event($pdo, 'system_event', 'Event added via API', "New event added: '$title'", null, 'low');
    
    $stmt = $pdo->prepare('INSERT INTO events (title, details) VALUES (:t, :d)');
    $stmt->execute([':t'=>$title,':d'=>$details]);
    echo json_encode(['ok'=>true,'id'=>$pdo->lastInsertId()]);
    exit;
}

// Log API access
log_event($pdo, 'system_event', 'Events API accessed', 'Events list requested via API', null, 'low');

// list latest 5
$stmt = $pdo->query('SELECT id, timestamp as ts, title, details FROM events ORDER BY timestamp DESC LIMIT 5');
$rows = $stmt->fetchAll();
echo json_encode(['data'=>$rows], JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
