<?php include('resources/header.php'); ?>
    <!-- GALLERY BANNER -->
    <section class="gallery-banner">
      <div class="container">
        <div class="gallery-banner-content text-center">
          <span class="gallery-banner-label">
            <i class="bi bi-images me-2"></i> Our Memories
          </span>

          <h1>Photo & Video Gallery</h1>

          <p>
            Explore our activities, programmes and memorable moments. Every
            picture tells a story of care and humanity.
          </p>
        </div>
      </div>
    </section>

    <!-- BREADCRUMB -->
    <section class="gallery-breadcrumb">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="index">
                <i class="bi bi-house-door-fill me-1"></i>
                Home
              </a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">Gallery</li>
          </ol>
        </nav>
      </div>
    </section>

    <!-- PAGE TITLE -->
    <section class="py-4 bg-light">
      <div class="container">
        <div class="kicker">Our Memories</div>
        <h2 class="section-title display-6 mb-2">Photo & Video Gallery</h2>
        <p class="text-secondary mb-0">
          Explore our activities, programmes and memorable moments.
        </p>
      </div>
    </section>

    <!-- GALLERY SECTION -->
    <section class="gallery-page">
      <div class="container">
        <!-- PICTURE VIDEO SWITCH -->
        <!-- <div class="media-switch">
          <div class="media-switch-inner">
            <button class="media-tab active" data-type="picture">
              Picture
            </button>

            <button class="media-tab" data-type="video">Video</button>
          </div>
        </div> -->

        <div class="gallery-layout">
          <!-- LEFT CATEGORY SIDEBAR -->
          <aside class="gallery-sidebar">
            <ul class="category-list">
              <li>
                <button class="category-btn active" data-category="all">
                  All
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="tree-plantation">
                  Tree Plantation
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="iftar">
                  Iftar distribution
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="flood-relief">
                  Relief distribution among flood victims
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="winter-relief">
                  Winter Relief
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="safe-water">
                  Safe water
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="hajj-training">
                  Hajj training
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="rehabilitation">
                  Flood victims rehabilitation
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="skill">
                  Creating Skill-Based Entrepreneurs
                </button>
              </li>

              <li>
                <button class="category-btn" data-category="skill">
                  As-Sunnah Skill Development
                </button>
              </li>
            </ul>
          </aside>

          <!-- RIGHT GALLERY CONTENT -->
          <div class="gallery-content">
            <!-- YEAR FILTER -->
            <!-- <div class="year-filter">
              <button class="year-btn active" data-year="all">All</button>

              <button class="year-btn" data-year="2025-2026">2025-2026</button>

              <button class="year-btn" data-year="2024">2024</button>

              <button class="year-btn" data-year="2023">2023</button>

              <button class="year-btn" data-year="2022">2022</button>

              <button class="year-btn" data-year="2021">2021</button>

              <button class="year-btn" data-year="2020">2020</button>

              <button class="year-btn" data-year="2019">2019</button>
            </div> -->

            <!-- GALLERY GRID -->
            <div class="gallery-grid" id="galleryGrid">
              <!-- PICTURE 1 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="iftar"
                data-year="2025-2026"
              >
                <img
                  src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80"
                  alt="Food distribution"
                />

                <div class="gallery-overlay">
                  <h6>Iftar Distribution</h6>
                </div>
              </div>

              <!-- PICTURE 2 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="flood-relief"
                data-year="2025-2026"
              >
                <img
                  src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=900&q=80"
                  alt="Relief distribution"
                />

                <div class="gallery-overlay">
                  <h6>Relief Distribution</h6>
                </div>
              </div>

              <!-- PICTURE 3 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="winter-relief"
                data-year="2024"
              >
                <img
                  src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80"
                  alt="Community support"
                />

                <div class="gallery-overlay">
                  <h6>Winter Relief</h6>
                </div>
              </div>

              <!-- PICTURE 4 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="iftar"
                data-year="2024"
              >
                <img
                  src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=900&q=80"
                  alt="Food support"
                />

                <div class="gallery-overlay">
                  <h6>Food Distribution</h6>
                </div>
              </div>

              <!-- PICTURE 5 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="tree-plantation"
                data-year="2023"
              >
                <img
                  src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=900&q=80"
                  alt="Tree plantation"
                />

                <div class="gallery-overlay">
                  <h6>Tree Plantation</h6>
                </div>
              </div>

              <!-- PICTURE 6 -->
              <div
                class="gallery-item"
                data-type="picture"
                data-category="safe-water"
                data-year="2023"
              >
                <img
                  src="https://images.unsplash.com/photo-1548839140-29a749e1cf4d?auto=format&fit=crop&w=900&q=80"
                  alt="Safe water"
                />

                <div class="gallery-overlay">
                  <h6>Safe Water Project</h6>
                </div>
              </div>

              <!-- VIDEO 1 -->
              <div
                class="gallery-item"
                data-type="video"
                data-category="iftar"
                data-year="2025-2026"
                data-video="https://www.youtube.com/embed/VIDEO_ID_1"
              >
                <div class="video-thumb">
                  <img
                    src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80"
                    alt="Iftar video"
                  />
                </div>

                <div class="gallery-overlay">
                  <h6>Iftar Programme Video</h6>
                </div>
              </div>

              <!-- VIDEO 2 -->
              <div
                class="gallery-item"
                data-type="video"
                data-category="tree-plantation"
                data-year="2024"
                data-video="https://www.youtube.com/embed/VIDEO_ID_2"
              >
                <div class="video-thumb">
                  <img
                    src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=900&q=80"
                    alt="Tree plantation video"
                  />
                </div>

                <div class="gallery-overlay">
                  <h6>Tree Plantation Programme</h6>
                </div>
              </div>

              <!-- NO DATA -->
              <div class="gallery-empty" id="galleryEmpty">
                <i class="bi bi-images"></i>
                <h5 class="mt-3">No Gallery Found</h5>
                <p class="mb-0">No items available for this selection.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- IMAGE / VIDEO MODAL -->
    <div class="modal fade" id="galleryModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0">
          <div class="modal-header border-0">
            <button
              type="button"
              class="btn-close btn-close-white"
              data-bs-dismiss="modal"
            ></button>
          </div>

          <div class="modal-body text-center pt-0" id="galleryModalBody"></div>
        </div>
      </div>
    </div>

<?php include('resources/footer.php'); ?>
