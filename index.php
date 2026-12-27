<?php
require_once 'db.php';
require_once 'helpers.php';

$search = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);
$minPrice = trim($_GET['min_price'] ?? '');
$maxPrice = trim($_GET['max_price'] ?? '');
$sort = $_GET['sort'] ?? 'latest';

$hasFilter = $search !== '' || $categoryId > 0 || $minPrice !== '' || $maxPrice !== '';

$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = '(p.name LIKE :search OR p.brand LIKE :search OR p.description LIKE :search OR p.compatibility LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

if ($categoryId > 0) {
    $conditions[] = 'p.category_id = :category';
    $params[':category'] = $categoryId;
}

if ($minPrice !== '' && is_numeric($minPrice)) {
    $conditions[] = 'p.price >= :min_price';
    $params[':min_price'] = (int) $minPrice;
}

if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $conditions[] = 'p.price <= :max_price';
    $params[':max_price'] = (int) $maxPrice;
}

$orderBy = 'p.id DESC';
if ($sort === 'featured') {
    $orderBy = 'p.is_featured DESC, p.id DESC';
} elseif ($sort === 'price_asc') {
    $orderBy = 'p.price ASC';
} elseif ($sort === 'price_desc') {
    $orderBy = 'p.price DESC';
} elseif ($sort === 'name_asc') {
    $orderBy = 'p.name ASC';
}

$productSql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id';
if (!empty($conditions)) {
    $productSql .= ' WHERE ' . implode(' AND ', $conditions);
}
$productSql .= ' ORDER BY ' . $orderBy . ' LIMIT 8';

$productStmt = $pdo->prepare($productSql);
$productStmt->execute($params);
$products = $productStmt->fetchAll();

$galleryItems = $pdo->query('SELECT * FROM gallery ORDER BY id ASC')->fetchAll();

$flash = getFlash();

$teamMembers = [
    [
        'name' => ' Revaya Afhallah Hendrawan ',
        'nim' => ' A11.2025.16167 ',
        'major' => ' Teknik Informatika ',
        'campus' => 'Universitas Dian Nuswantoro ',
        'role' => 'Anggota 1',
        'photo' => 'assets/img/team/member-3.jpeg',
    ],
    [
        'name' => 'Pandu Sabdanabi',
        'nim' => ' A11.2025.16195',
        'major' => ' Teknik Informatika',
        'campus' => ' Universitas Dian Nuswantoro',
        'role' => 'Anggota 2',
        'photo' => 'assets/img/team/member-2.jpeg',
    ],
    [
        'name' => 'Afriansyah Yogatama',
        'nim' => 'A11.2025.16171',
        'major' => 'Teknik Informatika',
        'campus' => 'Universitas Dian Nuswantoro',
        'role' => 'Anggota 3',
        'photo' => 'assets/img/team/member-1.jpeg',
    ],
];

$pageTitle = 'Home';
require 'header.php';
?>
  <?php if ($flash): ?>
    <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-5" style="max-width: 440px; z-index: 1080;">
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow mb-0" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  <?php endif; ?>
  <main>

    <section id="hero" class="hero-section min-vh-100 d-flex align-items-center py-5 border-bottom">
      <div class="container pt-5">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-12 col-lg-6 text-center text-lg-start">
            <h1 class="display-3 fw-semibold lh-sm mb-3">
              Aksesoris Gadget<br />Dirancang untuk<br />Anda
            </h1>
            <p class="text-body-secondary mb-4 mx-auto mx-lg-0" style="max-width: 440px;">
              Temukan casing, charger GaN, earphone TWS, mouse, hingga keyboard pilihan dengan spesifikasi lengkap dan kualitas terpercaya.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-3">
              <a href="#products" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                Lihat Produk
              </a>
              <a href="#gallery" class="link-body-emphasis text-decoration-none fw-medium small d-inline-flex align-items-center gap-2">
                <i class="bi bi-record-circle text-body-secondary" aria-hidden="true"></i>
                <span>Selengkapnya</span>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
              </a>
            </div>
            <p class="small text-body-secondary mt-4 mb-0 d-inline-flex align-items-center gap-2">
              <i class="bi bi-clock" aria-hidden="true"></i>
              <time id="liveDateTime" datetime=""></time>
            </p>
          </div>
          <div class="col-12 col-lg-6 text-center">
            <img src="assets/img/hero-gadget.png" class="img-fluid hero-img"
              alt="Aksesoris gadget modern GadgetKu" />
          </div>
        </div>
      </div>
    </section>

    <section id="products" class="py-5">
      <div class="container">
        <div class="text-center mb-4">
          <h2 class="fw-bold display-5">Product</h2>
          <p class="text-body-secondary">Cari dan bandingkan aksesoris gadget sesuai kategori dan anggaranmu</p>
        </div>

        <form method="GET" action="index.php#products" class="card border shadow-sm rounded-4 p-3 p-md-4 mb-4">
          <div class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="filter-q" class="form-label small fw-semibold">Cari Produk</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="text" id="filter-q" name="q" class="form-control" placeholder="Nama, merek, perangkat..."
                  value="<?= e($search) ?>" />
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
              <label for="filter-category" class="form-label small fw-semibold">Kategori</label>
              <select id="filter-category" name="category" class="form-select">
                <option value="0">Semua</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-lg-2">
              <label for="filter-min" class="form-label small fw-semibold">Harga Min</label>
              <input type="number" id="filter-min" name="min_price" class="form-control" min="0" step="10000"
                placeholder="0" value="<?= e($minPrice) ?>" />
            </div>
            <div class="col-6 col-lg-2">
              <label for="filter-max" class="form-label small fw-semibold">Harga Max</label>
              <input type="number" id="filter-max" name="max_price" class="form-control" min="0" step="10000"
                placeholder="2000000" value="<?= e($maxPrice) ?>" />
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
              <label for="filter-sort" class="form-label small fw-semibold">Urutkan</label>
              <select id="filter-sort" name="sort" class="form-select">
                <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Terbaru</option>
                <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Unggulan</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Termurah</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Termahal</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama A-Z</option>
              </select>
            </div>
          </div>
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3 mt-3 pt-3 border-top">
            <div class="d-flex flex-wrap gap-2">
              <a href="index.php#products"
                class="btn btn-sm rounded-pill <?= !$hasFilter ? 'btn-primary' : 'btn-outline-secondary' ?>">
                Semua
              </a>
              <?php foreach ($categories as $category): ?>
                <a href="index.php?category=<?= (int) $category['id'] ?>#products"
                  class="btn btn-sm rounded-pill <?= $categoryId === (int) $category['id'] ? 'btn-primary' : 'btn-outline-secondary' ?>">
                  <?= e($category['name']) ?>
                </a>
              <?php endforeach; ?>
            </div>
            <div class="d-flex gap-2">
              <a href="index.php#products" class="btn btn-outline-secondary btn-sm flex-grow-1 flex-md-grow-0 px-3">Reset</a>
              <button type="submit" class="btn btn-primary btn-sm flex-grow-1 flex-md-grow-0 px-3 d-inline-flex align-items-center justify-content-center"
                aria-label="Cari produk" title="Cari">
                <i class="bi bi-search" aria-hidden="true"></i>
              </button>
            </div>
          </div>
        </form>

        <p class="small text-body-secondary mb-3">
          Menampilkan <span class="fw-semibold text-body"><?= count($products) ?></span> produk
        </p>

        <?php if (empty($products)): ?>
          <div class="card border rounded-4 text-center p-5 bg-body-tertiary">
            <i class="bi bi-box-seam display-4 text-body-secondary mb-3" aria-hidden="true"></i>
            <?php if ($hasFilter): ?>
              <h3 class="h5 fw-bold mb-2">Produk tidak ditemukan</h3>
              <p class="text-body-secondary small mb-3">Tidak ada produk yang cocok dengan pencarian atau filter yang dipilih.</p>
              <div>
                <a href="index.php#products" class="btn btn-primary btn-sm px-3">Tampilkan Semua Produk</a>
              </div>
            <?php else: ?>
              <h3 class="h5 fw-bold mb-2">Belum ada produk tersedia</h3>
              <p class="text-body-secondary small mb-0">Admin belum menambahkan produk ke katalog. Silakan cek kembali nanti.</p>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($products as $product): ?>
              <div class="col">
                <article class="card h-100 rounded-4 overflow-hidden shadow-sm product-card">
                  <div class="position-relative">
                    <img src="<?= e(imageUrl($product['image'])) ?>" class="card-img-top product-img"
                      alt="<?= e($product['name']) ?>" />
                    <span class="badge text-bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2">
                      <?= e($product['category_name']) ?>
                    </span>
                    <?php if ((int) $product['is_featured'] === 1): ?>
                      <span class="badge badge-accent position-absolute top-0 end-0 m-2">Unggulan</span>
                    <?php endif; ?>
                  </div>
                  <div class="card-body d-flex flex-column">
                    <div class="text-uppercase small fw-semibold text-primary mb-1"><?= e($product['brand']) ?></div>
                    <h3 class="card-title h6 fw-bold mb-2"><?= e($product['name']) ?></h3>
                    <p class="card-text small text-body-secondary flex-grow-1">
                      <?= e(mb_strimwidth($product['description'], 0, 88, '...')) ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                      <span class="fw-bold text-primary"><?= formatRupiah($product['price']) ?></span>
                      <?php if ((int) $product['stock'] > 5): ?>
                        <span class="badge text-bg-success">Stok <?= (int) $product['stock'] ?></span>
                      <?php elseif ((int) $product['stock'] > 0): ?>
                        <span class="badge text-bg-warning">Sisa <?= (int) $product['stock'] ?></span>
                      <?php else: ?>
                        <span class="badge text-bg-danger">Habis</span>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                    <a href="product_detail.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                      Lihat Detail
                    </a>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section id="gallery" class="section-soft py-5 border-top border-bottom">
      <div class="container">
        <div class="text-center mb-4">
          <h2 class="fw-bold display-5">Gallery</h2>
          <p class="text-body-secondary">Tampilan nyata aksesoris gadget pilihan untuk kebutuhan harianmu</p>
        </div>

        <?php if (empty($galleryItems)): ?>
          <div class="card border rounded-4 text-center p-5 bg-body">
            <i class="bi bi-images display-4 text-body-secondary mb-3" aria-hidden="true"></i>
            <h3 class="h5 fw-bold mb-2">Belum ada foto gallery</h3>
            <p class="text-body-secondary small mb-0">Dokumentasi foto produk akan muncul di sini setelah ditambahkan oleh admin.</p>
          </div>
        <?php else: ?>
          <?php
          $mainGallery = $galleryItems[0];
          $gridGallery = array_slice($galleryItems, 1, 4);
          $extraGallery = array_slice($galleryItems, 5);
          ?>
          <div class="row g-3">
            <div class="col-12 <?= !empty($gridGallery) ? 'col-lg-6' : '' ?>">
              <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100 position-relative gallery-tile"
                role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#galleryModal"
                data-gallery-index="0"
                data-gallery-src="<?= e(imageUrl($mainGallery['image'])) ?>"
                data-gallery-title="<?= e($mainGallery['title']) ?>"
                data-gallery-desc="<?= e($mainGallery['caption']) ?>">
                <img src="<?= e(imageUrl($mainGallery['image'])) ?>" class="w-100 gallery-img-main"
                  alt="<?= e($mainGallery['title']) ?>" />
                <div class="position-absolute bottom-0 start-0 end-0 p-3 p-md-4 text-white gallery-caption">
                  <h3 class="h5 fw-bold mb-1"><?= e($mainGallery['title']) ?></h3>
                  <p class="small mb-0 opacity-75"><?= e($mainGallery['caption']) ?></p>
                </div>
              </div>
            </div>

            <?php if (!empty($gridGallery)): ?>
              <div class="col-12 col-lg-6">
                <div class="row row-cols-1 row-cols-sm-2 g-3 h-100">
                  <?php foreach ($gridGallery as $index => $item): ?>
                    <div class="col">
                      <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100 position-relative gallery-tile"
                        role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#galleryModal"
                        data-gallery-index="<?= $index + 1 ?>"
                        data-gallery-src="<?= e(imageUrl($item['image'])) ?>"
                        data-gallery-title="<?= e($item['title']) ?>"
                        data-gallery-desc="<?= e($item['caption']) ?>">
                        <img src="<?= e(imageUrl($item['image'])) ?>" class="w-100 gallery-img-sub"
                          alt="<?= e($item['title']) ?>" />
                        <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white gallery-caption">
                          <h3 class="h6 fw-bold mb-0"><?= e($item['title']) ?></h3>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <?php if (!empty($extraGallery)): ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mt-1">
              <?php foreach ($extraGallery as $extraIndex => $item): ?>
                <div class="col">
                  <div class="card border-0 rounded-4 overflow-hidden shadow-sm position-relative gallery-tile"
                    role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#galleryModal"
                    data-gallery-index="<?= $extraIndex + 5 ?>"
                    data-gallery-src="<?= e(imageUrl($item['image'])) ?>"
                    data-gallery-title="<?= e($item['title']) ?>"
                    data-gallery-desc="<?= e($item['caption']) ?>">
                    <img src="<?= e(imageUrl($item['image'])) ?>" class="w-100 gallery-img-sub"
                      alt="<?= e($item['title']) ?>" />
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white gallery-caption">
                      <h3 class="h6 fw-bold mb-1"><?= e($item['title']) ?></h3>
                      <p class="small mb-0 opacity-75"><?= e(mb_strimwidth($item['caption'], 0, 70, '...')) ?></p>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </section>

    <section id="about" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold display-5">About</h2>
          <p class="text-body-secondary">Tim pengembang di balik katalog aksesoris GadgetKu</p>
        </div>

        <?php if (empty($teamMembers)): ?>
          <div class="card border rounded-4 text-center p-5 bg-body-tertiary">
            <i class="bi bi-people display-4 text-body-secondary mb-3" aria-hidden="true"></i>
            <h3 class="h5 fw-bold mb-2">Belum ada data tim</h3>
            <p class="text-body-secondary small mb-0">Informasi anggota tim pengembang belum ditambahkan.</p>
          </div>
        <?php else: ?>
          <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($teamMembers as $member): ?>
              <div class="col">
                <article class="card h-100 border rounded-4 shadow-sm text-center p-4">
                  <div class="mb-3">
                    <img src="<?= e($member['photo']) ?>"
                      class="rounded-circle object-fit-cover border border-3 border-primary-subtle shadow-sm"
                      width="120" height="120"
                      alt="<?= e($member['name'] !== '' ? $member['name'] : $member['role']) ?>" />
                  </div>
                  <div class="mb-2">
                    <span class="badge text-bg-primary rounded-pill"><?= e($member['role']) ?></span>
                  </div>
                  <h3 class="h5 fw-bold mb-1">
                    <?= $member['name'] !== '' ? e($member['name']) : '&mdash;' ?>
                  </h3>
                  <p class="small text-primary fw-semibold mb-1">
                    <?= $member['nim'] !== '' ? e($member['nim']) : '&mdash;' ?>
                  </p>
                  <p class="small text-body-secondary mb-1">
                    <?= $member['major'] !== '' ? e($member['major']) : '&mdash;' ?>
                  </p>
                  <?php if ($member['campus'] !== ''): ?>
                    <p class="small fw-medium mb-0"><?= e($member['campus']) ?></p>
                  <?php endif; ?>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4 overflow-hidden">
        <div class="modal-header">
          <h3 class="modal-title h5 fw-bold" id="galleryModalTitle">Detail Foto</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-0 bg-dark text-center">
          <img id="galleryModalImg" src="" alt="" class="img-fluid w-100" style="max-height: 70vh; object-fit: contain;" />
        </div>
        <div class="modal-footer flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
          <p id="galleryModalDesc" class="small text-body-secondary mb-0"></p>
          <div class="d-flex gap-2 ms-sm-auto">
            <button type="button" id="galleryPrevBtn" class="btn btn-outline-secondary" aria-label="Foto sebelumnya">
              <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" id="galleryNextBtn" class="btn btn-outline-secondary" aria-label="Foto berikutnya">
              <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php require 'footer.php'; ?>
