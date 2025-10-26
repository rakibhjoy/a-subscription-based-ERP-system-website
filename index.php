<?php
//index.php - ERP System Homepage
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
         <link rel="stylesheet" href="assets/css/main.css">
     <title>ERP System - All-in-One Business Management Solution</title>
     <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
    <!-- Navigation -->
    <?php include 'menu.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 hero-content">
            <div class="animate-fade-in">
              <h1 class="hero-headline">
                All-in-One ERP Solution for Growing Businesses
              </h1>
              <p class="hero-subheadline">
                Streamline your operations, boost productivity, and scale your business with our comprehensive ERP platform. 
                Perfect for small to medium enterprises looking to automate processes and gain real-time insights.
              </p>
              <div class="cta-buttons">
                <a href="#" class="btn btn-primary-cta">
                  <i class="fas fa-play me-2"></i>
                  Get a Demo
                </a>
                <a href="#" class="btn btn-secondary-cta">
                  <i class="fas fa-rocket me-2"></i>
                  Start Free Trial
                </a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 hero-image">
            <!-- Option 1: Use a real image (uncomment the line below and add your image) -->
            <!-- <img src="assets/img/erp-dashboard.jpg" alt="ERP System Dashboard" class="animate-fade-in"> -->
            
            <!-- Option 2: Placeholder with icon (currently active) -->
            <div class="image-placeholder animate-fade-in">
              <div>
                <i class="fas fa-chart-line"></i>
                <h4>ERP Dashboard Preview</h4>
                <p>Add your dashboard screenshot or product image here</p>
                <small>Recommended size: 800x600px or larger</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Benefits Section -->
    <section class="benefits-section">
      <div class="container">
        <div class="row text-center mb-5">
          <div class="col-lg-8 mx-auto">
            <h2 class="display-4 fw-bold mb-3">Why Choose Our ERP Solution?</h2>
            <p class="lead text-muted">Powerful features designed to transform your business operations</p>
          </div>
        </div>
        
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-bolt"></i>
              </div>
              <h3 class="benefit-title">Lightning Fast</h3>
              <p class="benefit-description">
                Experience blazing-fast performance with our optimized platform. 
                Process thousands of transactions in seconds, not minutes.
              </p>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-robot"></i>
              </div>
              <h3 class="benefit-title">Smart Automation</h3>
              <p class="benefit-description">
                Automate repetitive tasks and workflows. Let AI handle the routine 
                while you focus on strategic decisions and growth.
              </p>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-headset"></i>
              </div>
              <h3 class="benefit-title">24/7 Support</h3>
              <p class="benefit-description">
                Get expert support whenever you need it. Our dedicated team is 
                available round the clock to help you succeed.
              </p>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-plug"></i>
              </div>
              <h3 class="benefit-title">Easy Integration</h3>
              <p class="benefit-description">
                Seamlessly integrate with your existing tools and systems. 
                Connect with popular platforms in just a few clicks.
              </p>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-shield-alt"></i>
              </div>
              <h3 class="benefit-title">Enterprise Security</h3>
              <p class="benefit-description">
                Bank-level security protects your data. Advanced encryption, 
                regular backups, and compliance with industry standards.
              </p>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6">
            <div class="benefit-card">
              <div class="benefit-icon">
                <i class="fas fa-chart-line"></i>
              </div>
              <h3 class="benefit-title">Real-time Analytics</h3>
              <p class="benefit-description">
                Make data-driven decisions with comprehensive analytics. 
                Monitor performance, track trends, and identify opportunities.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Platform Independence Section -->
    <section class="platform-section">
      <div class="container">
        <div class="row text-center mb-5">
          <div class="col-lg-8 mx-auto">
            <h2 class="display-4 fw-bold mb-3">Platform Independence</h2>
            <p class="lead">Your business, your choice. We support all major platforms.</p>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="platform-card">
              <div class="platform-icon">
                <i class="fab fa-linux"></i>
              </div>
              <h3 class="platform-title">Linux</h3>
              <p class="platform-description">
                Perfect for developers and system administrators. 
                Our platform is built on open-source technologies, ensuring flexibility and control.
              </p>
              <span class="platform-badge">Recommended</span>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="platform-card">
              <div class="platform-icon">
                <i class="fab fa-windows"></i>
              </div>
              <h3 class="platform-title">Windows</h3>
              <p class="platform-description">
                Ideal for businesses with a Windows infrastructure. 
                Seamless integration with existing Microsoft tools and services.
              </p>
              <span class="platform-badge">Compatible</span>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="platform-card">
              <div class="platform-icon">
                <i class="fab fa-apple"></i>
              </div>
              <h3 class="platform-title">Mac</h3>
              <p class="platform-description">
                Perfect for Apple enthusiasts and businesses with a Mac environment. 
                Enjoy a native experience on your favorite platform.
              </p>
              <span class="platform-badge">Compatible</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Unified System Section -->
    <section class="unified-section">
      <div class="container">
        <div class="row text-center mb-5">
          <div class="col-lg-8 mx-auto">
            <h2 class="display-4 fw-bold mb-3">Unified System Management</h2>
            <p class="lead">Streamline your organizational operations with our unified platform.</p>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-lg-6 unified-text">
            <h3 class="unified-title">
              Manage Everything in One Place
            </h3>
            <p class="unified-subtitle">
              Our ERP system provides a single, unified platform for all your business needs.
            </p>
            <p class="unified-description">
              From inventory management to financial reporting, customer relationship management to project tracking,
              our platform offers seamless integration and real-time updates across all departments.
            </p>
            <ul class="unified-features">
              <li>Centralized data management</li>
              <li>Real-time reporting and analytics</li>
              <li>Automated workflows and notifications</li>
              <li>Cross-platform accessibility</li>
              <li>Seamless integration with existing systems</li>
            </ul>
            <a href="#" class="btn btn-explore">
              <i class="fas fa-cogs me-2"></i>
              Explore Features
            </a>
          </div>
          <div class="col-lg-6 unified-visual">
            <div class="unified-visual-content">
              <i class="fas fa-database"></i>
              <h3>Data Integrity</h3>
              <p>
                Experience secure and reliable data storage with robust encryption and
                regular backups to protect your business information.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mobile App Section -->
    <section class="mobile-section">
      <div class="container">
        <div class="row align-items-center">
          <!-- Left Side - Mobile App -->
          <div class="col-lg-6 text-center">
            <div class="mobile-mockup">
              <div class="phone-frame">
                <div class="phone-screen">
                  <div class="app-icon">
                    <i class="fas fa-cogs"></i>
                  </div>
                  <div class="app-title">ERP System</div>
                  <div class="app-subtitle">Your business, your way</div>
                  <div class="floating-icons">
                    <div class="floating-icon">
                      <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="floating-icon">
                      <i class="fas fa-users"></i>
                    </div>
                    <div class="floating-icon">
                      <i class="fas fa-shopping-cart"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Right Side - Description and Download Buttons -->
          <div class="col-lg-6">
            <h2 class="mobile-title text-start">
              Access Your ERP Anywhere, Anytime
            </h2>
            <p class="mobile-subtitle text-start">
              Our mobile app brings the power of your ERP system to your fingertips. Stay connected to your business operations, manage inventory, track sales, and monitor performance from anywhere in the world.
            </p>
            <div class="download-buttons">
              <a href="#" class="btn btn-download me-3">
                <i class="fab fa-apple me-2"></i>
                Download for iOS
              </a>
              <a href="#" class="btn btn-download">
                <i class="fab fa-google-play me-2"></i>
                Download for Android
              </a>
            </div>
          </div>
        </div>
      </div>
         </section>

     <!-- Testimonials Section -->
     <section class="testimonials-section">
       <div class="container">
         <div class="row text-center mb-5">
           <div class="col-lg-8 mx-auto">
             <h2 class="display-4 fw-bold mb-3">Trusted by Businesses Worldwide</h2>
             <p class="lead text-muted">Join thousands of satisfied customers who have transformed their operations</p>
           </div>
         </div>
         
         <!-- Statistics Row -->
         <div class="row text-center mb-5">
           <div class="col-lg-4 col-md-4">
             <div class="stat-card">
               <div class="stat-icon">
                 <i class="fas fa-code"></i>
               </div>
               <div class="stat-number">400+</div>
               <div class="stat-label">Implementation</div>
             </div>
           </div>
           <div class="col-lg-4 col-md-4">
             <div class="stat-card">
               <div class="stat-icon">
                 <i class="fas fa-users"></i>
               </div>
               <div class="stat-number">11k+</div>
               <div class="stat-label">Sessions</div>
             </div>
           </div>
           <div class="col-lg-4 col-md-4">
             <div class="stat-card">
               <div class="stat-icon">
                 <i class="fas fa-handshake"></i>
               </div>
               <div class="stat-number">400+</div>
               <div class="stat-label">Customers</div>
             </div>
           </div>
         </div>
         
         <!-- Testimonials Row -->
         <div class="row g-4">
           <div class="col-lg-4 col-md-6">
             <div class="testimonial-card">
               <div class="testimonial-content">
                 <div class="stars">
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                 </div>
                 <p class="testimonial-text">
                   "This ERP system has completely transformed our business operations. The automation features have saved us countless hours, and the real-time analytics help us make better decisions."
                 </p>
                 <div class="testimonial-author">
                   <div class="author-avatar">
                     <i class="fas fa-user"></i>
                   </div>
                   <div class="author-info">
                     <h5 class="author-name">Sarah Johnson</h5>
                     <p class="author-title">CEO, TechStart Solutions</p>
                   </div>
                 </div>
               </div>
             </div>
           </div>
           
           <div class="col-lg-4 col-md-6">
             <div class="testimonial-card">
               <div class="testimonial-content">
                 <div class="stars">
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                 </div>
                 <p class="testimonial-text">
                   "The mobile app is fantastic! I can manage our inventory and track sales from anywhere. The integration with our existing systems was seamless."
                 </p>
                 <div class="testimonial-author">
                   <div class="author-avatar">
                     <i class="fas fa-user"></i>
                   </div>
                   <div class="author-info">
                     <h5 class="author-name">Michael Chen</h5>
                     <p class="author-title">Operations Manager, Global Retail</p>
                   </div>
                 </div>
               </div>
             </div>
           </div>
           
           <div class="col-lg-4 col-md-6">
             <div class="testimonial-card">
               <div class="testimonial-content">
                 <div class="stars">
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                   <i class="fas fa-star"></i>
                 </div>
                 <p class="testimonial-text">
                   "Customer support is outstanding. The team helped us implement the system quickly and provided excellent training. Highly recommended!"
                 </p>
                 <div class="testimonial-author">
                   <div class="author-avatar">
                     <i class="fas fa-user"></i>
                   </div>
                   <div class="author-info">
                     <h5 class="author-name">Emily Rodriguez</h5>
                     <p class="author-title">Finance Director, GrowthCorp</p>
                   </div>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
