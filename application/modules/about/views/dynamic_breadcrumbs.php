<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

// Helper to remove company names from breadcrumbs
$clean_bc_text = function($text) use ($company, $company2, $company3) {
    if (empty($text)) return $text;
    $patterns = [
        '/\bMove\s*Mantra\s*Packers\s*(?:and|&)\s*Movers\b/i',
        '/\bMove\s*Mantra\s*Packers\b/i',
        '/\bMove\s*Mantra\b/i',
        '/\bMoveMantra\b/i'
    ];
    if (!empty($company3)) {
        $patterns[] = '/' . preg_quote($company3, '/') . '/i';
    }
    if (!empty($company2)) {
        $patterns[] = '/' . preg_quote($company2, '/') . '/i';
    }
    if (!empty($company)) {
        $patterns[] = '/' . preg_quote($company, '/') . '/i';
    }
    $cleaned = preg_replace($patterns, '', $text);
    $cleaned = preg_replace('/\s{2,}/', ' ', $cleaned);
    return trim($cleaned, " \t\n\r\0\x0B-–—|:");
};

if (isset($bc_h1)) {
    $bc_h1 = $clean_bc_text($bc_h1);
}
if (isset($bc_current)) {
    $bc_current = $clean_bc_text($bc_current);
}

if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)) {
    foreach ($breadcrumbs as &$crumb) {
        $raw_name = isset($crumb['name']) ? $crumb['name'] : (isset($crumb['title']) ? $crumb['title'] : '');
        $name = $clean_bc_text($raw_name);
        if (isset($crumb['name'])) $crumb['name'] = $name;
        if (isset($crumb['title'])) $crumb['title'] = $name;
    }
    unset($crumb);
}
?>

<!-- Breadcrumbs Section -->
<section class="dynamic-bc-section">
    <div class="container">
        <div class="dyn-bc-content">
            <nav class="dyn-bc-nav" aria-label="breadcrumb">
                <a href="<?= site_url() ?>">Home</a>
                <?php if (isset($breadcrumbs) && is_array($breadcrumbs) && !empty($breadcrumbs)): ?>
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <span class="dyn-bc-sep">›</span>
                        <?php if (isset($crumb['url']) && !empty($crumb['url']) && $crumb['url'] !== 'javascript:void(0)'): ?>
                            <a href="<?= $crumb['url'] ?>"><?= isset($crumb['name']) ? $crumb['name'] : $crumb['title'] ?></a>
                        <?php else: ?>
                            <span
                                class="dyn-bc-current"><?= isset($crumb['name']) ? $crumb['name'] : (isset($crumb['title']) ? $crumb['title'] : '') ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span class="dyn-bc-sep">›</span>
                    <span class="dyn-bc-current"><?= isset($bc_current) ? $bc_current : '' ?></span>
                <?php endif; ?>
            </nav>
            <h1><?= isset($bc_h1) ? $bc_h1 : '' ?></h1>
            <?php if (isset($bc_desc) && !empty($bc_desc)): ?>
                <p class="dyn-bc-desc"><?= $bc_desc ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>