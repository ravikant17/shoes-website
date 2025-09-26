<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>shoes website</title>
  <link rel="stylesheet" href=" style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body>
  <!-- Navbar -->
  <nav>
  <div class="container nav-container">
    <div class="nav-left">
      <svg class="logo-svg" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg" aria-label="Logo" role="img">
        <!-- Logo content -->
      </svg>
      <h1 class="company-name">RK Shoes</h1>
    </div>

    <!-- Hamburger button for mobile -->
    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <ul class="nav-menu">
      <li><a href="#">Home</a></li>
      <li>
        <a href="#mens">Men's</a>
        <ul class="dropdown">
          <li><a href="#">Sports Shoes</a></li>
          <li><a href="#">Casual Shoes</a></li>
          <li><a href="#">Formal Shoes</a></li>
          <li><a href="#">Sandals / Slippers</a></li>
        </ul>
      </li>
      <li>
        <a href="#womens">Women's</a>
        <ul class="dropdown">
          <li><a href="#">Sports Shoes</a></li>
          <li><a href="#">Casual Shoes</a></li>
          <li><a href="#">Heels / Formal</a></li>
          <li><a href="#">Sandals / Flats</a></li>
        </ul>
      </li>
      <li><a href="#about-us">About</a></li>
      <li><a href="#contact-us">Contact Us</a></li>
    </ul>

    <div class="nav-right">
      <a href="#" class="cart-icon" aria-label="Cart"><i class="fas fa-shopping-cart"></i></a>
      <a href="#" class="login-btn">Login</a>
    </div>
  </div>
</nav>


  <!-- Main Content -->
  <main>
    <div class="container main-container">
      <section class="left-panel">
        <div class="sale-text">
          <h1 class="big-sale-stroke">BIG SALE</h1>
          <h2 class="big-sale-normal">BIG SALE</h2>
        </div>
        <button class="shop-now-btn">Shop Now</button>
      </section>

      <section class="middle-panel">
        <div class="image-container">
          <img src="/e-cartshooping/image/mens4.png" alt="Stylish shoes" class="shoes-image" />
          <div class="ribbon"></div>
        </div>
      </section>

      <section class="right-panel">
        <div class="sale-box">
          <p>OVER 250 STYLES AVAILABLE</p>
        </div>
      </section>
    </div>
  </main>

<!-- Collection Section -->
<section class="collection-section"> 

  <!-- Animated Background Shapes -->
  <div class="animated-bg">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
  </div>

  <div class="quotes">
    It started with a simple idea: Create quality,<br> well-designed products that I wanted myself.
  </div>

  <div class="container collection-container">
    <!-- Women's Collection -->
    <div class="collection-box">
      <img src="../image/28_women.png" alt="Women's Collection" class="collection-image" />
      <h3 class="collection-title"> Women's Collection</h3>
    </div>
    <!-- Men's Collection -->
    <div class="collection-box">
      <img src="../image/26_men.png" alt="Men's Collection" class="collection-image" />
      <h3 class="collection-title"> Men's Collection</h3>
    </div>
  </div>

</section>



<!-- Best Sellers Section -->
<section class="best-sellers">

  <h2 class="section-title">Best Sellers</h2>
  <div class="animated-bg">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
  </div>

  <div class="best-sellers-container">
    <!-- 1st Product -->
   <div class="product-card">
  <img src="../image/mens1.png" alt="Shoe 1" class="product-image" />
  <h3 class="product-name">Nike Air Zoom</h3>
  <p class="product-price">$120</p>
  
  <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
</div>


    <!-- 2nd Product -->
    <div class="product-card">
      <img src="../image/mens2.png" alt="Shoe 2" class="product-image" />
      <h3 class="product-name">Adidas UltraBoost</h3>
      <p class="product-price">$150</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>

    <!-- 3rd Product -->
    <div class="product-card">
      <img src="../image/mens3.png" alt="Shoe 3" class="product-image" />
      <h3 class="product-name">Puma Runner</h3>
      <p class="product-price">$100</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>

    <!-- 4th Product -->
    <div class="product-card">
      <img src="../image/mens4.png" alt="Shoe 4" class="product-image" />
      <h3 class="product-name">Reebok Flex</h3>
      <p class="product-price">$90</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>

    <!-- 5th Product -->
    <div class="product-card">
      <img src="../image/mens5.png" alt="Shoe 4" class="product-image" />
      <h3 class="product-name">Reebok Flex</h3>
      <p class="product-price">$90</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>

    <!-- 6th Product -->
    <div class="product-card">
      <img src="../image/mens4.png" alt="Shoe 4" class="product-image" />
      <h3 class="product-name">Reebok Flex</h3>
      <p class="product-price">$90</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>


    <!-- 7th Product -->
    <div class="product-card">
      <img src="../image/mens4.png" alt="Shoe 4" class="product-image" />
      <h3 class="product-name">Reebok Flex</h3>
      <p class="product-price">$90</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>

    <!-- 8th Product -->
    <div class="product-card">
      <img src="../image/mens4.png" alt="Shoe 4" class="product-image" />
      <h3 class="product-name">Reebok Flex</h3>
      <p class="product-price">$90</p>
      <!-- Buttons -->
  <div class="product-buttons">
    <button class="buy-now-btn">Buy Now</button>
    <button class="add-cart-btn">Add to Cart</button>
  </div>
    </div>
  </div>
</section>
   

             <!-- Mens Collectiion -->


<section class="mens-footwear" id="mens">
  <h2 class="section-title">Men's Footwear</h2>
  <div class="footwear-container">
    <!-- Casual Shoes -->
    <div class="footwear-box">
      <img src="../image/mens2.png" alt="Casual Shoes" class="footwear-image">
      <h3 class="footwear-name">Casual Shoes</h3>
       <button class="view-more-btn">View More</button>
    </div>

    <!-- Sports Shoes -->
    <div class="footwear-box">
      <img src="../image/mens2.png" alt="Sports Shoes" class="footwear-image">
      <h3 class="footwear-name">Sports Shoes</h3>
       <button class="view-more-btn">View More</button>
    </div>

    <!-- Formal Shoes -->
    <div class="footwear-box">
      <img src="../image/mens2.png" alt="Formal Shoes" class="footwear-image">
      <h3 class="footwear-name">Formal Shoes</h3>
       <button class="view-more-btn">View More</button>
    </div>

    <!-- Sneakers -->
    <div class="footwear-box">
      <img src="../image/mens2.png" alt="Sneakers" class="footwear-image">
      <h3 class="footwear-name">Sneakers</h3>
       <button class="view-more-btn">View More</button>
    </div>

  
  </div>
</section>


                <!-- women section  -->


<section class="womens-footwear" id="womens">
  <h2 class="section-title">Women's Footwear</h2>
  <div class="footwear-container">
    <!-- Heels -->
    <div class="footwear-box">
      <img src="../image/heels.png" alt="Heels" class="footwear-image">
      <h3 class="footwear-name">Heels</h3>
      <button class="view-more-btn">View More</button>
    </div>

    <!-- Flats -->
    <div class="footwear-box">
      <img src="../image/mens2.png" alt="Flats" class="footwear-image">
      <h3 class="footwear-name">Flats</h3>
      <button class="view-more-btn">View More</button>
    </div>

    <!-- Sandals -->
    <div class="footwear-box">
      <img src="../image/sandals.jpg" alt="Sandals" class="footwear-image">
      <h3 class="footwear-name">Sandals</h3>
      <button class="view-more-btn">View More</button>
    </div>

    <!-- Sneakers -->
    <div class="footwear-box">
      <img src="../image/women-sneakers.png" alt="Sneakers" class="footwear-image">
      <h3 class="footwear-name">Sneakers</h3>
      <button class="view-more-btn">View More</button>
    </div>

   
    </div>
  </div>
</section>

         

                   <!-- ABOUT US SECTION -->


<section class="about-section" id="about-us">
  <div class="about-container">
    <!-- Brand Story -->
    <h2 class="about-title">About Us</h2>
    <p class="about-text">
      Welcome to <strong>RK Shoes</strong>, where style meets comfort! Our journey began with a simple idea – 
      to craft high-quality, stylish, and comfortable footwear for everyone. Every step you take in our shoes is a step towards fashion and confidence.
    </p>

    <!-- Mission & Vision -->
    <div class="mission-vision">
      <div class="mv-card">
        <h3>Our Mission</h3>
        <p>Deliver premium-quality, stylish, and comfortable footwear at affordable prices with sustainability in mind.</p>
      </div>
      <div class="mv-card">
        <h3>Our Vision</h3>
        <p>To become the most trusted footwear brand globally, blending fashion with innovation and eco-friendly materials.</p>
      </div>
    </div>

    <!-- Achievements Counters -->
    <div class="achievements">
      <div class="ach-card">
        <h3>100K+</h3>
        <p>Happy Customers</p>
      </div>
      <div class="ach-card">
        <h3>200+</h3>
        <p>Shoe Designs</p>
      </div>
      <div class="ach-card">
        <h3>5+</h3>
        <p>Years of Experience</p>
      </div>
      <div class="ach-card">
        <h3>50+</h3>
        <p>Cities Served</p>
      </div>
    </div>

    <!-- Trusted Brands -->
    <h3 class="trusted-title">Trusted by Leading Brands</h3>
    <div class="trusted-brands">
      <img src="../image/nikelogo.png" alt="Nike">
      <img src="../image/pumalogo.png" alt="Puma">
      <img src="../image/adidaslogo.png" alt="Adidas">
      <img src="../image/guccilogo.png" alt="Gucci">
      <img src="../image/merrelllogo.png" alt="Campus">
    </div>

    <!-- Founder Intro -->
    <div class="founder">
      <img src="../image/ravi.jpg" alt="Founder" class="founder-img">
      <div class="founder-text">
        <h3>Meet the Founder</h3>
        <p>Ravi Kant, the visionary behind RK Shoes, believes in combining fashion, comfort, and quality to create footwear that speaks style in every step.</p>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="about-cta">
      <a href="#" class="cta-btn">Explore Our Collection</a>
    </div>
  </div>
</section>


                         <!-- Contact us section -->


 <section class="contact-section" id="contact-us">
   <h2 class="contact-section-heading">Contact Us</h2> <!-- Heading added -->
  <div class="contact-container">
    <!-- Left Side: Info Card -->
     <div class="contact-card info-card">

      <h2>Get in Touch</h2>
      <p>We’d love to hear from you! Whether you have a question or need help, we’re here for you.</p>

      <div class="info-item">
        <i class="fas fa-map-marker-alt"></i>
        <span>123 RK Shoes Street, Varanasi, India</span>
      </div>
      <div class="info-item">
        <i class="fas fa-envelope"></i>
        <span>support@rkshoes.com</span>
      </div>
      <div class="info-item">
        <i class="fas fa-phone"></i>
        <span>+91 98765 43210</span>
      </div>

      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>

      <!-- Floating Circles / Animated Shapes -->
      <div class="floating-circle circle1"></div>
      <div class="floating-circle circle2"></div>
      <div class="floating-circle circle3"></div>
    </div>



    <!-- Right Side: Form Card -->
    <div class="contact-card form-card">
      <h2>Send a Message</h2>
      <form action="#">
        <input type="text" placeholder="Your Name" required />
        <input type="email" placeholder="Your Email" required />
        <input type="text" placeholder="Subject" />
        <textarea placeholder="Your Message" required></textarea>
        <button type="submit" class="send-btn">Send Message</button>
      </form>
    </div>
  </div>
</section>

                       <!-- footer Section -->


<!-- Footer Section -->
<footer class="footer-section">
  <div class="footer-container">
    <!-- Company Info -->
  <!--   <div class="footer-box company-info">
      <h2 class="footer-logo">RK Shoes</h2>
      <p>Premium footwear for every style. Quality & comfort in every step.</p>
    </div> -->

    <!-- Quick Links -->
    <div class="footer-box quick-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Men's Collection</a></li>
        <li><a href="#">Women's Collection</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Contact Us</a></li>
        <li><a href="#">FAQs</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="footer-box contact-info">
      <h3>Contact</h3>
      <p><i class="fas fa-map-marker-alt"></i> 123 RK Shoes Street, Varanasi, India</p><br>
      <p><i class="fas fa-envelope"></i> support@rkshoes.com</p><br>
      <p><i class="fas fa-phone"></i> +91 98765 43210</p>
    </div>

    <!-- Newsletter -->
    <div class="footer-box newsletter">
      <h3>Newsletter</h3>
      <p>Subscribe to get our latest updates & offers</p><br>
      <form action="#">
        <input type="email" placeholder="Enter your email" required /><br>
        <button type="submit" class="subscribe-btn ">Subscribe</button>
      </form>
      <!-- Social Links -->
      <div class="footer-social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>

  <!-- Footer Bottom / Copyright -->
  <div class="footer-bottom">
    <p>© 2025 RK Shoes. All rights reserved.</p>
  </div>
</footer>

                        


<script>
  const hamburger = document.querySelector(".hamburger");
  const navMenu = document.querySelector(".nav-menu");

  hamburger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
  });
</script>
  
</body>
</html>