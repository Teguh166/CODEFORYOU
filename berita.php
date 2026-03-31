<?php
require_once __DIR__ . '/company_bootstrap.php';

$pageTitle = 'PT Maju Bersama - Berita';
$activePage = 'berita';

$newsResult = mysqli_query(
    $koneksi,
    "SELECT title, summary, content, image_path, created_at FROM news_posts ORDER BY created_at DESC"
);

include __DIR__ . '/template/company_header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Berita Perusahaan</h2>
    </div>

    <?php if ($newsResult && mysqli_num_rows($newsResult) > 0): ?>
      <div class="grid">
        <?php while ($news = mysqli_fetch_assoc($newsResult)): ?>
          <article class="card">
            <img src="<?= company_h($news['image_path']); ?>" alt="<?= company_h($news['title']); ?>">
            <div class="card-body">
              <h3 class="card-title"><?= company_h($news['title']); ?></h3>
              <p class="small">Dipublikasikan: <?= company_h(date('d M Y', strtotime($news['created_at']))); ?></p>
              <p class="news-content"><strong>Ringkasan:</strong> <?= company_h($news['summary']); ?></p>
              <p class="news-content"><?= company_h($news['content']); ?></p>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="empty-state">Belum ada berita yang dipublikasikan.</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/template/company_footer.php'; ?>
