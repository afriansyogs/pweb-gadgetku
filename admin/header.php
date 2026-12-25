<?php
$pageHeading = isset($adminTitle) ? $adminTitle : 'Dashboard';
$fullTitle = $pageHeading . ' - Admin GadgetKu';
$activePage = basename($_SERVER['PHP_SELF']);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($fullTitle) ?></title>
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
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="icon" href="../assets/img/logo.png" />
</head>

<body class="bg-body-tertiary">
  <?php if ($flash): ?>
    <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-3" style="max-width: 440px; z-index: 1080;">
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow mb-0" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  <?php endif; ?>

  <div class="d-flex min-vh-100">
    <aside id="adminSidebar" class="offcanvas-lg offcanvas-start bg-body border-end admin-sidebar d-lg-flex flex-lg-column"
      style="--bs-offcanvas-width: 248px;" tabindex="-1" aria-labelledby="sidebarLabel">
      <div class="offcanvas-header border-bottom px-3 py-3 d-lg-none">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" id="sidebarLabel" href="index.php">
          <i class="bi bi-cpu-fill text-primary" aria-hidden="true"></i>
          <span>GadgetKu</span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
      </div>

      <div class="d-none d-lg-flex align-items-center gap-2 px-4 py-3 border-bottom" style="min-height: 65px;">
        <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
          <i class="bi bi-cpu-fill" aria-hidden="true"></i>
        </span>
        <div>
          <div class="fw-bold lh-1">GadgetKu</div>
          <div class="text-body-secondary" style="font-size: 0.72rem;">Admin Panel</div>
        </div>
      </div>

      <div class="offcanvas-body d-flex flex-column justify-content-between p-3 flex-grow-1">
        <nav aria-label="Menu admin">
          <div class="text-uppercase text-body-secondary fw-semibold px-3 mb-2" style="font-size: 0.7rem;">Menu Utama</div>
          <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 <?= $activePage === 'index.php' ? 'active' : 'text-body' ?>" href="index.php">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Dashboard</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 <?= $activePage === 'products.php' ? 'active' : 'text-body' ?>" href="products.php">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                <span>Produk</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 <?= $activePage === 'categories.php' ? 'active' : 'text-body' ?>" href="categories.php">
                <i class="bi bi-tags" aria-hidden="true"></i>
                <span>Kategori</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 <?= $activePage === 'gallery.php' ? 'active' : 'text-body' ?>" href="gallery.php">
                <i class="bi bi-images" aria-hidden="true"></i>
                <span>Gallery</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 <?= $activePage === 'users.php' ? 'active' : 'text-body' ?>" href="users.php">
                <i class="bi bi-people" aria-hidden="true"></i>
                <span>User</span>
              </a>
            </li>
          </ul>
        </nav>

        <div class="pt-3 mt-4 border-top">
          <a href="../index.php" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-center gap-2 py-2">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            <span>Lihat Website</span>
          </a>
        </div>
      </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
      <header class="bg-body border-bottom sticky-top px-3 px-md-4 d-flex justify-content-between align-items-center" style="min-height: 65px;">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-outline-secondary d-lg-none d-inline-flex align-items-center justify-content-center"
            type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar"
            aria-label="Buka menu navigasi" style="width: 38px; height: 38px;">
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
          </button>
          <span class="fw-bold h6 mb-0"><?= e($pageHeading) ?></span>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button id="theme-toggle" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
            type="button" aria-pressed="false" aria-label="Aktifkan mode gelap" style="width: 38px; height: 38px;">
            <i id="theme-icon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
          </button>
          <div class="dropdown">
            <button class="btn btn-outline-primary rounded-pill d-inline-flex align-items-center gap-2 px-2 px-sm-3 dropdown-toggle"
              type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun admin"
              style="height: 38px;">
              <i class="bi bi-person-circle fs-5" aria-hidden="true"></i>
              <span class="small fw-semibold text-truncate" style="max-width: 120px;"><?= e($_SESSION['user_name']) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
              <li class="px-3 py-2">
                <div class="fw-semibold small"><?= e($_SESSION['user_name']) ?></div>
                <div class="text-body-secondary small"><?= e($_SESSION['user_email']) ?></div>
                <span class="badge text-bg-primary mt-1 text-uppercase"><?= e($_SESSION['user_role']) ?></span>
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <a class="dropdown-item" href="../index.php">
                  <i class="bi bi-globe me-2" aria-hidden="true"></i>Lihat Website
                </a>
              </li>
              <li>
                <a class="dropdown-item text-danger" href="../logout.php">
                  <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <main class="p-3 p-md-4 flex-grow-1">
