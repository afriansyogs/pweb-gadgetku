<?php
require_once 'auth_check.php';

$error = '';
$formModalOpen = false;
$formGallery = [
    'id' => 0,
    'title' => '',
    'caption' => '',
    'image' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $deleteId = (int) $_POST['delete_id'];
        $findStmt = $pdo->prepare('SELECT image FROM gallery WHERE id = ?');
        $findStmt->execute([$deleteId]);
        $item = $findStmt->fetch();
        if ($item) {
            $deleteStmt = $pdo->prepare('DELETE FROM gallery WHERE id = ?');
            $deleteStmt->execute([$deleteId]);
            deleteImage($item['image']);
            setFlash('success', 'Item gallery berhasil dihapus.');
        }
        header('Location: gallery.php');
        exit;
    }

    $formGallery['id'] = (int) ($_POST['id'] ?? 0);
    $formGallery['title'] = trim($_POST['title'] ?? '');
    $formGallery['caption'] = trim($_POST['caption'] ?? '');
    $formGallery['image'] = $_POST['old_image'] ?? '';

    if ($formGallery['title'] === '' || $formGallery['caption'] === '') {
        $error = 'Judul dan keterangan wajib diisi.';
    } else {
        $imagePath = $formGallery['image'];
        $oldImage = $formGallery['image'];
        $hasNewFile = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

        if ($hasNewFile) {
            $uploadResult = uploadImage($_FILES['image'], 'gallery');
            if (!$uploadResult['ok']) {
                $error = $uploadResult['error'];
            } else {
                $imagePath = $uploadResult['path'];
            }
        } elseif ($formGallery['id'] === 0) {
            $error = 'Foto gallery wajib diupload.';
        }

        if ($error === '') {
            if ($formGallery['id'] > 0) {
                $updateStmt = $pdo->prepare('UPDATE gallery SET title = ?, image = ?, caption = ? WHERE id = ?');
                $updateStmt->execute([$formGallery['title'], $imagePath, $formGallery['caption'], $formGallery['id']]);
                if ($hasNewFile && $oldImage !== $imagePath) {
                    deleteImage($oldImage);
                }
                setFlash('success', 'Item gallery berhasil diperbarui.');
            } else {
                $insertStmt = $pdo->prepare('INSERT INTO gallery (title, image, caption) VALUES (?, ?, ?)');
                $insertStmt->execute([$formGallery['title'], $imagePath, $formGallery['caption']]);
                setFlash('success', 'Foto gallery baru berhasil ditambahkan.');
            }
            header('Location: gallery.php');
            exit;
        }
    }

    $formModalOpen = true;
}

$galleryItems = $pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll();

$adminTitle = 'Kelola Gallery';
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
            <h1 class="h4 fw-bold mb-1">Kelola Gallery</h1>
            <p class="text-body-secondary small mb-0">Kelola foto showcase produk pada halaman utama</p>
          </div>
          <button type="button" id="addGalleryBtn" class="btn btn-primary btn-sm px-3 py-2"
            data-bs-toggle="modal" data-bs-target="#galleryFormModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Foto
          </button>
        </div>

        <div class="card border rounded-4 shadow-sm overflow-hidden">
          <?php if (empty($galleryItems)): ?>
            <div class="card-body text-center py-5">
              <i class="bi bi-images display-5 text-body-secondary d-block mb-2" aria-hidden="true"></i>
              <h2 class="h6 fw-bold mb-1">Belum ada foto gallery</h2>
              <p class="text-body-secondary small mb-3">Tambahkan foto showcase pertama untuk ditampilkan di halaman utama.</p>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#galleryFormModal">
                Tambah Foto
              </button>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="border-bottom">
                  <tr>
                    <th>Foto</th>
                    <th>Judul &amp; Keterangan</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($galleryItems as $item): ?>
                    <tr>
                      <td>
                        <img src="<?= e(imageUrl($item['image'], '../')) ?>" class="rounded-3 object-fit-cover" width="72" height="54"
                          alt="<?= e($item['title']) ?>" />
                      </td>
                      <td>
                        <div class="fw-semibold"><?= e($item['title']) ?></div>
                        <div class="small text-body-secondary"><?= e($item['caption']) ?></div>
                      </td>
                      <td class="text-end text-nowrap">
                        <div class="d-inline-flex gap-1">
                          <button type="button"
                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center justify-content-center detail-gallery-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Detail <?= e($item['title']) ?>" title="Detail"
                            data-bs-toggle="modal" data-bs-target="#galleryDetailModal"
                            data-title="<?= e($item['title']) ?>"
                            data-caption="<?= e($item['caption']) ?>"
                            data-created="<?= e($item['created_at']) ?>"
                            data-image-url="<?= e(imageUrl($item['image'], '../')) ?>">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                          </button>
                          <button type="button"
                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center edit-gallery-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Edit <?= e($item['title']) ?>" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#galleryFormModal"
                            data-id="<?= (int) $item['id'] ?>"
                            data-title="<?= e($item['title']) ?>"
                            data-caption="<?= e($item['caption']) ?>"
                            data-image="<?= e($item['image']) ?>"
                            data-image-url="<?= e(imageUrl($item['image'], '../')) ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                          </button>
                          <button type="button"
                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center"
                            style="width: 34px; height: 34px;"
                            aria-label="Hapus <?= e($item['title']) ?>" title="Hapus"
                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                            data-delete-id="<?= (int) $item['id'] ?>"
                            data-delete-name="<?= e($item['title']) ?>"
                            data-delete-action="gallery.php">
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

        <div class="modal fade" id="galleryDetailModal" tabindex="-1" aria-labelledby="detailGalleryTitle" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow overflow-hidden">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="detailGalleryTitle">Detail Gallery</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-0 bg-dark text-center">
                <img id="detailGalleryImg" src="" alt="" class="img-fluid w-100" style="max-height: 60vh; object-fit: contain;" />
              </div>
              <div class="modal-footer flex-column align-items-start gap-1">
                <p id="detailGalleryCaption" class="small mb-0"></p>
                <div class="w-100 d-flex justify-content-between align-items-center mt-2">
                  <small id="detailGalleryCreated" class="text-body-secondary"></small>
                  <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="galleryFormModal" tabindex="-1" aria-labelledby="galleryFormModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="gallery.php" enctype="multipart/form-data" class="modal-content rounded-4 border-0 shadow">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="galleryFormModalTitle">
                  <?= (int) $formGallery['id'] > 0 ? 'Edit Foto Gallery' : 'Tambah Foto Gallery' ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-4">
                <input type="hidden" name="id" id="galleryId" value="<?= (int) $formGallery['id'] ?>" />
                <input type="hidden" name="old_image" id="galleryOldImage" value="<?= e($formGallery['image']) ?>" />
                <div class="mb-3">
                  <label for="galleryTitle" class="form-label small fw-semibold">Judul</label>
                  <input type="text" id="galleryTitle" name="title" class="form-control"
                    value="<?= e($formGallery['title']) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="galleryCaption" class="form-label small fw-semibold">Keterangan</label>
                  <textarea id="galleryCaption" name="caption" rows="3" class="form-control" required><?= e($formGallery['caption']) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="image" class="form-label small fw-semibold">
                    Foto <span id="galleryImageHint" class="text-body-secondary fw-normal"><?= (int) $formGallery['id'] > 0 ? '(opsional)' : '(wajib)' ?></span>
                  </label>
                  <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" <?= (int) $formGallery['id'] > 0 ? '' : 'required' ?> />
                  <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maks 2 MB.</div>
                </div>
                <div>
                  <img id="imagePreview"
                    src="<?= $formGallery['image'] !== '' ? e(imageUrl($formGallery['image'], '../')) : '' ?>"
                    class="rounded-3 border object-fit-cover <?= $formGallery['image'] === '' ? 'd-none' : '' ?>"
                    width="120" height="90" alt="Preview gallery" />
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
            const modalEl = document.getElementById("galleryFormModal");
            const modalTitle = document.getElementById("galleryFormModalTitle");
            const idInput = document.getElementById("galleryId");
            const oldImageInput = document.getElementById("galleryOldImage");
            const titleInput = document.getElementById("galleryTitle");
            const captionInput = document.getElementById("galleryCaption");
            const fileInput = document.getElementById("image");
            const imageHint = document.getElementById("galleryImageHint");
            const previewImg = document.getElementById("imagePreview");

            const addBtn = document.getElementById("addGalleryBtn");
            if (addBtn) {
              addBtn.addEventListener("click", function () {
                modalTitle.textContent = "Tambah Foto Gallery";
                idInput.value = "0";
                oldImageInput.value = "";
                titleInput.value = "";
                captionInput.value = "";
                fileInput.value = "";
                fileInput.required = true;
                imageHint.textContent = "(wajib)";
                previewImg.src = "";
                previewImg.classList.add("d-none");
              });
            }

            document.querySelectorAll(".edit-gallery-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                modalTitle.textContent = "Edit Foto Gallery";
                idInput.value = btn.dataset.id;
                oldImageInput.value = btn.dataset.image;
                titleInput.value = btn.dataset.title;
                captionInput.value = btn.dataset.caption;
                fileInput.value = "";
                fileInput.required = false;
                imageHint.textContent = "(opsional)";
                previewImg.src = btn.dataset.imageUrl;
                previewImg.classList.remove("d-none");
              });
            });

            document.querySelectorAll(".detail-gallery-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                document.getElementById("detailGalleryTitle").textContent = btn.dataset.title;
                document.getElementById("detailGalleryImg").src = btn.dataset.imageUrl;
                document.getElementById("detailGalleryImg").alt = btn.dataset.title;
                document.getElementById("detailGalleryCaption").textContent = btn.dataset.caption;
                document.getElementById("detailGalleryCreated").textContent = btn.dataset.created ? "Diunggah: " + btn.dataset.created : "";
              });
            });

            <?php if ($formModalOpen): ?>
            new bootstrap.Modal(modalEl).show();
            <?php endif; ?>
          });
        </script>
<?php require 'footer.php'; ?>
