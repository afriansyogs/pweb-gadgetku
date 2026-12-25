<?php
require_once 'auth_check.php';

$totalProducts = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$totalGallery = (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

$recentProducts = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 5')->fetchAll();
$lowStockProducts = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock <= 5 ORDER BY p.stock ASC LIMIT 5')->fetchAll();

$adminTitle = 'Dashboard';
require 'header.php';
?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
          <div>
            <h1 class="h4 fw-bold mb-1">Ringkasan Katalog</h1>
            <p class="text-body-secondary small mb-0">Pantau statistik produk, kategori, gallery, dan akun pengguna</p>
          </div>
          <a href="products.php?add=1" class="btn btn-primary btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Produk
          </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
          <div class="col">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                  <div class="small text-body-secondary">Total Produk</div>
                  <div class="fs-2 fw-bold"><?= $totalProducts ?></div>
                </div>
                <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                  <i class="bi bi-box-seam fs-4" aria-hidden="true"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                  <div class="small text-body-secondary">Total Kategori</div>
                  <div class="fs-2 fw-bold"><?= $totalCategories ?></div>
                </div>
                <span class="rounded-3 bg-info-subtle text-info d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                  <i class="bi bi-tags fs-4" aria-hidden="true"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                  <div class="small text-body-secondary">Total Gallery</div>
                  <div class="fs-2 fw-bold"><?= $totalGallery ?></div>
                </div>
                <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                  <i class="bi bi-images fs-4" aria-hidden="true"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                  <div class="small text-body-secondary">Total User</div>
                  <div class="fs-2 fw-bold"><?= $totalUsers ?></div>
                </div>
                <span class="rounded-3 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                  <i class="bi bi-people fs-4" aria-hidden="true"></i>
                </span>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-12 col-xl-7">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h2 class="h6 fw-bold mb-0">Produk Terbaru</h2>
                <a href="products.php" class="small text-decoration-none">Lihat semua</a>
              </div>
              <?php if (empty($recentProducts)): ?>
                <div class="card-body text-center py-5">
                  <i class="bi bi-box-seam fs-1 text-body-secondary d-block mb-2" aria-hidden="true"></i>
                  <p class="text-body-secondary small mb-3">Belum ada data produk.</p>
                  <a href="products.php?add=1" class="btn btn-primary btn-sm">Tambah Produk Pertama</a>
                </div>
              <?php else: ?>
                <div class="table-responsive">
                  <table class="table table-hover align-middle mb-0">
                    <thead class="border-bottom">
                      <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($recentProducts as $item): ?>
                        <tr>
                          <td class="fw-medium"><?= e($item['name']) ?></td>
                          <td><span class="badge text-bg-secondary"><?= e($item['category_name']) ?></span></td>
                          <td><?= formatRupiah($item['price']) ?></td>
                          <td><?= (int) $item['stock'] ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-12 col-xl-5">
            <div class="card border rounded-4 shadow-sm h-100">
              <div class="card-header bg-transparent py-3">
                <h2 class="h6 fw-bold mb-0">Stok Menipis (&le; 5)</h2>
              </div>
              <?php if (empty($lowStockProducts)): ?>
                <div class="card-body text-center py-5">
                  <i class="bi bi-check-circle fs-1 text-success d-block mb-2" aria-hidden="true"></i>
                  <p class="text-body-secondary small mb-0">Semua stok produk dalam kondisi aman.</p>
                </div>
              <?php else: ?>
                <ul class="list-group list-group-flush">
                  <?php foreach ($lowStockProducts as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <div class="me-2">
                        <div class="fw-medium small"><?= e($item['name']) ?></div>
                        <div class="text-body-secondary small"><?= e($item['category_name']) ?></div>
                      </div>
                      <div class="d-flex align-items-center gap-2">
                        <span class="badge <?= (int) $item['stock'] === 0 ? 'text-bg-danger' : 'text-bg-warning' ?>">
                          <?= (int) $item['stock'] ?> unit
                        </span>
                        <a href="products.php?edit=<?= (int) $item['id'] ?>"
                          class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center"
                          style="width: 34px; height: 34px;" aria-label="Edit <?= e($item['name']) ?>" title="Edit">
                          <i class="bi bi-pencil-square" aria-hidden="true"></i>
                        </a>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        </div>
<?php require 'footer.php'; ?>
