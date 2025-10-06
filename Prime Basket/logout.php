<?php
declare(strict_types=1);
session_start();

$email = '';
if (!empty($_SESSION['user']['email'])) {
    $email = $_SESSION['user']['email'];
}

// Clear session data
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']
    );
}
session_destroy();

// Remove remember tokens for this user
$store = __DIR__ . DIRECTORY_SEPARATOR . 'remember_tokens.csv';
if ($email && is_readable($store)) {
    $lines = [];
    $fp = fopen($store, 'r');
    if ($fp) {
        while (($row = fgetcsv($fp)) !== false) {
            if (count($row) < 3) continue;
            if (strcasecmp($row[1], $email) !== 0) {
                $lines[] = $row;
            }
        }
        fclose($fp);
    }
    $fw = fopen($store, 'w');
    if ($fw) {
        flock($fw, LOCK_EX);
        foreach ($lines as $r) {
            fputcsv($fw, $r);
        }
        flock($fw, LOCK_UN);
        fclose($fw);
    }
}

// Clear remember cookie
if (!empty($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    unset($_COOKIE['remember_token']);
}

header('Location: index.php');
exit;
