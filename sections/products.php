<!-- PRODUCTS -->
<section class="section products-section" id="products">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-label">Our Products</span>
      <h2 class="section-title">Produk Unggulan Kami</h2>
      <div class="section-line"></div>
    </div>

    <div class="products-grid">
      <?php foreach ($products as $index => $product): ?>
        <div class="product-card reveal" style="transition-delay: <?= $index * 0.1 ?>s;">
          <div class="product-card-image">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="product-card-overlay">
              <p><?= htmlspecialchars($product['desc']) ?></p>
            </div>
          </div>
          <div class="product-card-body">
            <div class="product-card-icon">
              <i class="<?= $product['icon'] ?>"></i>
            </div>
            <span class="product-card-name"><?= htmlspecialchars($product['name']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
