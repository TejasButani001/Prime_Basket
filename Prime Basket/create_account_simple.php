<?php
$errors = [];
$success = false;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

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

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $userData = $username . "::" . $email . "::" . $passwordHash . "\n";

        if (file_put_contents('users.txt', $userData, FILE_APPEND | LOCK_EX)) {
            $success = true;
            // Redirect to home page after successful account creation
            header('Location: index.php');
            exit();
        } else {
            $errors['general'] = "Error: Could not save your data. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account - Simple Version</title>
  <link rel="stylesheet" href="CreatAccount.css" />
  <style>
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

      <form id="createAccountForm" action="create_account_simple.php" method="POST" novalidate>
        <div class="input-group">
          <label for="username">Username</label>
          <div class="input-field">
            <input type="text" id="username" name="username" placeholder="Enter your username" required value="<?php echo htmlspecialchars($username); ?>" />
          </div>
          <div id="usernameError" class="error-message"><?php echo $errors['username'] ?? ''; ?></div>
        </div>

        <div class="input-group">
          <label for="email">Email Address</label>
          <div class="input-field">
            <input type="email" id="email" name="email" placeholder="Enter your email address" required value="<?php echo htmlspecialchars($email); ?>" />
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
  </script>
</body>
</html>