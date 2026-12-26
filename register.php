<?php
require_once 'db.php';
require_once 'helpers.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $checkStmt->execute([$email]);
        if ($checkStmt->fetch()) {
            $error = 'Email sudah terdaftar, silakan gunakan email lain.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $insertStmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $insertStmt->execute([$name, $email, $hash, 'user']);
            setFlash('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Akun - GadgetKu</title>
  <script>
    function getSavedTheme() {
      try {
        return localStorage.getItem("theme") || "dark";
      } catch (error) {
        return "dark";
      }
    }
    document.documentElement.setAttribute("data-bs-theme", getSavedTheme());
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="icon" href="assets/img/logo.png" />
</head>

<body class="auth-page min-vh-100 d-flex flex-column position-relative">
  <?php if ($error !== ''): ?>
    <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-2" style="max-width: 420px; z-index: 1080;">
      <div class="alert alert-danger alert-dismissible fade show shadow-sm py-2 small mb-0" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  <?php endif; ?>

  <header class="py-3 position-relative z-1">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="index.php" class="text-decoration-none text-body-secondary small fw-medium d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Beranda</span>
      </a>
      <button id="theme-toggle" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center"
        type="button" aria-pressed="false" aria-label="Aktifkan mode gelap" style="width: 36px; height: 36px;">
        <i id="theme-icon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
      </button>
    </div>
  </header>

  <main class="flex-grow-1 d-flex align-items-center justify-content-center px-3 pb-4 position-relative z-1">
    <div class="w-100" style="max-width: 420px;">
      <div class="card border rounded-4 shadow p-4 p-sm-5 bg-body auth-card">
        <div class="text-center mb-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary mb-3"
            style="width: 48px; height: 48px;">
            <i class="bi bi-cpu-fill fs-4" aria-hidden="true"></i>
          </div>
          <h1 class="h4 fw-bold mb-1">Buat Akun GadgetKu</h1>
          <p class="small text-body-secondary mb-0">Daftar sebagai pengunjung baru</p>
        </div>

        <form method="POST" action="register.php">
          <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control py-2" autocomplete="name"
              placeholder="Nama lengkap Anda" value="<?= e($name) ?>" required />
          </div>
          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control py-2" autocomplete="email"
              placeholder="nama@email.com" value="<?= e($email) ?>" required />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input type="password" id="password" name="password" class="form-control py-2" autocomplete="new-password"
              placeholder="Minimal 6 karakter" minlength="6" required />
          </div>
          <div class="mb-4">
            <label for="confirm_password" class="form-label small fw-semibold">Konfirmasi Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control py-2"
              placeholder="Ulangi password" autocomplete="new-password" minlength="6" required />
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Daftar</button>
        </form>

        <p class="small text-body-secondary text-center mt-4 mb-0">
          Sudah punya akun? <a href="login.php" class="fw-semibold text-decoration-none">Login</a>
        </p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"></script>
  <script>
    const root = document.documentElement;
    const themeToggle = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");

    function getTheme() {
      return root.getAttribute("data-bs-theme") || "dark";
    }

    function updateToggle(isDark) {
      themeToggle.setAttribute("aria-pressed", String(isDark));
      themeToggle.setAttribute("aria-label", isDark ? "Aktifkan mode terang" : "Aktifkan mode gelap");
      themeIcon.className = isDark ? "bi bi-sun-fill" : "bi bi-moon-stars-fill";
    }

    function setTheme(theme) {
      root.setAttribute("data-bs-theme", theme);
      updateToggle(theme === "dark");
      try {
        localStorage.setItem("theme", theme);
      } catch (error) {}
    }

    setTheme(getTheme());
    themeToggle.addEventListener("click", function () {
      setTheme(getTheme() === "dark" ? "light" : "dark");
    });
  </script>
</body>

</html>
