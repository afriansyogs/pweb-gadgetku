<?php
require_once 'auth_check.php';

$error = '';
$formModalOpen = false;
$formUser = [
    'id' => 0,
    'name' => '',
    'email' => '',
    'role' => 'user',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $deleteId = (int) $_POST['delete_id'];
        if ($deleteId === (int) $_SESSION['user_id']) {
            setFlash('danger', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        } else {
            $deleteStmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $deleteStmt->execute([$deleteId]);
            setFlash('success', 'User berhasil dihapus.');
        }
        header('Location: users.php');
        exit;
    }

    $formUser['id'] = (int) ($_POST['id'] ?? 0);
    $formUser['name'] = trim($_POST['name'] ?? '');
    $formUser['email'] = trim($_POST['email'] ?? '');
    $formUser['role'] = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
    $password = $_POST['password'] ?? '';

    if ($formUser['name'] === '' || $formUser['email'] === '') {
        $error = 'Nama dan email wajib diisi.';
    } elseif (!filter_var($formUser['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($formUser['id'] === 0 && strlen($password) < 6) {
        $error = 'Password user baru minimal 6 karakter.';
    } elseif ($formUser['id'] > 0 && $password !== '' && strlen($password) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } elseif ($formUser['id'] === (int) $_SESSION['user_id'] && $formUser['role'] !== 'admin') {
        $error = 'Anda tidak dapat menurunkan role akun Anda sendiri.';
    } else {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $checkStmt->execute([$formUser['email'], $formUser['id']]);
        if ($checkStmt->fetch()) {
            $error = 'Email sudah digunakan oleh akun lain.';
        } else {
            if ($formUser['id'] > 0) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $updateStmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE id = ?');
                    $updateStmt->execute([$formUser['name'], $formUser['email'], $formUser['role'], $hash, $formUser['id']]);
                } else {
                    $updateStmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?');
                    $updateStmt->execute([$formUser['name'], $formUser['email'], $formUser['role'], $formUser['id']]);
                }
                if ($formUser['id'] === (int) $_SESSION['user_id']) {
                    $_SESSION['user_name'] = $formUser['name'];
                    $_SESSION['user_email'] = $formUser['email'];
                }
                setFlash('success', 'Data user berhasil diperbarui.');
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $insertStmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
                $insertStmt->execute([$formUser['name'], $formUser['email'], $hash, $formUser['role']]);
                setFlash('success', 'User baru berhasil ditambahkan.');
            }
            header('Location: users.php');
            exit;
        }
    }

    $formModalOpen = true;
}

$users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();

$adminTitle = 'Kelola User';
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
            <h1 class="h4 fw-bold mb-1">Kelola User</h1>
            <p class="text-body-secondary small mb-0">Kelola akun admin dan pengunjung website</p>
          </div>
          <button type="button" id="addUserBtn" class="btn btn-primary btn-sm px-3 py-2"
            data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah User
          </button>
        </div>

        <div class="card border rounded-4 shadow-sm overflow-hidden">
          <?php if (empty($users)): ?>
            <div class="card-body text-center py-5">
              <i class="bi bi-people display-5 text-body-secondary d-block mb-2" aria-hidden="true"></i>
              <h2 class="h6 fw-bold mb-1">Belum ada data user</h2>
              <p class="text-body-secondary small mb-3">Tambahkan akun pengguna pertama.</p>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#userModal">
                Tambah User
              </button>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="border-bottom">
                  <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-end">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($users as $item): ?>
                    <tr>
                      <td class="fw-medium">
                        <?= e($item['name']) ?>
                        <?php if ((int) $item['id'] === (int) $_SESSION['user_id']): ?>
                          <span class="badge text-bg-info ms-1">Anda</span>
                        <?php endif; ?>
                      </td>
                      <td class="small"><?= e($item['email']) ?></td>
                      <td>
                        <span class="badge <?= $item['role'] === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' ?> text-uppercase">
                          <?= e($item['role']) ?>
                        </span>
                      </td>
                      <td class="text-end text-nowrap">
                        <div class="d-inline-flex gap-1">
                          <button type="button"
                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center edit-user-btn"
                            style="width: 34px; height: 34px;"
                            aria-label="Edit <?= e($item['name']) ?>" title="Edit"
                            data-bs-toggle="modal" data-bs-target="#userModal"
                            data-id="<?= (int) $item['id'] ?>"
                            data-name="<?= e($item['name']) ?>"
                            data-email="<?= e($item['email']) ?>"
                            data-role="<?= e($item['role']) ?>">
                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                          </button>
                          <?php if ((int) $item['id'] !== (int) $_SESSION['user_id']): ?>
                            <button type="button"
                              class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center"
                              style="width: 34px; height: 34px;"
                              aria-label="Hapus <?= e($item['name']) ?>" title="Hapus"
                              data-bs-toggle="modal" data-bs-target="#deleteModal"
                              data-delete-id="<?= (int) $item['id'] ?>"
                              data-delete-name="<?= e($item['name']) ?>"
                              data-delete-action="users.php">
                              <i class="bi bi-trash3" aria-hidden="true"></i>
                            </button>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="users.php" class="modal-content rounded-4 border-0 shadow">
              <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="userModalTitle">
                  <?= (int) $formUser['id'] > 0 ? 'Edit User' : 'Tambah User' ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body p-4">
                <input type="hidden" name="id" id="userId" value="<?= (int) $formUser['id'] ?>" />
                <div class="mb-3">
                  <label for="userName" class="form-label small fw-semibold">Nama</label>
                  <input type="text" id="userName" name="name" class="form-control"
                    value="<?= e($formUser['name']) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="userEmail" class="form-label small fw-semibold">Email</label>
                  <input type="email" id="userEmail" name="email" class="form-control"
                    value="<?= e($formUser['email']) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="userRole" class="form-label small fw-semibold">Role</label>
                  <select id="userRole" name="role" class="form-select">
                    <option value="user" <?= $formUser['role'] === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $formUser['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                  </select>
                </div>
                <div class="mb-0">
                  <label for="userPassword" class="form-label small fw-semibold">
                    Password <span id="userPasswordHint" class="text-body-secondary fw-normal"><?= (int) $formUser['id'] > 0 ? '(kosongkan jika tidak diganti)' : '(min. 6 karakter)' ?></span>
                  </label>
                  <input type="password" id="userPassword" name="password" class="form-control"
                    <?= (int) $formUser['id'] > 0 ? '' : 'minlength="6" required' ?> />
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
            const modalEl = document.getElementById("userModal");
            const modalTitle = document.getElementById("userModalTitle");
            const idInput = document.getElementById("userId");
            const nameInput = document.getElementById("userName");
            const emailInput = document.getElementById("userEmail");
            const roleInput = document.getElementById("userRole");
            const passInput = document.getElementById("userPassword");
            const passHint = document.getElementById("userPasswordHint");

            const addBtn = document.getElementById("addUserBtn");
            if (addBtn) {
              addBtn.addEventListener("click", function () {
                modalTitle.textContent = "Tambah User";
                idInput.value = "0";
                nameInput.value = "";
                emailInput.value = "";
                roleInput.value = "user";
                passInput.value = "";
                passInput.required = true;
                passInput.minLength = 6;
                passHint.textContent = "(min. 6 karakter)";
              });
            }

            document.querySelectorAll(".edit-user-btn").forEach(function (btn) {
              btn.addEventListener("click", function () {
                modalTitle.textContent = "Edit User";
                idInput.value = btn.dataset.id;
                nameInput.value = btn.dataset.name;
                emailInput.value = btn.dataset.email;
                roleInput.value = btn.dataset.role;
                passInput.value = "";
                passInput.required = false;
                passInput.removeAttribute("minlength");
                passHint.textContent = "(kosongkan jika tidak diganti)";
              });
            });

            <?php if ($formModalOpen): ?>
            new bootstrap.Modal(modalEl).show();
            <?php endif; ?>
          });
        </script>
<?php require 'footer.php'; ?>
