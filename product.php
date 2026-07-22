<?php
/**
 * OPUS AUTOMATION - Products Component
 */
?>
<!-- ==================== PRODUCTS SECTION ==================== -->
<section id="products" class="section-padding products-section">
  <div class="container">
    <div class="text-center section-header">
      <div class="badge-subheading">
        <i class="fas fa-cogs"></i> Engineering Products
      </div>
      <h2 class="section-title">Our Industrial Automation Products</h2>
      <p class="section-desc">
        Precision-built electrical and control systems engineered for reliability, safety, and maximum operational efficiency.
      </p>

      <!-- Product Category Filter -->
      <div class="mt-4 d-flex justify-content-center flex-wrap gap-2">
        <button class="product-filter-btn active" data-filter="all">All Products</button>
        <button class="product-filter-btn" data-filter="control-panels">Control Panels</button>
        <button class="product-filter-btn" data-filter="monitoring">Monitoring & SCADA</button>
        <button class="product-filter-btn" data-filter="sensors-drives">Sensors & Motion</button>
      </div>
    </div>

    <!-- Dynamic PHP Loop for Products -->
    <div class="row g-4">
      <?php foreach ($products_catalog as $id => $product): ?>
        <div class="col-lg-4 col-md-6 product-item" data-category="<?= htmlspecialchars($product['category']); ?>">
          <div class="product-card">
            <div class="product-img-wrapper">
              <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['title']); ?>" class="product-img">
              <span class="product-category-tag"><?= htmlspecialchars($product['category_name']); ?></span>
            </div>
            <div class="product-body">
              <h3 class="product-title"><?= htmlspecialchars($product['title']); ?></h3>
              <p class="product-desc">
                <?= htmlspecialchars($product['short_desc']); ?>
              </p>
              <button class="btn btn-outline-dark-custom w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#productModal" data-product-id="<?= htmlspecialchars($id); ?>">
                Learn More <i class="fas fa-chevron-right ms-1"></i>
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
