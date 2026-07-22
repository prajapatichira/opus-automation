<?php
/**
 * OPUS AUTOMATION - Footer Component
 */
?>
  <!-- ==================== FOOTER ==================== -->
  <footer class="footer-section">
    <div class="container">
      <div class="row g-4">
        
        <div class="col-lg-4 col-md-6">
          <a class="navbar-brand navbar-brand-logo mb-3 d-inline-flex" href="#home">
            <svg width="34" height="34" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="50" cy="50" r="45" stroke="#FF6B00" stroke-width="6" stroke-dasharray="200 40" />
              <path d="M30 50 C30 35, 45 25, 50 35 C55 25, 70 35, 70 50 C70 65, 55 75, 50 65 C45 75, 30 65, 30 50 Z" stroke="#FFFFFF" stroke-width="5" fill="none" />
              <circle cx="50" cy="50" r="8" fill="#FF6B00" />
            </svg>
            <span class="brand-text-main text-white ms-2">OPUS <span class="brand-text-accent">AUTOMATION</span></span>
          </a>
          <p class="text-muted pe-lg-4 mt-2">
            Manufacturing of all types of Electrical Control Panels, AC/DC Drive Panels, PLC Control Panels, and All Make AC Drives Sales & Services.
          </p>
        </div>

        <div class="col-lg-2 col-md-6">
          <h5 class="footer-heading">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="#home"><i class="fas fa-chevron-right text-orange small me-1"></i> Home</a></li>
            <li><a href="#products"><i class="fas fa-chevron-right text-orange small me-1"></i> Products</a></li>
            <li><a href="#about"><i class="fas fa-chevron-right text-orange small me-1"></i> About Us</a></li>
            <li><a href="#contact"><i class="fas fa-chevron-right text-orange small me-1"></i> Contact Us</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading">Our Products</h5>
          <ul class="footer-links">
            <?php foreach ($products_catalog as $prod): ?>
              <li><a href="#products"><i class="fas fa-cog text-orange small me-1"></i> <?= htmlspecialchars($prod['title']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading">Office Address</h5>
          <p class="text-muted mb-2">
            <i class="fas fa-map-pin text-orange me-2"></i> <?= htmlspecialchars(SITE_ADDRESS); ?>
          </p>
          <p class="text-muted mb-0">
            <i class="fas fa-envelope text-orange me-2"></i> <?= SITE_EMAIL; ?>
          </p>
        </div>

      </div>

      <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center">
        <p class="mb-2 mb-md-0 text-muted">
          &copy; <?= date('Y'); ?> <?= SITE_NAME; ?>. All Rights Reserved.
        </p>
        <div>
          <a href="#" class="text-muted text-decoration-none me-3" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
          <a href="#" class="text-muted text-decoration-none" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</a>
        </div>
      </div>
    </div>
  </footer>


  <!-- ==================== BACK TO TOP BUTTON ==================== -->
  <div class="back-to-top" id="backToTop" title="Back to Top">
    <i class="fas fa-arrow-up"></i>
  </div>


  <!-- ==================== PRODUCT DETAILS MODAL ==================== -->
  <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="modalProductTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="modal-header bg-dark text-white border-0 px-4 py-3">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-orange px-3 py-2 rounded-pill" id="modalProductCategory">Category</span>
            <h4 class="modal-title h5 mb-0 text-white font-weight-bold" id="modalProductTitle">Product Title</h4>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-4 align-items-center">
            <div class="col-md-5">
              <img id="modalProductImage" src="" alt="Product Image" class="img-fluid rounded-3 border shadow-sm w-100">
            </div>
            <div class="col-md-7">
              <h5 class="fw-bold text-dark mb-2">Overview</h5>
              <p class="text-muted" id="modalProductOverview">Overview content...</p>

              <h5 class="fw-bold text-dark mb-2 mt-3">Key Features & Technical Specs</h5>
              <ul class="list-unstyled text-muted mb-3" id="modalProductFeatures">
                <!-- Populated dynamically by JavaScript -->
              </ul>

              <h5 class="fw-bold text-dark mb-2">Typical Applications</h5>
              <p class="text-muted small" id="modalProductApps">Applications...</p>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light border-0 px-4 py-3">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-orange rounded-pill px-4" id="modalInquireBtn">
            Inquire About This Product <i class="fas fa-arrow-right ms-1"></i>
          </button>
        </div>
      </div>
    </div>
  </div>


  <!-- ==================== PRIVACY POLICY MODAL ==================== -->
  <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content rounded-4">
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title text-white" id="privacyModalLabel"><i class="fas fa-shield-alt text-orange me-2"></i> Privacy Policy</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 text-muted">
          <h6>1. Information We Collect</h6>
          <p><?= SITE_NAME; ?> respects your privacy. Any contact information submitted via our website form (name, email, phone number) is strictly used for handling customer engineering inquiries and project quotes.</p>

          <h6>2. Data Usage & Protection</h6>
          <p>We implement stringent technical security measures to protect your personal and business data. We do not sell, rent, or lease customer data to third parties.</p>

          <h6>3. Contact Us</h6>
          <p>If you have any questions regarding our Privacy Policy, please contact us at <?= SITE_EMAIL; ?>.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>


  <!-- ==================== TERMS & CONDITIONS MODAL ==================== -->
  <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
      <div class="modal-content rounded-4">
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title text-white" id="termsModalLabel"><i class="fas fa-file-contract text-orange me-2"></i> Terms & Conditions</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 text-muted">
          <h6>1. Acceptance of Terms</h6>
          <p>By accessing and using this website demo, you acknowledge and agree to abide by the terms outlined herein. All content displayed represents <?= SITE_NAME; ?> products and engineering services.</p>

          <h6>2. Intellectual Property</h6>
          <p>All product images, panel specifications, trademarks, and logos associated with <?= SITE_NAME; ?> are the property of <?= SITE_NAME; ?>.</p>

          <h6>3. Quotations & Technical Specifications</h6>
          <p>Final project specifications and formal price quotations are provided individually based on custom client requirements.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>


  <!-- ==================== SUCCESS TOAST ALERT ==================== -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-white bg-dark border-0 rounded-3 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2 py-3">
          <i class="fas fa-check-circle fa-2x text-orange"></i>
          <div>
            <strong class="d-block text-white" id="toastMessageHeader">Inquiry Sent Successfully!</strong>
            <small class="text-muted" id="toastMessageSub">Thank you for contacting <?= SITE_NAME; ?>. We will respond shortly.</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>


  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->
  <script src="js/main.js"></script>
</body>
</html>
