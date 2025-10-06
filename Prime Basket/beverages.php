<!DOCTYPE  html >
<html  lang ="en">

<head>
    <meta  charset ="UTF-8" />
    <meta  name ="viewport"  content ="width=device-width, initial-scale=1" />
    <title>Beverages - Prime Basket</title>

    <link  rel ="stylesheet"  href ="beverages.css">
    <link rel="stylesheet" href="categories.css">
    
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
                <a  href ="beverages.php">Beverages</a>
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
                <span>Beverages</span>
            </nav>
        </div>
    </div>

    
    <div  class ="main-container">
        
        <div  class ="page-header">
            <h1  class ="page-title">Beverages</h1>
            <p  class ="page-subtitle">Refreshing drinks to quench your thirst, delivered fresh</p>
            
            
            <div  class ="search-container">
                <div  class ="search-box">
                    <input  type ="text"  placeholder ="Search beverages...">
                    <button  type ="button">
                        <i  class ="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>

        
        <div  class ="filter-section">
            <h3  class ="filter-title">Categories</h3>
            <div  class ="filter-options">
                <a  href ="#all"  class ="filter-tag active">All Beverages</a>
                <a  href ="#soft"  class ="filter-tag">Soft Drinks</a>
                <a  href ="#juices"  class ="filter-tag">Juices</a>
                <a  href ="#water"  class ="filter-tag">Water</a>
                <a  href ="#tea"  class ="filter-tag">Tea & Coffee</a>
                <a  href ="#energy"  class ="filter-tag">Energy Drinks</a>
                <a  href ="#milkshakes"  class ="filter-tag">Milkshakes</a>
            </div>
        </div>

        
        <div  class ="products-section">
            <h2  class ="section-title">Fresh Beverage Collection</h2>
            
            <div  class ="products-grid">
                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1581636625402-29b2a704ef13?w=300&h=300&fit=crop&crop=center" 
                          alt ="Coca Cola"  class ="product-image">
                    <div  class ="product-name">Coca Cola</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹40</div>
                    <div  class ="price-per-unit">₹80/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge organic">Organic</div>
                    <img  src ="https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?w=300&h=300&fit=crop&crop=center" 
                          alt ="Fresh Orange Juice"  class ="product-image">
                    <div  class ="product-name">Fresh Orange Juice</div>
                    <div  class ="product-weight">1 liter</div>
                    <div  class ="product-price">₹120</div>
                    <div  class ="price-per-unit">₹120/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1622597467836-f3285f2131b8?w=300&h=300&fit=crop&crop=center" 
                          alt ="Mineral Water"  class ="product-image">
                    <div  class ="product-name">Mineral Water</div>
                    <div  class ="product-weight">1 liter bottle</div>
                    <div  class ="product-price">₹20</div>
                    <div  class ="price-per-unit">₹20/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1567103472667-6898f3c8ec7d?w=300&h=300&fit=crop&crop=center" 
                          alt ="Energy Drink"  class ="product-image">
                    <div  class ="product-name">Red Bull Energy Drink</div>
                    <div  class ="product-weight">250ml can</div>
                    <div  class ="product-price">₹110</div>
                    <div  class ="price-per-unit">₹440/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge organic">Organic</div>
                    <img  src ="https://images.unsplash.com/photo-1559181567-c3190ca9959b?w=300&h=300&fit=crop&crop=center" 
                          alt ="Apple Juice"  class ="product-image">
                    <div  class ="product-name">Fresh Apple Juice</div>
                    <div  class ="product-weight">1 liter</div>
                    <div  class ="product-price">₹140</div>
                    <div  class ="price-per-unit">₹140/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge organic">Organic</div>
                    <img  src ="https://images.unsplash.com/photo-1556881073-4b3b2ba8ea15?w=300&h=300&fit=crop&crop=center" 
                          alt ="Green Tea"  class ="product-image">
                    <div  class ="product-name">Organic Green Tea</div>
                    <div  class ="product-weight">100 tea bags</div>
                    <div  class ="product-price">₹250</div>
                    <div  class ="price-per-unit">₹2.5/bag</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=300&h=300&fit=crop&crop=center" 
                          alt ="Mango Smoothie"  class ="product-image">
                    <div  class ="product-name">Mango Smoothie</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹80</div>
                    <div  class ="price-per-unit">₹160/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge organic">Organic</div>
                    <img  src ="https://images.unsplash.com/photo-1481671703460-040cb8a2d909?w=300&h=300&fit=crop&crop=center" 
                          alt ="Coconut Water"  class ="product-image">
                    <div  class ="product-name">Fresh Coconut Water</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹60</div>
                    <div  class ="price-per-unit">₹120/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=300&h=300&fit=crop&crop=center" 
                          alt ="Fresh Lemonade"  class ="product-image">
                    <div  class ="product-name">Fresh Lemonade</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹45</div>
                    <div  class ="price-per-unit">₹90/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge premium">Premium</div>
                    <img  src ="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=300&h=300&fit=crop&crop=center" 
                          alt ="Coffee"  class ="product-image">
                    <div  class ="product-name">Premium Coffee Beans</div>
                    <div  class ="product-weight">500g pack</div>
                    <div  class ="product-price">₹450</div>
                    <div  class ="price-per-unit">₹900/kg</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=300&h=300&fit=crop&crop=center" 
                          alt ="Iced Tea"  class ="product-image">
                    <div  class ="product-name">Lemon Iced Tea</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹55</div>
                    <div  class ="price-per-unit">₹110/liter</div>
                    <button  class ="add-to-cart">
                        <i  class ="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                </div>

                
                <div  class ="product-card">
                    <div  class ="product-badge fresh">Fresh</div>
                    <img  src ="https://images.unsplash.com/photo-1541518763669-27fef04b14ea?w=300&h=300&fit=crop&crop=center" 
                          alt ="Sparkling Water"  class ="product-image">
                    <div  class ="product-name">Sparkling Water</div>
                    <div  class ="product-weight">500ml bottle</div>
                    <div  class ="product-price">₹35</div>
                    <div  class ="price-per-unit">₹70/liter</div>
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
        
        
        document.querySelectorAll('.add-to-cart').forEach(button  => {
            button.onclick  = addToCart;
        });
    </script>
</body>

</html>