<?php
require_once 'db.php';
require_once 'helpers.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $account = $stmt->fetch();

        if ($account && password_verify($password, $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $account['id'];
            $_SESSION['user_name'] = $account['name'];
            $_SESSION['user_email'] = $account['email'];
            $_SESSION['user_role'] = $account['role'];

            if ($account['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                setFlash('success', 'Selamat datang kembali, ' . $account['name'] . '.');
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - GadgetKu</title>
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

<body class="auth-page vh-100 overflow-hidden d-flex flex-column position-relative" style="height: 100dvh;">
  <?php if ($flash || $error !== ''): ?>
    <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-2" style="max-width: 420px; z-index: 1080;">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm py-2 small mb-2" role="alert">
          <?= e($flash['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm py-2 small mb-0" role="alert">
          <?= e($error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endif; ?>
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
    <div class="w-100" style="max-width: 400px;">
      <div class="card border rounded-4 shadow p-4 p-sm-5 bg-body auth-card">
        <div class="text-center mb-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary mb-3"
            style="width: 48px; height: 48px;">
            <i class="bi bi-cpu-fill fs-4" aria-hidden="true"></i>
          </div>
          <h1 class="h4 fw-bold mb-1">Masuk ke GadgetKu</h1>
          <p class="small text-body-secondary mb-0">Masukkan email dan password akun Anda</p>
        </div>

        <form method="POST" action="login.php">
          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control py-2" autocomplete="email"
              placeholder="nama@email.com" value="<?= e($email) ?>" required />
          </div>
          <div class="mb-4">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <div class="input-group">
              <input type="password" id="password" name="password" class="form-control py-2"
                autocomplete="current-password" placeholder="Masukkan password" required />
              <button class="btn btn-outline-secondary px-3" type="button" id="togglePassword"
                aria-label="Tampilkan atau sembunyikan password">
                <i class="bi bi-eye" id="togglePasswordIcon" aria-hidden="true"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Masuk</button>
        </form>

        <p class="small text-body-secondary text-center mt-4 mb-0">
          Belum punya akun? <a href="register.php" class="fw-semibold text-decoration-none">Daftar</a>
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

    const toggleBtn = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");
    const passwordIcon = document.getElementById("togglePasswordIcon");
    toggleBtn.addEventListener("click", function () {
      const isPassword = passwordInput.type === "password";
      passwordInput.type = isPassword ? "text" : "password";
      passwordIcon.className = isPassword ? "bi bi-eye-slash" : "bi bi-eye";
    });
  </script>
</body>

</html>
