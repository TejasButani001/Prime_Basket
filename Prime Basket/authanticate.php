<?php
// authanticate.php - enhanced authentication with comprehensive logging
declare(strict_types=1);
session_start();

function sanitize($s){ return htmlspecialchars(trim((string)$s), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$remember = isset($_POST['remember']) && $_POST['remember'] === '1';

$found = false;
$user_id = null;
$username = null;

// Try DB first (if db.php is configured)
require_once __DIR__ . '/db.php';
$pdo = null;
try {
    $pdo = db_connect();
} catch (Throwable $e) {
    $pdo = null;
}

if ($pdo) {
    try {
        $stmt = $pdo->prepare('SELECT id, username, email, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $found = true;
            $user_id = $user['id'];
            $username = $user['username'];
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'email' => $user['email']];
            session_regenerate_id(true);

            // Update user's last login and login count
            $update_stmt = $pdo->prepare('UPDATE users SET last_login = NOW(), login_count = login_count + 1 WHERE id = ?');
            $update_stmt->execute([$user['id']]);

            // Log successful login
            log_login_attempt($pdo, $email, 'success', $user_id, null, $remember);
            log_event($pdo, 'user_login', 'User logged in successfully', "User '$username' logged in from IP " . get_client_ip(), $user_id, 'low');

            if ($remember) {
                $token = bin2hex(random_bytes(32));
                // try to store hashed token in DB table remember_tokens if exists
                try {
                    $ins = $pdo->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:uid, :h, :exp)');
                    $ins->execute([':uid' => $user['id'], ':h' => password_hash($token, PASSWORD_DEFAULT), ':exp' => date('Y-m-d H:i:s', time() + 60*60*24*30)]);
                } catch (Throwable $e) {
                    // fallback to CSV
                    $store = __DIR__ . DIRECTORY_SEPARATOR . 'remember_tokens.csv';
                    $line = [date('c'), $user['email'], password_hash($token, PASSWORD_DEFAULT)];
                    $fw = fopen($store, 'a');
                    if ($fw) {
                        if (flock($fw, LOCK_EX)) {
                            fputcsv($fw, $line);
                            fflush($fw);
                            flock($fw, LOCK_UN);
                        }
                        fclose($fw);
                    }
                }
                setcookie('remember_token', $token, time()+60*60*24*30, '/', '', false, true);
            }
        } else {
            // Log failed login attempt
            log_login_attempt($pdo, $email, 'failed', null, 'Invalid credentials', $remember);
            log_event($pdo, 'user_login', 'Failed login attempt', "Failed login attempt for email '$email' from IP " . get_client_ip(), null, 'medium');
        }
    } catch (Throwable $e) {
        // DB error -> fallback to CSV method below
        error_log('DB auth error: ' . $e->getMessage());
        log_event($pdo, 'user_login', 'Database error during login', $e->getMessage(), null, 'high');
    }
}

// Fallback: CSV-based auth if DB not used or not found
if (!$found) {
    $csv = __DIR__ . DIRECTORY_SEPARATOR . 'registrations.csv';
    if (is_readable($csv)) {
        $fp = fopen($csv, 'r');
        while (($row = fgetcsv($fp)) !== false) {
            if (count($row) < 4) continue;
            [$ts, $username, $e, $hash] = $row;
            if (strcasecmp($e, $email) === 0 && password_verify($password, $hash)) {
                $found = true;
                $_SESSION['user'] = ['username' => $username, 'email' => $e];
                session_regenerate_id(true);

                // Log successful login from CSV
                if ($pdo) {
                    log_login_attempt($pdo, $email, 'success', null, null, $remember);
                    log_event($pdo, 'user_login', 'User logged in via CSV', "User '$username' logged in from CSV data", null, 'low');
                }

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $store = __DIR__ . DIRECTORY_SEPARATOR . 'remember_tokens.csv';
                    $line = [date('c'), $e, password_hash($token, PASSWORD_DEFAULT)];
                    $fw = fopen($store, 'a');
                    if ($fw) {
                        if (flock($fw, LOCK_EX)) {
                            fputcsv($fw, $line);
                            fflush($fw);
                            flock($fw, LOCK_UN);
                        }
                        fclose($fw);
                    }
                    setcookie('remember_token', $token, time()+60*60*24*30, '/', '', false, true);
                }

                break;
            }
        }
        fclose($fp);
        
        if (!$found && $pdo) {
            // Log failed login attempt from CSV
            log_login_attempt($pdo, $email, 'failed', null, 'Invalid credentials (CSV)', $remember);
            log_event($pdo, 'user_login', 'Failed login attempt (CSV)', "Failed login attempt for email '$email' from CSV data", null, 'medium');
        }
    }
}

if ($found) {
    header('Location: deshbord.php');
    exit;
} else {
    echo '<!doctype html><meta charset="utf-8"><title>Login failed</title><p>Invalid credentials. <a href="login.php">Try again</a></p>';
    exit;
}
