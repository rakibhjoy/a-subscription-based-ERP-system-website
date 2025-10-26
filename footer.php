<!-- Footer Section -->
<footer class="footer-section">
  <div class="container">
    <!-- Main Footer Content -->
    <div class="row g-4 mb-5">
      <!-- Company Info -->
      <div class="col-lg-4 col-md-6">
        <div class="footer-company">
          <h4 class="footer-brand">
            <i class="fas fa-cube me-2"></i>
            ERP System
          </h4>
          <p class="footer-description">
            Empowering businesses with comprehensive ERP solutions. Streamline operations, 
            boost productivity, and scale your business with our all-in-one platform.
          </p>
          <div class="social-links">
            <a href="#" class="social-link" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-link" aria-label="Twitter">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" aria-label="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="social-link" aria-label="YouTube">
              <i class="fab fa-youtube"></i>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-links">
          <h5 class="footer-title">Quick Links</h5>
          <ul class="footer-menu">
            <li><a href="#features">Features</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#demo">Demo</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>
      </div>

      <!-- Solutions -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-links">
          <h5 class="footer-title">Solutions</h5>
          <ul class="footer-menu">
            <li><a href="#inventory">Inventory Management</a></li>
            <li><a href="#accounting">Accounting</a></li>
            <li><a href="#hr">HR Management</a></li>
            <li><a href="#crm">Customer Relations</a></li>
            <li><a href="#analytics">Analytics</a></li>
          </ul>
        </div>
      </div>

      <!-- Support -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-links">
          <h5 class="footer-title">Support</h5>
          <ul class="footer-menu">
            <li><a href="#help">Help Center</a></li>
            <li><a href="#docs">Documentation</a></li>
            <li><a href="#api">API Reference</a></li>
            <li><a href="#community">Community</a></li>
            <li><a href="#status">System Status</a></li>
          </ul>
        </div>
      </div>

      <!-- Newsletter -->
      <div class="col-lg-2 col-md-6">
        <div class="footer-newsletter">
          <h5 class="footer-title">Stay Updated</h5>
          <p class="newsletter-text">Get the latest updates and insights delivered to your inbox.</p>
          <form class="newsletter-form">
            <div class="input-group">
              <input type="email" class="form-control" placeholder="Your email" required>
              <button class="btn btn-newsletter" type="submit">
                <i class="fas fa-paper-plane"></i>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="footer-copyright">
            <p>&copy; <?php echo date('Y'); ?> ERP System. All rights reserved.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="footer-legal">
            <ul class="legal-links">
              <li><a href="#privacy">Privacy Policy</a></li>
              <li><a href="#terms">Terms of Service</a></li>
              <li><a href="#cookies">Cookie Policy</a></li>
              <li><a href="#security">Security</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top" aria-label="Back to top">
  <i class="fas fa-chevron-up"></i>
</button>

<!-- Footer JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Back to top functionality
  const backToTopBtn = document.getElementById('backToTop');
  
  window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
      backToTopBtn.classList.add('show');
    } else {
      backToTopBtn.classList.remove('show');
    }
  });
  
  backToTopBtn.addEventListener('click', function() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  // Newsletter form submission
  const newsletterForm = document.querySelector('.newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const email = this.querySelector('input[type="email"]').value;
      
      // Here you would typically send the email to your backend
      alert('Thank you for subscribing! We\'ll keep you updated with the latest news.');
      this.reset();
    });
  }
  
  // Smooth scrolling for footer links
  const footerLinks = document.querySelectorAll('.footer-menu a, .legal-links a');
  footerLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href.startsWith('#')) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });
});
</script>
