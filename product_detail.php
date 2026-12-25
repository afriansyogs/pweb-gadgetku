<?php
require_once 'db.php';
require_once 'helpers.php';

function specIcon($label)
{
    $text = strtolower($label);
    if (strpos($text, 'material') !== false) return 'bi-layers';
    if (strpos($text, 'output') !== false || strpos($text, 'daya') !== false) return 'bi-lightning-charge';
    if (strpos($text, 'port') !== false || strpos($text, 'kabel') !== false) return 'bi-usb-plug';
    if (strpos($text, 'konektivitas') !== false) return 'bi-bluetooth';
    if (strpos($text, 'baterai') !== false) return 'bi-battery-charging';
    if (strpos($text, 'proteksi') !== false || strpos($text, 'keamanan') !== false || strpos($text, 'standar') !== false) return 'bi-shield-check';
    if (strpos($text, 'tebal') !== false || strpos($text, 'panjang') !== false || strpos($text, 'bobot') !== false) return 'bi-rulers';
    if (strpos($text, 'fitur') !== false) return 'bi-stars';
    if (strpos($text, 'layout') !== false || strpos($text, 'switch') !== false || strpos($text, 'tombol') !== false) return 'bi-keyboard';
    if (strpos($text, 'driver') !== false) return 'bi-soundwave';
    if (strpos($text, 'sensor') !== false) return 'bi-cpu';
    return 'bi-check2-circle';
}

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    setFlash('warning', 'Produk tidak ditemukan.');
    header('Location: index.php#products');
    exit;
}

$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('warning', 'Produk tidak ditemukan.');
    header('Location: index.php#products');
    exit;
}

$relatedStmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? ORDER BY p.id DESC LIMIT 4');
$relatedStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();

$rawSpecs = array_filter(array_map('trim', explode("\n", $product['specifications'])));
$parsedSpecs = [];
foreach ($rawSpecs as $line) {
    if (strpos($line, ':') !== false) {
        [$label, $value] = array_map('trim', explode(':', $line, 2));
    } else {
        $label = 'Spesifikasi';
        $value = $line;
    }
    $parsedSpecs[] = [
        'label' => $label,
        'value' => $value,
        'icon' => specIcon($label),
    ];
}

$pageTitle = $product['name'];
require 'header.php';
?>
  <main class="pt-5 pb-4 pb-md-5 mt-4 flex-grow-1">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php#hero">Home</a></li>
          <li class="breadcrumb-item"><a href="index.php?category=<?= (int) $product['category_id'] ?>#products"><?= e($product['category_name']) ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
        </ol>
      </nav>

      <div class="card border rounded-4 shadow-sm overflow-hidden mb-4">
        <div class="row g-0">
          <div class="col-12 col-lg-5 bg-body-tertiary d-flex align-items-center justify-content-center p-3 p-md-4">
            <img src="<?= e(imageUrl($product['image'])) ?>" class="img-fluid rounded-4 w-100 shadow-sm"
              style="max-height: 400px; object-fit: cover;" alt="<?= e($product['name']) ?>" />
          </div>
          <div class="col-12 col-lg-7 p-3 p-sm-4 p-md-5 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge text-bg-primary"><?= e($product['category_name']) ?></span>
                <span class="badge text-bg-secondary"><?= e($product['brand']) ?></span>
                <?php if ((int) $product['is_featured'] === 1): ?>
                  <span class="badge badge-accent">Unggulan</span>
                <?php endif; ?>
              </div>

              <h1 class="fw-bold h2 mb-2"><?= e($product['name']) ?></h1>
              <div class="fs-3 fw-bold text-primary mb-3"><?= formatRupiah($product['price']) ?></div>

              <div class="mb-4">
                <?php if ((int) $product['stock'] > 5): ?>
                  <span class="badge text-bg-success px-3 py-2">Tersedia (<?= (int) $product['stock'] ?> unit)</span>
                <?php elseif ((int) $product['stock'] > 0): ?>
                  <span class="badge text-bg-warning px-3 py-2">Stok Menipis (Sisa <?= (int) $product['stock'] ?> unit)</span>
                <?php else: ?>
                  <span class="badge text-bg-danger px-3 py-2">Stok Habis</span>
                <?php endif; ?>
              </div>

              <h2 class="h6 fw-bold text-uppercase text-body-secondary mb-2">Deskripsi</h2>
              <p class="text-body-secondary mb-4"><?= nl2br(e($product['description'])) ?></p>

              <div class="row row-cols-1 row-cols-sm-2 g-3 mb-4">
                <div class="col">
                  <div class="h-100 p-3 rounded-3 border bg-body-tertiary d-flex align-items-start gap-3">
                    <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0"
                      style="width: 38px; height: 38px;">
                      <i class="bi bi-laptop fs-5" aria-hidden="true"></i>
                    </span>
                    <div>
                      <div class="text-uppercase text-body-secondary fw-semibold" style="font-size: 0.72rem;">Kompatibilitas</div>
                      <div class="small fw-medium mt-1"><?= e($product['compatibility']) ?></div>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="h-100 p-3 rounded-3 border bg-body-tertiary d-flex align-items-start gap-3">
                    <span class="rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center flex-shrink-0"
                      style="width: 38px; height: 38px;">
                      <i class="bi bi-shield-check fs-5" aria-hidden="true"></i>
                    </span>
                    <div>
                      <div class="text-uppercase text-body-secondary fw-semibold" style="font-size: 0.72rem;">Garansi</div>
                      <div class="small fw-medium mt-1"><?= e($product['warranty']) ?></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <a href="index.php#products" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Katalog
              </a>
            </div>
          </div>
        </div>
      </div>

      <section class="card border rounded-4 shadow-sm p-3 p-sm-4 p-md-5 mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
          <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
              style="width: 36px; height: 36px;">
              <i class="bi bi-sliders2" aria-hidden="true"></i>
            </span>
            <div>
              <h2 class="h5 fw-bold mb-0">Spesifikasi Teknis</h2>
              <p class="small text-body-secondary mb-0">Ringkasan detail teknis <?= e($product['name']) ?></p>
            </div>
          </div>
          <span class="badge bg-body-secondary text-body border rounded-pill px-3 py-2">
            <?= count($parsedSpecs) ?> Poin Spesifikasi
          </span>
        </div>

        <?php if (empty($parsedSpecs)): ?>
          <div class="text-center py-4">
            <i class="bi bi-sliders2 fs-1 text-body-secondary d-block mb-2" aria-hidden="true"></i>
            <p class="text-body-secondary small mb-0">Belum ada detail spesifikasi untuk produk ini.</p>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            <?php foreach ($parsedSpecs as $spec): ?>
              <div class="col">
                <div class="h-100 p-3 rounded-4 border bg-body-tertiary d-flex align-items-start gap-3">
                  <span class="rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 40px; height: 40px;">
                    <i class="bi <?= e($spec['icon']) ?> fs-5" aria-hidden="true"></i>
                  </span>
                  <div class="min-w-0">
                    <div class="text-uppercase text-body-secondary fw-semibold" style="font-size: 0.72rem;">
                      <?= e($spec['label']) ?>
                    </div>
                    <div class="small fw-semibold mt-1"><?= e($spec['value']) ?></div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>

      <section>
        <h2 class="h4 fw-bold mb-3">Produk Terkait</h2>
        <?php if (empty($relatedProducts)): ?>
          <div class="card border rounded-4 text-center p-4 bg-body-tertiary">
            <p class="text-body-secondary small mb-0">Belum ada produk lain pada kategori ini.</p>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($relatedProducts as $item): ?>
              <div class="col">
                <article class="card h-100 rounded-4 overflow-hidden shadow-sm product-card">
                  <img src="<?= e(imageUrl($item['image'])) ?>" class="card-img-top product-img"
                    alt="<?= e($item['name']) ?>" />
                  <div class="card-body">
                    <div class="small text-primary fw-semibold text-uppercase"><?= e($item['brand']) ?></div>
                    <h3 class="h6 fw-bold mt-1 mb-2"><?= e($item['name']) ?></h3>
                    <div class="fw-bold text-primary"><?= formatRupiah($item['price']) ?></div>
                  </div>
                  <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                    <a href="product_detail.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                      Lihat Detail
                    </a>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
<?php require 'footer.php'; ?>
