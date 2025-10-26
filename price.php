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
    

   
    <!-- Pricing Hero Section -->
<section class="pricing-hero">
  <div class="container pricing-hero-content pricing-animate">
    <h1 class="pricing-hero-title">Flexible Pricing Plans</h1>
    <p class="pricing-hero-subtitle">Choose a plan that suits your business needs and unlock the power of our ERP solutions.</p>
    <a href="#plans" class="btn-pricing-explore">Explore Plans</a>
  </div>
</section>

<!-- Pricing Plans Section -->
<section class="pricing-plans">
  <div class="container pricing-animate">
    <h2 class="pricing-plans-title">Our Pricing Plans</h2>
    <p class="pricing-plans-subtitle">From startups to enterprises, we have a plan tailored to your business requirements.</p>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="pricing-plan-card">
          <span class="pricing-plan-badge">Starter</span>
          <h3 class="pricing-plan-title">Basic Plan</h3>
          <div class="pricing-plan-price">$49<span>/month</span></div>
          <p class="pricing-plan-description">Perfect for small businesses getting started with ERP.</p>
          <ul class="pricing-plan-features">
            <li>Core ERP Modules</li>
            <li>Email Support</li>
            <li>Cloud Access</li>
            <li>Up to 5 Users</li>
          </ul>
          <a href="/contact" class="btn-pricing-select">Select Plan</a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="pricing-plan-card popular">
          <span class="pricing-plan-badge">Popular</span>
          <h3 class="pricing-plan-title">Professional Plan</h3>
          <div class="pricing-plan-price">$99<span>/month</span></div>
          <p class="pricing-plan-description">Ideal for growing businesses needing advanced features.</p>
          <ul class="pricing-plan-features">
            <li>All Basic Features</li>
            <li>Advanced Analytics</li>
            <li>Priority Support</li>
            <li>Up to 20 Users</li>
          </ul>
          <a href="/contact" class="btn-pricing-select">Select Plan</a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="pricing-plan-card">
          <span class="pricing-plan-badge">Enterprise</span>
          <h3 class="pricing-plan-title">Enterprise Plan</h3>
          <div class="pricing-plan-price">Custom</div>
          <p class="pricing-plan-description">Tailored solutions for large organizations with complex needs.</p>
          <ul class="pricing-plan-features">
            <li>All Professional Features</li>
            <li>Custom Integrations</li>
            <li>Dedicated Account Manager</li>
            <li>Unlimited Users</li>
          </ul>
          <a href="/contact" class="btn-pricing-select">Contact Us</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Pricing CTA Section -->
<section class="pricing-cta">
  <div class="container pricing-cta-content pricing-animate">
    <h2 class="pricing-cta-title">Need a Custom Solution?</h2>
    <p class="pricing-cta-description">Contact our team to discuss custom pricing plans tailored to your unique business needs.</p>
    <a href="/contact" class="btn-pricing-contact">Get in Touch</a>
  </div>
</section>
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
