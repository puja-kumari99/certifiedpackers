<?php
$steps = [
    ['num' => 'Step 01', 'tag' => 'STEP ONE IS FREE', 'icon' => 'bi-clipboard-check', 'title' => 'Free survey & quote', 'desc' => 'Share your inventory on a quick call or video walkthrough, then receive a clear, itemized quote with zero obligation.'],
    ['num' => 'Step 02', 'tag' => 'STEP TWO CARE', 'icon' => 'bi-box-seam', 'title' => 'Careful 5-layer packing', 'desc' => 'Our crew brings corrugated rolls, bubble wrap, stretch film, and labeled cartons so every fragile item is cushioned.'],
    ['num' => 'Step 03', 'tag' => 'STEP THREE TRANSIT', 'icon' => 'bi-truck', 'title' => 'Safe loading & dispatch', 'desc' => 'Goods move via closed road containers, Rajdhani rail cargo, or air freight with proactive WhatsApp and SMS updates.'],
    ['num' => 'Step 04', 'tag' => 'STEP FOUR SETUP', 'icon' => 'bi-house-check', 'title' => 'Doorstep delivery & setup', 'desc' => 'We unload, unpack, reassemble beds and appliances, and place boxes in each room so your space is ready immediately.'],
];
?>
<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7" data-animate="bottom" data-delay="1">
                <span class="cp-eyebrow mb-2">How It Works</span>
                <h2 class="cp-display-h2 mb-2">How We Move Your Home &amp; Cargo, <strong class="fw-bold d-block">Step by Step</strong></h2>
                <p class="small text-muted mb-4 pb-3 border-bottom">
                    A clear plan before moving day, one dedicated coordinator throughout transit, and transparent billing at delivery.
                </p>

                <div class="row g-2 mb-4" id="cpProcessStepList">
                    <?php foreach ($steps as $idx => $step): ?>
                        <div class="col-sm-6">
                            <button type="button" class="cp-step-btn <?= $idx === 0 ? 'active' : '' ?>"
                                data-step-tag="<?= esc($step['tag']) ?>"
                                data-step-title="<?= esc($step['title']) ?>"
                                data-step-desc="<?= esc($step['desc']) ?>">
                                <span class="d-flex align-items-center gap-2 mb-2">
                                    <span class="cp-step-circle-icon"><i class="bi <?= esc($step['icon']) ?>"></i></span>
                                    <span class="small fw-semibold text-muted"><?= esc($step['num']) ?></span>
                                </span>
                                <span class="d-block h6 fw-bold text-dark mb-1"><?= esc($step['title']) ?></span>
                                <span class="d-block small text-muted lh-base"><?= esc($step['desc']) ?></span>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="btn cp-btn-pill-navy" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <span>Book a free survey</span>
                    <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                </button>
            </div>

            <div class="col-lg-5" data-animate="bottom" data-delay="2">
                <div class="cp-step-visual">
                    <div class="cp-step-callout" id="cpStepCallout">
                        <span class="cp-eyebrow mb-2" id="cpCalloutTag">STEP ONE IS FREE</span>
                        <p class="h6 fw-bold text-dark mb-2" id="cpCalloutTitle">Free survey &amp; quote</p>
                        <p class="small text-muted mb-0 lh-base" id="cpCalloutDesc">
                            Survey and itemized quote at no cost, with zero obligation to book.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
