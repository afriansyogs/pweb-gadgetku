<?php
require_once 'auth_check.php';

$error = '';
$formModalOpen = false;
$formProduct = [
    'id' => 0,
    'name' => '',
    'category_id' => 0,
    'brand' => '',
    'price' => '',
    'stock' => 0,
    'compatibility' => '',
    'warranty' => 'Garansi Toko 6 Bulan',
    'description' => '',
    'specifications' => '',
    'image' => '',
    'is_featured' => 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $deleteId = (int) $_POST['delete_id'];
        $findStmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
        $findStmt->execute([$deleteId]);
        $item = $findStmt->fetch();

        if ($item) {
            $deleteStmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $deleteStmt->execute([$deleteId]);
            deleteImage($item['image']);
            setFlash('success', 'Produk berhasil dihapus.');
        } else {
            setFlash('warning', 'Produk tidak ditemukan.');
        }
        header('Location: products.php');
        exit;
    }

    $formProduct['id'] = (int) ($_POST['id'] ?? 0);
    $formProduct['name'] = trim($_POST['name'] ?? '');
    $formProduct['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $formProduct['brand'] = trim($_POST['brand'] ?? '');
    $formProduct['price'] = (int) ($_POST['price'] ?? -1);
    $formProduct['stock'] = (int) ($_POST['stock'] ?? -1);
    $formProduct['compatibility'] = trim($_POST['compatibility'] ?? '');
    $formProduct['warranty'] = trim($_POST['warranty'] ?? '');
    $formProduct['description'] = trim($_POST['description'] ?? '');
    $formProduct['specifications'] = trim($_POST['specifications'] ?? '');
    $formProduct['image'] = $_POST['old_image'] ?? '';
    $formProduct['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $isEdit = $formProduct['id'] > 0;

    if ($formProduct['name'] === '' || $formProduct['category_id'] <= 0 || $formProduct['brand'] === '') {
        $error = 'Nama produk, kategori, dan merek wajib diisi.';
    } elseif ($formProduct['price'] < 0 || $formProduct['stock'] < 0) {
        $error = 'Harga dan stok tidak boleh bernilai negatif.';
    } elseif ($formProduct['description'] === '' || $formProduct['specifications'] === '') {
        $error = 'Deskripsi dan spesifikasi produk wajib diisi.';
    } else {
        $imagePath = $formProduct['image'];
        $oldImage = $formProduct['image'];
        $hasNewFile = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

        if ($hasNewFile) {
            $uploadResult = uploadImage($_FILES['image'], 'products');
            if (!$uploadResult['ok']) {
                $error = $uploadResult['error'];
            } else {
                $imagePath = $uploadResult['path'];
            }
        } elseif (!$isEdit) {
            $error = 'Foto produk wajib diupload untuk produk baru.';
        }

        if ($error === '') {
            $compatibility = $formProduct['compatibility'] !== '' ? $formProduct['compatibility'] : 'Universal';
            $warranty = $formProduct['warranty'] !== '' ? $formProduct['warranty'] : 'Garansi Toko 6 Bulan';

            if ($isEdit) {
                $updateStmt = $pdo->prepare(
                    'UPDATE products SET name = ?, category_id = ?, brand = ?, price = ?, stock = ?, description = ?, specifications = ?, compatibility = ?, warranty = ?, image = ?, is_featured = ? WHERE id = ?'
                );
                $updateStmt->execute([
                    $formProduct['name'],
                    $formProduct['category_id'],
                    $formProduct['brand'],
                    $formProduct['price'],
                    $formProduct['stock'],
                    $formProduct['description'],
                    $formProduct['specifications'],
                    $compatibility,
                    $warranty,
                    $imagePath,
                    $formProduct['is_featured'],
                    $formProduct['id'],
                ]);
                if ($hasNewFile && $oldImage !== $imagePath) {
                    deleteImage($oldImage);
                }
                setFlash('success', 'Data produk berhasil diperbarui.');
            } else {
                $insertStmt = $pdo->prepare(
                    'INSERT INTO products (name, category_id, brand, price, stock, description, specifications, compatibility, warranty, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $insertStmt->execute([
                    $formProduct['name'],
                    $formProduct['category_id'],
                    $formProduct['brand'],
                    $formProduct['price'],
                    $formProduct['stock'],
                    $formProduct['description'],
                    $formProduct['specifications'],
                    $compatibility,
                    $warranty,
                    $imagePath,
                    $formProduct['is_featured'],
                ]);
                setFlash('success', 'Produk baru berhasil ditambahkan.');
            }
            header('Location: products.php');
            exit;
        }
    }

    $formModalOpen = true;
}

if (isset($_GET['add']) && $_GET['add'] === '1') {
    $formModalOpen = true;
} elseif (isset($_GET['edit']) && (int) $_GET['edit'] > 0) {
    $editStmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $editStmt->execute([(int) $_GET['edit']]);
    $found = $editStmt->fetch();
    if ($found) {
        $formProduct = $found;
        $formModalOpen = true;
    }
}

$search = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);
$featuredFilter = $_GET['featured'] ?? '';
$hasFilter = $search !== '' || $categoryId > 0 || $featuredFilter === '1' || $featuredFilter === '0';
$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = '(p.name LIKE :search OR p.brand LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

if ($categoryId > 0) {
    $conditions[] = 'p.category_id = :category';
    $params[':category'] = $categoryId;
}

if ($featuredFilter === '1' || $featuredFilter === '0') {
    $conditions[] = 'p.is_featured = :featured';
    $params[':featured'] = (int) $featuredFilter;
}

$sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id';
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY p.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$adminTitle = 'Kelola Produk';
require 'header.php';
?>
        <?php if ($error !== ''): ?>
          <div class="position-fixed top-0 start-50 translate-middle-x p-3 w-100 mt-3" style="max-width: 440px; z-index: 1080;">
            <div class="alert alert-danger alert-dismissible fade show shadow mb-0 small" role="alert">
              <?= e($error) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
          </div>
        <?php endif; ?>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
          <div>
            <h1 class="h4 fw-bold mb-1">Kelola Produk</h1>
            <p class="text-body-secondary small mb-0">Tambah, ubah, dan hapus data produk katalog</p>
          </div>
          <button type="button" id="addProductBtn" class="btn btn-primary btn-sm px-3 py-2"
            data-bs-toggle="modal" data-bs-target="#productModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Produk
          </button>
        </div>

        <form method="GET" action="products.php" class="card border rounded-4 shadow-sm p-3 mb-4">
          <div class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
              <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama produk atau merek..."
                value="<?= e($search) ?>" />
            </div>
            <div class="col-6 col-md-3">
              <select name="category" class="form-select form-select-sm" aria-label="Filter kategori">
                <option value="0">Semua Kategori</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-md-3">
              <select name="featured" class="form-select form-select-sm" aria-label="Filter status unggulan">
                <option value="">Semua Status</option>
                <option value="1" <?= $featuredFilter === '1' ? 'selected' : '' ?>>Unggulan</option>
                <option value="0" <?= $featuredFilter === '0' ? 'selected' : '' ?>>Reguler</option>
              </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
              <button type="submit" class="btn btn-primary btn-sm flex-grow-1 d-inline-flex align-items-center justify-content-center"
                aria-label="Cari produk" title="Cari">
                <i class="bi bi-search" aria-hidden="true"></i>
              </button>
              <a href="products.php" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
            </div>
          </div>
        </form>

        <div class="card border rounded-4 shadow-sm overflow-hidden">
          <?php if (empty($products)): ?>
            <div class="card-body text-center py-5">
              <i class="bi bi-box-seam display-5 text-body-secondary d-block mb-2" aria-hidden="true"></i>
              <h2 class="h6 fw-bold mb-1">Belum ada data produk</h2>
              <p class="text-body-secondary small mb-3">
                <?= $hasFilter ? 'Tidak ada produk yang cocok dengan filter.' : 'Mulai tambahkan produk pertama untuk katalog.' ?>
              </p>
              <?php if ($hasFilter): ?>
                <a href="products.php" class="btn btn-primary btn-sm">Reset Filter</a>
              <?php else: ?>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#productModal">
                  Tambah Produk
                </button>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="border-bottom">
                  <tr>
                    <th>Foto</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($products as $item): ?>
                    <tr>
                      <td>
                        <img src="<?= e(imageUrl($item['image'], '../')) ?>" class="rounded-3 object-fit-cover" width="52" height="52"
                          alt="<?= e($item['name']) ?>" />
                      </td>
                      <td>
                        <div class="fw-semibold"><?= e($item['name']) ?></div>
                        <div class="small text-body-secondary"><?= e($item['brand']) ?></div>
                      </td>
                      <td><span class="badge text-bg-secondary"><?= e($item['category_name']) ?></span></td>
                      <td class="fw-semibold"><?= formatRupiah($item['price']) ?></td>
                      <td>
                        <span class="badge <?= (int) $item['stock'] > 5 ? 'text-bg-success' : ((int) $item['stock'] > 0 ? 'text-bg-warning' : 'text-bg-danger') ?>">
                          <?= (int) $item['stock'] ?>
                        </span>
                      </td>
                      <td>
                        <?php if ((int) $item['is_featured'] === 1): ?>
                          <span class="badge badge-accent">Unggulan</span>
                        <?php else: ?>
                          <span class="badge bg-body-secondary text-body border">Reguler</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-end text-nowrap">
                        <div class="d-inline-flex gap-1">
                          <button type="button"
                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center detail-product-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Detail <?= e($item['name']) ?>" title="Detail"
                            data-bs-toggle="modal" data-bs-target="#productDetailModal"
                            data-name="<?= e($item['name']) ?>"
                            data-category="<?= e($item['category_name']) ?>"
                            data-brand="<?= e($item['brand']) ?>"
                            data-price="<?= e(formatRupiah($item['price'])) ?>"
                            data-stock="<?= (int) $item['stock'] ?>"
                            data-compatibility="<?= e($item['compatibility']) ?>"
                            data-warranty="<?= e($item['warranty']) ?>"
                            data-description="<?= e($item['description']) ?>"
                            data-specifications="<?= e($item['specifications']) ?>"
                            data-featured="<?= (int) $item['is_featured'] ?>"
                            data-image-url="<?= e(imageUrl($item['image'], '../')) ?>">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                          </button>
                          <button type="button"
                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center edit-product-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Edit <?= e($item['name']) ?>" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#productModal"
                            data-id="<?= (int) $item['id'] ?>"
                            data-name="<?= e($item['name']) ?>"
                            data-category-id="<?= (int) $item['category_id'] ?>"
                            data-brand="<?= e($item['brand']) ?>"
                            data-price="<?= (int) $item['price'] ?>"
                            data-stock="<?= (int) $item['stock'] ?>"
                            data-compatibility="<?= e($item['compatibility']) ?>"
                            data-warranty="<?= e($item['warranty']) ?>"
                            data-description="<?= e($item['description']) ?>"
                            data-specifications="<?= e($item['specifications']) ?>"
                            data-featured="<?= (int) $item['is_featured'] ?>"
                            data-image="<?= e($item['image']) ?>"
                            data-image-url="<?= e(imageUrl($item['image'], '../')) ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                          </button>
                          <button type="button"
                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center"
                            style="width: 34px; height: 34px;"
                            aria-label="Hapus <?= e($item['name']) ?>" title="Hapus"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            data-delete-id="<?= (int) $item['id'] ?>"
                            data-delete-name="<?= e($item['name']) ?>"
                            data-delete-action="products.php">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="detailProductName" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow overflow-hidden">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Detail Produk</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-4">
                <div class="row g-4">
                  <div class="col-12 col-md-5">
                    <img id="detailProductImg" src="" alt="" class="img-fluid rounded-4 border w-100 object-fit-cover" style="max-height: 260px;" />
                  </div>
                  <div class="col-12 col-md-7">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                      <span id="detailProductCategory" class="badge text-bg-primary"></span>
                      <span id="detailProductBrand" class="badge text-bg-secondary"></span>
                      <span id="detailProductFeatured" class="badge badge-accent d-none">Unggulan</span>
                    </div>
                    <h3 id="detailProductName" class="h4 fw-bold mb-1"></h3>
                    <div id="detailProductPrice" class="fs-5 fw-bold text-primary mb-2"></div>
                    <div class="mb-3">
                      <span id="detailProductStock" class="badge"></span>
                    </div>
                    <p id="detailProductDesc" class="small text-body-secondary mb-3"></p>
                    <div class="row g-2 mb-3">
                      <div class="col-12 col-sm-6">
                        <div class="p-2 rounded-3 border bg-body-tertiary small">
                          <div class="text-body-secondary fw-semibold" style="font-size: 0.72rem;">KOMPATIBILITAS</div>
                          <div id="detailProductComp" class="fw-medium"></div>
                        </div>
                      </div>
                      <div class="col-12 col-sm-6">
                        <div class="p-2 rounded-3 border bg-body-tertiary small">
                          <div class="text-body-secondary fw-semibold" style="font-size: 0.72rem;">GARANSI</div>
                          <div id="detailProductWarranty" class="fw-medium"></div>
                        </div>
                      </div>
                    </div>
                    <div class="text-body-secondary fw-semibold small mb-2">SPESIFIKASI</div>
                    <ul id="detailProductSpecs" class="list-group list-group-flush border rounded-3 small"></ul>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form method="POST" action="products.php" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="productModalTitle">
                  <?= (int) $formProduct['id'] > 0 ? 'Edit Produk' : 'Tambah Produk' ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-4">
                <input type="hidden" name="id" id="productId" value="<?= (int) $formProduct['id'] ?>" />
                <input type="hidden" name="old_image" id="productOldImage" value="<?= e($formProduct['image']) ?>" />
                <div class="row g-3">
                  <div class="col-12 col-md-6">
                    <label for="productName" class="form-label small fw-semibold">Nama Produk</label>
                    <input type="text" id="productName" name="name" class="form-control" value="<?= e($formProduct['name']) ?>" required />
                  </div>
                  <div class="col-6 col-md-3">
                    <label for="productCategory" class="form-label small fw-semibold">Kategori</label>
                    <select id="productCategory" name="category_id" class="form-select" required>
                      <option value="">Pilih</option>
                      <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (int) $formProduct['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                          <?= e($category['name']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-6 col-md-3">
                    <label for="productBrand" class="form-label small fw-semibold">Merek</label>
                    <input type="text" id="productBrand" name="brand" class="form-control" value="<?= e($formProduct['brand']) ?>" required />
                  </div>
                  <div class="col-6 col-md-3">
                    <label for="productPrice" class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" id="productPrice" name="price" class="form-control" min="0" value="<?= e($formProduct['price']) ?>" required />
                  </div>
                  <div class="col-6 col-md-3">
                    <label for="productStock" class="form-label small fw-semibold">Stok</label>
                    <input type="number" id="productStock" name="stock" class="form-control" min="0" value="<?= e($formProduct['stock']) ?>" required />
                  </div>
                  <div class="col-12 col-md-3">
                    <label for="productCompatibility" class="form-label small fw-semibold">Kompatibilitas</label>
                    <input type="text" id="productCompatibility" name="compatibility" class="form-control"
                      placeholder="Android, iOS, USB-C" value="<?= e($formProduct['compatibility']) ?>" />
                  </div>
                  <div class="col-12 col-md-3">
                    <label for="productWarranty" class="form-label small fw-semibold">Garansi</label>
                    <input type="text" id="productWarranty" name="warranty" class="form-control" value="<?= e($formProduct['warranty']) ?>" />
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="productDescription" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea id="productDescription" name="description" rows="3" class="form-control" required><?= e($formProduct['description']) ?></textarea>
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="productSpecs" class="form-label small fw-semibold">Spesifikasi (per baris, Label: Nilai)</label>
                    <textarea id="productSpecs" name="specifications" rows="3" class="form-control" required><?= e($formProduct['specifications']) ?></textarea>
                  </div>
                  <div class="col-12 col-md-7">
                    <label for="image" class="form-label small fw-semibold">
                      Foto Produk <span id="productImageHint" class="text-body-secondary fw-normal"><?= (int) $formProduct['id'] > 0 ? '(opsional)' : '(wajib)' ?></span>
                    </label>
                    <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" <?= (int) $formProduct['id'] > 0 ? '' : 'required' ?> />
                    <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maks 2 MB.</div>
                  </div>
                  <div class="col-12 col-md-5 d-flex align-items-center gap-3">
                    <img id="imagePreview"
                      src="<?= $formProduct['image'] !== '' ? e(imageUrl($formProduct['image'], '../')) : '' ?>"
                      class="rounded-3 border object-fit-cover <?= $formProduct['image'] === '' ? 'd-none' : '' ?>"
                      width="72" height="72" alt="Preview foto produk" />
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="productFeatured" name="is_featured"
                        <?= (int) $formProduct['is_featured'] === 1 ? 'checked' : '' ?> />
                      <label class="form-check-label small fw-semibold" for="productFeatured">Produk Unggulan</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm px-4">Simpan</button>
              </div>
            </form>
          </div>
        </div>

        <script>
          document.addEventListener("DOMContentLoaded", function () {
            const modalEl = document.getElementById("productModal");
            const modalTitle = document.getElementById("productModalTitle");
            const idInput = document.getElementById("productId");
            const oldImageInput = document.getElementById("productOldImage");
            const nameInput = document.getElementById("productName");
            const categoryInput = document.getElementById("productCategory");
            const brandInput = document.getElementById("productBrand");
            const priceInput = document.getElementById("productPrice");
            const stockInput = document.getElementById("productStock");
            const compInput = document.getElementById("productCompatibility");
            const warrantyInput = document.getElementById("productWarranty");
            const descInput = document.getElementById("productDescription");
            const specsInput = document.getElementById("productSpecs");
            const featuredInput = document.getElementById("productFeatured");
            const fileInput = document.getElementById("image");
            const imageHint = document.getElementById("productImageHint");
            const previewImg = document.getElementById("imagePreview");

            function resetProductForm() {
              modalTitle.textContent = "Tambah Produk";
              idInput.value = "0";
              oldImageInput.value = "";
              nameInput.value = "";
              categoryInput.value = "";
              brandInput.value = "";
              priceInput.value = "";
              stockInput.value = "0";
              compInput.value = "";
              warrantyInput.value = "Garansi Toko 6 Bulan";
              descInput.value = "";
              specsInput.value = "";
              featuredInput.checked = false;
              fileInput.value = "";
              fileInput.required = true;
              imageHint.textContent = "(wajib)";
              previewImg.src = "";
              previewImg.classList.add("d-none");
            }

            const addBtn = document.getElementById("addProductBtn");
            if (addBtn) {
              addBtn.addEventListener("click", resetProductForm);
            }

            document.querySelectorAll(".edit-product-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                modalTitle.textContent = "Edit Produk";
                idInput.value = btn.dataset.id;
                oldImageInput.value = btn.dataset.image;
                nameInput.value = btn.dataset.name;
                categoryInput.value = btn.dataset.categoryId;
                brandInput.value = btn.dataset.brand;
                priceInput.value = btn.dataset.price;
                stockInput.value = btn.dataset.stock;
                compInput.value = btn.dataset.compatibility;
                warrantyInput.value = btn.dataset.warranty;
                descInput.value = btn.dataset.description;
                specsInput.value = btn.dataset.specifications;
                featuredInput.checked = btn.dataset.featured === "1";
                fileInput.value = "";
                fileInput.required = false;
                imageHint.textContent = "(opsional)";
                previewImg.src = btn.dataset.imageUrl;
                previewImg.classList.remove("d-none");
              });
            });

            document.querySelectorAll(".detail-product-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                document.getElementById("detailProductImg").src = btn.dataset.imageUrl;
                document.getElementById("detailProductImg").alt = btn.dataset.name;
                document.getElementById("detailProductCategory").textContent = btn.dataset.category;
                document.getElementById("detailProductBrand").textContent = btn.dataset.brand;
                document.getElementById("detailProductName").textContent = btn.dataset.name;
                document.getElementById("detailProductPrice").textContent = btn.dataset.price;
                document.getElementById("detailProductDesc").textContent = btn.dataset.description;
                document.getElementById("detailProductComp").textContent = btn.dataset.compatibility;
                document.getElementById("detailProductWarranty").textContent = btn.dataset.warranty;

                const featuredBadge = document.getElementById("detailProductFeatured");
                featuredBadge.classList.toggle("d-none", btn.dataset.featured !== "1");

                const stockVal = parseInt(btn.dataset.stock, 10);
                const stockBadge = document.getElementById("detailProductStock");
                if (stockVal > 5) {
                  stockBadge.className = "badge text-bg-success";
                  stockBadge.textContent = "Tersedia (" + stockVal + " unit)";
                } else if (stockVal > 0) {
                  stockBadge.className = "badge text-bg-warning";
                  stockBadge.textContent = "Stok Menipis (Sisa " + stockVal + " unit)";
                } else {
                  stockBadge.className = "badge text-bg-danger";
                  stockBadge.textContent = "Stok Habis";
                }

                const specsList = document.getElementById("detailProductSpecs");
                specsList.innerHTML = "";
                const lines = (btn.dataset.specifications || "").split("\n").map(function (s) { return s.trim(); }).filter(Boolean);
                if (lines.length === 0) {
                  const emptyLi = document.createElement("li");
                  emptyLi.className = "list-group-item text-body-secondary";
                  emptyLi.textContent = "Belum ada spesifikasi.";
                  specsList.appendChild(emptyLi);
                } else {
                  lines.forEach(function (line) {
                    const li = document.createElement("li");
                    li.className = "list-group-item";
                    li.textContent = line;
                    specsList.appendChild(li);
                  });
                }
              });
            });

            <?php if ($formModalOpen): ?>
            new bootstrap.Modal(modalEl).show();
            <?php endif; ?>
          });
        </script>
<?php require 'footer.php'; ?>
