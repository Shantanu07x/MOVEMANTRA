<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Frequently Asked Questions (FAQs)',
    'bc_desc' => 'Find answers to common questions about home shifting, packing services, charges, vehicle transportation, and relocation services.',
    'breadcrumbs' => [
        ['name' => 'Frequently Asked Questions']
    ]
]);
?>

<!-- Main FAQs Section -->
<section class="faq-page-section">
    <div class="container">
        
        <!-- Hero Introduction Card -->
        <div class="faq-hero-card mb-5">
            <span class="chs-badge">
                <i class="bi bi-question-circle-fill"></i> Help &amp; Support Hub
            </span>
            <h1 class="chs-title">
                Frequently Asked <span class="chs-gradient-text">Questions</span>
            </h1>
            <p class="chs-subtitle">
                Find clear and detailed answers to the most common questions about relocation, shifting charges, timelines, packing, and moving services with <strong>MoveMantra Packers and Movers</strong>.
            </p>
        </div>

        <!-- FAQ Accordion List -->
        <div class="faq-accordion mb-5" id="faqPageAccordion">

            <!-- FAQ Item 1 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-1" aria-expanded="true">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-currency-rupee"></i></span>
                        What is the rate of Packers and Movers for home shifting?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-1" class="collapse show" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        The fee will depend on the size of the home, quantity of items, distance of shifting, packing requirements, manpower, floor accessibility and mode of transportation. To get an appropriate estimate of the fee, give your moving details to <strong>MoveMantra</strong> and get your personalized quotation.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-2" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-clock-history"></i></span>
                        How many days take to move household items from one city to another?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-2" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        The time period depends on the distance, route, volume of goods and transportation plan. Local shifting might take a day while intercity shifting requires some time. <strong>MoveMantra Movers</strong> can offer you an estimation of the time period of shifting based on your route.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-3" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-box-seam"></i></span>
                        Is packing included in Packers and Movers services?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-3" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        The packing depends on the kind of service package you want. <strong>MoveMantra Packers</strong> provides Packing and Moving Service for customers who are looking for professional assistance for packing household or office items for transportation.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-4" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-card-checklist"></i></span>
                        What are the factors considered for Packers and Movers Charges?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-4" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        The moving charges are based on distance, volume of goods, packing need, labor, transport vehicle and extra services needed. Floor level, access and shifting date may also affect your charges. The floor level, accessibility and date of shifting might also influence your quotation.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-5" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-truck"></i></span>
                        Do Packers and Movers transport cars or bikes?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-5" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        Yes. <strong>MoveMantra Packers &amp; Movers</strong> provides services for Car Transportation and Bike Transportation to the customers who relocate their vehicles. You can discuss the transportation requirement with our team depending on the type, pickup point and destination of the vehicle.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-6" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-calendar-check"></i></span>
                        How early should I book Packers and Movers?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-6" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        It is recommended to book in advance especially when you have a specific shifting date. Weekends and month end dates are the peak days for shifting services. Booking in advance will help you to choose your desired date and arrange Shifting Services.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-7" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-house-check"></i></span>
                        How to prepare my home before Packers and Movers come?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-7" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        Sort out things which you don't need and keep important documents and valuables separately. Make sure that the moving team has access to the goods that will be shifted. You can verify inventory, pickup address, destination address and shifting date before the arrival of the team.
                    </div>
                </div>
            </div>

            <!-- FAQ Item 8 -->
            <div class="faq-item faq-q-item">
                <button class="faq-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-ans-8" aria-expanded="false">
                    <span class="faq-btn-text">
                        <span class="faq-q-icon"><i class="bi bi-shield-check"></i></span>
                        How to choose reliable Packers and Movers for my relocation?
                    </span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </button>
                <div id="faq-ans-8" class="collapse" data-bs-parent="#faqPageAccordion">
                    <div class="faq-body">
                        At <strong>movemantra</strong>, we believe it is best to choose a moving company offering quotation details, providing proper explanation of the services, having an established service network and communicating during the entire process of relocation. Consider not just the lowest quotation but also the quality and reliability of services offered.
                    </div>
                </div>
            </div>

        </div>

        <!-- Still Have Questions Card -->
        <div class="faq-help-card">
            <div class="faq-help-icon"><i class="bi bi-headset"></i></div>
            <h3 class="chs-title fs-3 mb-2">Still Have Unanswered Questions?</h3>
            <p class="chs-subtitle mx-auto mb-4">
                Can't find the answer you're looking for? Please contact our friendly customer support team for personalized assistance.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                <a href="<?= $phonehtml ?>" class="cnt-branch-btn text-center justify-content-center">
                    <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
                </a>
                <button type="button" class="abt-cta-btn-primary" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <i class="bi bi-calculator-fill"></i> Get Instant Quote
                </button>
            </div>
        </div>

    </div>
</section>