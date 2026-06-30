<!-- FOOTER -->
<footer class="footer" id="contact">
  <div class="container">
    <div class="footer-main">
      <div class="footer-grid">

        <!-- Kolom About -->
        <div class="footer-col footer-about">
          <h4>Tentang Kami</h4>
          <p><?= COMPANY_NAME ?> adalah perusahaan yang bergerak di bidang jasa pembuatan mesin industri. Kami berkomitmen untuk memberikan solusi terbaik dengan kualitas premium.</p>

          <div class="footer-contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <a href="https://maps.google.com/?q=<?= urlencode(ADDRESS_FULL) ?>" target="_blank" rel="noopener noreferrer"><?= ADDRESS_FULL ?></a>
          </div>
          <div class="footer-contact-item">
            <i class="fab fa-whatsapp"></i>
            <a href="https://wa.me/62<?= substr(CONTACT_PHONE_RAW, 1) ?>" target="_blank" rel="noopener noreferrer"><?= CONTACT_PHONE ?></a>
          </div>
          <div class="footer-contact-item">
            <i class="fas fa-envelope"></i>
            <a href="mailto:<?= CONTACT_EMAIL ?>" target="_blank" rel="noopener noreferrer"><?= CONTACT_EMAIL ?></a>
          </div>
        </div>

        <!-- Kolom Navigasi -->
        <div class="footer-col">
          <h4>Navigasi</h4>
          <div class="footer-nav">
            <?php foreach ($footer_nav as $link): ?>
              <a href="<?= htmlspecialchars($link['url']) ?>">
                <i class="fas fa-chevron-right"></i>
                <?= htmlspecialchars($link['label']) ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Kolom Social Media -->
        <div class="footer-col">
          <h4>Ikuti Kami</h4>
          <p style="font-size: 14px; color: var(--color-text-dim); line-height: 1.8; margin-bottom: 20px;">
            Kunjungi kami di workshop kami untuk secangkir kopi dan tim konsultan yang fantastis.
          </p>
          <div class="footer-socials">
            <?php foreach ($social_media as $social): ?>
              <a href="<?= htmlspecialchars($social['url']) ?>" class="footer-social-link" aria-label="<?= htmlspecialchars($social['label']) ?>">
                <i class="<?= $social['icon'] ?>"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= COMPANY_NAME ?>. All rights reserved.</span>
      <span>Crafted with <span style="color: var(--color-accent);">&hearts;</span> in Gresik, Indonesia</span>
    </div>
  </div>
</footer>
