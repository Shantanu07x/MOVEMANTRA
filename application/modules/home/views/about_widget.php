<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
?>

<!-- ABOUT US WIDGET SECTION -->
<section class="about-widget-section py-5 position-relative overflow-hidden">
  <div class="container position-relative z-2">
    <div class="row align-items-center g-4 g-lg-5">

      <!-- Left Side Graphic Column -->
      <div class="col-lg-4 col-12">
        <div class="about-graphic-container position-relative text-center">
          
          <!-- Background Soft Cyan Circle -->
          <div class="about-bg-circle position-absolute rounded-circle"></div>

          <!-- World Map SVG Background -->
          <div class="about-map-bg position-absolute w-100 h-100 top-0 start-0 pointer-events-none">
            <svg width="100%" height="100%" viewBox="0 0 600 400" fill="none" xmlns="http://www.w3.org/2000/svg" opacity="0.3">
              <!-- World Map Shape -->
              <path d="M120 150 C140 120, 180 130, 200 160 C220 190, 250 170, 270 140 C290 110, 340 120, 360 150 C380 180, 420 160, 450 190 C480 220, 520 200, 540 240 L500 280 L100 280 Z" fill="#7dd3fc"/>
              <circle cx="90" cy="90" r="3" fill="#0284c7"/>
              <circle cx="110" cy="70" r="2.5" fill="#0284c7"/>
              <circle cx="130" cy="110" r="3" fill="#0284c7"/>
              <circle cx="70" cy="110" r="2" fill="#0284c7"/>
              <circle cx="90" cy="130" r="2.5" fill="#0284c7"/>
            </svg>
          </div>

          <!-- Video Showcase Embed -->
          <div class="about-video-wrapper position-relative z-2 mx-auto">
            <iframe 
              src="https://www.youtube.com/embed/iRk_GeDGlJc" 
              title="Household Shifting Made Easy with <?= htmlspecialchars($company3) ?>" 
              aria-label="Household Shifting Made Easy with <?= htmlspecialchars($company3) ?>"
              class="about-video-iframe"
              width="320"
              height="568"
              loading="lazy"
              referrerpolicy="strict-origin-when-cross-origin"
              frameborder="0" 
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
              allowfullscreen>
            </iframe>
          </div>
        </div>
      </div>

      <!-- Right Side Content Details -->
      <div class="col-lg-8 col-12">
        <div class="about-content-wrap">
          
          <!-- Subheading Eyebrow Tag -->
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="header-line left-line"></span>
            <span class="text-uppercase text-secondry section-tag-title">ABOUT US</span>
            <span class="header-line right-line"></span>
          </div>

          <!-- Main Title Heading -->
          <h2 class="fw-extrabold text-dark-navy fs-1 mb-3">
            Welcome to <span class="text-secondry">MoveMantra</span>
          </h2>

          <!-- Description Paragraph -->
          <p>
            Welcome to <strong>MoveMantra Packers and Movers</strong>, your go-to packers and movers who think that moving should be organized, not stressful. It could be a move of a home, a move to a new job or office, expansion of business or any other reason that brings you to <strong>MoveMantra Movers</strong>. But you need more than just a vehicle and some boxes; you need a moving company that understands the importance of your belongings.
          </p>

          <p>Having more than <?= $yearsExperience ?> years of experience, serving more than <?= $happyClients ?> clients in more than <?= $citiesCovered ?> cities, <strong>MoveMantra Packers</strong> helps individuals and businesses in their relocation process. Our services cover household shifting, office relocation, packing, car transportation, and much more relocation needs.</p>

          <p>So, looking for Packers and Movers? There is no need to waste your time comparing the different companies and guessing which one would really show up on the moving day.</p>

          <h3 class="fs-4 fw-bold text-dark-navy">About MoveMantra Packers &amp; Movers</h3>
          <p><strong>movemantra</strong> has been built based on a simple idea: moving should be easier for the customer. Years passed, and we saw all the problems that can arise in the process of relocating. Poor pricing strategy. Poor packing. Delays in transportation. Poor communication. Small mistakes can easily transform into major issues while you are relocating your entire household.</p>

          <p>Today, <strong>MoveMantra Movers</strong> is a reliable relocation company helping our customers across India. Our experience includes small 1BHK apartments, family and business relocations, and even vehicle transportation. We also gained experience in long-distance relocation.</p>

          <p>With <strong>MoveMantra</strong>, you get a skilled moving expert who knows that a good relocation is not only reaching the destination. It is also delivering your belongings there safely and informing you about the process.</p>

          <!-- CTA Button -->
          <div class="mt-3">
            <a href="<?= site_url('about-us') ?>" class="btn btn-hero-primary rounded-pill px-4 py-3 fw-bold d-inline-flex align-items-center gap-2 shadow-sm text-decoration-none">
              Know More About Us <i class="bi bi-arrow-right fs-6"></i>
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
