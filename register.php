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

$pageTitle = 'Daftar Akun';
$hideFooter = true;
require 'header.php';
?>
  <?php if ($error !== ''): ?>
    <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-5" style="max-width: 440px; z-index: 1080;">
      <div class="alert alert-danger alert-dismissible fade show shadow mb-0 small" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  <?php endif; ?>
  <main class="flex-grow-1 d-flex align-items-center pt-5 pb-4 pb-md-5 mt-4 bg-body-tertiary">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">
          <div class="card border-0 shadow rounded-4 p-4 p-sm-5 bg-body">
            <div class="mb-3">
              <span class="badge text-bg-primary rounded-pill px-3 py-2">
                <i class="bi bi-cpu-fill me-1" aria-hidden="true"></i>GadgetKu
              </span>
            </div>
            <h1 class="h3 fw-bold mb-1">Buat Akun Baru</h1>
            <p class="small text-body-secondary mb-4">Daftar sebagai pengunjung untuk mulai menggunakan akun GadgetKu.</p>

            <form method="POST" action="register.php">
              <div class="mb-3">
                <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                <div class="input-group">
                  <span class="input-group-text bg-body-tertiary">
                    <i class="bi bi-person text-body-secondary" aria-hidden="true"></i>
                  </span>
                  <input type="text" id="name" name="name" class="form-control py-2" autocomplete="name"
                    placeholder="Nama lengkap Anda" value="<?= e($name) ?>" required />
                </div>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text bg-body-tertiary">
                    <i class="bi bi-envelope text-body-secondary" aria-hidden="true"></i>
                  </span>
                  <input type="email" id="email" name="email" class="form-control py-2" autocomplete="email"
                    placeholder="nama@email.com" value="<?= e($email) ?>" required />
                </div>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                  <span class="input-group-text bg-body-tertiary">
                    <i class="bi bi-lock text-body-secondary" aria-hidden="true"></i>
                  </span>
                  <input type="password" id="password" name="password" class="form-control py-2" autocomplete="new-password"
                    placeholder="Minimal 6 karakter" minlength="6" required />
                </div>
              </div>
              <div class="mb-4">
                <label for="confirm_password" class="form-label small fw-semibold">Konfirmasi Password</label>
                <div class="input-group">
                  <span class="input-group-text bg-body-tertiary">
                    <i class="bi bi-shield-lock text-body-secondary" aria-hidden="true"></i>
                  </span>
                  <input type="password" id="confirm_password" name="confirm_password" class="form-control py-2"
                    placeholder="Ulangi password" autocomplete="new-password" minlength="6" required />
                </div>
              </div>
              <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">Daftar</button>
            </form>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
              <p class="small text-body-secondary mb-0">
                Sudah punya akun? <a href="login.php" class="fw-semibold text-decoration-none">Login</a>
              </p>
              <a href="index.php" class="small text-body-secondary text-decoration-none">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Beranda
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
<?php require 'footer.php'; ?>
