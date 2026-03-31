<?php
require_once __DIR__ . '/company_bootstrap.php';

if (company_is_admin_logged_in()) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $usernameEscaped = mysqli_real_escape_string($koneksi, $username);
        $result = mysqli_query(
            $koneksi,
            "SELECT id, username, password_hash FROM admin_users WHERE username = '{$usernameEscaped}' LIMIT 1"
        );
        $admin = $result ? mysqli_fetch_assoc($result) : null;

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_user_id'] = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            company_set_flash('success', 'Login berhasil. Selamat datang di panel admin.');
            header('Location: admin.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}

$pageTitle = 'Login Admin - PT Maju Bersama';
$activePage = 'login';
include __DIR__ . '/template/company_header.php';
?>

<section class="login-wrapper">
  <div class="panel login-card">
    <h2>Login Admin</h2>
    <p class="small" style="margin-top: 6px; margin-bottom: 16px;">
      Gunakan akun default: <strong>admin</strong> / <strong>admin123</strong>
    </p>

    <?php if ($error !== ''): ?>
      <div class="alert error"><?= company_h($error); ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="username">Username</label>
      <input id="username" type="text" name="username" placeholder="Masukkan username" required>

      <label for="password">Password</label>
      <input id="password" type="password" name="password" placeholder="Masukkan password" required>

      <button type="submit">Masuk</button>
    </form>
  </div>
</section>

<?php include __DIR__ . '/template/company_footer.php'; ?>
