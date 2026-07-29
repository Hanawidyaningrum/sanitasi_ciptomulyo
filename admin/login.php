<?php
session_start();
require_once '../db/config.php';

// Kalau sudah login, langsung lempar ke dashboard
if (isset($_SESSION['admin_username'])) {
    header('Location: dashboard.php');
    exit;
}

$pdo = get_db();
$adminExists = (int) $pdo->query("SELECT COUNT(*) FROM admin_users")->fetchColumn() > 0;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_username'] = $user['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Panel Admin</title>
<link rel="icon" type="image/png" href="../assets/img/logo-kota-malang.png">
<link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="ad-auth-wrap">
  <div class="ad-auth-box">
    <div class="logo"><img src="../assets/img/logo-kota-malang.png" alt="Logo"></div>
    <h1>Panel Admin</h1>
    <p class="sub">Data Sanitasi Kelurahan Ciptomulyo</p>

    <?php if (!$adminExists): ?>
      <div class="ad-flash error">
        Belum ada akun admin. <a href="setup.php">Buat akun pertama di sini</a>.
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="ad-flash error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="ad-field">
        <label>Username</label>
        <input type="text" name="username" required autofocus value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>
      <div class="ad-field">
        <label>Password</label>
        <div class="ad-pass-field">
          <input type="password" name="password" id="password" required>
          <button type="button" class="ad-pass-toggle" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false">
            <svg class="eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a13.16 13.16 0 0 1-1.67 2.68"/>
              <path d="M6.61 6.61A13.53 13.53 0 0 0 1 11.5S5 18.5 12 18.5a9.74 9.74 0 0 0 5.11-1.44"/>
              <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
      </div>
      <button type="submit" class="ad-btn">Masuk</button>
    </form>
  </div>
</div>

<script>
  const toggleBtn = document.getElementById('togglePassword');
  const passInput = document.getElementById('password');
  toggleBtn.addEventListener('click', () => {
    const isVisible = passInput.type === 'text';
    passInput.type = isVisible ? 'password' : 'text';
    toggleBtn.classList.toggle('is-visible', !isVisible);
    toggleBtn.setAttribute('aria-pressed', String(!isVisible));
    toggleBtn.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
  });
</script>

</body>
</html>