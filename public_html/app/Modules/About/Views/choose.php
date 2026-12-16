<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4" data-animate="bottom" data-delay="1">
            <div class="col-lg-6">
                <span class="cp-eyebrow mb-2">How We Operate</span>
                <h2 class="cp-display-h2 mb-0">Why Choose <strong class="fw-bold"><?= esc($company3) ?></strong></h2>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <p class="cp-lead-copy mb-0">
                    With 8 regional branches and road, rail, and air freight options, we keep packing quality, transit updates, and written billing straightforward.
                </p>
            </div>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-md-4" data-animate="bottom" data-delay="1">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-box-seam-fill"></i></span>
                    <h3 class="h5 fw-bold text-dark mb-2">5-Layer Cushion Packing</h3>
                    <p class="small text-muted mb-0 lh-base">Glassware wrapped in bubble sheet, furniture rolled in corrugated board, plus foam guards and waterproof stretch film.</p>
                </div>
            </div>
            <div class="col-md-4" data-animate="bottom" data-delay="2">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-geo-alt-fill"></i></span>
                    <h3 class="h5 fw-bold text-dark mb-2">8 Regional Branch Hubs</h3>
                    <p class="small text-muted mb-0 lh-base">Local offices across Navi Mumbai, Dwarka, Paschim Vihar, Noida, Gurugram, and Hyderabad coordinating pickups.</p>
                </div>
            </div>
            <div class="col-md-4" data-animate="bottom" data-delay="3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-shield-check"></i></span>
                    <h3 class="h5 fw-bold text-dark mb-2">Optional Insurance &amp; GST</h3>
                    <p class="small text-muted mb-0 lh-base">Declared-value transit cover alongside itemized GST bills and Bilty / Lorry Receipt (LR) documentation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-animate="bottom" data-delay="1">
                <span class="cp-eyebrow mb-2">Practical Standards</span>
                <h2 class="cp-display-h2 mb-4">What Makes Our <strong class="fw-bold">Moving Process Work</strong></h2>

                <div class="d-grid gap-3 mb-4">
                    <div class="cp-inner-card p-3 d-flex align-items-start gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-people-fill"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Regular Packing Crew &amp; Carpenters</h3>
                            <p class="small text-muted mb-0">Experienced handlers dismantle beds cleanly, pad heavy appliances, and carry safely down narrow stairs.</p>
                        </div>
                    </div>
                    <div class="cp-inner-card p-3 d-flex align-items-start gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-truck-front-fill"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Closed Containers &amp; Feeder Tempos</h3>
                            <p class="small text-muted mb-0">GPS-tracked closed-body containers for highway runs, paired with small feeder tempos for narrow gates.</p>
                        </div>
                    </div>
                    <div class="cp-inner-card p-3 d-flex align-items-start gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-airplane-fill"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Road, Rajdhani Rail &amp; Air Cargo</h3>
                            <p class="small text-muted mb-0">Pick road trucks for full homes, Rajdhani train cargo for urgent cartons, or air freight for tight deadlines.</p>
                        </div>
                    </div>
                    <div class="cp-inner-card p-3 d-flex align-items-start gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-receipt"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Written Estimate Before Pickup</h3>
                            <p class="small text-muted mb-0">Base freight, GST, highway tolls, stair work, and optional insurance shown clearly after your survey.</p>
                        </div>
                    </div>
                </div>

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
                    <img src="<?= base_url('assets/images/gallery/gallery4.webp') ?>" alt="Wrapped appliances and packing boxes ready for pickup" class="img-fluid w-100 cp-about-img" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
