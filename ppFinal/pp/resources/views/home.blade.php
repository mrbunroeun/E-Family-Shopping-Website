<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>E-Commerce Platform</title>
  <link rel="icon" href="{{ asset('photos/favicon.ico') }}" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
</head>
<body>
    <a href="{{ route('login') }}">Login</a>
    {{-- Home page   --}}
  <header class="header">
    {{-- Logo as a link to home page (using Laravel's url() helper) --}}
        <a href="{{ url('/') }}" class="logo-link">
            <div class="logo">
                {{-- Ensure 'e-commerce_logo.jpg' is in public/photos/ --}}
                <img src="{{ asset('photos/e-commerce_logo.jpg') }}" alt="E-Commerce Logo">
            </div>
        </a>
    <nav class="navbar">
      <ul>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><a href="{{ url('/categories') }}">Categories</a></li>
        <li><a href="{{ url('/about-us') }}">About Us</a></li>
        <li><a href="{{ url('/templates') }}">Templates</a></li>
        <li><a href="{{ url('/feedback') }}">Feedback</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
       <li><a href="{{ route('orders.history') }}">Orders</a></li>

        
        {{-- Removed: Cart Icon Button from Home page --}}
        {{-- <li>
            <button id="cart-icon-button" class="icon-button">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count" class="cart-badge">0</span>
            </button>
        </li> --}}

        {{-- Account/Login/Logout Button with Icon (now consistent across pages) --}}
        <li>
            @guest
                {{-- Show user icon for login if not logged in --}}
                <a href="{{ url('/login') }}" class="icon-button" id="login-icon-button">
                    <i class="fas fa-user-circle"></i>
                </a>
            @else
                {{-- Show logout icon/button if logged in --}}
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="icon-button" id="logout-icon-button">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            @endguest
        </li>
      </ul>
    </nav>
  </header>

  {{-- SCRIPT TO HANDLE SCROLLING FOR CLEAN URLS --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const path = window.location.pathname;
        let targetId = '';

        // Map paths to section IDs
        switch (path) {
            case '/about-us':
                targetId = 'about';
                break;
            case '/templates':
                targetId = 'templates';
                break;
            case '/feedback': // This corresponds to the #success section
                targetId = 'success';
                break;
            case '/contact':
                targetId = 'contact';
                break;
            default:
                // Do nothing or scroll to home if needed
                return; 
        }

        const targetElement = document.getElementById(targetId);
        if (targetElement) {
            // Use setTimeout to ensure the page has fully rendered before scrolling
            // This is a common practice to ensure accurate scrolling targets
            setTimeout(() => {
                targetElement.scrollIntoView({ behavior: 'smooth' });
            }, 100); 
        }
    });
  </script>

  <!-- home -->
  <section id="home" class="home">
    <div class="hero-content">
      <h1>Start Selling and Grow Without Limit</h1>
      <button class="store-btn" onclick="window.location.href='{{ route('vendors.user') }}'">Create Your Store</button>

    </div>
    <div class="home-image">
      <img src="{{ asset('photos/pic_1.jpg') }}" class="pic1" alt="Product Display" />
      <img src="{{ asset('photos/pic_2.jpg') }}" class="pic2" alt="Sale Offer" />
      <img src="{{ asset('photos/pic_3.jpg') }}" class="pic3" alt="E-Commerce Growth" />
      <img src="{{ asset('photos/pic_4.jpg') }}" class="pic4" alt="Happy Customers" />
    </div>
  </section>

  <!-- about -->
  <section id="about" class="about">
    <h2>About Us</h2>
    <p>
      Welcome to E-Commerce Platform, your ultimate e-commerce platform designed to make
      online shopping seamless, secure, and convenient...
    </p>
    <p>
      At E-Commerce Platform, we prioritize user experience, ensuring a hassle-free browsing,
      buying, and selling process...
    </p>
    <p>
      Join us today and experience a smarter way to shop online with E-Commerce Platform!
    </p>
  </section>

  <!-- templates -->
  <section id="templates" class="templates">
    <h2>Website Templates</h2>
    <div class="template-grid">
      <div class="template-item">
        <img src="{{ asset('photos/pic_1.jpg') }}" alt="Template 1">
        <p>Professional and modern e-commerce templates...</p>
      </div>
      <div class="template-item">
        <img src="{{ asset('photos/pic_2.jpg') }}" alt="Template 2">
        <p>Responsive and customizable themes...</p>
      </div>
    </div>
    <div class="template-cta">
      <h3>Choose the best website template now</h3>
      <button class="choose-button">Get Started</button>
    </div>
  </section>

  <!-- success -->
  <section id="success" class="success">
    <div class="success-text">
      <h2>E-Commerce Templates Built for Success</h2>
      <p>Over 2,000 businesses have grown using our templates.</p>
    </div>
    <div class="template-categories">
      <button onclick="window.location.href='{{ url('categories') }}#skincare'">Skin Care</button>
        <button onclick="window.location.href='{{ url('categories') }}#clothing'">Clothing</button>
        <button onclick="window.location.href='{{ url('categories') }}#accessories'">Accessories</button>
        <button onclick="window.location.href='{{ url('categories') }}#educations'">Educational Supplies</button>

    </div>
  </section>

  <!-- feedback -->
<section id="feedback" class="feedback">
    <h2>The Power of E-commerce</h2>
    <div class="testimonials">
        {{-- Testimonial 1 --}}
        <div class="testimonial">
            <p>"Hmph. One must acquire the proper tools. This vendor's educational supplies are... sufficient.
The writing implements and paper function without immediate failure, a minor miracle. Contraptions for measurement perform with reasonable accuracy.
There's no flair, no grand innovation. But true comprehension comes from within, not stationery. These are mere conduits, serving their purpose adequately.
A utilitarian transaction. Don't expect enlightenment, but you'll receive serviceable instruments. Barely.
— The Wanderer."</p>
            <div class="profile">
                <img src="{{ asset('photos/profile1.jpg') }}" alt="Profile">
                <div class="profile-info">
                    <span>Kunikuzushi Kabukimono</span>
                    <p class="subtitle">Assessment: Educational Supplies</p>
                </div>
            </div>
        </div>

        {{-- Testimonial 2 (Duplicate for unique content) --}}
        <div class="testimonial">
            <p>"They serve their purpose.
These trinkets and adornments... they are not frivolous. The craftsmanship is adequate; they do not impede movement or fail under duress. Durability is present. Functionality, above all, is what matters.
Nothing more to add."</p>
            <div class="profile">
                {{-- Replace with a different image for this testimonial --}}
                <img src="{{ asset('photos/profile2.jpg') }}" alt="Profile 2"> 
                <div class="profile-info">
                    <span>Xiao</span>
                    <p class="subtitle">Appraisal: Accessories</p>
                </div>
            </div>
        </div>

        {{-- Testimonial 3 (Duplicate for unique content) --}}
        <div class="testimonial">
            <p>"A discerning judgment is due! One simply must maintain a captivating presence. These products have performed admirably.
My skin, a canvas for the adoring masses, now possesses exquisite luminosity. It feels divine. Textures are pleasing, never heavy, letting my radiance shine. That perfect glow is essential, especially in the spotlight!
For those aspiring to magnificent appearances, who grasp presentation's importance, these are a triumph! Face the world with confidence and undeniable sparkle.
A standing ovation for your formulas! Truly worthy."</p>
            <div class="profile">
                {{-- Replace with another different image for this testimonial --}}
                <img src="{{ asset('photos/profile3.jpg') }}" alt="Profile 3">
                <div class="profile-info">
                    <span>Furina</span>
                    <p class="subtitle">Flawless Verdict: Skincare</p>
                </div>
            </div>
        </div>
    </div>
</section>

  <!-- contact -->
  <section id="contact" class="contact">
    <h2>Contact Us</h2>
    <div class="icon">
      <img src="{{ asset('photos/call.jpg') }}" alt="Call">
      <img src="{{ asset('photos/message.png') }}" alt="Message">
      <img src="{{ asset('photos/bubble-message.jpg') }}" alt="Chat">
    </div>
    <div class="contact-options">
      <div class="contact-box"><h3>Call us</h3><p>096 969 6969</p></div>
      <div class="contact-box"><h3>Email us</h3><p>support@ecommerce.com.kh</p></div>
      <div class="contact-box"><h3>Chat with us</h3><p>7:00AM - 9:00PM</p></div>
    </div>
  </section>

  <!-- footer -->
  <footer class="footer">
    <ul>
      <li>ABOUT</li>
      <li>Add-ons</li>
      <li>Feature</li>
      <li>Pricing</li>
      <li>Success Story</li>
      <li>Customer</li>
    </ul>
    <ul>
      <li>PLATFORM</li>
      <li>Adobe Commerce</li>
      <li>Shopify</li>
      <li>Wix</li>
    </ul>
    <ul>
      <li>RESOURCE</li>
      <li>Blog</li>
      <li>Knowledge Base</li>
      <li>Privacy Policy</li>
    </ul>
    <ul>
      <li>LOCATION</li>
      <li><img src="{{ asset('photos/combodia.jpg') }}" alt="Cambodia"> Cambodia</li>
      <li>Phnom Penh</li>
    </ul>
  </footer>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
