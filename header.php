<?php
$pageTitle = isset($pageTitle) ? $pageTitle . ' - GadgetKu' : 'GadgetKu - Katalog Aksesoris Gadget';
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userEmail = $isLoggedIn ? $_SESSION['user_email'] : '';
$userRole = $isLoggedIn ? $_SESSION['user_role'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($pageTitle) ?></title>
  <script>
    function getSavedTheme() {
      try {
        return localStorage.getItem("theme") || "light";
      } catch (error) {
        return "light";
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

<body class="d-flex flex-column min-vh-100">
  <header class="fixed-top">
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 nav-slot" href="index.php#hero">
          <i class="bi bi-cpu-fill text-primary" aria-hidden="true"></i>
          <span>GadgetKu</span>
        </a>

        <div class="d-flex align-items-center justify-content-lg-end gap-2 order-lg-3 nav-slot">
          <button id="theme-toggle" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
            type="button" aria-pressed="false" aria-label="Aktifkan mode gelap" style="width: 40px; height: 40px;">
            <i id="theme-icon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
          </button>

          <div class="d-none d-lg-block">
            <?php if ($isLoggedIn): ?>
              <div class="dropdown">
                <button class="btn btn-outline-primary rounded-pill d-inline-flex align-items-center gap-2 px-3 dropdown-toggle"
                  type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 40px;">
                  <i class="bi bi-person-circle fs-5" aria-hidden="true"></i>
                  <span class="small fw-semibold text-truncate" style="max-width: 120px;"><?= e($userName) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                  <li class="px-3 py-2">
                    <div class="fw-semibold small"><?= e($userName) ?></div>
                    <div class="text-body-secondary small"><?= e($userEmail) ?></div>
                    <span class="badge text-bg-primary mt-1 text-uppercase"><?= e($userRole) ?></span>
                  </li>
                  <li><hr class="dropdown-divider" /></li>
                  <?php if ($userRole === 'admin'): ?>
                    <li>
                      <a class="dropdown-item" href="admin/index.php">
                        <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Dashboard Admin
                      </a>
                    </li>
                  <?php endif; ?>
                  <li>
                    <a class="dropdown-item text-danger" href="logout.php">
                      <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout
                    </a>
                  </li>
                </ul>
              </div>
            <?php else: ?>
              <a href="login.php" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Login
              </a>
            <?php endif; ?>
          </div>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="mainNavbar">
          <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0 gap-lg-2">
            <li class="nav-item">
              <a class="nav-link py-2" href="index.php#hero">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link py-2" href="index.php#products">Product</a>
            </li>
            <li class="nav-item">
              <a class="nav-link py-2" href="index.php#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link py-2" href="index.php#about">About</a>
            </li>
          </ul>

          <div class="d-lg-none pt-2 pb-2 border-top">
            <?php if ($isLoggedIn): ?>
              <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                  <i class="bi bi-person-circle fs-4 text-primary" aria-hidden="true"></i>
                  <div class="min-w-0">
                    <div class="fw-semibold small text-truncate"><?= e($userName) ?></div>
                    <div class="text-body-secondary small text-truncate"><?= e($userEmail) ?></div>
                  </div>
                </div>
                <span class="badge text-bg-primary text-uppercase"><?= e($userRole) ?></span>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <?php if ($userRole === 'admin'): ?>
                  <a href="admin/index.php" class="btn btn-outline-primary btn-sm flex-grow-1">
                    <i class="bi bi-speedometer2 me-1" aria-hidden="true"></i>Dashboard Admin
                  </a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline-danger btn-sm flex-grow-1">
                  <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Logout
                </a>
              </div>
            <?php else: ?>
              <a href="login.php" class="btn btn-primary rounded-pill w-100">
                <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Login
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>
