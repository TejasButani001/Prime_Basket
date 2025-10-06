<!DOCTYPE  html >
<html  lang ="en">

<head>
    <meta  charset ="UTF-8" />
    <meta  name ="viewport"  content ="width=device-width, initial-scale=1" />
    <title>Bakery Products - Prime Basket</title>

    <link  rel ="stylesheet"  href ="categories.css">
    
</head>

<body>
    
    <header  class ="header">
        <div  class ="header-content">
            <div  class ="logo">Prime Basket</div>
            <nav  class ="nav-links">
                <a  href ="index.php">Home</a>
                <a  href ="fresh.php">Fresh</a>
                <a  href ="dairy.php">Dairy</a>
                <a  href ="bakery.php">Bakery</a>
                <a  href ="all-products.php">All Products</a>
                <a  href ="cart.php">Cart</a>
                <a  href ="login.php">Login</a>
            </nav>
        </div>
    </header>

    
    <div  class ="breadcrumb">
        <div  class ="breadcrumb-content">
            <nav  class ="breadcrumb-nav">
                <a  href ="index.php">Home</a>
                <span>/</span>
                <span>Bakery Products</span>
            </nav>
        </div>
    </div>

    
    <div  class ="main-container">
        
        <div  class ="page-header">
            <h1  class ="page-title">Bakery Products</h1>
            <p  class ="page-subtitle">Freshly baked goods delivered warm to your doorstep</p>
            
            
            <div  class ="search-container">
                <div  class ="search-box">
                    <input  type ="text"  placeholder ="Search bakery items...">
                    <button  type ="button">
                        <i  class ="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        
        <div  class ="filter-section">
            <h3  class ="filter-title">Categories</h3>
            <div  class ="filter-options">
                <a  href ="#all"  class ="filter-tag active">All Bakery</a>
                <a  href ="#bread"  class ="filter-tag">Bread</a>
                <a  href ="#pastries"  class ="filter-tag">Pastries</a>
                <a  href ="#cakes"  class ="filter-tag">Cakes</a>
                <a  href ="#cookies"  class ="filter-tag">Cookies</a>
                <a  href ="#muffins"  class ="filter-tag">Muffins</a>
                <a  href ="#artisan"  class ="filter-tag">Artisan</a>
            </div>
        </div>

        
        <div  class ="products-section">
            <h2  class ="section-title">Fresh Baked Collection</h2>
            
            <div  class ="products-grid">
                
                <div  class ="product-card">
                    <div  class ="product-badge artisan">Artisan</div>
                    <img  src ="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=300&h=300&fit=crop&crop=center" 
                          alt ="Artisan Bread"  class ="product-image">
                    <div  class ="product-name">Artisan Sourdough Bread</div>
                    <div  class ="product-weight">1 loaf</div>
                    <div  class ="product-price">₹120</div>
                    <div  class ="price-per-unit">₹120/loaf</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1549346146-4aa3bc8a4cd7?w=300&h=300&fit=crop&crop=center" 
                          alt ="Fresh Croissants"  class ="product-image">
                    <div  class ="product-name">Butter Croissants</div>
                    <div  class ="product-weight">6 pieces</div>
                    <div  class ="product-price">₹180</div>
                    <div  class ="price-per-unit">₹30/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=300&h=300&fit=crop&crop=center" 
                          alt ="Chocolate Cake"  class ="product-image">
                    <div  class ="product-name">Chocolate Fudge Cake</div>
                    <div  class ="product-weight">500 g</div>
                    <div  class ="product-price">₹450</div>
                    <div  class ="price-per-unit">₹900/kg</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=300&h=300&fit=crop&crop=center" 
                          alt ="Burger Buns"  class ="product-image">
                    <div  class ="product-name">Sesame Burger Buns</div>
                    <div  class ="product-weight">6 pieces</div>
                    <div  class ="product-price">₹48</div>
                    <div  class ="price-per-unit">₹8/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=300&h=300&fit=crop&crop=center" 
                          alt ="Danish Pastries"  class ="product-image">
                    <div  class ="product-name">Danish Pastries</div>
                    <div  class ="product-weight">4 pieces</div>
                    <div  class ="product-price">₹240</div>
                    <div  class ="price-per-unit">₹60/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=300&h=300&fit=crop&crop=center" 
                          alt ="Chocolate Chip Cookies"  class ="product-image">
                    <div  class ="product-name">Chocolate Chip Cookies</div>
                    <div  class ="product-weight">12 pieces</div>
                    <div  class ="product-price">₹120</div>
                    <div  class ="price-per-unit">₹10/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1607958996333-41aef7caefaa?w=300&h=300&fit=crop&crop=center" 
                          alt ="Blueberry Muffins"  class ="product-image">
                    <div  class ="product-name">Blueberry Muffins</div>
                    <div  class ="product-weight">6 pieces</div>
                    <div  class ="product-price">₹210</div>
                    <div  class ="price-per-unit">₹35/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1586444248902-2f64eddc13df?w=300&h=300&fit=crop&crop=center" 
                          alt ="Whole Wheat Bread"  class ="product-image">
                    <div  class ="product-name">Whole Wheat Bread</div>
                    <div  class ="product-weight">1 loaf</div>
                    <div  class ="product-price">₹65</div>
                    <div  class ="price-per-unit">₹65/loaf</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1551024601-bec78aea704b?w=300&h=300&fit=crop&crop=center" 
                          alt ="Glazed Donuts"  class ="product-image">
                    <div  class ="product-name">Glazed Donuts</div>
                    <div  class ="product-weight">6 pieces</div>
                    <div  class ="product-price">₹180</div>
                    <div  class ="price-per-unit">₹30/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=300&h=300&fit=crop&crop=center" 
                          alt ="Everything Bagels"  class ="product-image">
                    <div  class ="product-name">Everything Bagels</div>
                    <div  class ="product-weight">6 pieces</div>
                    <div  class ="product-price">₹150</div>
                    <div  class ="price-per-unit">₹25/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=300&h=300&fit=crop&crop=center" 
                          alt ="Cinnamon Rolls"  class ="product-image">
                    <div  class ="product-name">Cinnamon Rolls</div>
                    <div  class ="product-weight">4 pieces</div>
                    <div  class ="product-price">₹160</div>
                    <div  class ="price-per-unit">₹40/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge artisan">Artisan</div>
                    <img  src ="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=300&h=300&fit=crop&crop=center" 
                          alt ="Focaccia Bread"  class ="product-image">
                    <div  class ="product-name">Herb Focaccia</div>
                    <div  class ="product-weight">1 piece</div>
                    <div  class ="product-price">₹140</div>
                    <div  class ="price-per-unit">₹140/piece</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <footer  class ="footer">
        <div  class ="footer-content">
            <a  href ="index.php"  class ="back-link">
                <i  class ="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </footer>

    <script>
        
        function addToCart() {
            alert('Successfully added to cart!');
        }
        
        
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.onclick = addToCart;
        });
    </script>
</body>

</html>