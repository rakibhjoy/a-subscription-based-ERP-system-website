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
    <section class="contact-section">
  <div class="container contact-content contact-animate">
    <h1 class="contact-title">Get in Touch</h1>
    <p class="contact-subtitle">We'd love to hear from you! Fill out the form or reach us via the contact details below.</p>
    <div class="row">
      <div class="col-lg-6">
        <div class="contact-form-container">
          <form class="contact-form">
            <input type="text" class="form-control" placeholder="Your Name" required>
            <input type="email" class="form-control" placeholder="Your Email" required>
            <input type="text" class="form-control" placeholder="Subject" required>
            <textarea class="form-control" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn-contact-submit">Send Message</button>
          </form>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="contact-info-container">
          <h3 class="contact-info-title">Contact Information</h3>
          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
            <div class="contact-info-text">
              <p>Email: <a href="mailto:support@yourerpwebsite.com">support@yourerpwebsite.com</a></p>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
            <div class="contact-info-text">
              <p>Phone: <a href="tel:+1234567890">+1 (234) 567-890</a></p>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="contact-info-text">
              <p>Address: 123 ERP Street, Tech City, TC 12345</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="contact-map-placeholder">
          <i class="fas fa-map"></i>
          <h4>Our Location</h4>
          <p>Insert Google Maps iframe or API here</p>
        </div>
      </div>
    </div>
  </div>
</section>
     
     <!-- Footer -->
     <?php include 'footer.php'; ?>
   </body>
 </html>
