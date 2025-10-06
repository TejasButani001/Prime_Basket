<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Account - Prime Basket</title>

    <link rel="stylesheet" href="CreatAccount.css" />

  </head>

  <body>
    <header>
      <div class="header-container">
        <div class="logo">
          <h1>Prime Basket</h1>
        </div>

        <div class="nav-menu">
          <a href="login.html" class="nav-btn">
            <img src="user.png" alt="User" />
            Login
          </a>
          <a href="help.html" class="nav-btn">
            <img src="help.jpg" alt="Help" />
            Help
          </a>
          <a href="all-products.html" class="nav-btn"> All Products </a>
          <a href="cart.html" class="nav-btn">
            <img src="trolley.png" alt="Cart" />
            Cart
          </a>
          <a href="about.html" class="nav-btn">About</a>
          <a href="FAQ.html" class="nav-btn">FAQs</a>
        </div>
      </div>
    </header>

    <div class="main-container">
      <div class="breadcrumb">
        <a href="index.html">Home</a>
        <span>></span>
        <span>Create Account</span>
      </div>

      <div class="form-container">
        <div class="form-header">
          <h1>Create Account</h1>
          <p>Join Prime Basket and start shopping for fresh groceries</p>
        </div>

        <div id="successMessage" class="success-message">
          <i class="fas fa-check-circle"></i>
          Account created successfully! Welcome to Prime Basket!
        </div>

  <form id="createAccountForm" action="save_registration.html" method="post" novalidate>
          <div class="input-group">
            <label for="username">Username</label>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                required
              />
            </div>
            <div id="usernameError" class="error-message"></div>
          </div>

          <div class="input-group">
            <label for="email">Email Address</label>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                required
              />
            </div>
            <div id="emailError" class="error-message"></div>
          </div>

          <div class="input-group">
            <label for="password">Password</label>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a strong password"
                required
              />
            </div>
            <div id="passwordError" class="error-message"></div>
          </div>

          <div class="input-group">
            <label for="confirmPassword">Confirm Password</label>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input
                type="password"
                id="confirmPassword"
                name="confirmPassword"
                placeholder="Confirm your password"
                required
              />
            </div>
            <div id="confirmPasswordError" class="error-message"></div>
          </div>

          <button type="submit" class="submit-btn">
            <i class="fas fa-user-plus"></i>
            Create Account
          </button>
        </form>

        <div class="login-link">
          <p>Already have an account?</p>
          <a href="login.html">
            <i class="fas fa-sign-in-alt"></i>
            Sign In
          </a>
        </div>
      </div>
    </div>
        <script src="Prime Basket/scripts/creataccount.js"></script>
  </body>
</html>
