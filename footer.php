  <?php if (empty($hideFooter)): ?>
    <footer class="text-center py-5 border-top bg-body-tertiary mt-auto">
      <div class="container">
        <nav aria-label="Media sosial" class="d-flex justify-content-center gap-2 mb-3">
          <a href="https://www.instagram.com/pandusabda_?gwpx=OXA3b2MyOGF6ZnFp&utm_source=qr" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
            style="width: 42px; height: 42px;" aria-label="Instagram">
            <i class="bi bi-instagram" aria-hidden="true"></i>
          </a>
          <a href="https://www.instagram.com/reee.afh?gwpx=aXR1ZGpzNnhndGN2" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
            style="width: 42px; height: 42px;" aria-label="Twitter">
            <i class="bi bi-tiktok" aria-hidden="true"></i>
          </a>
          <a href="https://www.threads.com/@afriansyogs" class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
            style="width: 42px; height: 42px;" aria-label="threads">
            <i class="bi bi-threads" aria-hidden="true"></i>
          </a>
        </nav>
        <p class="fw-semibold mb-1">GadgetKu — Katalog Aksesoris Gadget</p>
        <p class="text-body-secondary small mb-0">&copy; <?= date('Y') ?> GadgetKu. Seluruh hak cipta dilindungi.</p>
      </div>
    </footer>
  <?php endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"></script>
  <script>
    const root = document.documentElement;
    const themeToggle = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");

    function getTheme() {
      return root.getAttribute("data-bs-theme") || "dark";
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

    const galleryTriggers = document.querySelectorAll("[data-gallery-index]");
    const galleryModal = document.getElementById("galleryModal");
    if (galleryTriggers.length > 0 && galleryModal) {
      const modalImg = document.getElementById("galleryModalImg");
      const modalTitle = document.getElementById("galleryModalTitle");
      const modalDesc = document.getElementById("galleryModalDesc");
      const prevBtn = document.getElementById("galleryPrevBtn");
      const nextBtn = document.getElementById("galleryNextBtn");
      let currentIndex = 0;

      function showGalleryItem(index) {
        currentIndex = (index + galleryTriggers.length) % galleryTriggers.length;
        const item = galleryTriggers[currentIndex];
        modalImg.src = item.dataset.gallerySrc;
        modalImg.alt = item.dataset.galleryTitle;
        modalTitle.textContent = item.dataset.galleryTitle;
        modalDesc.textContent = item.dataset.galleryDesc;
      }

      galleryTriggers.forEach(function (item) {
        item.addEventListener("click", function () {
          showGalleryItem(parseInt(item.dataset.galleryIndex, 10));
        });
      });

      if (prevBtn) {
        prevBtn.addEventListener("click", function () {
          showGalleryItem(currentIndex - 1);
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener("click", function () {
          showGalleryItem(currentIndex + 1);
        });
      }
    }

    const mainNavbar = document.getElementById("mainNavbar");
    if (mainNavbar) {
      mainNavbar.querySelectorAll(".nav-link").forEach(function (link) {
        link.addEventListener("click", function () {
          const instance = bootstrap.Collapse.getInstance(mainNavbar);
          if (instance) {
            instance.hide();
          }
        });
      });
    }

    const liveDateTime = document.getElementById("liveDateTime");
    if (liveDateTime) {
      function renderDateTime() {
        const now = new Date();
        const dateText = new Intl.DateTimeFormat("id-ID", { dateStyle: "full" }).format(now);
        const timeText = new Intl.DateTimeFormat("id-ID", {
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
          hour12: false
        }).format(now);
        liveDateTime.dateTime = now.toISOString();
        liveDateTime.textContent = dateText + " · " + timeText;
      }
      renderDateTime();
      setInterval(renderDateTime, 1000);
    }
  </script>
</body>

</html>
