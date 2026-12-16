<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-animate="bottom" data-delay="1">
                <span class="cp-eyebrow mb-2"><?= esc($svc['tag']) ?></span>
                <h2 class="cp-display-h2 mb-3"><?= esc($svc['heading']) ?></h2>
                <p class="cp-lead-copy mb-4"><?= esc($svc['lead']) ?></p>

                <ul class="list-unstyled d-grid gap-2 mb-4">
                    <?php foreach ($svc['bullets'] as $bullet): ?>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill cp-text-blue fs-5"></i>
                            <span class="fw-semibold text-dark small"><?= esc($bullet) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
                        <span>Get Free Quote</span>
                        <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                    </button>
                    <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-navy">
                        <span>Call <?= esc($phone) ?></span>
                        <span class="cp-arrow-badge cp-arrow-badge-blue"><i class="bi bi-telephone-fill"></i></span>
                    </a>
                </div>
            </div>

            <div class="col-lg-6" data-animate="bottom" data-delay="2">
                <div class="cp-about-media">
                    <img src="<?= base_url($svc['image']) ?>" alt="<?= esc($svc['heading']) ?> - <?= esc($company3) ?>" class="img-fluid w-100 cp-about-img" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-8" data-animate="bottom" data-delay="1">
                <span class="cp-eyebrow mb-2">Service Overview</span>
                <h2 class="cp-display-h2 mb-3"><?= esc($svc['overview_title']) ?></h2>
                <?php foreach ($svc['paragraphs'] as $paragraph): ?>
                    <p class="small text-muted lh-lg mb-3"><?= esc($paragraph) ?></p>
                <?php endforeach; ?>

                <h3 class="h5 fw-bold text-dark mt-4 mb-3">What Is Included</h3>
                <div class="row g-3">
                    <?php foreach ($svc['features'] as $feat): ?>
                        <div class="col-md-6">
                            <div class="cp-inner-card p-3 p-lg-4 h-100 d-flex align-items-start gap-3">
                                <span class="cp-bento-icon-box flex-shrink-0">
                                    <i class="bi <?= esc($feat['icon']) ?>"></i>
                                </span>
                                <div>
                                    <h4 class="h6 fw-bold text-dark mb-1"><?= esc($feat['title']) ?></h4>
                                    <p class="small text-muted mb-0 lh-base"><?= esc($feat['text']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4" data-animate="bottom" data-delay="2">
                <div class="cp-faq-sticky">
                    <?= view('Modules\Services\Views\service') ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('Modules\About\Views\work_process') ?>
