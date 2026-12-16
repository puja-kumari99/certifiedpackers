<section class="py-5 bg-white border-top">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4" data-animate="bottom" data-delay="1">
            <div class="col-lg-7">
                <span class="cp-eyebrow mb-2">Service Area &amp; Support</span>
                <h2 class="cp-display-h2 mb-0"><?= esc($city) ?> Service <strong class="fw-bold">Coverage Map</strong></h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="small text-muted mb-0">Serving <?= esc($city) ?> and nearby <?= esc($state) ?> residential &amp; commercial corridors.</p>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-4" data-animate="bottom" data-delay="1">
                <div class="cp-branch-hq-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <span class="cp-phone-hero-eyebrow mb-0"><?= esc($city) ?> Dispatch Desk</span>
                            <span class="cp-dot-pulse"></span>
                        </div>
                        <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom border-white border-opacity-10">
                            <span class="cp-nav-emblem">
                                <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?> Logo" class="cp-logo-img">
                            </span>
                            <div>
                                <p class="h6 fw-bold text-white mb-0"><?= esc($company3) ?></p>
                                <span class="small cp-text-sky"><?= esc($city) ?>, <?= esc($state) ?></span>
                            </div>
                        </div>
                        <p class="small text-white-50 mb-4 lh-base">
                            Request a free pre-move video or home assessment anywhere in <?= esc($city) ?> with direct helpline coordination.
                        </p>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-blue justify-content-between">
                            <span>Call <?= esc($phone) ?></span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-telephone-fill"></i></span>
                        </a>
                        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="btn cp-btn-pill-glass justify-content-between">
                            <span>WhatsApp Coordinator</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-whatsapp text-success"></i></span>
                        </a>
                        <a href="<?= site_url('our-network') ?>" class="small text-white-50 text-decoration-none text-center pt-2">
                            <i class="bi bi-diagram-3 cp-text-sky me-1"></i> Explore all-India state network
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8" data-animate="bottom" data-delay="2">
                <div class="cp-inner-card p-2 h-100">
                    <iframe src="https://maps.google.com/maps?q=<?= urlencode($city . ', ' . $state . ', India') ?>&t=&z=12&ie=UTF8&iwloc=&output=embed" class="cp-map-frame w-100 h-100 rounded-4 border-0" allowfullscreen loading="lazy" title="<?= esc($company3) ?> Service Map <?= esc($city) ?>"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
