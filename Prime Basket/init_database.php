<?php
// Database initialization script for Prime Basket
// Run this script to set up the database with all necessary tables

require_once 'db.php';

echo "<h2>Prime Basket Database Initialization</h2>\n";
echo "<p>Setting up database tables...</p>\n";

try {
    $pdo = db_connect();
    if (!$pdo) {
        throw new Exception("Failed to connect to database");
    }
    
    // Read and execute the SQL initialization file
    $sql_file = __DIR__ . '/sql/init.sql';
    if (!file_exists($sql_file)) {
        throw new Exception("SQL initialization file not found: $sql_file");
    }
    
    $sql_content = file_get_contents($sql_file);
    $statements = explode(';', $sql_content);
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            $pdo->exec($statement);
            $success_count++;
            echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>\n";
        } catch (PDOException $e) {
            $error_count++;
            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>\n";
        }
    }
    
    echo "<h3>Initialization Complete</h3>\n";
    echo "<p>Successfully executed: $success_count statements</p>\n";
    echo "<p>Errors: $error_count statements</p>\n";
    
    // Verify tables were created
    $tables = ['users', 'login_logs', 'remember_tokens', 'events', 'account_creation_logs'];
    echo "<h3>Table Verification</h3>\n";
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<p style='color: green;'>✓ Table '$table' exists</p>\n";
            } else {
                echo "<p style='color: red;'>✗ Table '$table' not found</p>\n";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>✗ Error checking table '$table': " . $e->getMessage() . "</p>\n";
        }
    }
    
    // Log the initialization event
    log_event($pdo, 'system_event', 'Database initialized', 'Database initialization script completed successfully', null, 'medium');
    
    echo "<h3>Next Steps</h3>\n";
    echo "<p>1. Your database is now ready to use</p>\n";
    echo "<p>2. All user registrations, logins, and events will be automatically logged</p>\n";
    echo "<p>3. You can view logs in the database tables</p>\n";
    echo "<p><a href='index.php'>Go to Prime Basket Home</a></p>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Fatal Error: " . $e->getMessage() . "</p>\n";
    echo "<p>Please check your database configuration in db.php</p>\n";
}
?>
