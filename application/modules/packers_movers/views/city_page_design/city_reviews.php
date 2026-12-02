<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<!-- REVIEWS & CUSTOMER EXPERIENCES SECTION -->
<div class="pm-city-reviews-card-v2 mb-5">
  
  <!-- Header Bar -->
  <div class="row align-items-center mb-4">
    <div class="col-md-7">
      <div class="pm-rev-eyebrow d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-2">
        <i class="bi bi-chat-heart-fill text-secondry"></i>
        <span class="text-uppercase fw-extrabold">CUSTOMER REVIEWS</span>
      </div>
      <h3 class="pm-rev-title fw-extrabold mb-1">
        Feedback of <span class="pm-about-accent">MoveMantra's Customers</span>
      </h3>
      <p class="text-secondary small mb-0">What clients in <?= $city ?> say about our shifting and moving services.</p>
    </div>

    <!-- Rating Summary Box (Right) -->
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
      <div class="pm-rev-summary-box-v2 d-inline-flex align-items-center gap-3 p-3 rounded-4 bg-white border shadow-sm">
        <div class="pm-rev-summary-icon rounded-circle d-flex align-items-center justify-content-center text-white">
          <i class="bi bi-star-fill fs-5 text-warning"></i>
        </div>
        <div class="text-start">
          <div class="d-flex align-items-center gap-2">
            <span class="fw-extrabold text-dark-navy fs-5">4.9 / 5</span>
            <div class="text-warning extra-small">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
          </div>
          <small class="d-block text-muted fw-semibold extra-small">Verified Ratings in <?= $city ?></small>
        </div>
      </div>
    </div>
  </div>

  <!-- Review Cards Grid -->
 <div class="row g-4 mb-4">

    <!-- Review Card 1 -->
    <div class="col-lg-4 col-md-6">
      <div class="pm-rev-card-v2 rounded-4 p-4 border h-100 bg-white shadow-sm position-relative d-flex flex-column justify-content-between">

        <!-- Top Row: Customer Info & Rating -->
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center gap-3">
            <div class="pm-rev-avatar-v2 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm">
              RS
            </div>
            <div>
              <span class="mb-0 fw-extrabold text-dark-navy fs-6">Rahul Sharma</span>
              <small class="text-muted extra-small d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt-fill text-primary"></i>
                <span class="text-bg-primary rounded-pill px-2 py-1"><?= $city ?></span>
              </small>
            </div>
          </div>

          <div class="pm-rev-rating-pill d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill">
            <i class="bi bi-star-fill text-warning extra-small"></i>
            <span class="fw-extrabold text-dark-navy extra-small">5.0</span>
          </div>
        </div>

        <!-- Speech Bubble Quote Box -->
        <div class="pm-rev-bubble p-3 rounded-4 bg-light border position-relative flex-grow-1 d-flex flex-column justify-content-between">
          <p class="pm-rev-text-v2 mb-3 text-secondary">
            "The team arrived in time and handled our household items with great care. The packing was fine and the move was carried out without unnecessary delays."
          </p>

          <div class="d-flex align-items-center justify-content-between pt-2 border-top extra-small">
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-house-door-fill me-1"></i> Home Shifting
            </span>
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-check-circle-fill me-1"></i> <?= $city ?>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Review Card 2 -->
    <div class="col-lg-4 col-md-6">
      <div class="pm-rev-card-v2 rounded-4 p-4 border h-100 bg-white shadow-sm position-relative d-flex flex-column justify-content-between">

        <!-- Top Row: Customer Info & Rating -->
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center gap-3">
            <div class="pm-rev-avatar-v2 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm">
              NV
            </div>
            <div>
              <span class="mb-0 fw-extrabold text-dark-navy fs-6">Neha Verma</span>
              <small class="text-muted extra-small d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt-fill text-primary"></i>
                <span class="text-bg-primary rounded-pill px-2 py-1"><?= $city ?></span>
              </small>
            </div>
          </div>

          <div class="pm-rev-rating-pill d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill">
            <i class="bi bi-star-fill text-warning extra-small"></i>
            <span class="fw-extrabold text-dark-navy extra-small">5.0</span>
          </div>
        </div>

        <!-- Speech Bubble Quote Box -->
        <div class="pm-rev-bubble p-3 rounded-4 bg-light border position-relative flex-grow-1 d-flex flex-column justify-content-between">
          <p class="pm-rev-text-v2 mb-3 text-secondary">
            "Shifting of our 2BHK within <?= $city ?>. I was mainly concerned about the TV and glass items. The staff packed them properly and explained everything."
          </p>

          <div class="d-flex align-items-center justify-content-between pt-2 border-top extra-small">
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-box-seam-fill me-1"></i> 2BHK Shifting
            </span>
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-check-circle-fill me-1"></i> <?= $city ?>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Review Card 3 -->
    <div class="col-lg-4 col-md-12">
      <div class="pm-rev-card-v2 rounded-4 p-4 border h-100 bg-white shadow-sm position-relative d-flex flex-column justify-content-between">

        <!-- Top Row: Customer Info & Rating -->
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="d-flex align-items-center gap-3">
            <div class="pm-rev-avatar-v2 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm">
              AK
            </div>
            <div>
              <span class="mb-0 fw-extrabold text-dark-navy fs-6">Amit Kumar</span>
              <small class="text-muted extra-small d-flex align-items-center gap-1">
                <i class="bi bi-geo-alt-fill text-primary"></i>
                <span class="text-bg-primary rounded-pill px-2 py-1"><?= $city ?></span>
              </small>
            </div>
          </div>

          <div class="pm-rev-rating-pill d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill">
            <i class="bi bi-star-fill text-warning extra-small"></i>
            <span class="fw-extrabold text-dark-navy extra-small">5.0</span>
          </div>
        </div>

        <!-- Speech Bubble Quote Box -->
        <div class="pm-rev-bubble p-3 rounded-4 bg-light border position-relative flex-grow-1 d-flex flex-column justify-content-between">
          <p class="pm-rev-text-v2 mb-3 text-secondary">
            "Good experience overall. The workers were polite and didn't leave us guessing about the loading and unloading process."
          </p>

          <div class="d-flex align-items-center justify-content-between pt-2 border-top extra-small">
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-truck me-1"></i> Relocation Service
            </span>
            <span class="text-bg-primary rounded-pill px-2 py-1">
              <i class="bi bi-check-circle-fill me-1"></i> <?= $city ?>
            </span>
          </div>
        </div>
      </div>
    </div>

</div>

  <!-- Disclaimer / Illustrative Note -->
  <div class="p-3 rounded-3 bg-light border text-center">
    <p class="small text-muted mb-0">
      <i class="bi bi-info-circle me-1 text-secondry"></i> These testimonials are illustrative examples and should be replaced with verified MoveMantra customer feedback before publishing.
    </p>
  </div>

</div>