<?php
$st = strtolower(str_replace(' ', '-', $state));
if (is_file(__DIR__ . "/data/$st.php")) {
    include __DIR__ . "/data/$st.php";
} else {
    $cities = [];
}
$state = ucwords($state);
?>
<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-animate="bottom" data-delay="1">
            <div>
                <span class="cp-eyebrow mb-2">City Coverage</span>
                <h2 class="cp-display-h2 mb-1">Cities Served in <strong class="fw-bold"><?= esc($state) ?></strong></h2>
                <p class="cp-lead-copy mb-0">
                    Select any city below for local shifting, intercity moving, and cargo estimates.
                </p>
            </div>
            <a href="<?= site_url('our-network') ?>" class="btn cp-btn-pill-white">
                <span>All states</span>
                <span class="cp-arrow-badge"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>

        <div class="row g-3">
            <?php
            $stSlug = str_replace(' ', '-', $state);
            foreach ($cities as $idx => $ct):
                $link = urlencode(strtolower(str_replace(' ', '-', $ct['nm'])));
                $statename = urlencode(strtolower(str_replace(' ', '-', $stSlug)));
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6" data-animate="bottom" data-delay="<?= ($idx % 4) + 1 ?>">
                    <a href="<?= site_url("$link-packers-movers-$statename") ?>" class="d-block h-100 text-decoration-none">
                        <div class="cp-inner-card h-100 p-3 d-flex align-items-center gap-2">
                            <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                            <div class="overflow-hidden">
                                <span class="d-block small cp-text-blue fw-semibold">Packers &amp; Movers</span>
                                <span class="fw-bold text-dark d-block text-truncate" title="<?= esc($ct['nm']) ?>"><?= esc($ct['nm']) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
