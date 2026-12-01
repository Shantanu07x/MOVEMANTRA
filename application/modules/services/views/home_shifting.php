<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Safe and Reliable Home Relocation Services',
    'bc_desc' => 'Professional, stress-free household shifting services with multi-layer protective packing, trained movers, and safe GPS-tracked doorstep transit across India.',
    'breadcrumbs' => [
        ['name' => 'Home Relocation']
    ]
]);
?>

<!-- Main Home Relocation Section -->
<section class="hmr-page-section">
    <div class="container">
        <div class="row g-4">
            
            <!-- Left Main Content Column -->
            <div class="col-lg-8">
                
                <!-- 1. Hero Intro Card -->
                <div class="srv-content-card">
                    <span class="hmr-badge">
                        <i class="bi bi-house-heart-fill"></i> Safe &amp; Reliable Home Relocation
                    </span>
                    <h2 class="hmr-title fs-2 mb-3">
                        Safe and Reliable Home Relocation Services for Every Type of Move
                    </h2>

                    <!-- Service Image Showcase Banner -->
                    <div class="srv-image-banner mb-4">
                        <div class="srv-image-wrapper">
                            <img src="<?= base_url('assets/images/services_modules/home_shifting1.jpg') ?>" 
                                 alt="Safe & Reliable Home Relocation Services - MoveMantra Packers and Movers" 
                                 class="srv-image-img"
                                 loading="lazy">
                            <div class="srv-image-overlay"></div>
                            
                            <!-- Floating Trust Badge -->
                            <div class="srv-image-badge">
                                <i class="bi bi-shield-fill-check"></i>
                                <span>100% Safe &amp; Insured Shifting</span>
                            </div>
                        </div>
                    </div>

                    <p>Moving into a new home is exciting, sure, but the actual shifting work wears you down fast. Furniture, kitchen items, clothes, appliances, electronics, fragile belongings - it all has to reach the new place in one piece, and doing that alone eats up days of planning and a ton of physical effort. That's where we come in.</p>
                    <p>We're <strong>MoveMantra Packers and Movers</strong>, and we handle home shifting for individuals and families moving within a city or clear across India. <b>Packing, loading, transportation, unloading, and final delivery</b> - we manage the important parts of your move so you don't have to.</p>
                    <p class="mb-0">We've been at this for over <?= $yearsExperience ?> years, worked with <?= $happyClients ?> happy customers, and we cover <?= $citiesCovered ?> cities. No two moves look the same to us. A small flat, a large family home, a long-distance relocation - each one gets its own kind of planning from our end. At <strong>MoveMantra Movers</strong>, we also offer 24/7 support, GPS live tracking, and a dedicated move manager so you're never left wondering what's happening with your stuff.</p>
                </div>

                <!-- 2. What's Included in Our Home Relocation Service -->
                <div class="srv-content-card">
                    <h3 class="fw-bold text-dark-navy mb-3">What's Included in Our Home Relocation Service?</h3>
                    <p class="mb-2">We can handle your full move or just step in for the parts you need help with:</p>
                    
                    <div class="srv-check-grid">
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Packing of household goods</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Careful handling of furniture and appliances</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Packing of fragile items and electronics</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Safe loading and unloading</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Transportation to the destination</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Doorstep delivery</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>100% safe and insured transit support</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-check2"></i></span>
                            <span>Tracking and regular movement updates</span>
                        </div>
                    </div>

                    <p class="mb-0 mt-3">Our goal's simple - at <strong>MoveMantra Packers</strong>, we want your belongings handled with care from the moment we pick them up until they land at your new home.</p>
                </div>

                <!-- 3. Careful Packing & Local/Long-Distance Sections -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">Careful Packing for a Safer Move</span>
                    <p>Packing might be the single most important part of any relocation, in our experience. Even a great vehicle can't protect items that weren't packed right beforehand, and different household items need different levels of care.</p>
                    <p class="mb-0">We use materials suited to furniture, glass, kitchen goods, electronics, and everything else you own. We prep large items before loading and pack delicate ones separately to cut down on damage risk. Our <?= $proMovers ?> trained logistics professionals at <strong>MoveMantra Packers &amp; Movers</strong> know how to handle different goods properly, especially the heavy or fragile stuff, through every stage - packing, lifting, loading, and unloading.</p>
                </div>

                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">Local and Long-Distance Home Shifting</span>
                    <p>Whether your new home's around the corner or in another state, <strong>movemantra</strong> plans for it carefully either way. We cover home relocations across <?= $statesCovered ?> states and <?= $citiesCovered ?> cities.</p>
                    <p class="mb-0">For local moves, we focus on getting things done smoothly within your planned window. Long-distance moves get extra attention on packing, vehicle planning, route management, and delivery coordination. Our weatherproof fleet plays a big part in keeping your goods safe during transit, and we keep you updated the whole way through GPS live tracking.</p>
                </div>

                <!-- 4. Why Choose Us for Home Relocation? -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-2">Why Choose MoveMantra for Home Relocation?</span>
                    <p class="mb-2">You're handing us things you use and value every day, and we don't take that lightly. Here's what you get when you work with us:</p>
                    
                    <div class="srv-check-grid">
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-shield-check"></i></span>
                            <span>IBA Approved and ISO 9001:2015 Certified</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-patch-check-fill"></i></span>
                            <span>GST registered company</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-calendar-check-fill"></i></span>
                            <span><?= $yearsExperience ?> years of industry experience</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-emoji-smile-fill"></i></span>
                            <span><?= $happyClients ?> happy customers</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-geo-alt-fill"></i></span>
                            <span><?= $citiesCovered ?> cities covered across India</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-map-fill"></i></span>
                            <span>Services in <?= $statesCovered ?> states</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-shield-fill-check"></i></span>
                            <span><?= $secureShifting ?> safe and insured transit</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-pin-map-fill"></i></span>
                            <span>GPS live tracking</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-truck-front-fill"></i></span>
                            <span>Weatherproof fleet</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-person-badge-fill"></i></span>
                            <span>Dedicated move manager</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-people-fill"></i></span>
                            <span>200+ trained logistics professionals</span>
                        </div>
                        <div class="srv-check-item">
                            <span class="srv-check-icon"><i class="bi bi-headset"></i></span>
                            <span>24/7 customer support</span>
                        </div>
                    </div>
                </div>

                <!-- 5. How Our Home Shifting Process Works -->
                <div class="srv-content-card">
                    <span class="fs-4 d-block fw-bold text-dark-navy mb-3">How Our Home Shifting Process Works</span>
                    
                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">01</span>
                        <p class="mb-0">Share your requirements with us - current location, destination, household items, preferred date. We build your plan around this.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">02</span>
                        <p class="mb-0">Packing and preparation - we pack your household goods carefully, using materials suited to each item.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">03</span>
                        <p class="mb-0">Safe loading - once packing's done, we load everything into the vehicle with proper handling.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">04</span>
                        <p class="mb-0">Transportation and tracking - we move your belongings toward the destination while keeping you updated through GPS tracking.</p>
                    </div>

                    <div class="srv-proc-card d-flex align-items-center gap-3 mb-0">
                        <span class="srv-proc-step-badge mb-0 flex-shrink-0">05</span>
                        <p class="mb-0">Unloading and delivery - we unload carefully and deliver everything to your new home.</p>
                    </div>
                </div>

                <!-- 6. Move to Your New Home with Confidence CTA -->
                <div class="chs-cta-card mt-0 mb-4">
                    <span class="fs-4 d-block fw-bold text-white mb-2">Move to Your New Home with Confidence</span>
                    <p class="chs-cta-desc mx-auto">
                        A home move doesn't have to be stressful when the right team's handling it. We know what we're doing, and between careful packing, safe transport, actual support when you need it, and a service network that spans the country, we make relocation genuinely easier for families.
                    </p>
                    <p class="text-white fw-bold mb-4">
                        Shifting a few items or your whole home - either way, we'll help you plan it out and see it through properly. Reach out to us for a shifting experience that's safe, organised, and something you can actually rely on.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                        <button type="button" class="abt-cta-btn-primary" data-bs-toggle="modal" data-bs-target="#qteModal">
                            <i class="bi bi-calculator-fill"></i> Get Free Home Quote
                        </button>
                        <a href="<?= $phonehtml ?>" class="abt-cta-btn-secondary">
                            <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Right Sidebar Column -->
            <?php $this->load->view('services/service_sidebar', ['active' => 'home-shifting']); ?>

        </div>
    </div>
</section>

