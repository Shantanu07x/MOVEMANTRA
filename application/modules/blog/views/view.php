<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<main class="main">
    <!-- Breadcrumbs Section -->
    <?php 
$post_title = !empty($query[0]->title) ? $query[0]->title : 'Blog Details';
$this->load->view('about/dynamic_breadcrumbs', [
    'breadcrumbs' => [
        ['name' => 'Blog', 'url' => site_url('blog/view')],
        ['name' => $post_title]
    ],
    'bc_h1' => $post_title,
    'bc_desc' => 'Read in-depth relocation insights, step-by-step moving checklists, packing safety tips & expert industry advice.'
]); 
?>

    <!-- Blog Single Post -->
    <section class="blog-details-section py-5 bg-light">
        <div class="container my-3">
            <div class="row ">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm">
                            <?php 
                            $view_img = '';
                            $b_img = @$query[0]->image;
                            if (!empty($b_img)) {
                                if (file_exists(FCPATH . 'assets/uploads/blog/' . $b_img)) {
                                    $view_img = base_url('assets/uploads/blog/' . $b_img);
                                } elseif (file_exists(FCPATH . 'assets/uploads/blog/thumb/' . $b_img)) {
                                    $view_img = base_url('assets/uploads/blog/thumb/' . $b_img);
                                } elseif (file_exists(FCPATH . 'uploads/blogs/' . $b_img)) {
                                    $view_img = base_url('uploads/blogs/' . $b_img);
                                } elseif (substr($b_img, 0, 4) === 'http') {
                                    $view_img = $b_img;
                                }
                            }
                            ?>
                            <?php if (!empty($view_img)): ?>
                                <div class="mb-4 rounded-4 overflow-hidden shadow-sm position-relative">
                                    <img src="<?= $view_img ?>" alt="<?= htmlspecialchars(@$query[0]->title ?? 'Blog Image') ?>" class="img-fluid w-100 blog-details-img">
                                </div>
                            <?php endif; ?>
                        
                        <!-- Meta Info -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            <div class="d-flex gap-3 text-muted small">
                                <?php
                                $date_val = !empty(@$query[0]->date) ? @$query[0]->date : (!empty(@$query[0]->created_at) ? @$query[0]->created_at : date('Y-m-d'));
                                $main_ts = strtotime(str_replace('/', '-', $date_val));
                                $display_date = $main_ts ? date('M d, Y', $main_ts) : date('M d, Y');
                                ?>
                                <span class="d-flex align-items-center gap-2"><i class="bi bi-calendar-event blog-icon-primary"></i> <?= $display_date ?></span>
                                <span class="d-flex align-items-center gap-2"><i class="bi bi-person-circle text-success"></i> By <?= htmlspecialchars(!empty(@$query[0]->author) ? @$query[0]->author : 'Admin') ?></span>
                            </div>
                            <div>
                                <button class="btn btn-sm px-3 rounded-pill fw-bold blog-btn-share" data-bs-toggle="modal" data-bs-target="#shareModal">
                                    <i class="bi bi-share me-1"></i> Share Post
                                </button>
                            </div>
                        </div>

                        <!-- Blog Details -->
                        <div class="blog-content-wrapper text-muted">
                            <?= !empty(@$query[0]->description) ? @$query[0]->description : nl2br(@$query[0]->content ?? '') ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <aside class="blog-sidebar sticky-top blog-sidebar-sticky">
                        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                            <h5 class="fw-bold mb-4 pb-2 border-bottom blog-icon-primary">Recent Posts</h5>
                            <div class="recent-posts-list">
                                <?php if (!empty($recent_posts)): ?>
                                    <?php foreach ($recent_posts as $post_arr): $post = (object)$post_arr; ?>
                                         <?php
                                         $image_file = $post->image ?? '';
                                         $imagePath = '';
                                         if (!empty($image_file)) {
                                             if (file_exists(FCPATH . 'assets/uploads/blog/' . $image_file)) {
                                                 $imagePath = base_url('assets/uploads/blog/' . $image_file);
                                             } elseif (file_exists(FCPATH . 'assets/uploads/blog/thumb/' . $image_file)) {
                                                 $imagePath = base_url('assets/uploads/blog/thumb/' . $image_file);
                                             } elseif (file_exists(FCPATH . 'uploads/blogs/' . $image_file)) {
                                                 $imagePath = base_url('uploads/blogs/' . $image_file);
                                             } elseif (substr($image_file, 0, 4) === 'http') {
                                                 $imagePath = $image_file;
                                             }
                                         }
                                         $custom_slug = !empty($post->slug) ? $post->slug : rtrim(str_replace("--", "-", urlencode(str_replace(" ", "-", str_replace(",", " ", $post->title)))), "-");
                                         $p_date = !empty($post->date) ? $post->date : (!empty($post->created_at) ? $post->created_at : date('Y-m-d'));
                                         $p_ts = strtotime(str_replace('/', '-', $p_date));
                                         $p_display_date = $p_ts ? date('M d, Y', $p_ts) : date('M d, Y');
                                         ?>
                                         <a href="<?= site_url('blog/'.$custom_slug) ?>" class="d-flex align-items-center gap-3 mb-3 text-decoration-none post-link-item blog-post-link-item">
                                             <?php if (!empty($imagePath)): ?>
                                                 <div class="flex-shrink-0">
                                                     <img src="<?= $imagePath ?>" alt="thumb" class="rounded-3 shadow-sm blog-recent-post-img">
                                                 </div>
                                             <?php endif; ?>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1 blog-post-title"><?= $post->title ?></h6>
                                                <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= $p_display_date ?></small>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No recent posts available.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Sticky CTA Widget -->
                        <div class="bg-light p-4 rounded-4 shadow-sm text-center border-top border-4 blog-border-warning">
                            <div class="mb-3">
                                <i class="bi bi-headset blog-icon-lg-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Need Moving Help?</h5>
                            <p class="text-muted small mb-4">Get a quick and free estimate for your relocation directly from our experts.</p>
                            <button class="btn w-100 fw-bold py-2 rounded-pill shadow-sm blog-btn-quote" data-bs-toggle="modal" data-bs-target="#qteModal">
                                <i class="bi bi-file-earmark-text me-2"></i> Get a Free Quote
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold blog-icon-primary">Share this post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-grid gap-3 social-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=YOUR_URL" target="_blank" class="btn text-white py-2 rounded-3 fw-bold blog-bg-fb">
                        <i class="bi bi-facebook me-2"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=YOUR_URL" target="_blank" class="btn text-white py-2 rounded-3 fw-bold blog-bg-tw">
                        <i class="bi bi-twitter me-2"></i> Share on Twitter
                    </a>
                    <a href="https://api.whatsapp.com/send?text=YOUR_URL" target="_blank" class="btn text-white py-2 rounded-3 fw-bold blog-bg-wa">
                        <i class="bi bi-whatsapp me-2"></i> Share on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var currentUrl = window.location.href;
    document.querySelectorAll('.social-buttons a').forEach(function(btn) {
        var shareUrl = btn.getAttribute('href');
        btn.setAttribute('href', shareUrl.replace('YOUR_URL', encodeURIComponent(currentUrl)));
    });
</script>


