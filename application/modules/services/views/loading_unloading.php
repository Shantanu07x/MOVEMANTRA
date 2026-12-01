<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Safe & Damage-Free Loading & Unloading',
    'bc_desc' => 'Trained handling staff, modern hydraulic ramps, heavy equipment trolleys, and zero-damage goods handling across India.',
    'breadcrumbs' => [
        ['name' => 'Loading & Unloading']
    ]
]);
?>

<!-- Main Loading & Unloading Section -->
<section class="hmr-page-section">
    <div class="container">
        <div class="row g-4">
            
            <!-- Left Main Content Column -->
            <div class="col-lg-8">
                
                <!-- 1. Hero Intro Card & Categories -->
                <div class="srv-content-card">
                    <span class="hmr-badge">
                        <i class="bi bi-truck-flatbed"></i> Goods Handling Specialists
                    </span>
                    <h2 class="hmr-title fs-2 mb-3">
                        Safe &amp; Damage-Free Loading &amp; Unloading Using Modern Hydraulic Ramps, Heavy Equipment Trolleys
                    </h2>

                    <!-- Service Image Showcase Banner -->
                    <div class="srv-image-banner mb-4">
                        <div class="srv-image-wrapper">
                            <img src="<?= base_url('assets/images/services_modules/loading_unloading1.jpg') ?>" 
                                 alt="Safe & Damage-Free Loading & Unloading Services" 
                                 class="srv-image-img"
                                 loading="lazy">
                            <div class="srv-image-overlay"></div>
                            
                            <!-- Floating Trust Badge -->
                            <div class="srv-image-badge">
                                <i class="bi bi-shield-fill-check"></i>
                                <span>Zero-Damage Heavy Lifting</span>
                            </div>
                        </div>
                    </div>

                    <p>
                        Think about it - a heavy wooden wardrobe, a double-door refrigerator, and a delicate glass showcase all need completely different handling. You can't move them the same way and expect a good outcome. That's why getting any of them out the door safely comes down to trained handlers working with hydraulic lift ramps, ergonomic moving belts, and heavy-duty hand trolleys, built specifically for jobs like this. At <strong>MoveMantra Movers</strong>, our loading and unloading staff is insured and professional, working across <?= $citiesCovered ?> cities nationwide.
                    </p>
                    <p class="mb-0">
                        Our crews are trained and verified. We bring hydraulic lifts and ramps to every job, handle high-rise staircases without a second thought, and stack loads so there's zero scratching in transit.
                    </p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2 mt-4">Household Goods Loading</span>
                    <p>Sofas, beds, dining tables, TVs, heavy appliances - we handle all of it gently with padded lifting straps that keep your walls scratch-free too.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">High-Rise Building Handling</span>
                    <p>No service lift? Not a problem. We do specialized staircase carrying, elevator protection padding, and crane lifting for apartments that need it.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">Commercial Container Stacking</span>
                    <p>Loading a 14ft, 17ft, 20ft, or 32ft container truck isn't just about cramming things in - we distribute weight systematically so nothing shifts once the truck's moving.</p>

                    <span class="fs-5 d-block fw-bold text-dark-navy mb-2">Heavy Equipment &amp; Safe Rigging</span>
                    <p class="mb-0">Iron safes, marble slabs, industrial machinery, commercial gym equipment - our professional rigging setup is built for the stuff regular movers won't touch.</p>
                </div>

                <!-- 2. Our 4-Stage Professional Handling Protocol -->
                <div class="srv-content-card">
                    <h3 class="fw-bold text-dark-navy mb-3">Our 4-Stage Professional Handling Protocol</h3>
                    
                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">01</span>
                        <p class="mb-0">Before anyone lifts anything, our handlers walk the space - measuring doorway widths, staircase turns, and elevator limits so nothing gets stuck or scraped mid-move.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">02</span>
                        <p class="mb-0">Narrow stair corners and elevator walls then get protective foam guards, since a scuffed wall is the last thing anyone wants at either end of a move.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">03</span>
                        <p class="mb-0">Heavy furniture comes out next, carried using two-person ergonomic shoulder harnesses paired with rubber-wheeled hand trolleys, cutting down on strain and slip-ups alike.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3 mb-0">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">04</span>
                        <p class="mb-0">Last comes the loading itself - heavy items go at the bottom, lighter boxes stack on top, and everything gets anchored tightly with rope belts so the load holds together for the ride.</p>
                    </div>
                </div>

                <!-- 3. How Our Loading & Unloading Operates -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">How Our Loading &amp; Unloading Operates</span>
                    <p>Our uniformed <strong>MoveMantra Packers</strong> handling crew shows up at the scheduled time, ready to go. Before anything's touched, doorways and floor paths get padded to prevent scrapes along the way. Heavy items are then carried out using our ergonomic lifting belts and loaded into the container truck with optimized stacking and belt locks holding everything in place.</p>
                    <p class="mb-0">At the other end, we unload carefully using hydraulic ramps, and every single piece goes into the room it's meant for, exactly as instructed.</p>
                </div>

                <!-- 4. Trust Built Into Every Job -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">Why Trust MoveMantra Packers &amp; Movers?</span>
                    <p class="mb-0">At <strong>movemantra</strong>, every job comes with full transit insurance behind it, so nothing's left to chance. The number we quote during your pre-move survey doesn't move later - no last-minute add-ons. With <strong>MoveMantra</strong>, you'll have a dedicated move coordinator reachable by phone or WhatsApp whenever you need them, and punctuality isn't negotiable for us - we show up when we say we will. Pricing stays fair without cutting corners on the actual work, and pickup or delivery never turns into a hassle on your end.</p>
                </div>

                <!-- 5. CTA Banner -->
                <div class="chs-cta-card mt-0 mb-4">
                    <span class="fs-4 d-block fw-bold text-white mb-2">Need Heavy Loading &amp; Unloading Help?</span>
                    <p class="chs-cta-desc mx-auto mb-4">
                        Hire our trained, insured loading and unloading staff equipped with modern lifting tools.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <button type="button" class="abt-cta-btn-primary" data-bs-toggle="modal" data-bs-target="#qteModal">
                            <i class="bi bi-calculator-fill"></i> Get Instant Labor Quote
                        </button>
                        <a href="<?= $phonehtml ?>" class="abt-cta-btn-secondary">
                            <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Sidebar Column -->
            <?php $this->load->view('services/service_sidebar', ['active' => 'loading-unloading']); ?>

        </div>
    </div>
</section>
