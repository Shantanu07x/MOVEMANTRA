<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed'); ?>

<main class="main">
    <!-- Breadcrumbs Section -->
    <?php $this->load->view('about/dynamic_breadcrumbs', [
        'bc_h1' => 'Blog & Relocation Guides',
        'bc_desc' => "Read expert moving tips, shifting checklists, packing guides & packing-moving industry insights from our blog.",
        'breadcrumbs' => [
            ['name' => 'Blog']
        ]
    ]);
    ?>

    <section class="blog-section py-5 bg-light">
        <div class="container">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold">
                    Our Latest <span class="blog-title-highlight">News & Blog</span>
                </h2>
                <p class="text-muted">
                    Stay updated with expert shifting insights and relocation guides from <strong>MoveMantra Packers and Movers</strong>.
                </p>
            </div>

            <div class="row g-4">
                <?php
                if (!empty($blogs)):
                    foreach ($blogs as $b_arr):
                        $b = (object) $b_arr;
                        $custom_slug = !empty($b->slug) ? $b->slug : rtrim(str_replace("--", "-", urlencode(str_replace(" ", "-", str_replace(",", " ", $b->title)))), "-");
                        $link = strtolower(site_url('blog/' . $custom_slug));

                        $img = '';
                        if (!empty($b->image)) {
                            if (file_exists(FCPATH . 'assets/uploads/blog/' . $b->image)) {
                                $img = base_url('assets/uploads/blog/' . $b->image);
                            } elseif (file_exists(FCPATH . 'assets/uploads/blog/thumb/' . $b->image)) {
                                $img = base_url('assets/uploads/blog/thumb/' . $b->image);
                            } elseif (file_exists(FCPATH . 'uploads/blogs/' . $b->image)) {
                                $img = base_url('uploads/blogs/' . $b->image);
                            } elseif (substr($b->image, 0, 4) === 'http') {
                                $img = $b->image;
                            }
                        }

                        // Handle date parsing
                        $date_str = !empty($b->date) ? $b->date : (!empty($b->created_at) ? $b->created_at : date('Y-m-d'));
                        $time_stamp = strtotime(str_replace('/', '-', $date_str));
                        $day = $time_stamp ? date('d', $time_stamp) : date('d');
                        $month = $time_stamp ? date('M', $time_stamp) : date('M');
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div
                                class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden blog-card blog-transition-hover">
                                <?php if (!empty($img)): ?>
                                    <div class="blog-card-img-wrapper">
                                        <a href="<?= $link ?>">
                                            <img src="<?= $img ?>" class="blog-card-img"
                                                alt="<?= htmlspecialchars($b->title) ?>">
                                        </a>
                                        <div
                                            class="position-absolute top-0 end-0 shadow-sm blog-date-badge">
                                            <?= $day ?> <?= $month ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="d-flex align-items-center justify-content-between mb-3 text-muted small">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="d-flex align-items-center gap-1"><i
                                                    class="bi bi-person-circle blog-icon-primary"></i> By Admin</span>
                                            <span class="d-flex align-items-center gap-1"><i
                                                    class="bi bi-patch-check-fill text-success"></i> Verified</span>
                                        </div>
                                        <?php if (empty($img)): ?>
                                            <span class="blog-date-badge-inline"><?= $day ?> <?= $month ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h5 class="card-title fw-bold mb-3">
                                        <a href="<?= $link ?>"
                                            class="text-dark text-decoration-none blog-title-link"><?= $b->title ?></a>
                                    </h5>
                                    <p class="card-text text-muted small mb-4 flex-grow-1">
                                        <?= substr(strip_tags($b->description), 0, 110) ?>...
                                    </p>
                                    <div>
                                        <a href="<?= $link ?>" class="btn btn-sm px-4 rounded-pill fw-bold blog-btn-primary">
                                            Read More <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="p-5 bg-white rounded-4 shadow-sm text-muted">No blogs published yet. Check back soon!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    <?= $this->pagination->create_links(); ?>
                </div>
            </div>
        </div>
    </section>
</main>

