<?php
/**
 * =============================================
 * PT. TSUBAMA INDONESIA - HALAMAN UTAMA
 * =============================================
 * Modern Industrial Premium Design
 * File utama yang menyatukan semua komponen.
 */

// Load konfigurasi
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- SEO Meta Tags -->
  <title><?= COMPANY_NAME ?> – <?= COMPANY_TAGLINE ?></title>
  <meta name="description" content="<?= COMPANY_NAME ?> - <?= COMPANY_TAGLINE ?>. Conveyor, dust collector, filter press, ducting & insulating, fabrication, dan special propose machine. Berlokasi di Gresik, Jawa Timur.">
  <meta name="keywords" content="mesin industri, conveyor, dust collector, filter press, ducting, fabrication, Gresik, Jawa Timur, Tsubama Indonesia">
  <meta name="author" content="<?= COMPANY_NAME ?>">
  <meta name="robots" content="index, follow">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= COMPANY_NAME ?> – <?= COMPANY_TAGLINE ?>">
  <meta property="og:description" content="<?= COMPANY_DESCRIPTION ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Loading Screen -->
  <div class="loading-screen" id="loadingScreen">
    <div class="loading-spinner">
      <div class="spinner-ring"></div>
      <span class="spinner-text"><?= COMPANY_BRAND ?></span>
    </div>
  </div>

  <!-- Mobile Overlay -->
  <div class="mobile-overlay" id="mobileOverlay"></div>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <?php include __DIR__ . '/sections/hero.php'; ?>

  <?php include __DIR__ . '/sections/products.php'; ?>

  <?php include __DIR__ . '/sections/vision.php'; ?>

  <?php include __DIR__ . '/sections/news.php'; ?>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- Lightbox Modal -->
  <div class="lightbox" id="lightboxModal">
    <span class="lightbox-close" id="lightboxClose">&times;</span>
    <img class="lightbox-image" id="lightboxImage" src="" alt="Popup Image">
    <div class="lightbox-caption" id="lightboxCaption"></div>
  </div>

  <!-- Main JavaScript -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      // ---- Loading Screen ----
      window.addEventListener('load', function() {
        setTimeout(function() {
          document.getElementById('loadingScreen').classList.add('loaded');
        }, 600);
      });

      // ---- Sticky Navbar ----
      const navbar = document.querySelector('.navbar');
      window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });

      // ---- Hamburger Menu ----
      const hamburger = document.getElementById('hamburgerBtn');
      const navMenu = document.getElementById('navMenu');
      const mobileOverlay = document.getElementById('mobileOverlay');
      const navLinks = navMenu.querySelectorAll('a');

      function toggleMenu() {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        mobileOverlay.classList.toggle('active');
        document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
      }

      hamburger.addEventListener('click', toggleMenu);
      mobileOverlay.addEventListener('click', toggleMenu);

      navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
          if (navMenu.classList.contains('active')) {
            toggleMenu();
          }
        });
      });

      // ---- Scroll Reveal ----
      const reveals = document.querySelectorAll('.reveal');
      const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          } else {
            entry.target.classList.remove('visible');
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

      reveals.forEach(function(el) {
        revealObserver.observe(el);
      });

      // ---- Parallax Vision Background ----
      const visionBg = document.querySelector('.vision-bg');
      if (visionBg) {
        window.addEventListener('scroll', function() {
          const section = visionBg.parentElement;
          const rect = section.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            const speed = 0.3;
            const yPos = rect.top * speed;
            visionBg.style.transform = 'translateY(' + yPos + 'px)';
          }
        });
      }

      // ---- Typing Effect ----
      const typingEl = document.getElementById('typingText');
      if (typingEl) {
        const text = typingEl.getAttribute('data-text');
        typingEl.textContent = '';
        let i = 0;
        function typeChar() {
          if (i < text.length) {
            typingEl.textContent += text.charAt(i);
            i++;
            setTimeout(typeChar, 40);
          }
        }
        setTimeout(typeChar, 1200);
      }

      // ---- Hero Particles ----
      const particleContainer = document.querySelector('.hero-particles');
      if (particleContainer) {
        for (let i = 0; i < 20; i++) {
          const particle = document.createElement('div');
          particle.classList.add('particle');
          particle.style.left = Math.random() * 100 + '%';
          particle.style.animationDelay = Math.random() * 8 + 's';
          particle.style.animationDuration = (6 + Math.random() * 6) + 's';
          particleContainer.appendChild(particle);
        }
      }

      // ---- Lightbox ----
      const lightboxModal = document.getElementById('lightboxModal');
      const lightboxImage = document.getElementById('lightboxImage');
      const lightboxCaption = document.getElementById('lightboxCaption');
      const lightboxClose = document.getElementById('lightboxClose');
      const productCards = document.querySelectorAll('.product-card');

      if (lightboxModal && productCards.length > 0) {
        productCards.forEach(function(card) {
          const img = card.querySelector('.product-card-image img');
          if (img) {
            card.addEventListener('click', function(e) {
              const imgSrc = img.getAttribute('src');
              const imgAlt = img.getAttribute('alt');
              lightboxImage.setAttribute('src', imgSrc);
              lightboxCaption.textContent = imgAlt || '';
              lightboxModal.classList.add('active');
            });
          }
        });

        lightboxClose.addEventListener('click', function() {
          lightboxModal.classList.remove('active');
        });

        lightboxModal.addEventListener('click', function(e) {
          if (e.target !== lightboxImage) {
            lightboxModal.classList.remove('active');
          }
        });
      }

    });
  </script>

</body>
</html>
