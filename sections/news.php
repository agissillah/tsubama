<!-- NEWS -->
<section class="section news-section" id="news">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-label">Latest News</span>
      <h2 class="section-title">Berita Terbaru</h2>
      <div class="section-line"></div>
    </div>

    <div class="news-grid">
      <?php foreach ($news_items as $index => $news): ?>
        <div class="news-card reveal" style="transition-delay: <?= $index * 0.15 ?>s;">
          <div class="news-card-image">
            <img src="<?= htmlspecialchars($news['image']) ?>" alt="<?= htmlspecialchars($news['title']) ?>">
            <span class="news-card-category"><?= htmlspecialchars($news['category']) ?></span>
          </div>
          <div class="news-card-body">
            <div class="news-card-meta">
              <span><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($news['date']) ?></span>
              <span><i class="far fa-comment"></i> <?= $news['comments'] ?> Comments</span>
            </div>
            <h3><?= htmlspecialchars($news['title']) ?></h3>
            <p><?= htmlspecialchars($news['excerpt']) ?></p>
            <a href="<?= htmlspecialchars($news['url']) ?>" class="read-more">
              Read More <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
