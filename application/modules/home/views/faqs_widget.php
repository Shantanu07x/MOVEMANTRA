<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

$company_name = !empty($company3) ? $company3 : 'MoveMantra Packers and Movers';
$company_phone = !empty($phone) ? $phone : '+91XXXXXXXXXX';

$faqs = [
    [
        'question' => 'What services does MoveMantra Packers and Movers provide?',
        'answer' => 'MoveMantra offers complete household relocation, corporate office shifting, multi-layer packing and unpacking, enclosed car transportation, doorstep bike transport, and loading-unloading services across India.'
    ],
    [
        'question' => 'Do MoveMantra Movers operate all across India?',
        'answer' => 'Yes. MoveMantra Packers operates across 500+ cities with verified local support teams, containerized vehicle fleets, and 24/7 shipment assistance.'
    ],
    [
        'question' => 'How can I get an instant moving quote from MoveMantra?',
        'answer' => 'Simply share your pickup city, destination, inventory size, and planned moving date. Our MoveMantra Packers & Movers team will provide a transparent, fixed-price quotation with zero hidden fees.'
    ],
    [
        'question' => 'Can I hire movemantra for a local house shifting?',
        'answer' => 'Yes! Local MoveMantra Movers specialize in same-day 1BHK, 2BHK, 3BHK, and villa moves with professional packing, rapid loading, and safe doorstep delivery.'
    ],
    [
        'question' => 'Does MoveMantra Packers & Movers provide commercial office shifting?',
        'answer' => 'Yes. We provide zero-downtime office relocation with anti-static IT server crating, modular furniture dismantling, color-coded tagging, and weekend shifting schedules.'
    ],
    [
        'question' => 'How early should I book my move with MoveMantra?',
        'answer' => 'We recommend booking 2 to 4 days in advance, especially for weekend or month-end shifting dates, to secure your preferred vehicle and dedicated packing crew.'
    ],
    [
        'question' => 'Ready to Move with MoveMantra Packers and Movers?',
        'answer' => 'Contact our 24/7 hotline at ' . $company_phone . ', chat on WhatsApp, or request an instant free quote through our online form today.'
    ],
];
?>

<!-- FAQS WIDGET SECTION -->
<section class="faq-widget-section py-5 position-relative overflow-hidden">
  <div class="container position-relative z-2">
    
    <!-- Section Header -->
    <div class="text-center mb-5">
      <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
        <span class="header-line left-line"></span>
        <span class="text-uppercase text-secondry section-tag-title">FAQS</span>
        <span class="header-line right-line"></span>
      </div>
      <h3 class="fw-extrabold text-dark-navy display-6 mb-0">
        Frequently Asked Questions
      </h3>
    </div>

    <!-- 3D Graphic + Accordion Layout (Full Width) -->
    <div class="row align-items-center g-4 justify-content-center">
      
      <!-- 3D Box & Question Mark Illustration -->
      <div class="col-lg-3 col-md-4 col-12 text-center mb-3 mb-md-0">
        <div class="faq-3d-graphic position-relative d-inline-block">
          <img src="<?= base_url('assets/images/home_modules/faqs_question.png') ?>" alt="Moving FAQs Help" class="img-fluid custom-faq-img">
        </div>
      </div>

      <!-- Accordion List -->
      <div class="col-lg-8 col-md-8 col-12">
        <div class="accordion accordion-flush custom-faq-accordion" id="faqAccordion">
          <?php foreach ($faqs as $index => $faq): 
            $isOpen = ($index === 0);
          ?>
            <div class="accordion-item bg-white border rounded-3 mb-3 overflow-hidden shadow-2xs">
              <span class="accordion-header" id="heading-<?= $index ?>">
                <button class="accordion-button <?= $isOpen ? '' : 'collapsed' ?> fw-bold text-dark-navy fs-6 py-3 px-4" 
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#collapse-<?= $index ?>" 
                        aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" 
                        aria-controls="collapse-<?= $index ?>">
                  <?= htmlspecialchars($faq['question']) ?>
                </button>
              </span>
              <div id="collapse-<?= $index ?>" 
                   class="accordion-collapse collapse <?= $isOpen ? 'show' : '' ?>" 
                   aria-labelledby="heading-<?= $index ?>" 
                   data-bs-parent="#faqAccordion">
                <div class="accordion-body text-secondary small lh-base py-3 px-4">
                  <?= htmlspecialchars($faq['answer']) ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>
