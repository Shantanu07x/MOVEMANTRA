<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); 

$CI = &get_instance();
if (isset($CI->session)) {
    $flash_success = $CI->session->flashdata('success');
    $flash_error = $CI->session->flashdata('error');
} else {
    $flash_success = null;
    $flash_error = null;
}

if (!isset($db_reviews) || empty($db_reviews)) {
    try {
        @$CI->load->database();
        if (isset($CI->db) && is_object($CI->db) && @$CI->db->table_exists('reviews')) {
            $CI->db->order_by('r_id', 'desc');
            $CI->db->where('status', 1);
            $db_reviews = $CI->db->get('reviews');
        }
    } catch (Throwable $e) {
        $db_reviews = null;
    }
}
?>

<!-- Breadcrumbs Section -->
<?php $this->load->view('about/dynamic_breadcrumbs', [
    'bc_h1' => 'Customer Testimonials',
    'bc_desc' => 'Read real stories and feedback from delighted home owners, corporate clients, and vehicle owners who experienced hassle-free shifting.',
    'breadcrumbs' => [
        ['name' => 'Testimonials']
    ]
]);
?>

<!-- Main Testimonials Section -->
<section class="tst-page-section">
    <div class="container">
        
        <!-- Flash Alerts -->
        <?php if (!empty($flash_success)): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($flash_success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash_error)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($flash_error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Hero Overall Rating Summary Card -->
        <div class="tst-hero-card mb-5">
            <span class="tst-badge">
                <i class="bi bi-star-fill"></i> Verified Customer Feedback
            </span>
            <h1 class="chs-title">
                Customer <span class="chs-gradient-text">Testimonials</span>
            </h1>
            <p class="chs-subtitle">
                Discover why over <strong><?= $happyClients ?></strong> households and corporate enterprises across India trust <strong>MoveMantra Packers and Movers</strong> for safe, on-time, and zero-damage relocations.
            </p>

            <!-- Overall Rating Bar -->
            <div class="tst-rating-bar">
                <div class="tst-rating-item">
                    <span class="tst-score">4.9</span>
                    <div>
                        <div class="tst-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <span class="tst-rating-label">Overall Star Rating</span>
                    </div>
                </div>

                <div class="tst-rating-item">
                    <span class="tst-score"><?= $happyClients ?></span>
                    <span class="tst-rating-label">Verified Moves</span>
                </div>

                <div class="tst-rating-item">
                    <span class="tst-score"><?= $satisfactionRate ?></span>
                    <span class="tst-rating-label">Satisfaction Rate</span>
                </div>

                <div class="ms-md-auto mt-2 mt-md-0">
                    <button type="button" class="tst-write-review-btn" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        <i class="bi bi-pencil-square"></i> Write A Review
                    </button>
                </div>
            </div>
        </div>

        <!-- Testimonials Cards Grid -->
        <div class="row g-4 mb-5">
            
            <?php if (isset($db_reviews) && is_object($db_reviews) && method_exists($db_reviews, 'num_rows') && $db_reviews->num_rows() > 0): ?>
                <?php foreach ($db_reviews->result() as $rev): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="tst-card">
                            <div class="tst-card-top">
                                <div class="tst-card-header">
                                    <span class="tst-tag">Verified Customer Review</span>
                                    <div class="tst-stars">
                                        <?php 
                                        $num_stars = !empty($rev->stars) ? (int)$rev->stars : 5;
                                        for ($s = 1; $s <= 5; $s++) {
                                            echo ($s <= $num_stars) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <p class="tst-text">
                                    "<?= htmlspecialchars($rev->r_desc) ?>"
                                </p>
                                <div class="tst-route-badge">
                                    <i class="bi bi-geo-alt-fill text-primary-light"></i> <?= !empty($rev->r_title) ? htmlspecialchars($rev->r_title) : 'Verified Location' ?>
                                </div>

                                <?php if (!empty($rev->r_img)): ?>
                                    <div class="d-flex gap-2 mt-2">
                                        <?php 
                                        $imgs = explode(',', $rev->r_img);
                                        foreach ($imgs as $img_path):
                                            if (!empty(trim($img_path))):
                                        ?>
                                            <a href="<?= base_url(trim($img_path)) ?>" target="_blank">
                                                <img src="<?= base_url(trim($img_path)) ?>" alt="Customer review photo" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                            </a>
                                        <?php 
                                            endif;
                                        endforeach; 
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="tst-author-row">
                                <div class="tst-avatar"><?= strtoupper(substr($rev->name, 0, 1)) ?></div>
                                <div>
                                    <h5 class="tst-author-name"><?= htmlspecialchars($rev->name) ?></h5>
                                    <span class="tst-author-location"><?= !empty($rev->r_title) ? htmlspecialchars($rev->r_title) : 'Verified Client' ?> • <?= !empty($rev->posted_date) ? date('M Y', strtotime($rev->posted_date)) : 'Recent' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Card 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">Moving Our Entire Family Seemed More Organized</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “We were moving our entire family from one home to another, and we had to pack and transport lots of furniture, home appliances, kitchenware and several other fragile items. All I was worried about was how to pack and manage the transportation of the stuff. The <strong>MoveMantra Packers</strong> guys helped us organize the packing and take care of the heavier items. They also kept us updated about the move, making us feel comfortable. The day, which we feared would be full of stress, passed smoothly.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Pune
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">R</div>
                        <div>
                            <h5 class="tst-author-name">Rohit Sharma</h5>
                            <span class="tst-author-location">Pune</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">They Understood Our Relocation Timeline</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “Our office relocation was planned in such a manner that we didn't want any disruption in our daily operations because of it. The team from <strong>MoveMantra Movers</strong> helped us in coordinating the packing, loading and transportation of the items according to our schedule. The team members were prompt and responsible; we always knew where we were in the entire process.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Bengaluru
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">N</div>
                        <div>
                            <h5 class="tst-author-name">Neha Mehta</h5>
                            <span class="tst-author-location">Bengaluru</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">The Car Was Transported Successfully</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “I had to move to another city and transport my personal vehicle with me. Since it was my first experience with car transportation services, I had a number of questions. The <strong>MoveMantra</strong> team explained everything to us before the move and coordinated the transportation. It was nice to have a single point of contact during the whole procedure, and the vehicle was transported successfully.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Delhi
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">A</div>
                        <div>
                            <h5 class="tst-author-name">Amit Verma</h5>
                            <span class="tst-author-location">Delhi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">Professional Packing Service Saved Several Days</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “We had lots of household items to transport, including several delicate ones, which needed special packaging. Doing it by ourselves would have taken several days; that is why we decided to employ a packing service provided by <strong>MoveMantra Packers &amp; Movers</strong>. The guys from the company came prepared, packed the items and helped with the loading. It saved us considerable time and made the moving day easy for the family.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Hyderabad
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">P</div>
                        <div>
                            <h5 class="tst-author-name">Priya Nair</h5>
                            <span class="tst-author-location">Hyderabad</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">They Took Our Small Move Seriously</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “The relocation of our household was within the city and, initially, we thought we could do it by ourselves. However, after having a closer look at the quantity of our furniture and other items, we realized that we needed professional help. <strong>MoveMantra</strong> offered us packing, loading and transportation service. The guys were punctual, polite and careful with our furniture.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Kolkata
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">S</div>
                        <div>
                            <h5 class="tst-author-name">Sanjay Kumar</h5>
                            <span class="tst-author-location">Kolkata</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">It Was the Properly Organized Move</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “We were moving into a new apartment and the house handover was scheduled very tightly. The <strong>MoveMantra Packers and Movers</strong> team helped us organize the shifting of our household and managed the loading and unloading properly. The communication with the team was something I especially appreciated because it allowed us to plan the day according to the schedule.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Mumbai
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">A</div>
                        <div>
                            <h5 class="tst-author-name">Anjali Kapoor</h5>
                            <span class="tst-author-location">Mumbai</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 7 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">Our Bike Was Transported Successfully</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “I had to transport my bike to another city. I needed a service that would be able to transport my bike in a proper manner. The <strong>movemantra</strong> team explained to me what was necessary to do prior to the move and coordinated the pickup and delivery. The whole process was easy, and I did not need to bother about the information repeatedly.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Ahmedabad
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">V</div>
                        <div>
                            <h5 class="tst-author-name">Vivek Patel</h5>
                            <span class="tst-author-location">Ahmedabad</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 8 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">The Loading and Unloading Assistance Was Suitable for Us</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “We had already arranged the packing of our items, however, we needed someone to take care of the heavy furniture and cartons. The loading and unloading service provided by <strong>MoveMantra Movers</strong> was exactly what we needed. They handled the heavier items and helped us make the move without putting unnecessary strain on the family. Sometimes you do not need a full moving package, and this service is suitable in this case.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Jaipur
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">P</div>
                        <div>
                            <h5 class="tst-author-name">Pooja Singh</h5>
                            <span class="tst-author-location">Jaipur</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 9 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">We Were Relocating Our Family Household</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “Moving the entire household to a new city was a serious step for our family. We had lots of furniture, household appliances, boxes and other personal belongings to manage. With <strong>MoveMantra Packers</strong>, we managed to organize the relocation in a more organized manner. The guys coordinated the whole process and kept us informed, thus reducing many worries we had before moving.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Kolkata
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">R</div>
                        <div>
                            <h5 class="tst-author-name">Rahul Das</h5>
                            <span class="tst-author-location">Kolkata</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 10 -->
            <div class="col-md-6 col-lg-4">
                <div class="tst-card">
                    <div class="tst-card-top">
                        <div class="tst-card-header">
                            <span class="tst-tag">It Was Nice to Have Help During a Busy Move</span>
                            <div class="tst-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                        <p class="tst-text">
                            “Moving day was already very busy because of new home arrangements, paperwork and other family matters. Being able to entrust the packing, loading and transportation of the household items to <strong>MoveMantra Packers &amp; Movers</strong> guys made our life much easier on that day. They were cooperative and careful with our belongings.”
                        </p>
                        <div class="tst-route-badge">
                            <i class="bi bi-geo-alt-fill text-primary-light"></i> Hyderabad
                        </div>
                    </div>
                    <div class="tst-author-row">
                        <div class="tst-avatar">K</div>
                        <div>
                            <h5 class="tst-author-name">Kavita Reddy</h5>
                            <span class="tst-author-location">Hyderabad</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Call to Action Card -->
        <div class="chs-cta-card">
            <h2 class="chs-cta-title">Ready to Experience a 5-Star Relocation?</h2>
            <p class="chs-cta-desc mx-auto">
                Join thousands of satisfied families and business owners across India. Get your free, transparent moving quote today!
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                <button type="button" class="abt-cta-btn-primary" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <i class="bi bi-calculator-fill"></i> Get Free Moving Quote
                </button>
                <button type="button" class="tst-write-review-btn py-3 px-4 fs-6" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    <i class="bi bi-pencil-square"></i> Write A Review
                </button>
                <a href="<?= $phonehtml ?>" class="abt-cta-btn-secondary">
                    <i class="bi bi-telephone-fill"></i> Call <?= $phone ?>
                </a>
            </div>
        </div>

    </div>
</section>