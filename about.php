<?php
/**
 * OPUS AUTOMATION - About Us Component
 */
?>
<!-- ==================== ABOUT US SECTION ==================== -->
<section id="about" class="section-padding about-section">
  <div class="container">
    
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="badge-subheading">
          <i class="fas fa-building"></i> Company Overview
        </div>
        <h2 class="section-title mb-4">About <?= SITE_NAME; ?></h2>
        <p class="lead text-dark font-weight-bold mb-3">
          Manufacturing of all types of Electrical Control Panels, A.C / D.C Drive Panels, PLC Control Panels, and All Make AC Drives Sales & Services.
        </p>
        <p class="text-muted mb-4">
          <?= SITE_NAME; ?> is an industry-leading automation systems integrator. We deliver comprehensive electrical engineering, software control, and commissioning solutions that power modern industrial plants across automotive, manufacturing, pharmaceutical, and textile sectors.
        </p>

        <!-- Interactive Nav Tabs for About Us -->
        <ul class="nav nav-tabs border-0 mb-3" id="aboutTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="tab-custom-btn active" id="mission-tab" data-bs-toggle="tab" data-bs-target="#mission" type="button" role="tab">Our Mission</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="tab-custom-btn" id="vision-tab" data-bs-toggle="tab" data-bs-target="#vision" type="button" role="tab">Our Vision</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="tab-custom-btn" id="why-tab" data-bs-toggle="tab" data-bs-target="#why" type="button" role="tab">Why Choose Us</button>
          </li>
        </ul>

        <div class="tab-content about-box" id="aboutTabsContent">
          <div class="tab-pane fade show active" id="mission" role="tabpanel">
            <h5 class="fw-bold text-dark mb-2"><i class="fas fa-bullseye text-orange me-2"></i> Our Mission</h5>
            <p class="text-muted mb-0">
              To empower manufacturing and industrial facilities with innovative, safe, and ultra-reliable automation systems that maximize operational productivity, minimize downtime, and deliver continuous value to our clients.
            </p>
          </div>
          <div class="tab-pane fade" id="vision" role="tabpanel">
            <h5 class="fw-bold text-dark mb-2"><i class="fas fa-eye text-orange me-2"></i> Our Vision</h5>
            <p class="text-muted mb-0">
              To be the global benchmark in smart industrial automation, setting the gold standard for precision engineering, technological innovation, and client satisfaction in industrial electrical controls.
            </p>
          </div>
          <div class="tab-pane fade" id="why" role="tabpanel">
            <h5 class="fw-bold text-dark mb-2"><i class="fas fa-award text-orange me-2"></i> Why Choose Us</h5>
            <p class="text-muted mb-0">
              We combine decades of hands-on field experience with state-of-the-art PLC software programming and panel fabrication to craft tailor-made solutions with zero compromise on quality or safety.
            </p>
          </div>
        </div>

      </div>

      <div class="col-lg-6">
        <div class="position-relative">
          <img src="assets/images/electrical_panel.jpg" alt="<?= SITE_NAME; ?> Industrial Facility" class="img-fluid rounded-4 shadow-lg border">
          <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-dark text-white rounded-3 shadow-lg d-none d-sm-block opacity-95">
            <div class="d-flex align-items-center gap-3">
              <i class="fas fa-shield-alt fa-2x text-orange"></i>
              <div>
                <h6 class="mb-0 fw-bold">Certified Quality Standard</h6>
                <small class="text-muted">ISO 9001 & IEC 61439 Compliant</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Four Dynamic Feature Cards from PHP $about_features array -->
    <div class="row g-4 mt-4">
      <?php foreach ($about_features as $feature): ?>
        <div class="col-lg-3 col-md-6">
          <div class="feature-card">
            <div class="feature-icon-box">
              <i class="<?= htmlspecialchars($feature['icon']); ?>"></i>
            </div>
            <h4 class="h5 fw-bold mb-3"><?= htmlspecialchars($feature['title']); ?></h4>
            <p class="text-muted mb-0">
              <?= htmlspecialchars($feature['desc']); ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
