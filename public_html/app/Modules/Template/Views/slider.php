<div class="cp-hero-outer">
    <section class="cp-hero-stage<?= !empty($city) ? ' cp-hero-city' : '' ?>">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-7 col-xl-6">
                    <div class="cp-hero-pill-badge mb-3 mb-lg-4">
                        <span class="cp-dot-pulse"></span>
                        <span><?= !empty($city) ? esc($city . (!empty($state) ? ', ' . $state : '')) . ' | 8 Regional Branches' : '8 Branches | Insured Road, Rail & Air Cargo' ?></span>
                    </div>

                    <h1 class="cp-hero-display mb-3">
                        <?php if (!empty($city)): ?>
                            <span class="cp-hero-lead-top d-block">Door-to-Door Relocation</span>
                            <span class="cp-hero-main-line d-block">Packers &amp; Movers</span>
                            <span class="cp-hero-main-line d-block">in <span class="cp-hero-sky"><?= esc($city) ?></span></span>
                        <?php else: ?>
                            <span class="cp-hero-lead-top d-block">Door-to-Door Relocation</span>
                            <span class="cp-hero-main-line d-block">Certified Packers</span>
                            <span class="cp-hero-main-line d-block">&amp; Movers <span class="cp-hero-sky">Across India</span></span>
                        <?php endif; ?>
                    </h1>

                    <p class="cp-hero-subtitle mb-4">
                        <?php if (!empty($city)): ?>
                            House shifting, office relocation, car and bike carriers, air freight, and Rajdhani rail cargo in <?= esc($city) ?> with 5-layer packing and GST billing.
                        <?php else: ?>
                            Household shifting, corporate offices, enclosed car carriers, air freight and Rajdhani rail cargo handled by our crew across 8 regional branches.
                        <?php endif; ?>
                    </p>

                    <div class="cp-hero-cta-row mb-4 mb-lg-5">
                        <button type="button" class="btn cp-btn-pill-blue cp-hero-cta-btn" data-bs-toggle="modal" data-bs-target="#qteModal">
                            <span class="d-none d-sm-inline">Get a Free Quote</span>
                            <span class="d-sm-none">Free Quote</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                        </button>
                        <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-glass cp-hero-cta-btn">
                            <span class="d-none d-sm-inline">Call <?= esc($phone) ?></span>
                            <span class="d-sm-none">Call Now</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-telephone-fill"></i></span>
                        </a>
                    </div>

                    <div class="cp-hero-trust-row">
                        <div class="cp-hero-trust-item">
                            <i class="bi bi-box-seam-fill"></i>
                            <span>5-Layer Packing</span>
                        </div>
                        <div class="cp-hero-trust-item">
                            <i class="bi bi-shield-check"></i>
                            <span>Optional Transit Cover</span>
                        </div>
                        <div class="cp-hero-trust-item">
                            <i class="bi bi-receipt"></i>
                            <span>GST Bill &amp; Bilty (LR)</span>
                        </div>
                        <div class="cp-hero-trust-item">
                            <i class="bi bi-geo-alt-fill text-info"></i>
                            <span>GPS Tracked Fleet</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
