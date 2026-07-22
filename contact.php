<?php
/**
 * OPUS AUTOMATION - Contact Us Component
 */
?>
<!-- ==================== CONTACT US SECTION ==================== -->
<section id="contact" class="section-padding contact-section">
  <div class="container">
    <div class="text-center section-header">
      <div class="badge-subheading-dark">
        <i class="fas fa-envelope"></i> Get In Touch
      </div>
      <h2 class="section-title text-white">Contact <?= SITE_NAME; ?></h2>
      <p class="text-muted max-w-600 mx-auto">
        Have an upcoming industrial project or need a quote for control panels? Reach out to our engineering team today.
      </p>
    </div>

    <div class="row g-4">
      <!-- Contact Information Side -->
      <div class="col-lg-5">
        <div class="contact-card-info">
          <h3 class="h4 fw-bold text-white mb-4">Contact Information</h3>
          
          <div class="contact-info-item">
            <div class="contact-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
              <h5 class="h6 text-white fw-bold mb-1">Company Address</h5>
              <p class="text-muted mb-0">
                <?= nl2br(htmlspecialchars(SITE_ADDRESS)); ?>
              </p>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <div>
              <h5 class="h6 text-white fw-bold mb-1">Phone Numbers</h5>
              <?php foreach ($contact_persons as $person): ?>
                <p class="text-muted mb-1">
                  <strong><?= htmlspecialchars($person['name']); ?>:</strong> 
                  <a href="tel:<?= htmlspecialchars($person['phone_raw']); ?>" class="text-orange text-decoration-none"><?= htmlspecialchars($person['phone']); ?></a>
                </p>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div>
              <h5 class="h6 text-white fw-bold mb-1">Email Address</h5>
              <p class="text-muted mb-0">
                <a href="mailto:<?= SITE_EMAIL; ?>" class="text-orange text-decoration-none"><?= SITE_EMAIL; ?></a>
              </p>
            </div>
          </div>

          <div class="mt-4 pt-3 border-top border-secondary">
            <h5 class="h6 text-white fw-bold mb-3">Connect With Us</h5>
            <div>
              <a href="#" class="social-icon-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
              <a href="#" class="social-icon-btn" title="Facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="social-icon-btn" title="Twitter"><i class="fab fa-x-twitter"></i></a>
              <a href="https://wa.me/919998121611" target="_blank" class="social-icon-btn" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
              <a href="#" class="social-icon-btn" title="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
          </div>

          <!-- Google Map Embed Container -->
          <div class="map-container">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14686.082987158784!2d72.6738!3d23.0378!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e87609a656e1b%3A0x6e26b1c4e7fb2a9d!2sKathwada%2C%20Ahmedabad%2C%20Gujarat%20382430!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>

        </div>
      </div>

      <!-- Contact Form Side with PHP AJAX handler endpoint -->
      <div class="col-lg-7">
        <div class="contact-form-wrapper">
          <h3 class="h4 fw-bold mb-3 text-dark">Send Us a Message</h3>
          <p class="text-muted mb-4">Fill out the form below and our technical experts will get back to you within 24 business hours.</p>

          <form id="contactForm" action="process-contact.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="fullName" class="form-label font-weight-bold text-dark">Full Name *</label>
                <input type="text" name="full_name" class="form-control form-control-custom" id="fullName" placeholder="e.g. Rajesh Kumar" required>
              </div>

              <div class="col-md-6">
                <label for="emailAddr" class="form-label font-weight-bold text-dark">Email Address *</label>
                <input type="email" name="email" class="form-control form-control-custom" id="emailAddr" placeholder="e.g. name@company.com" required>
              </div>

              <div class="col-md-6">
                <label for="phoneNum" class="form-label font-weight-bold text-dark">Phone Number *</label>
                <input type="tel" name="phone" class="form-control form-control-custom" id="phoneNum" placeholder="e.g. +91 9876543210" required>
              </div>

              <div class="col-md-6">
                <label for="contactProductSelect" class="form-label font-weight-bold text-dark">Product / Service Interest</label>
                <select name="product_interest" class="form-select form-select-custom" id="contactProductSelect">
                  <option value="General Inquiry">General Automation Inquiry</option>
                  <?php foreach ($products_catalog as $product): ?>
                    <option value="<?= htmlspecialchars($product['title']); ?>"><?= htmlspecialchars($product['title']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label for="userMsg" class="form-label font-weight-bold text-dark">Project Details / Requirements *</label>
                <textarea name="message" class="form-control form-control-custom" id="userMsg" rows="5" placeholder="Describe your technical requirements, specifications, or inquiry..." required></textarea>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-orange w-100 py-3 justify-content-center mt-2">
                  <i class="fas fa-paper-plane me-2"></i> Submit Inquiry
                </button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>

  </div>
</section>
