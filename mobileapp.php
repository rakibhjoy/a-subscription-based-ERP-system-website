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
    

   <!-- Mobile Apps Hero Section -->
<section class="mobile-apps-hero">
  <div class="container mobile-apps-hero-content mobile-apps-animate">
    <h1 class="mobile-apps-hero-title">Our ERP Mobile App</h1>
    <p class="mobile-apps-hero-subtitle">Manage your business on the go with our powerful and intuitive ERP mobile application.</p>
    <div class="mobile-apps-hero-buttons">
      <a href="#download" class="btn-mobile-apps-download">Download Now</a>
      <a href="/contact" class="btn-mobile-apps-secondary">Learn More</a>
    </div>
  </div>
</section>

<!-- App Features Section -->
<section class="mobile-apps-features">
  <div class="container mobile-apps-animate">
    <h2 class="mobile-apps-features-title">Key App Features</h2>
    <p class="mobile-apps-features-subtitle">Explore the features that make our ERP mobile app a must-have for your business.</p>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="mobile-apps-feature-card">
          <div class="mobile-apps-feature-icon"><i class="fas fa-sync-alt"></i></div>
          <h3 class="mobile-apps-feature-title">Real-Time Data</h3>
          <p class="mobile-apps-feature-description">Access real-time business insights anytime, anywhere.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="mobile-apps-feature-card">
          <div class="mobile-apps-feature-icon"><i class="fas fa-cloud"></i></div>
          <h3 class="mobile-apps-feature-title">Cloud Sync</h3>
          <p class="mobile-apps-feature-description">Seamlessly sync data with your ERP system in the cloud.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="mobile-apps-feature-card">
          <div class="mobile-apps-feature-icon"><i class="fas fa-lock"></i></div>
          <h3 class="mobile-apps-feature-title">Secure Access</h3>
          <p class="mobile-apps-feature-description">Protect your data with advanced security features.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- App Mockup Section -->
<section class="mobile-apps-mockup">
  <div class="container mobile-apps-mockup-content mobile-apps-animate">
    <h2 class="mobile-apps-mockup-title">Experience Our App</h2>
    <p class="mobile-apps-mockup-subtitle">See how our ERP mobile app brings your business operations to your fingertips.</p>
    <div class="mobile-apps-device-frame">
      <div class="mobile-apps-device-screen">
        <div class="mobile-apps-floating-icons">
          <div class="mobile-apps-floating-icon"><i class="fas fa-chart-bar"></i></div>
          <div class="mobile-apps-floating-icon"><i class="fas fa-cog"></i></div>
          <div class="mobile-apps-floating-icon"><i class="fas fa-bell"></i></div>
        </div>
        <div class="mobile-apps-app-icon"><i class="fas fa-rocket"></i></div>
        <h3 class="mobile-apps-app-title">ERP Mobile</h3>
        <p class="mobile-apps-app-description">Manage your business on the go.</p>
      </div>
    </div>
  </div>
</section>

<!-- App Store Links Section -->
<section class="mobile-apps-stores">
  <div class="container mobile-apps-animate">
    <h2 class="mobile-apps-stores-title">Download Our App</h2>
    <p class="mobile-apps-stores-subtitle">Available on iOS and Android platforms for seamless business management.</p>
    <div class="mobile-apps-store-links">
      <a href="https://www.apple.com/app-store/" class="mobile-apps-store-button">
        <i class="fab fa-apple"></i> App Store
      </a>
      <a href="https://play.google.com/store" class="mobile-apps-store-button">
        <i class="fab fa-google-play"></i> Google Play
      </a>
    </div>
  </div>
</section>

    
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
