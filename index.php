<?php
require_once __DIR__ . '/company_bootstrap.php';

$pageTitle = 'PT Maju Bersama - Home';
$activePage = 'home';

$galleryResult = mysqli_query($koneksi, "SELECT title, image_path, created_at FROM gallery_photos ORDER BY created_at DESC LIMIT 6");
$newsResult = mysqli_query($koneksi, "SELECT id, title, summary, image_path, created_at FROM news_posts ORDER BY created_at DESC LIMIT 3");

include __DIR__ . '/template/company_header.php';
?>

<section class="hero">
  <div class="container">
    <h1>Website Perusahaan PT Maju Bersama</h1>
    <p>
      Kami bergerak di bidang solusi bisnis dan teknologi. Jelajahi aktivitas terbaru kami pada galeri
      dan baca update terbaru melalui halaman berita perusahaan.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Galeri Terbaru</h2>
      <a class="muted-link" href="galeri.php">Lihat semua galeri</a>
    </div>

    <?php if ($galleryResult && mysqli_num_rows($galleryResult) > 0): ?>
      <div class="grid grid-3">
        <?php while ($item = mysqli_fetch_assoc($galleryResult)): ?>
          <article class="card">
            <img src="<?= company_h($item['image_path']); ?>" alt="<?= company_h($item['title']); ?>">
            <div class="card-body">
              <h3 class="card-title"><?= company_h($item['title']); ?></h3>
              <p class="small">Dipublikasikan: <?= company_h(date('d M Y', strtotime($item['created_at']))); ?></p>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="empty-state">Belum ada foto galeri. Silakan tambah dari panel admin.</p>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Berita Terbaru</h2>
      <a class="muted-link" href="berita.php">Lihat semua berita</a>
    </div>

    <?php if ($newsResult && mysqli_num_rows($newsResult) > 0): ?>
      <div class="grid grid-3">
        <?php while ($news = mysqli_fetch_assoc($newsResult)): ?>
          <article class="card">
            <img src="<?= company_h($news['image_path']); ?>" alt="<?= company_h($news['title']); ?>">
            <div class="card-body">
              <h3 class="card-title"><?= company_h($news['title']); ?></h3>
              <p class="small"><?= company_h(date('d M Y', strtotime($news['created_at']))); ?></p>
              <p class="news-content"><?= company_h($news['summary']); ?></p>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="empty-state">Belum ada berita. Silakan tambah dari panel admin.</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/template/company_footer.php'; ?>
