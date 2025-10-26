<?php
// menu.php
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/main.css">
    <title>ERP System - Navigation</title>
  </head>
  <body class="m-0 border-0">
    <!-- Enhanced Navbar with Logo on Left and End-Aligned Menu -->
    <nav class="navbar navbar-expand-lg custom-navbar">
      <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
          <i class="fas fa-chart-line me-2"></i>
          ERP System
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu (Aligned to End) -->
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav ms-auto">
            <a class="nav-link active" aria-current="page" href="index.php">
              <i class="fas fa-home me-1"></i>
              Home
            </a>
            <a class="nav-link" href="fetures.php">
              <i class="fas fa-star me-1"></i>
              Features
            </a>
            <a class="nav-link" href="mobileapp.php">
              <i class="fas fa-mobile-alt me-1"></i>
              Mobile App
            </a>
            <a class="nav-link" href="services.php">
              <i class="fas fa-cogs me-1"></i>
              Services
            </a>
            <a class="nav-link" href="contact.php">
              <i class="fas fa-envelope me-1"></i>
              Contact Us
            </a>
            <a class="nav-link" href="about.php">
              <i class="fas fa-info-circle me-1"></i>
              About Us
            </a>
            <a class="btn btn-pricing" href="price.php">
              <i class="fas fa-tags me-1"></i>
              Pricing
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Bootstrap JS (loaded at the end of the body for better performance) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>