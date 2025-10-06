<?php
declare(strict_types=1);
session_start();

// restore from remember cookie
if (empty($_SESSION['user']) && !empty($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $store = __DIR__ . DIRECTORY_SEPARATOR . 'remember_tokens.csv';
    if (is_readable($store)) {
        $fp = fopen($store, 'r');
        while (($row = fgetcsv($fp)) !== false) {
            if (count($row) < 3) continue;
            [$ts, $email, $hash] = $row;
            if (password_verify($token, $hash)) {
                // find user
                $csv = __DIR__ . DIRECTORY_SEPARATOR . 'registrations.csv';
                if (is_readable($csv)) {
                    $rf = fopen($csv, 'r');
                    while (($r = fgetcsv($rf)) !== false) {
                        if (count($r) < 4) continue;
                        [$t, $username, $e, $h] = $r;
                        if (strcasecmp($e, $email) === 0) {
                            $_SESSION['user'] = ['username'=>$username,'email'=>$e];
                            session_regenerate_id(true);
                            break 2;
                        }
                    }
                    fclose($rf);
                }
            }
        }
        fclose($fp);
    }
}

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Provide JSON API and simple table via query params for pagination/filtering
$page = max(1, (int)($_GET['page'] ?? 1));
$per = max(5, min(50, (int)($_GET['per'] ?? 10)));
$q = trim((string)($_GET['q'] ?? ''));

$rows = [];
$csv = __DIR__ . DIRECTORY_SEPARATOR . 'registrations.csv';
if (is_readable($csv)) {
    $fp = fopen($csv, 'r');
    while (($r = fgetcsv($fp)) !== false) {
        if (count($r) < 4) continue;
        [$ts, $username, $email, $hash] = $r;
        $rows[] = ['ts'=>$ts,'username'=>$username,'email'=>$email];
    }
    fclose($fp);
}

if ($q !== '') {
    $rows = array_values(array_filter($rows, fn($u)=> stripos($u['username'],$q)!==false || stripos($u['email'],$q)!==false));
}

$total = count($rows);
$pages = (int)ceil($total/$per);
$page = min($page, max(1,$pages));
$slice = array_slice($rows, ($page-1)*$per, $per);

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Prime Basket</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px}th{background:#f2f2f2}</style>
</head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($user['username'], ENT_QUOTES|ENT_SUBSTITUTE); ?></h1>
  <p>Email: <?php echo htmlspecialchars($user['email'], ENT_QUOTES|ENT_SUBSTITUTE); ?></p>
  <p><a href="logout.php">Log out</a></p>

  <h2>Users (<?php echo $total; ?>)</h2>
  <form method="get" action="deshbord.php">
    <input name="q" placeholder="search" value="<?php echo htmlspecialchars($q); ?>">
    <select name="per">
      <option<?php if($per==5) echo ' selected';?>>5</option>
      <option<?php if($per==10) echo ' selected';?>>10</option>
      <option<?php if($per==20) echo ' selected';?>>20</option>
    </select>
    <button type="submit">Filter</button>
  </form>

  <table>
    <thead><tr><th>TS</th><th>Username</th><th>Email</th></tr></thead>
    <tbody>
      <?php foreach($slice as $r): ?>
        <tr><td><?php echo htmlspecialchars($r['ts']); ?></td><td><?php echo htmlspecialchars($r['username']); ?></td><td><?php echo htmlspecialchars($r['email']); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p>Page <?php echo $page; ?> / <?php echo $pages; ?></p>
  <?php if ($page>1): ?><a href="deshbord.php?page=<?php echo $page-1; ?>&per=<?php echo $per; ?>&q=<?php echo urlencode($q); ?>">Prev</a><?php endif; ?>
  <?php if ($page<$pages): ?><a href="deshbord.php?page=<?php echo $page+1; ?>&per=<?php echo $per; ?>&q=<?php echo urlencode($q); ?>">Next</a><?php endif; ?>

  <h2>Latest Events</h2>
  <?php
    // Try DB first
    require_once __DIR__ . '/db.php';
    $pdo = db_connect();
    $events = [];
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT id, ts, title, details FROM events ORDER BY ts DESC LIMIT 5');
            $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $events = [];
        }
    } else {
        // fallback to events.csv
        $csv = __DIR__ . DIRECTORY_SEPARATOR . 'events.csv';
        if (is_readable($csv)) {
            $fp = fopen($csv,'r');
            $tmp = [];
            while (($r = fgetcsv($fp)) !== false) {
                if (count($r) < 3) continue;
                $tmp[] = ['ts'=>$r[1],'title'=>$r[2],'details'=>$r[3] ?? ''];
            }
            fclose($fp);
            $events = array_slice(array_reverse($tmp),0,5);
        }
    }
  ?>
  <ul>
    <?php foreach($events as $ev): ?>
      <li><strong><?php echo htmlspecialchars($ev['title'] ?? $ev['title']); ?></strong> — <?php echo htmlspecialchars($ev['ts'] ?? ''); ?><br><?php echo htmlspecialchars($ev['details'] ?? ''); ?></li>
    <?php endforeach; ?>
  </ul>

</body>
</html>
