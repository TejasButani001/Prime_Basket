<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Snacks - Prime Basket</title>

    <link rel="stylesheet" href="categories.css">
    
</head>

<body>
    
    <header class="header">
        <div class="header-content">
            <div class="logo">Prime Basket</div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="fresh.php">Fresh</a>
                <a href="dairy.php">Dairy</a>
                <a href="bakery.php">Bakery</a>
                <a href="beverages.php">Beverages</a>
                <a href="drygoods.php">Dry Goods</a>
                <a href="frozen.php">Frozen</a>
                <a href="snacks.php">Snacks</a>
                <a href="all-products.php">All Products</a>
                <a href="cart.php">Cart</a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    
    <div class="breadcrumb">
        <div class="breadcrumb-content">
            <nav class="breadcrumb-nav">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Snacks</span>
            </nav>
        </div>
    </div>

    
    <div class="main-container">
        
        <div class="page-header">
            <h1 class="page-title">Snacks & Munchies</h1>
            <p class="page-subtitle">Delicious snacks for every craving and occasion</p>
            
            
            <div class="search-container">
                <div class="search-box">
                    <input type="text" placeholder="Search snacks...">
                    <button type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        
        <div class="filter-section">
            <h3 class="filter-title">Categories</h3>
            <div class="filter-options">
                <a href="#all" class="filter-tag active">All Snacks</a>
                <a href="#chips" class="filter-tag">Chips</a>
                <a href="#cookies" class="filter-tag">Cookies</a>
                <a href="#nuts" class="filter-tag">Nuts & Seeds</a>
                <a href="#chocolates" class="filter-tag">Chocolates</a>
                <a href="#crackers" class="filter-tag">Crackers</a>
                <a href="#healthy" class="filter-tag">Healthy Snacks</a>
            </div>
        </div>

        
        <div class="products-section">
            <h2 class="section-title">Premium Snacks Collection</h2>
            
            <div class="products-grid">
                
                <div class="product-card">
                    <div class="product-badge crispy">Crispy</div>
                    <img src="https://images.unsplash.com/photo-1566478989037-eec170784d0b?w=300&h=300&fit=crop&crop=center" 
                         alt="Potato Chips" class="product-image">
                    <div class="product-name">Classic Potato Chips</div>
                    <div class="product-weight">100g pack</div>
                    <div class="product-price">₹40</div>
                    <div class="price-per-unit">₹400/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge premium">Premium</div>
                    <img src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=300&h=300&fit=crop&crop=center" 
                         alt="Chocolate Cookies" class="product-image">
                    <div class="product-name">Chocolate Chip Cookies</div>
                    <div class="product-weight">200g pack</div>
                    <div class="product-price">₹80</div>
                    <div class="price-per-unit">₹400/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge healthy">Healthy</div>
                    <img src="https://images.unsplash.com/photo-1599599810694-57a2ca8276a8?w=300&h=300&fit=crop&crop=center" 
                         alt="Mixed Nuts" class="product-image">
                    <div class="product-name">Premium Mixed Nuts</div>
                    <div class="product-weight">250g pack</div>
                    <div class="product-price">₹320</div>
                    <div class="price-per-unit">₹1280/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge premium">Premium</div>
                    <img src="https://images.unsplash.com/photo-1549007994-cb92caebd54b?w=300&h=300&fit=crop&crop=center" 
                         alt="Dark Chocolate" class="product-image">
                    <div class="product-name">Dark Chocolate Bar</div>
                    <div class="product-weight">100g bar</div>
                    <div class="product-price">₹150</div>
                    <div class="price-per-unit">₹1500/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge crispy">Crispy</div>
                    <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=300&h=300&fit=crop&crop=center" 
                         alt="Cheese Crackers" class="product-image">
                    <div class="product-name">Cheese Crackers</div>
                    <div class="product-weight">150g pack</div>
                    <div class="product-price">₹65</div>
                    <div class="price-per-unit">₹433/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge healthy">Healthy</div>
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=300&h=300&fit=crop&crop=center" 
                         alt="Caramel Popcorn" class="product-image">
                    <div class="product-name">Caramel Popcorn</div>
                    <div class="product-weight">120g pack</div>
                    <div class="product-price">₹55</div>
                    <div class="price-per-unit">₹458/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge healthy">Healthy</div>
                    <img src="https://images.unsplash.com/photo-1560717845-968823efbee1?w=300&h=300&fit=crop&crop=center" 
                         alt="Granola Bars" class="product-image">
                    <div class="product-name">Granola Energy Bars</div>
                    <div class="product-weight">6 bars pack</div>
                    <div class="product-price">₹180</div>
                    <div class="price-per-unit">₹30/bar</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge healthy">Healthy</div>
                    <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=300&h=300&fit=crop&crop=center" 
                         alt="Trail Mix" class="product-image">
                    <div class="product-name">Fruit & Nut Trail Mix</div>
                    <div class="product-weight">200g pack</div>
                    <div class="product-price">₹240</div>
                    <div class="price-per-unit">₹1200/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge crispy">Crispy</div>
                    <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=300&h=300&fit=crop&crop=center" 
                         alt="Pretzels" class="product-image">
                    <div class="product-name">Salted Pretzels</div>
                    <div class="product-weight">150g pack</div>
                    <div class="product-price">₹70</div>
                    <div class="price-per-unit">₹467/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge premium">Premium</div>
                    <img src="https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?w=300&h=300&fit=crop&crop=center" 
                         alt="Gummy Bears" class="product-image">
                    <div class="product-name">Gummy Bears</div>
                    <div class="product-weight">150g pack</div>
                    <div class="product-price">₹95</div>
                    <div class="price-per-unit">₹633/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge crispy">Crispy</div>
                    <img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?w=300&h=300&fit=crop&crop=center" 
                         alt="Namkeen Mix" class="product-image">
                    <div class="product-name">Spicy Namkeen Mix</div>
                    <div class="product-weight">200g pack</div>
                    <div class="product-price">₹85</div>
                    <div class="price-per-unit">₹425/kg</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div class="product-card">
                    <div class="product-badge healthy">Healthy</div>
                    <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=300&h=300&fit=crop&crop=center" 
                         alt="Protein Bars" class="product-image">
                    <div class="product-name">Protein Energy Bars</div>
                    <div class="product-weight">4 bars pack</div>
                    <div class="product-price">₹220</div>
                    <div class="price-per-unit">₹55/bar</div>
                    <button class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <footer class="footer">
        <div class="footer-content">
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </footer>
</body>

</html>