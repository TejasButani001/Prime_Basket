<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Basket - Home</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<header>
    <div class="header-container">
        <div class="logo">
            <div class="logo-icon"> 🛒 </div>
            <h1>Prime Basket</h1>
        </div>
        <div class="header-search">
            <i class="search-icon"> 🔍 </i>
            <input type="text" placeholder="Search for products, brands and more...">
        </div>
        <div class="nav-menu">
            <a href="login.php" class="nav-btn">
                <img src="user.png" alt="User">
                Login
            </a>
            <a href="help.php" class="nav-btn">
                <img src="help.jpg" alt="Help">
                Help
            </a>
            <a href="all-products.php" class="nav-btn">
                All Products
            </a>
            <a href="cart.php" class="nav-btn">
                <img src="trolley.png" alt="Cart">
                Cart
            </a>
            <a href="about.php" class="nav-btn">About</a>
            <a href="FAQ.php" class="nav-btn">FAQs</a>
        </div>
    </div>
</header>

<div class="hero">
    <img src="shop.jpg" alt="Shop Banner">
    <div class="hero-text">
        <h2>Welcome to Prime Basket</h2>
        <p>Premium Quality Groceries Delivered Fresh to Your Doorstep</p>
        <div class="hero-buttons">
            <button class="btn-primary">Shop Now</button>
            <button class="btn-secondary">View Offers</button>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <h4>10K+</h4>
                <p>Happy Customers</p>
            </div>
            <div class="stat">
                <h4>500+</h4>
                <p>Products</p>
            </div>
            <div class="stat">
                <h4>24/7</h4>
                <p>Support</p>
            </div>
        </div>
    </div>
</div>

<div class="category-section">
    <h2>Shop by Category</h2>
    <div class="category-grid">
        <div class="category-card">
            <div class="category-icon"> 🥬 </div>
            <h3>Fresh Produce</h3>
            <p>Farm-fresh fruits and vegetables delivered daily</p>
            <a href="fresh.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🥛 </div>
            <h3>Dairy Products</h3>
            <p>Pure milk, cheese, yogurt and dairy essentials</p>
            <a href="dairy.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🍞 </div>
            <h3>Bakery Items</h3>
            <p>Freshly baked bread, cakes and pastries</p>
            <a href="bakery.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🥤 </div>
            <h3>Beverages</h3>
            <p>Refreshing drinks, juices and healthy beverages</p>
            <a href="beverages.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🌾 </div>
            <h3>Dry Goods</h3>
            <p>Rice, pulses, grains and cooking essentials</p>
            <a href="drygoods.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🧊 </div>
            <h3>Frozen Foods</h3>
            <p>Frozen vegetables, fruits and ready-to-cook meals</p>
            <a href="frozen.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🍿 </div>
            <h3>Snacks</h3>
            <p>Chips, nuts, cookies and healthy snacks</p>
            <a href="Snacks.php"><button>Shop Now</button></a>
        </div>
        <div class="category-card">
            <div class="category-icon"> 🏠 </div>
            <h3>Household</h3>
            <p>Cleaning supplies, detergents and home care</p>
            <a href="Household.php"><button>Shop Now</button></a>
        </div>
    </div>
</div>

<div class="featured-section">
    <h2>Featured Products</h2>
    <div class="featured-grid">
        <div class="product-card">
            <div class="product-badge badge-sale">SALE</div>
            <img src="milk.jpg" alt="Fresh Milk" class="product-img">
            <h3>Fresh Milk</h3>
            <div class="price">
                <span class="old-price">₹60</span>
                <span class="new-price">₹45</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <div class="product-card">
            <div class="product-badge badge-new">NEW</div>
            <img src="Cookies.jpg" alt="Cookies" class="product-img">
            <h3>Premium Cookies</h3>
            <div class="price">
                <span class="new-price">₹120</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <div class="product-card">
            <img src="OrangeJuice.jpg" alt="Orange Juice" class="product-img">
            <h3>Fresh Orange Juice</h3>
            <div class="price">
                <span class="new-price">₹80</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <div class="product-card">
            <div class="product-badge badge-organic">ORGANIC</div>
            <img src="Bun.jpg" alt="Organic Bread" class="product-img">
            <h3>Organic Whole Wheat Bread</h3>
            <div class="price">
                <span class="new-price">₹65</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <div class="product-card">
            <img src="Cheese.jpg" alt="Cheese" class="product-img">
            <h3>Premium Cheese</h3>
            <div class="price">
                <span class="old-price">₹200</span>
                <span class="new-price">₹175</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <div class="product-card">
            <div class="product-badge badge-fresh">FRESH</div>
            <img src="Yogurt.jpg" alt="Yogurt" class="product-img">
            <h3>Greek Yogurt</h3>
            <div class="price">
                <span class="new-price">₹95</span>
            </div>
            <button class="add-to-cart">Add to Cart</button>
        </div>
    </div>
</div>

<div class="testimonials-section">
    <h2>What Our Customers Say</h2>
    <div class="testimonials-grid">
        <div class="testimonial-card">
            <div class="stars"> ⭐⭐⭐⭐⭐ </div>
            <p>"Amazing quality products and super fast delivery. Prime Basket has become my go-to for all grocery needs!"</p>
            <div class="customer">
                <strong>- Sarah Johnson</strong>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="stars"> ⭐⭐⭐⭐⭐ </div>
            <p>"Fresh products, great prices, and excellent customer service. Highly recommended!"</p>
            <div class="customer">
                <strong>- Mike Chen</strong>
            </div>
        </div>
        <div class="testimonial-card">
            <div class="stars"> ⭐⭐⭐⭐⭐ </div>
            <p>"The convenience of shopping from home with quality guarantee. Love Prime Basket!"</p>
            <div class="customer">
                <strong>- Priya Sharma</strong>
            </div>
        </div>
    </div>
</div>

<div class="newsletter-section">
    <h2>Stay Updated</h2>
    <p>Subscribe to our newsletter for exclusive offers and fresh updates</p>
    <div class="newsletter-form">
        <input type="email" placeholder="Enter your email address">
        <button>Subscribe</button>
    </div>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-column">
                <h3>Prime Basket</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#">In News</a></li>
                    <li><a href="#">Green Prime Basket</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Affiliate</a></li>
                    <li><a href="#">Terms and Conditions</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Help</h3>
                <ul>
                    <li><a href="FAQ.php">FAQs</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">My Wallet FAQs</a></li>
                    <li><a href="#">My Wallet T&Cs</a></li>
                    <li><a href="#">Vendor Connect</a></li>
                </ul>
            </div>
            <div class="footer-column footer-brand">
                <div class="brand-logo">
                    <h2>Prime Basket</h2>
                    <span>A Premium Grocery Store</span>
                </div>
                <div class="app-download">
                    <a href="#" class="app-btn">
                        <i class="fab fa-google-play"></i>
                        <span>Get it on<br><strong>Google Play</strong></span>
                    </a>
                    <a href="#" class="app-btn">
                        <i class="fab fa-apple"></i>
                        <span>Download on the<br><strong>App Store</strong></span>
                    </a>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>