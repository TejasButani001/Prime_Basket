<?php
// Database configuration and connection functions
$DB_HOST = 'localhost';
$DB_USER = 'root';      
$DB_PASS = '';          
$DB_NAME = 'prime_basket';

// MySQLi connection for legacy compatibility
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

// PDO connection function for modern database operations
function db_connect() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
    
    try {
        $dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

// Helper function to get client IP address
function get_client_ip() {
    $ip_keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($ip_keys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

// Helper function to get user agent
function get_user_agent() {
    return $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
}

// Helper function to log events
function log_event($pdo, $event_type, $title, $details = null, $user_id = null, $severity = 'low') {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO events (event_type, title, details, user_id, ip_address, severity) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $event_type,
            $title,
            $details,
            $user_id,
            get_client_ip(),
            $severity
        ]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Failed to log event: " . $e->getMessage());
        return false;
    }
}

// Helper function to log login attempts
function log_login_attempt($pdo, $email, $status, $user_id = null, $failure_reason = null, $remember_me = false) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO login_logs (user_id, email, ip_address, user_agent, login_status, failure_reason, remember_me) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            $email,
            get_client_ip(),
            get_user_agent(),
            $status,
            $failure_reason,
            $remember_me
        ]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Failed to log login attempt: " . $e->getMessage());
        return false;
    }
}

// Helper function to log account creation
function log_account_creation($pdo, $user_id, $username, $email, $status = 'success', $failure_reason = null) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO account_creation_logs (user_id, username, email, ip_address, user_agent, status, failure_reason) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            $username,
            $email,
            get_client_ip(),
            get_user_agent(),
            $status,
            $failure_reason
        ]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Failed to log account creation: " . $e->getMessage());
        return false;
    }
}
?>
