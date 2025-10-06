<!DOCTYPE  html >
<html  lang ="en">

<head>
    <meta  charset ="UTF-8">
    <meta  name ="viewport"  content ="width=device-width, initial-scale=1.0">
    <title>About Us - Prime Basket | Premium Online Grocery Store</title>
    <link  rel ="stylesheet"  href ="about.css">
</head>

<body>
    
    <header  class ="header">
        <div  class ="header-content">
            <div  class ="logo">
                <h1>Prime Basket</h1>
            </div>
            <div  class ="nav-links">
                <a  href ="help.php">Help</a>
                <a  href ="FAQ.php">FAQs</a>
                <a  href ="#contact">Contact</a>
                <a  href ="index.php"  class ="home-btn">Back to Store</a>
            </div>
        </div>
    </header>

    
    <section  class ="hero-section">
        <div  class ="hero-content">
            <h1>About Prime Basket</h1>
            <p>Transforming the way India shops for groceries, one delivery at a time</p>
        </div>
    </section>

    
    <div  class ="main-content">
        
        <section  class ="story-section">
            <div  class ="story-content">
                <h2>Our Story</h2>
                <p>Founded with a vision to revolutionize grocery shopping in India, Prime Basket has grown from a small startup to one of the country's leading online grocery platforms. We started with a simple belief - everyone deserves access to fresh, quality groceries at affordable prices.</p>
                
                <p>Today, we serve thousands of customers across multiple cities, partnering with local farmers and trusted suppliers to bring you the finest products. Our journey is driven by innovation, customer satisfaction, and a commitment to making grocery shopping convenient and enjoyable.</p>
                
                <p>From farm-fresh vegetables to pantry essentials, we've built a supply chain that ensures quality and freshness at every step. Our technology-driven approach helps us understand customer needs better and deliver personalized shopping experiences.</p>
            </div>
            <div  class ="story-image">
                <img  src ="g1.jpg"  alt ="Prime Basket Story"  style ="width: 100%; max-width: 500px;">
            </div>
        </section>
    </div>

    
    <section  class ="mvv-section">
        <div  class ="mvv-container">
            <div  class ="mvv-grid">
                <div  class ="mvv-card">
                    <div  class ="mvv-icon">
                        <i  class ="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To make grocery shopping convenient, affordable, and accessible for every Indian household by leveraging technology and building strong partnerships with farmers and suppliers.</p>
                </div>
                
                <div  class ="mvv-card">
                    <div  class ="mvv-icon">
                        <i  class ="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become India's most trusted and preferred online grocery platform, connecting millions of customers with fresh, quality products while supporting local communities.</p>
                </div>
                
                <div  class ="mvv-card">
                    <div  class ="mvv-icon">
                        <i  class ="fas fa-heart"></i>
                    </div>
                    <h3>Our Values</h3>
                    <p>Quality, Trust, Innovation, and Customer-centricity. We believe in transparency, sustainability, and creating value for all our stakeholders - customers, farmers, and partners.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section  class ="stats-section">
        <div  class ="stats-container">
            <h2>Prime Basket in Numbers</h2>
            <div  class ="stats-grid">
                <div  class ="stat-item">
                    <div  class ="stat-number">1M+</div>
                    <div  class ="stat-label">Happy Customers</div>
                </div>
                <div  class ="stat-item">
                    <div  class ="stat-number">50+</div>
                    <div  class ="stat-label">Cities Served</div>
                </div>
                <div  class ="stat-item">
                    <div  class ="stat-number">25K+</div>
                    <div  class ="stat-label">Products Available</div>
                </div>
                <div  class ="stat-item">
                    <div  class ="stat-number">5000+</div>
                    <div  class ="stat-label">Partner Farmers</div>
                </div>
                <div  class ="stat-item">
                    <div  class ="stat-number">99.5%</div>
                    <div  class ="stat-label">On-time Delivery</div>
                </div>
            </div>
        </div>
    </section>

    
    <section  class ="team-section">
        <div  class ="team-container">
            <h2>Meet Our Leadership</h2>
            <p  class ="subtitle">The passionate team behind Prime Basket's success</p>
            
            <div  class ="team-grid">
                <div  class ="team-member">
                    <div  class ="member-avatar">
                        <i  class ="fas fa-user-tie"></i>
                    </div>
                    <div  class ="member-name">Rajesh Kumar</div>
                    <div  class ="member-role">Founder & CEO</div>
                    <div  class ="member-bio">Visionary leader with 15+ years in e-commerce and retail. Passionate about transforming grocery shopping in India.</div>
                </div>
                
                <div  class ="team-member">
                    <div  class ="member-avatar">
                        <i  class ="fas fa-user-cog"></i>
                    </div>
                    <div  class ="member-name">Priya Sharma</div>
                    <div  class ="member-role">Chief Technology Officer</div>
                    <div  class ="member-bio">Tech innovator driving Prime Basket's digital transformation and ensuring seamless customer experiences.</div>
                </div>
                
                <div  class ="team-member">
                    <div  class ="member-avatar">
                        <i  class ="fas fa-truck"></i>
                    </div>
                    <div  class ="member-name">Amit Patel</div>
                    <div  class ="member-role">Head of Operations</div>
                    <div  class ="member-bio">Operations expert ensuring efficient supply chain management and timely deliveries across all cities.</div>
                </div>
                
                <div  class ="team-member">
                    <div  class ="member-avatar">
                        <i  class ="fas fa-users"></i>
                    </div>
                    <div  class ="member-name">Sneha Reddy</div>
                    <div  class ="member-role">Head of Customer Experience</div>
                    <div  class ="member-bio">Customer champion focused on delivering exceptional service and building lasting relationships.</div>
                </div>
            </div>
        </div>
    </section>

    
    <section  class ="cta-section">
        <div  class ="cta-content">
            <h2>Ready to Experience Prime Basket?</h2>
            <p>Join millions of satisfied customers who trust Prime Basket for their daily grocery needs</p>
            <a  href ="index.php"  class ="cta-btn">Start Shopping Now</a>
        </div>
    </section>

    <script>
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });


        
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        
        document.querySelectorAll('.mvv-card, .team-member, .stat-item').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>

</html>