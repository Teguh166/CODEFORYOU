<?php
require_once __DIR__ . '/company_bootstrap.php';
company_require_admin_login();

$pageTitle = 'PT Maju Bersama - Admin';
$activePage = 'admin';
$flash = company_get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_gallery') {
        $title = trim($_POST['title'] ?? '');

        if ($title === '') {
            company_set_flash('error', 'Judul foto galeri wajib diisi.');
            header('Location: admin.php');
            exit;
        }

        [$ok, $uploadResult] = company_upload_image('gallery_image', 'uploads/gallery');
        if (!$ok) {
            company_set_flash('error', $uploadResult);
            header('Location: admin.php');
            exit;
        }

        $titleEscaped = mysqli_real_escape_string($koneksi, $title);
        $imageEscaped = mysqli_real_escape_string($koneksi, $uploadResult);
        $saved = mysqli_query(
            $koneksi,
            "INSERT INTO gallery_photos (title, image_path) VALUES ('{$titleEscaped}', '{$imageEscaped}')"
        );

        company_set_flash($saved ? 'success' : 'error', $saved ? 'Foto galeri berhasil ditambahkan.' : 'Gagal menyimpan data galeri.');
        header('Location: admin.php');
        exit;
    }

    if ($action === 'add_news') {
        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $summary === '' || $content === '') {
            company_set_flash('error', 'Judul, ringkasan, dan isi berita wajib diisi.');
            header('Location: admin.php');
            exit;
        }

        [$ok, $uploadResult] = company_upload_image('news_image', 'uploads/news');
        if (!$ok) {
            company_set_flash('error', $uploadResult);
            header('Location: admin.php');
            exit;
        }

        $titleEscaped = mysqli_real_escape_string($koneksi, $title);
        $summaryEscaped = mysqli_real_escape_string($koneksi, $summary);
        $contentEscaped = mysqli_real_escape_string($koneksi, $content);
        $imageEscaped = mysqli_real_escape_string($koneksi, $uploadResult);

        $saved = mysqli_query(
            $koneksi,
            "INSERT INTO news_posts (title, summary, content, image_path) VALUES ('{$titleEscaped}', '{$summaryEscaped}', '{$contentEscaped}', '{$imageEscaped}')"
        );

        company_set_flash($saved ? 'success' : 'error', $saved ? 'Berita berhasil ditambahkan.' : 'Gagal menyimpan berita.');
        header('Location: admin.php');
        exit;
    }
}

$galleryCountResult = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM gallery_photos");
$galleryCountRow = $galleryCountResult ? mysqli_fetch_assoc($galleryCountResult) : ['total' => 0];

$newsCountResult = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM news_posts");
$newsCountRow = $newsCountResult ? mysqli_fetch_assoc($newsCountResult) : ['total' => 0];

$latestGalleryResult = mysqli_query(
    $koneksi,
    "SELECT title, image_path, created_at FROM gallery_photos ORDER BY created_at DESC LIMIT 4"
);
$latestNewsResult = mysqli_query(
    $koneksi,
    "SELECT title, summary, image_path, created_at FROM news_posts ORDER BY created_at DESC LIMIT 4"
);

include __DIR__ . '/template/company_header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Panel Admin</h2>
      <p>Selamat datang, <?= company_h($_SESSION['admin_username']); ?>.</p>
    </div>

    <?php if ($flash): ?>
      <div class="alert <?= company_h($flash['type']); ?>">
        <?= company_h($flash['message']); ?>
      </div>
    <?php endif; ?>

    <div class="grid grid-3">
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Total Foto Galeri</h3>
          <p class="small"><?= (int) ($galleryCountRow['total'] ?? 0); ?> foto</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Total Berita</h3>
          <p class="small"><?= (int) ($newsCountRow['total'] ?? 0); ?> berita</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Akses Cepat</h3>
          <p class="small">
            <a class="muted-link" href="galeri.php">Lihat galeri</a> |
            <a class="muted-link" href="berita.php">Lihat berita</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-3">
    <div class="panel">
      <h3>Tambah Foto Galeri</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_gallery">
        <label for="gallery-title">Judul Foto</label>
        <input id="gallery-title" type="text" name="title" placeholder="Contoh: Kegiatan CSR 2026" required>

        <label for="gallery-image">Foto</label>
        <input id="gallery-image" type="file" name="gallery_image" accept="image/*" required>

        <button type="submit">Simpan Foto Galeri</button>
      </form>
    </div>

    <div class="panel">
      <h3>Tambah Berita</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_news">
        <label for="news-title">Judul Berita</label>
        <input id="news-title" type="text" name="title" placeholder="Contoh: Peluncuran Produk Baru" required>

        <label for="news-summary">Ringkasan</label>
        <textarea id="news-summary" name="summary" placeholder="Ringkasan singkat berita..." required></textarea>

        <label for="news-content">Isi Berita</label>
        <textarea id="news-content" name="content" placeholder="Isi lengkap berita..." required></textarea>

        <label for="news-image">Foto Berita</label>
        <input id="news-image" type="file" name="news_image" accept="image/*" required>

        <button type="submit">Simpan Berita</button>
      </form>
    </div>

    <div class="panel">
      <h3>Preview Data Terbaru</h3>
      <p class="small"><strong>Galeri:</strong></p>
      <?php if ($latestGalleryResult && mysqli_num_rows($latestGalleryResult) > 0): ?>
        <?php while ($item = mysqli_fetch_assoc($latestGalleryResult)): ?>
          <p class="small">- <?= company_h($item['title']); ?> (<?= company_h(date('d M', strtotime($item['created_at']))); ?>)</p>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="small">Belum ada foto galeri.</p>
      <?php endif; ?>

      <p class="small" style="margin-top: 10px;"><strong>Berita:</strong></p>
      <?php if ($latestNewsResult && mysqli_num_rows($latestNewsResult) > 0): ?>
        <?php while ($news = mysqli_fetch_assoc($latestNewsResult)): ?>
          <p class="small">- <?= company_h($news['title']); ?> (<?= company_h(date('d M', strtotime($news['created_at']))); ?>)</p>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="small">Belum ada berita.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/template/company_footer.php'; ?>
