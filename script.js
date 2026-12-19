 document.getElementById("year").textContent = new Date().getFullYear();

      document.querySelectorAll(".drawer-links a").forEach(function (link) {
        link.addEventListener("click", function () {
          document.querySelectorAll(".drawer-links a").forEach(function (item) {
            item.classList.remove("active");
          });

          this.classList.add("active");
        });
      });

      // GOOGLE TRANSLATOR
      function googleTranslateElementInit() {
        new google.translate.TranslateElement(
          {
            pageLanguage: "en",
            includedLanguages: "en,bn",
            autoDisplay: false,
          },
          "google_translate_element",
        );
      }

       document.getElementById("year").textContent = new Date().getFullYear();


       let selectedType = "picture";
      let selectedCategory = "all";
      let selectedYear = "all";

      const galleryItems = document.querySelectorAll(".gallery-item");
      const galleryEmpty = document.getElementById("galleryEmpty");

      const modalElement = document.getElementById("galleryModal");
      const modalBody = document.getElementById("galleryModalBody");

      const galleryModal = new bootstrap.Modal(modalElement);

      // =====================================
      // FILTER GALLERY
      // =====================================

      function filterGallery() {
        let visibleCount = 0;

        galleryItems.forEach((item) => {
          const type = item.dataset.type;
          const category = item.dataset.category;
          const year = item.dataset.year;

          const typeMatch = type === selectedType;

          const categoryMatch =
            selectedCategory === "all" || category === selectedCategory;

          const yearMatch = selectedYear === "all" || year === selectedYear;

          const show = typeMatch && categoryMatch && yearMatch;

          item.style.display = show ? "block" : "none";

          if (show) {
            visibleCount++;
          }
        });

        if (galleryEmpty) {
          galleryEmpty.style.display = visibleCount === 0 ? "block" : "none";
        }
      }

      // =====================================
      // PICTURE / VIDEO TAB
      // =====================================

      document.querySelectorAll(".media-tab").forEach((button) => {
        button.addEventListener("click", function () {
          document.querySelectorAll(".media-tab").forEach((btn) => {
            btn.classList.remove("active");
          });

          this.classList.add("active");

          selectedType = this.dataset.type;

          filterGallery();
        });
      });

      // =====================================
      // CATEGORY FILTER
      // =====================================

      document.querySelectorAll(".category-btn").forEach((button) => {
        button.addEventListener("click", function () {
          document.querySelectorAll(".category-btn").forEach((btn) => {
            btn.classList.remove("active");
          });

          this.classList.add("active");

          selectedCategory = this.dataset.category;

          filterGallery();
        });
      });

      // =====================================
      // YEAR FILTER
      // =====================================

      document.querySelectorAll(".year-btn").forEach((button) => {
        button.addEventListener("click", function () {
          document.querySelectorAll(".year-btn").forEach((btn) => {
            btn.classList.remove("active");
          });

          this.classList.add("active");

          selectedYear = this.dataset.year;

          filterGallery();
        });
      });

      // =====================================
      // CONVERT YOUTUBE URL TO EMBED URL
      // =====================================

      function getYouTubeEmbedUrl(url) {
        if (!url) return null;

        let videoId = "";

        try {
          const parsedUrl = new URL(url);

          if (parsedUrl.hostname.includes("youtu.be")) {
            videoId = parsedUrl.pathname.substring(1);
          } else if (parsedUrl.hostname.includes("youtube.com")) {
            if (parsedUrl.pathname === "/watch") {
              videoId = parsedUrl.searchParams.get("v");
            } else if (parsedUrl.pathname.startsWith("/embed/")) {
              videoId = parsedUrl.pathname.split("/")[2];
            } else if (parsedUrl.pathname.startsWith("/shorts/")) {
              videoId = parsedUrl.pathname.split("/")[2];
            }
          }
        } catch (error) {
          return null;
        }

        if (!videoId) return null;

        return (
          "https://www.youtube.com/embed/" +
          encodeURIComponent(videoId) +
          "?autoplay=1&rel=0"
        );
      }

      // =====================================
      // IMAGE / VIDEO MODAL
      // =====================================

      galleryItems.forEach((item) => {
        item.addEventListener("click", function () {
          // Hidden item click prevent
          if (this.style.display === "none") return;

          // ---------------------------------
          // PICTURE CLICK
          // ---------------------------------

          if (this.dataset.type === "picture") {
            const img = this.querySelector("img");

            if (!img) return;

            modalBody.innerHTML = `
                    <img
                        src="${img.src}"
                        class="img-fluid rounded"
                        alt="${img.alt || "Gallery Image"}"
                        style="max-height:80vh; width:auto; object-fit:contain;">
                `;
          }

          // ---------------------------------
          // VIDEO CLICK
          // ---------------------------------
          else if (this.dataset.type === "video") {
            const videoUrl = getYouTubeEmbedUrl(this.dataset.video);

            // Invalid URL হলে modal open হবে না,
            // কোনো alert দেখানো হবে না।
            if (!videoUrl) return;

            modalBody.innerHTML = `
                    <div class="ratio ratio-16x9">

                        <iframe
                            src="${videoUrl}"
                            title="Gallery Video"
                            frameborder="0"
                            allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
                            allowfullscreen>
                        </iframe>

                    </div>
                `;
          }

          // Open Modal
          galleryModal.show();
        });
      });

      // =====================================
      // STOP VIDEO WHEN MODAL CLOSES
      // =====================================

      modalElement.addEventListener("hidden.bs.modal", function () {
        // Removing iframe stops video playback
        modalBody.innerHTML = "";
      });

      // =====================================
      // INITIAL GALLERY FILTER
      // =====================================

      filterGallery();


      document.addEventListener("DOMContentLoaded", function () {

    // Current page filename
    let currentPage = window.location.pathname
        .split("/")
        .pop()
        .toLowerCase();

    if (currentPage === "") {
        currentPage = "index.html";
    }

    // Remove old active class
    document.querySelectorAll(".drawer-links a").forEach(function (link) {

        link.classList.remove("active");

        // Set active according to current page
        if (link.dataset.page.toLowerCase() === currentPage) {
            link.classList.add("active");
        }

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const filterButtons = document.querySelectorAll(".blog-filter button");
    const blogItems = document.querySelectorAll(".blog-item");
    const blogEmpty = document.getElementById("blogEmpty");

    function filterBlogs(category) {

        let visibleCount = 0;

        blogItems.forEach(function (item) {

            const itemCategory = item.dataset.category;

            const show =
                category === "all" ||
                itemCategory === category;

            item.style.display = show ? "" : "none";

            if (show) {
                visibleCount++;
            }

        });

        blogEmpty.style.display =
            visibleCount === 0 ? "block" : "none";

    }


    filterButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            filterButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            this.classList.add("active");

            filterBlogs(this.dataset.category);

        });

    });

    filterBlogs("all");

});                              
