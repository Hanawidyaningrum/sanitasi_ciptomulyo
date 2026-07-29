<?php
session_start();
require_once '../db/config.php';

$pdo = get_db();
$existingCount = (int) $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn();

$error = '';
$success = false;

if ($existingCount > 0) {
    // Sudah ada akun admin -> halaman ini terkunci, tidak bisa dipakai lagi
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($username === '' || strlen($username) < 3) {
        $error = 'Username minimal 3 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup Akun Admin — Panel Admin</title>
<link rel="icon" type="image/png" href="../assets/img/logo-kota-malang.png">
<link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="ad-auth-wrap">
  <div class="ad-auth-box">
    <div class="logo"><img src="../assets/img/logo-kota-malang.png" alt="Logo"></div>

    <?php if ($existingCount > 0): ?>

      <h1>Setup Sudah Selesai</h1>
      <p class="sub">Akun admin sudah pernah dibuat sebelumnya. Halaman ini otomatis terkunci demi keamanan.</p>
      <a href="login.php" class="ad-btn" style="width:100%; text-align:center; display:block;">Ke Halaman Login</a>

    <?php elseif ($success): ?>

      <h1>Akun Admin Berhasil Dibuat</h1>
      <p class="sub">Silakan login menggunakan username &amp; password yang baru saja kamu buat.</p>
      <a href="login.php" class="ad-btn" style="width:100%; text-align:center; display:block;">Ke Halaman Login</a>

    <?php else: ?>

      <h1>Buat Akun Admin Pertama</h1>
      <p class="sub">Halaman ini hanya bisa dipakai satu kali.</p>

      <?php if ($error): ?>
        <div class="ad-flash error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="ad-field">
          <label>Username</label>
          <input type="text" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
        </div>
        <div class="ad-field">
          <label>Password <span class="hint">minimal 6 karakter</span></label>
          <input type="password" name="password" required>
        </div>
        <div class="ad-field">
          <label>Konfirmasi Password</label>
          <input type="password" name="confirm" required>
        </div>
        <button type="submit" class="ad-btn">Buat Akun</button>
      </form>

    <?php endif; ?>
  </div>
</div>

</body>
</html>
