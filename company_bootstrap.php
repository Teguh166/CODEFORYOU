<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

function company_initialize_database(mysqli $koneksi): void
{
    $queries = [
        "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS gallery_photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS news_posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            summary TEXT NOT NULL,
            content TEXT NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    ];

    foreach ($queries as $query) {
        mysqli_query($koneksi, $query);
    }

    $result = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM admin_users");
    $row = $result ? mysqli_fetch_assoc($result) : ['total' => 0];
    if ((int) ($row['total'] ?? 0) === 0) {
        $username = 'admin';
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $usernameEscaped = mysqli_real_escape_string($koneksi, $username);
        $passwordEscaped = mysqli_real_escape_string($koneksi, $passwordHash);
        mysqli_query(
            $koneksi,
            "INSERT INTO admin_users (username, password_hash) VALUES ('{$usernameEscaped}', '{$passwordEscaped}')"
        );
    }
}

company_initialize_database($koneksi);

function company_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function company_is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_user_id']) && isset($_SESSION['admin_username']);
}

function company_require_admin_login(): void
{
    if (!company_is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function company_set_flash(string $type, string $message): void
{
    $_SESSION['company_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function company_get_flash(): ?array
{
    if (!isset($_SESSION['company_flash'])) {
        return null;
    }

    $flash = $_SESSION['company_flash'];
    unset($_SESSION['company_flash']);
    return $flash;
}

function company_upload_image(string $inputName, string $targetDir): array
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return [false, 'Silakan pilih foto terlebih dahulu.'];
    }

    $file = $_FILES[$inputName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload foto gagal.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return [false, 'Ukuran foto maksimal 5MB.'];
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return [false, 'Format foto tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.'];
    }

    if (@getimagesize($file['tmp_name']) === false) {
        return [false, 'File yang diunggah bukan gambar valid.'];
    }

    $absoluteUploadDir = __DIR__ . '/' . $targetDir;
    if (!is_dir($absoluteUploadDir)) {
        mkdir($absoluteUploadDir, 0777, true);
    }

    $newFileName = uniqid('foto_', true) . '.' . $extension;
    $targetPath = $absoluteUploadDir . '/' . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return [false, 'Gagal menyimpan file upload.'];
    }

    return [true, $targetDir . '/' . $newFileName];
}

