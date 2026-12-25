      </main>
    </div>
  </div>

  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content rounded-4 border-0 shadow">
        <div class="modal-body text-center p-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3"
            style="width: 52px; height: 52px;">
            <i class="bi bi-trash3 fs-4" aria-hidden="true"></i>
          </div>
          <h3 class="h5 fw-bold mb-2" id="deleteModalTitle">Konfirmasi Hapus</h3>
          <p class="small text-body-secondary mb-4">
            Yakin ingin menghapus <strong id="deleteItemName" class="text-body">data ini</strong>? Tindakan ini tidak dapat dibatalkan.
          </p>
          <form method="POST" id="deleteForm" class="d-flex gap-2 justify-content-center">
            <input type="hidden" name="delete_id" id="deleteItemId" value="" />
            <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1 py-2" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger btn-sm flex-grow-1 py-2">Ya, Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"></script>
  <script>
    const root = document.documentElement;
    const themeToggle = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");

    function getTheme() {
      return root.getAttribute("data-bs-theme") || "light";
    }

    function updateToggle(isDark) {
      if (!themeToggle || !themeIcon) return;
      themeToggle.setAttribute("aria-pressed", String(isDark));
      themeToggle.setAttribute("aria-label", isDark ? "Aktifkan mode terang" : "Aktifkan mode gelap");
      themeIcon.className = isDark ? "bi bi-sun-fill" : "bi bi-moon-stars-fill";
    }

    function setTheme(theme) {
      root.setAttribute("data-bs-theme", theme);
      updateToggle(theme === "dark");
      try {
        localStorage.setItem("theme", theme);
      } catch (error) {}
    }

    if (themeToggle) {
      setTheme(getTheme());
      themeToggle.addEventListener("click", function () {
        setTheme(getTheme() === "dark" ? "light" : "dark");
      });
    }

    const deleteModal = document.getElementById("deleteModal");
    if (deleteModal) {
      deleteModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        if (!button) return;
        document.getElementById("deleteItemId").value = button.dataset.deleteId || "";
        document.getElementById("deleteItemName").textContent = button.dataset.deleteName || "data ini";
        document.getElementById("deleteForm").action = button.dataset.deleteAction || "";
      });
    }

    const imageInput = document.getElementById("image");
    const imagePreview = document.getElementById("imagePreview");
    if (imageInput && imagePreview) {
      imageInput.addEventListener("change", function () {
        const file = imageInput.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (event) {
          imagePreview.src = event.target.result;
          imagePreview.classList.remove("d-none");
        };
        reader.readAsDataURL(file);
      });
    }
  </script>
</body>

</html>
