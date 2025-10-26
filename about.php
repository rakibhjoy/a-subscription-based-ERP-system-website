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
    <!-- About Section -->
<section class="about-section">
  <div class="container about-content about-animate">
    <h1 class="about-title">About Our ERP Solutions</h1>
    <p class="about-subtitle">We empower businesses with innovative ERP solutions to streamline operations and drive growth.</p>
  </div>
</section>

<!-- Mission Section -->
<section class="about-mission">
  <div class="container about-mission-content about-animate">
    <div class="row">
      <div class="col-lg-6 about-mission-text">
        <h2 class="about-mission-title">Our Mission</h2>
        <p class="about-mission-description">Our mission is to deliver cutting-edge ERP software that transforms how businesses operate, enhancing efficiency and scalability.</p>
        <ul class="about-mission-features">
          <li>Innovative technology for seamless integration</li>
          <li>Customer-centric solutions</li>
          <li>Scalable systems for growing businesses</li>
        </ul>
        <a href="#" class="btn-about-learn">Learn More</a>
      </div>
      <div class="col-lg-6">
        <div class="about-mission-visual">
          <div class="about-mission-visual-content">
            <i class="fas fa-rocket"></i>
            <h3>Our Vision</h3>
            <p>Empowering businesses with smart ERP tools.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="about-team">
  <div class="container about-animate">
    <h2 class="about-team-title">Meet Our Team</h2>
    <p class="about-team-subtitle">Our dedicated team of professionals is passionate about delivering exceptional ERP solutions.</p>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="about-team-card">
          <div class="about-team-avatar">JD</div>
          <h3 class="about-team-name">John Doe</h3>
          <p class="about-team-role">CEO & Founder</p>
          <p class="about-team-description">John leads with a vision to revolutionize ERP systems with innovative technology.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="about-team-card">
          <div class="about-team-avatar">JS</div>
          <h3 class="about-team-name">Jane Smith</h3>
          <p class="about-team-role">CTO</p>
          <p class="about-team-description">Jane drives technical innovation to ensure our ERP solutions are top-notch.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="about-team-card">
          <div class="about-team-avatar">MB</div>
          <h3 class="about-team-name">Mike Brown</h3>
          <p class="about-team-role">Lead Developer</p>
          <p class="about-team-description">Mike crafts robust and scalable ERP software for our clients.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- History Section -->
<section class="about-history">
  <div class="container about-history-content about-animate">
    <h2 class="about-history-title">Our Journey</h2>
    <p class="about-history-subtitle">Discover the milestones that shaped our company into a leader in ERP solutions.</p>
    <div class="about-history-timeline">
      <div class="about-history-item">
        <h3 class="about-history-year">2015</h3>
        <p class="about-history-text">Founded with a vision to simplify business operations through ERP software.</p>
      </div>
      <div class="about-history-item">
        <h3 class="about-history-year">2018</h3>
        <p class="about-history-text">Launched our first cloud-based ERP platform, serving over 100 businesses.</p>
      </div>
      <div class="about-history-item">
        <h3 class="about-history-year">2023</h3>
        <p class="about-history-text">Expanded globally, partnering with enterprises across multiple industries.</p>
      </div>
    </div>
  </div>
</section>
    
   
   
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
