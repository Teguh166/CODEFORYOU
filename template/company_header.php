<?php
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= company_h($pageTitle ?? 'Website Perusahaan'); ?></title>
  <link rel="stylesheet" href="company.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="index.php">PT Maju Bersama</a>
      <nav class="site-nav">
        <a href="index.php" class="<?= $activePage === 'home' ? 'active' : ''; ?>">Home</a>
        <a href="galeri.php" class="<?= $activePage === 'galeri' ? 'active' : ''; ?>">Galeri</a>
        <a href="berita.php" class="<?= $activePage === 'berita' ? 'active' : ''; ?>">Berita</a>
        <?php if (company_is_admin_logged_in()): ?>
          <a href="admin.php" class="<?= $activePage === 'admin' ? 'active' : ''; ?>">Admin</a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php" class="<?= $activePage === 'login' ? 'active' : ''; ?>">Login Admin</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
