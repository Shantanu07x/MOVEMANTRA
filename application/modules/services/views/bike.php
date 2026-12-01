<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Scratch-Free & Doorstep Bike Transport',
    'bc_desc' => 'Safe, fully insured two-wheeler shipping across India with heavy corrugated box wrapping, wooden crating, and live GPS tracking.',
    'breadcrumbs' => [
        ['name' => 'Bike Transportation']
    ]
]);
?>

<!-- Main Bike Transportation Section -->
<section class="hmr-page-section">
    <div class="container">
        <div class="row g-4">
            
            <!-- Left Main Content Column -->
            <div class="col-lg-8">
                
                <!-- 1. Hero Intro Card & Categories -->
                <div class="srv-content-card">
                    <span class="hmr-badge">
                        <i class="bi bi-bicycle"></i> Two-Wheeler Relocation
                    </span>
                    <h2 class="hmr-title fs-2 mb-3">
                        Scratch-Free &amp; Doorstep Bike Transport With Heavy Corrugated Box
                    </h2>

                    <!-- Service Image Showcase Banner -->
                    <div class="srv-image-banner mb-4">
                        <div class="srv-image-wrapper">
                            <img src="<?= base_url('assets/images/services_modules/bike_carrier1.jpg') ?>" 
                                 alt="Scratch-Free & Doorstep Bike Transportation Services" 
                                 class="srv-image-img"
                                 loading="lazy">
                            <div class="srv-image-overlay"></div>
                            
                            <!-- Floating Trust Badge -->
                            <div class="srv-image-badge">
                                <i class="bi bi-shield-fill-check"></i>
                                <span>100% Scratch-Free Guarantee</span>
                            </div>
                        </div>
                    </div>

                    <p>
                        A commuter motorcycle, an electric scooter, a Royal Enfield bullet, a high-performance superbike - whatever you're moving, it needs multi-layer bubble padding, mirror dismantling, and heavy corrugated sheet packaging to arrive the way it left. At <strong>MoveMantra Packers</strong>, we handle safe, fully insured, doorstep bike relocation across <?= $citiesCovered ?> cities nationwide, and we back it with a guaranteed scratch-free arrival at rates that won't break the bank.
                    </p>
                    <p class="mb-0">
                        Multi-layer corrugated box packing, 100% transit damage insurance, live GPS consignment tracking, door-to-door pickup and unpacking - it's all part of the service.
                    </p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2 mt-4">Scooter &amp; Moped Shipping</span>
                    <p>Activa, Jupiter, Vespa, electric scooters - we transport them safely with fiber body protective wrapping and front wheel lock chocks.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">Commuter &amp; Executive Motorcycles</span>
                    <p>For 100cc to 200cc motorcycles, we handle complete packing and doorstep shipping, including mirror dismantling and silencer shielding.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">Cruiser &amp; Heavy Royal Enfield Moving</span>
                    <p>Royal Enfield Classic, Himalayan, Avenger, Java cruisers - these get reinforced heavy-vehicle transport secured with heavy-duty belts.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">Sports Bikes &amp; Electric (EV) Two-Wheelers</span>
                    <p class="mb-0">Kawasaki, Ducati, BMW superbikes, and Ola or Ather electric scooters get white-glove wooden crate packaging along with proper battery safety handling.</p>
                </div>

                <!-- 2. Our 4-Layer Bike Protection Protocol -->
                <div class="srv-content-card">
                    <h3 class="fw-bold text-dark-navy mb-3">Our 4-Layer Bike Protection Protocol</h3>
                    
                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">01</span>
                        <p class="mb-0">We begin with fuel draining and pre-inspection. The fuel tank gets safely drained down to minimal reserve levels for fire safety, and we document the bike's existing scratch status before anything else happens.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">02</span>
                        <p class="mb-0">From there, mirrors come off. Rear-view mirrors are unscrewed and packed separately, while handlebars, meters, and headlights get wrapped in thick bubble cushioning.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">03</span>
                        <p class="mb-0">Next is full-body wrapping - the petrol tank, side panels, exhaust pipe, and mudguards all get enclosed in heavy-duty 5-ply corrugated cardboard sheets.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3 mb-0">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">04</span>
                        <p class="mb-0">Finally, the bike goes onto a specialized container truck, gets positioned upright, and is secured with nylon ratchet tie-down straps for the journey ahead.</p>
                    </div>
                </div>

                <!-- 3. How Your Bike Relocation Works -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">How Your Bike Relocation Works</span>
                    <p>Pick a convenient pickup date and doorstep location, and our <strong>MoveMantra Movers</strong> team takes it from there. Before loading, we verify your RC copy and ID proof and note the bike's condition. Then comes the 4-layer wrapping - bubble wrap, corrugated sheets, and foam taping, all applied properly.</p>
                    <p class="mb-0">Once wrapped, the bike goes into the container truck upright and gets belt-anchored for a secure ride. It arrives at our destination branch and gets prepared for final delivery, then reaches you at your doorstep - unpacked, mirrors reattached, and handed over ready to ride.</p>
                </div>

                <!-- 4. Trust & Security -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">Why Trust MoveMantra Packers &amp; Movers?</span>
                    <p class="mb-0">At <strong>movemantra</strong>, we carry full transit insurance, so you're covered no matter what happens along the way. What we quote at the pre-move survey is what you pay - no hidden fees creeping in later. A dedicated move coordinator's just a call or WhatsApp message away around the clock, and your bike stays in safe hands with <strong>MoveMantra</strong> from pickup to delivery. We show up when we say we will, keep pricing reasonable without cutting corners, and handle pickup and delivery without the usual hassle.</p>
                </div>

                <!-- 5. CTA Banner -->
                <div class="chs-cta-card mt-0 mb-4">
                    <span class="fs-4 d-block fw-bold text-white mb-2">Want to Transport Your Bike Safely?</span>
                    <p class="chs-cta-desc mx-auto mb-4">
                        Get an instant quote for doorstep bike shipping with guaranteed scratch-free 4-layer packaging.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <button type="button" class="abt-cta-btn-primary" data-bs-toggle="modal" data-bs-target="#qteModal">
                            <i class="bi bi-calculator-fill"></i> Get Instant Bike Quote
                        </button>
                        <a href="<?= $phonehtml ?>" class="abt-cta-btn-secondary">
                            <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Sidebar Column -->
            <?php $this->load->view('services/service_sidebar', ['active' => 'bike-transportation']); ?>

        </div>
    </div>
</section>