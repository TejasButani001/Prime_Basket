<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prime Basket - Sign In to Your Account</title>

<link rel="stylesheet" href="login.css">

</head>
<body>

<div class="nav-header">
    <div class="logo">
        <i class="fas fa-shopping-cart"></i>
        PRIME BASKET
    </div>
    <a href="index.php" class="home-btn">
        <i class="fas fa-home"></i> Back to Home
    </a>
</div>


<div class="main-container">
    
    <div class="info-panel">
        <div class="brand-info">
            <h1>Welcome Back!</h1>
            <p>Sign in to access your personalized shopping experience with fresh groceries delivered to your doorstep.</p>
        </div>
        
        <div class="features">
            <div class="feature-item">
                <i class="fas fa-truck"></i>
                <div>
                    <h3>Fast Delivery</h3>
                    <p>Same-day delivery available</p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-leaf"></i>
                <div>
                    <h3>Fresh Products</h3>
                    <p>Farm-fresh guaranteed quality</p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <div>
                    <h3>24/7 Support</h3>
                    <p>Always here to help you</p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <h3>Secure Shopping</h3>
                    <p>Safe & encrypted transactions</p>
                </div>
            </div>
        </div>
        
        <div class="stats">
            <div class="stat-item">
                <h3>10K+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <h3>500+</h3>
                <p>Products</p>
            </div>
            <div class="stat-item">
                <h3>98%</h3>
                <p>Satisfaction</p>
            </div>
        </div>
    </div>
    
    
    <div class="login-panel">
        <div class="login-header">
            <h2>Sign In</h2>
            <p>Enter your credentials to access your account</p>
        </div>
        
        <form class="login-form" id="loginForm" action="authanticate.php" method="post" novalidate>
            <div class="input-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <i class="fas fa-envelope"></i>
                </div>
                <div id="emailError" class="error-message"></div>
            </div>
            
            <div class="input-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <i class="fas fa-lock"></i>
                </div>
                <div id="passwordError" class="error-message"></div>
            </div>
            
            <div class="forgot-password">
                <a href="#" id="forgotPassword">Forgot your password?</a>
            </div>
            <div style="margin:8px 0;">
                <label><input type="checkbox" name="remember" value="1"> Remember me</label>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
            
            <div class="divider">
                <span>New to Prime Basket?</span>
            </div>
            
            <div class="signup-link">
                <p>Don't have an account yet?</p>
                <a href="CreatAccount.php">
                    <i class="fas fa-user-plus"></i> Create Account
                </a>
            </div>
        </form>
    </div>
</div>


</body>
</html>