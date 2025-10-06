<?php
function sanitize($str)
{
  $s = trim($str);
  $s = preg_replace('/[\x00-\x1F\x7F]/u', '', $s);
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $errors[] = 'Invalid request method.';
} else {
  $username = isset($_POST['username']) ? sanitize($_POST['username']) : '';
  $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';
  $confirm = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';

  if (strlen($username) < 2) {
    $errors[] = 'Username must be at least 2 characters.';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address.';
  }
  if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters.';
  }
  if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
  }

  if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    // Try to insert into DB users table if available
    $insertedToDb = false;
    require_once __DIR__ . '/db.php';
    $pdo = db_connect();
    if ($pdo) {
    // Ensure users table exists (safe idempotent operation)
    try {
      $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `username` VARCHAR(100) NOT NULL,
        `email` VARCHAR(255) NOT NULL,
        `password_hash` VARCHAR(255) NOT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_users_email` (`email`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (Throwable $e) {
      // ignore creation errors and fallback to CSV later
      error_log('Could not ensure users table exists: ' . $e->getMessage());
    }
        try {
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)');
            $stmt->execute([':u'=>$username, ':e'=>$email, ':p'=>$hash]);
            $insertedToDb = true;
        } catch (Throwable $ex) {
            // Duplicate email or other DB error; log and fall back to CSV
            error_log('DB registration error: ' . $ex->getMessage());
            // If duplicate email, add friendly message
            if (stripos($ex->getMessage(), 'Duplicate') !== false || stripos($ex->getMessage(), 'duplicate') !== false) {
                $errors[] = 'An account with this email already exists.';
            }
        }
    }

    if (!$insertedToDb && empty($errors)) {
        // fallback to CSV storage
        $csvFile = __DIR__ . DIRECTORY_SEPARATOR . 'registrations.csv';
        $line = [date('c'), $username, $email, $hash];

        $fp = fopen($csvFile, 'a');
        if ($fp === false) {
          $errors[] = 'Unable to open registrations file for writing.';
        } else {
          if (flock($fp, LOCK_EX)) {
            fputcsv($fp, $line);
            fflush($fp);
            flock($fp, LOCK_UN);
          } else {
            $errors[] = 'Unable to obtain file lock.';
          }
          fclose($fp);
        }
    }
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registration Result - Prime Basket</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background: #f6fffb;
      color: #064e47;
      padding: 24px;
    }

    .card {
      max-width: 700px;
      margin: 40px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(3, 7, 18, 0.08);
      padding: 24px;
    }

    .success {
      color: #065f46;
      background: #ecfdf5;
      border: 1px solid #d1fae5;
      padding: 12px;
      border-radius: 6px;
    }

    .error {
      color: #b91c1c;
      background: #fff1f2;
      border: 1px solid #fecaca;
      padding: 12px;
      border-radius: 6px;
    }

    ul {
      margin: 0.5rem 0 0 1.2rem;
    }

    a.button {
      display: inline-block;
      margin-top: 16px;
      padding: 10px 14px;
      background: #0f766e;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
    }
  </style>
</head>

<body>
  <div class="card">
    <h2>Registration Result</h2>
    <?php if (!empty($errors)): ?>
      <div class="error">
        <strong>There were problems with your submission:</strong>
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p><a class="button" href="LoginData.html">Back to registration</a></p>
    <?php else: ?>
      <div class="success">
        <strong>Thank you!</strong>
        <p>Your registration was recorded. Instructors can view records in the CSV.</p>
      </div>
      <p><a class="button" href="index.php">Go to Prime Basket</a></p>
    <?php endif; ?>
  </div>
</body>

</html>