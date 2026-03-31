<?php
require_once __DIR__ . '/company_bootstrap.php';

$pageTitle = 'PT Maju Bersama - Galeri';
$activePage = 'galeri';

$galleryResult = mysqli_query($koneksi, "SELECT title, image_path, created_at FROM gallery_photos ORDER BY created_at DESC");

include __DIR__ . '/template/company_header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Galeri Perusahaan</h2>
      <p>Dokumentasi kegiatan, event, dan aktivitas internal perusahaan.</p>
    </div>

    <?php if ($galleryResult && mysqli_num_rows($galleryResult) > 0): ?>
      <div class="grid grid-3">
        <?php while ($item = mysqli_fetch_assoc($galleryResult)): ?>
          <article class="card">
            <img src="<?= company_h($item['image_path']); ?>" alt="<?= company_h($item['title']); ?>">
            <div class="card-body">
              <h3 class="card-title"><?= company_h($item['title']); ?></h3>
              <p class="small"><?= company_h(date('d M Y H:i', strtotime($item['created_at']))); ?></p>
            </div>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="empty-state">Belum ada foto di galeri.</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/template/company_footer.php'; ?>
