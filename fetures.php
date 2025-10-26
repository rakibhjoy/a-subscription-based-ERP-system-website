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

    
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
