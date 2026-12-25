<?php
require_once 'auth_check.php';

$error = '';
$formModalOpen = false;
$formCategory = [
    'id' => 0,
    'name' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $deleteId = (int) $_POST['delete_id'];
        $countStmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $countStmt->execute([$deleteId]);
        if ((int) $countStmt->fetchColumn() > 0) {
            setFlash('danger', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        } else {
            $deleteStmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $deleteStmt->execute([$deleteId]);
            setFlash('success', 'Kategori berhasil dihapus.');
        }
        header('Location: categories.php');
        exit;
    }

    $formCategory['id'] = (int) ($_POST['id'] ?? 0);
    $formCategory['name'] = trim($_POST['category_name'] ?? '');

    if ($formCategory['name'] === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $duplicateStmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND id != ?');
        $duplicateStmt->execute([$formCategory['name'], $formCategory['id']]);
        if ($duplicateStmt->fetch()) {
            $error = 'Nama kategori sudah ada.';
        } else {
            if ($formCategory['id'] > 0) {
                $updateStmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
                $updateStmt->execute([$formCategory['name'], $formCategory['id']]);
                setFlash('success', 'Kategori berhasil diperbarui.');
            } else {
                $insertStmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
                $insertStmt->execute([$formCategory['name']]);
                setFlash('success', 'Kategori baru berhasil ditambahkan.');
            }
            header('Location: categories.php');
            exit;
        }
    }

    $formModalOpen = true;
}

$categories = $pdo->query(
    'SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name ASC'
)->fetchAll();

$adminTitle = 'Kelola Kategori';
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
            <h1 class="h4 fw-bold mb-1">Kelola Kategori</h1>
            <p class="text-body-secondary small mb-0">Atur pengelompokan kategori produk aksesoris</p>
          </div>
          <button type="button" id="addCategoryBtn" class="btn btn-primary btn-sm px-3 py-2"
            data-bs-toggle="modal" data-bs-target="#categoryModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kategori
          </button>
        </div>

        <div class="card border rounded-4 shadow-sm overflow-hidden">
          <?php if (empty($categories)): ?>
            <div class="card-body text-center py-5">
              <i class="bi bi-tags display-5 text-body-secondary d-block mb-2" aria-hidden="true"></i>
              <h2 class="h6 fw-bold mb-1">Belum ada kategori</h2>
              <p class="text-body-secondary small mb-3">Tambahkan kategori pertama untuk mengelompokkan produk.</p>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
                Tambah Kategori
              </button>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="border-bottom">
                  <tr>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($categories as $category): ?>
                    <tr>
                      <td class="fw-medium"><?= e($category['name']) ?></td>
                      <td><span class="badge text-bg-secondary"><?= (int) $category['product_count'] ?> produk</span></td>
                      <td class="text-end text-nowrap">
                        <div class="d-inline-flex gap-1">
                          <button type="button"
                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center edit-category-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Edit <?= e($category['name']) ?>" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#categoryModal"
                            data-id="<?= (int) $category['id'] ?>"
                            data-name="<?= e($category['name']) ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                          </button>
                          <button type="button"
                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center"
                            style="width: 34px; height: 34px;"
                            aria-label="Hapus <?= e($category['name']) ?>" title="Hapus"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            data-delete-id="<?= (int) $category['id'] ?>"
                            data-delete-name="<?= e($category['name']) ?>"
                            data-delete-action="categories.php">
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

        <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="categories.php" class="modal-content rounded-4 border-0 shadow">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="categoryModalTitle">
                  <?= (int) $formCategory['id'] > 0 ? 'Edit Kategori' : 'Tambah Kategori' ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-4">
                <input type="hidden" name="id" id="categoryId" value="<?= (int) $formCategory['id'] ?>" />
                <div class="mb-0">
                  <label for="categoryName" class="form-label small fw-semibold">Nama Kategori</label>
                  <input type="text" id="categoryName" name="category_name" class="form-control"
                    placeholder="Contoh: Casing, Charger, Earphone"
                    value="<?= e($formCategory['name']) ?>" required />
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
            const modalEl = document.getElementById("categoryModal");
            const modalTitle = document.getElementById("categoryModalTitle");
            const idInput = document.getElementById("categoryId");
            const nameInput = document.getElementById("categoryName");

            const addBtn = document.getElementById("addCategoryBtn");
            if (addBtn) {
              addBtn.addEventListener("click", function () {
                modalTitle.textContent = "Tambah Kategori";
                idInput.value = "0";
                nameInput.value = "";
              });
            }

            document.querySelectorAll(".edit-category-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                modalTitle.textContent = "Edit Kategori";
                idInput.value = btn.dataset.id;
                nameInput.value = btn.dataset.name;
              });
            });

            <?php if ($formModalOpen): ?>
            new bootstrap.Modal(modalEl).show();
            <?php endif; ?>
          });
        </script>
<?php require 'footer.php'; ?>
