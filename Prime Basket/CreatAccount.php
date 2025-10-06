<?php
// create_account.php
session_start();
include 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize + fetch
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // server-side validation
    if (strlen($username) < 3 || strlen($username) > 50) {
        $errors['username'] = "Username must be 3-50 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email address.";
    }
    if (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters.";
    }
    if ($password !== $confirmPassword) {
        $errors['confirmPassword'] = "Passwords do not match.";
    }

    // if no validation errors, check uniqueness and insert
    if (empty($errors)) {
        // check username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // existing user/email
            // find which one
            $stmt->close();
            $stmt2 = $conn->prepare("SELECT username, email FROM users WHERE username = ? OR email = ? LIMIT 1");
            $stmt2->bind_param('ss', $username, $email);
            $stmt2->execute();
            $stmt2->bind_result($u_db, $e_db);
            $stmt2->fetch();
            $stmt2->close();
            if (strcasecmp($username, $u_db) === 0) $errors['username'] = "Username already taken.";
            if (strcasecmp($email, $e_db) === 0) $errors['email'] = "Email already registered.";
        } else {
            $stmt->close();
            // hash password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $ins = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $username, $email, $passwordHash);

            if ($ins->execute()) {
                $new_user_id = $conn->insert_id;
                
                // Log account creation in database
                $pdo = db_connect();
                if ($pdo) {
                    log_account_creation($pdo, $new_user_id, $username, $email, 'success');
                    log_event($pdo, 'user_registration', 'New user registered', "User '$username' registered with email '$email'", $new_user_id, 'medium');
                }
                
                header('Location: index.php');
                exit();
            } else {
                $errors['general'] = "Failed to create account. Please try again later.";
                
                // Log failed account creation
                $pdo = db_connect();
                if ($pdo) {
                    log_event($pdo, 'user_registration', 'Account creation failed', "Failed to create account for '$username' with email '$email'", null, 'high');
                }
            }
            $ins->close();
        }
    } else {
        // Log validation errors
        $pdo = db_connect();
        if ($pdo) {
            log_event($pdo, 'user_registration', 'Account creation validation failed', 'Validation errors: ' . implode(', ', $errors), null, 'low');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account - Prime Basket</title>
  <link rel="stylesheet" href="CreatAccount.css" />
  <style>
    /* small inline CSS for error display (you can move to your CSS file) */
    .error-message { color: #b00020; margin-top: 6px; font-size: 0.9rem; }
    .success-message { background:#e6ffed; border:1px solid #6fd57f; padding:10px; color:#0b6b30; display:<?php echo $success ? 'block' : 'none'; ?>; margin-bottom:12px; }
  </style>
</head>
<body>
  <header> ... same header markup as your file ... </header>

  <div class="main-container">
    <div class="form-container">
      <div class="form-header">
        <h1>Create Account</h1>
        <p>Join Prime Basket and start shopping for fresh groceries</p>
      </div>

      <div id="successMessage" class="success-message">
        Account created successfully! Welcome to Prime Basket!
      </div>

      <form id="createAccountForm" method="POST" novalidate>
        <div class="input-group">
          <label for="username">Username</label>
          <div class="input-field">
            <input type="text" id="username" name="username" placeholder="Enter your username" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" />
          </div>
          <div id="usernameError" class="error-message"><?php echo $errors['username'] ?? ''; ?></div>
        </div>

        <div class="input-group">
          <label for="email">Email Address</label>
          <div class="input-field">
            <input type="email" id="email" name="email" placeholder="Enter your email address" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" />
          </div>
          <div id="emailError" class="error-message"><?php echo $errors['email'] ?? ''; ?></div>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <div class="input-field">
            <input type="password" id="password" name="password" placeholder="Create a strong password" required />
          </div>
          <div id="passwordError" class="error-message"><?php echo $errors['password'] ?? ''; ?></div>
        </div>

        <div class="input-group">
          <label for="confirmPassword">Confirm Password</label>
          <div class="input-field">
            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required />
          </div>
          <div id="confirmPasswordError" class="error-message"><?php echo $errors['confirmPassword'] ?? ''; ?></div>
        </div>

        <div class="error-message"><?php echo $errors['general'] ?? ''; ?></div>

        <button type="submit" class="submit-btn">Create Account</button>
      </form>

      <div class="login-link">
        <p>Already have an account?</p>
        <a href="login.php">Sign In</a>
      </div>
    </div>
  </div>

  <script>
    // lightweight client-side validation (optional but friendly)
    const form = document.getElementById('createAccountForm');
    form.addEventListener('submit', function(e) {
      // clear previous
      document.getElementById('usernameError').textContent = '';
      document.getElementById('emailError').textContent = '';
      document.getElementById('passwordError').textContent = '';
      document.getElementById('confirmPasswordError').textContent = '';

      let ok = true;
      const username = document.getElementById('username').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirmPassword').value;

      if (username.length < 3) {
        document.getElementById('usernameError').textContent = 'Username must be at least 3 characters.';
        ok = false;
      }
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email.';
        ok = false;
      }
      if (password.length < 8) {
        document.getElementById('passwordError').textContent = 'Password must be at least 8 characters.';
        ok = false;
      }
      if (password !== confirmPassword) {
        document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
        ok = false;
      }

      if (!ok) e.preventDefault();
    });
  </script>
</body>
</html>
