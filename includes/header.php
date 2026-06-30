<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <div class="navbar-inner">
    <a href="#hero" class="navbar-logo">
      <img src="uploads/tsubamalogo1.png" alt="<?= COMPANY_BRAND ?>">
    </a>

    <div class="navbar-menu" id="navMenu">
      <?php foreach ($nav_items as $index => $item): ?>
        <?php if ($index === count($nav_items) - 1): ?>
          <a href="<?= htmlspecialchars($item['url']) ?>" class="navbar-cta">
            <?= htmlspecialchars($item['label']) ?>
          </a>
        <?php else: ?>
          <a href="<?= htmlspecialchars($item['url']) ?>">
            <?= htmlspecialchars($item['label']) ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <button class="hamburger" id="hamburgerBtn" aria-label="Toggle menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</nav>
