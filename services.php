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
    

   <!-- Services Hero Section -->
<section class="services-hero">
  <div class="container services-hero-content services-animate">
    <h1 class="services-hero-title">Our ERP Services</h1>
    <p class="services-hero-subtitle">Transform your business with our comprehensive ERP solutions designed for efficiency and growth.</p>
    <a href="/contact" class="btn-services-cta">Get Started</a>
  </div>
</section>

<!-- Key Features Section -->
<section class="services-features">
  <div class="container services-animate">
    <h2 class="services-features-title">Key Features of Our ERP Software</h2>
    <p class="services-features-subtitle">Discover the powerful features that make our ERP software the ideal choice for your business.</p>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="services-feature-card">
          <div class="services-feature-icon"><i class="fas fa-boxes"></i></div>
          <h3 class="services-feature-title">Inventory Management</h3>
          <p class="services-feature-description">Streamline inventory tracking and optimize stock levels with real-time insights.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="services-feature-card">
          <div class="services-feature-icon"><i class="fas fa-users"></i></div>
          <h3 class="services-feature-title">CRM Integration</h3>
          <p class="services-feature-description">Enhance customer relationships with seamless CRM tools integrated into your ERP.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="services-feature-card">
          <div class="services-feature-icon"><i class="fas fa-chart-line"></i></div>
          <h3 class="services-feature-title">Analytics & Reporting</h3>
          <p class="services-feature-description">Make data-driven decisions with advanced analytics and customizable reports.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Service Tiers Section -->
<section class="services-tiers">
  <div class="container services-tiers-content services-animate">
    <h2 class="services-tiers-title">Our Service Plans</h2>
    <p class="services-tiers-subtitle">Choose the plan that best fits your business needs, from startups to enterprises.</p>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="services-tier-card">
          <span class="services-tier-badge">Basic</span>
          <h3 class="services-tier-title">Starter Plan</h3>
          <p class="services-tier-description">Perfect for small businesses looking to streamline operations.</p>
          <ul class="services-tier-features">
            <li>Core ERP Modules</li>
            <li>Basic Support</li>
            <li>Cloud Access</li>
          </ul>
          <a href="/contact" class="btn-services-tier">Choose Plan</a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="services-tier-card">
          <span class="services-tier-badge">Pro</span>
          <h3 class="services-tier-title">Professional Plan</h3>
          <p class="services-tier-description">Ideal for growing businesses needing advanced features.</p>
          <ul class="services-tier-features">
            <li>All Starter Features</li>
            <li>Advanced Analytics</li>
            <li>Priority Support</li>
          </ul>
          <a href="/contact" class="btn-services-tier">Choose Plan</a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="services-tier-card">
          <span class="services-tier-badge">Enterprise</span>
          <h3 class="services-tier-title">Enterprise Plan</h3>
          <p class="services-tier-description">Comprehensive solution for large organizations with complex needs.</p>
          <ul class="services-tier-features">
            <li>All Pro Features</li>
            <li>Custom Integrations</li>
            <li>Dedicated Account Manager</li>
          </ul>
          <a href="/contact" class="btn-services-tier">Choose Plan</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section class="services-cta">
  <div class="container services-cta-content services-animate">
    <h2 class="services-cta-title">Ready to Transform Your Business?</h2>
    <p class="services-cta-description">Contact us today to learn how our ERP solutions can drive efficiency and growth for your organization.</p>
    <a href="/contact" class="btn-services-contact">Contact Us</a>
  </div>
</section>

    
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
