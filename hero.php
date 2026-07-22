
<?php
/**
 * OPUS AUTOMATION - Hero Component
 */
?>
<!-- ==================== HOME SECTION (HERO) ==================== -->
<section id="home" class="hero-section">
  <div class="hero-overlay-grid"></div>
  <div class="container relative-z">
    <div class="row align-items-center">
      <div class="col-lg-8 col-md-10">
        <div class="badge-subheading-dark">
          <i class="fas fa-microchip"></i> Next-Gen Factory Automation
        </div>
        <h1 class="hero-title">
          Smart Industrial <br><span class="brand-text-accent">Automation Solutions</span>
        </h1>
        <p class="hero-subtitle">
          Delivering innovative automation systems for modern industries with quality, reliability, and precision. Custom electrical control panels, PLC programming, SCADA telemetry, and precision sensor systems.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <a href="#products" class="btn btn-orange">
            Explore Products <i class="fas fa-arrow-right"></i>
          </a>
          <a href="#contact" class="btn btn-outline-custom">
            Contact Us <i class="fas fa-phone-alt"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Dynamic Hero Statistics Banner from $company_stats -->
    <div class="stats-banner mt-5">
      <div class="row g-4">
        <?php foreach ($company_stats as $stat): ?>
          <div class="col-6 col-md-3 stat-item">
            <div class="stat-number"><?= htmlspecialchars($stat['number']); ?></div>
            <div class="stat-label"><?= htmlspecialchars($stat['label']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>
