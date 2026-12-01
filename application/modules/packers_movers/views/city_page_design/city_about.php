<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
include 'city_content.php';
?>


<!-- ABOUT CITY RELOCATION SECTION -->
<section class="pm-city-about-section py-5">
  <div class="container">
    
    <!-- Main About Card Box -->
    <div class="pm-about-main-card mb-5">
      <div class="row align-items-center">
        
        <!-- LEFT COLUMN: ABOUT CONTENT -->
        <div class="col-lg-6">
          <div class="pm-about-content-wrap">
            
            <!-- Eyebrow Pill Tag -->
            <div class="pm-about-eyebrow d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3">
              <i class="bi bi-award-fill fs-6"></i>
              <span class="text-uppercase fw-extrabold">Top-Rated Relocation Experts</span>
            </div>

            <?= $htmlcontent ?>
            <!-- CTA Action Buttons -->
            <div class="d-flex align-items-center gap-2 gap-md-3 pt-2 pm-about-cta-buttons">
              <button type="button" class="btn btn-pm-about-primary rounded-pill fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#qteModal">
                Get Instant Quote <i class="bi bi-arrow-right"></i>
              </button>
              <a href="<?= $phonehtml?>" class="btn btn-pm-about-outline rounded-pill fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                <i class="bi bi-telephone-fill"></i> Call Now
              </a>
            </div>

          </div>
        </div>

        <!-- RIGHT COLUMN: 3 DISTINCT DESIGN IMAGE BOXES -->
        <div class="col-lg-6">
          <div class="pm-about-img-grid-container position-relative">
            
            <!-- Decorative Backing Gradient Orbs & Rings -->
            <div class="pm-about-img-glow"></div>
            <div class="pm-about-img-dots"></div>

            <div class="row align-items-center">
              <!-- Main Featured Image Box 1 (Left / Large) -->
              <div class="col-7">
                <div class="pm-about-img-box pm-img-box-main shadow-lg rounded-4 overflow-hidden border">
                  <img src="<?= base_url('assets/images/services_modules/household_shifting.jpg') ?>" alt="Household Relocation in <?= $city ?>" class="img-fluid w-100 pm-grid-img" loading="lazy">
                </div>
              </div>

              <!-- Right Column: 2 Stacked Image Boxes -->
              <div class="col-5 d-flex flex-column gap-3">
                <!-- Image Box 2: Safe Packing -->
                <div class="pm-about-img-box pm-img-box-sub shadow-md rounded-4 overflow-hidden border">
                  <img src="<?= base_url('assets/images/services_modules/packing_unpacking.jpg') ?>" alt="Packing Service in <?= $city ?>" class="img-fluid w-100 pm-grid-img" loading="lazy">
                </div>

                <!-- Image Box 3: Loading & Transport -->
                <div class="pm-about-img-box pm-img-box-sub shadow-md rounded-4 overflow-hidden border">
                  <img src="<?= base_url('assets/images/services_modules/loading_unloading.jpg') ?>" alt="Transport Service in <?= $city ?>" class="img-fluid w-100 pm-grid-img" loading="lazy">
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- City Map Section (col-lg-6 Content & col-lg-6 Map) -->
    <div class="pm-city-map-card mb-5">
      <div class="row align-items-center">
        
        <!-- LEFT COLUMN: CONTENT (col-lg-6) -->
        <div class="col-lg-6">
          <div class="pm-map-content">
            
            <!-- Eyebrow Tag -->
            <div class="pm-map-eyebrow d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3">
              <i class="bi bi-geo-alt-fill text-secondry"></i>
              <span class="text-uppercase fw-extrabold">Service Coverage Area</span>
            </div>

            <?= $htmlcontent1 ?>

          </div>
        </div>

        <!-- RIGHT COLUMN: MAP (col-lg-6) -->
        <div class="col-lg-6">
          <div class="pm-city-map-wrapper rounded-4 overflow-hidden border shadow-lg">
            <?php include 'city_map.php'; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- Why Experienced Movers Card Box ($htmlcontent2) -->
    <div class="pm-city-content-card mb-5">
      <?= $htmlcontent2 ?>
    </div>

    <!-- Relocation Process Section -->
    <?php include 'city_process.php'; ?>

    <!-- Pricing & Rates Tables Section -->
    <?php include 'city_tables.php'; ?>
    <div class="pm-city-content-card mb-5">
      <?= $htmlcontent3 ?>
    </div>

    <!-- Customer Reviews Section -->
    <?php include 'city_reviews.php'; ?>

    <!-- FAQ Accordion Section -->
    <?php include 'city_faq.php'; ?>

  </div>
</section>
