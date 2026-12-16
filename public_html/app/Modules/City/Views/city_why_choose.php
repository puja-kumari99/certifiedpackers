<?php
$cityFactors = [
    [
        'num' => '01',
        'tag' => 'Inventory & Truck',
        'title' => 'Home Size & Truck Match',
        'text' => 'Moving a few PG bags or a 1 RK flat fits a small pickup tempo, while a 2BHK or 3BHK house needs a 14ft, 17ft, or 19ft closed container in ' . $city . '.',
    ],
    [
        'num' => '02',
        'tag' => 'Route & KM',
        'title' => 'Distance & Highway Tolls',
        'text' => 'Charges change between short local trips inside ' . $city . ' and long intercity hauls, plus whether you book a shared truck or dedicated container.',
    ],
    [
        'num' => '03',
        'tag' => 'Floor & Gate',
        'title' => 'Stairs, Service Lift & Walk Distance',
        'text' => 'Carrying a double-door fridge down four floors without a lift or walking 100 meters from the gate takes extra crew hands and loading time.',
    ],
    [
        'num' => '04',
        'tag' => 'Materials',
        'title' => 'Packing Grade & Wooden Crating',
        'text' => 'Standard multi-layer wrapping works for everyday cartons and cupboards, while marble tables or big TVs sometimes need custom wooden crates.',
    ],
    [
        'num' => '05',
        'tag' => 'Move Dates',
        'title' => 'Mid-Week vs. Month-End Demand',
        'text' => 'Most families shift during month-end weekends in ' . $city . '. Booking a Tuesday-to-Thursday slot often keeps vehicle scheduling simpler.',
    ],
    [
        'num' => '06',
        'tag' => 'Paperwork',
        'title' => 'GST Invoice & Transit Insurance',
        'text' => 'Your written estimate breaks down base shifting charges separately from GST, highway tolls, and optional declared-value transit cover.',
    ],
];
?>
<section class="cp-dark-band-wrap cp-surface-band">
    <div class="container px-0 px-lg-3">
        <div class="cp-charges-dark p-4 p-sm-5">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="cp-faq-sticky" data-animate="bottom" data-delay="1">
                        <span class="cp-eyebrow cp-eyebrow-light mb-2">Cost Breakdown in <?= esc($city) ?></span>
                        <h2 class="cp-display-h2 text-white mb-3">What Decides the Cost <strong class="fw-bold d-block">of Shifting in <?= esc($city) ?>?</strong></h2>
                        <p class="small text-white-50 mb-4 lh-lg">
                            Flat price tables online rarely match real flat sizes, stair counts, or highway tolls. Here's how we calculate an honest quote for <?= esc($city) ?> after checking your actual inventory on call or video.
                        </p>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <div class="cp-city-dark-pill"><i class="bi bi-check-circle-fill cp-text-sky"></i> Free Video Survey</div>
                            </div>
                            <div class="col-6">
                                <div class="cp-city-dark-pill"><i class="bi bi-check-circle-fill cp-text-sky"></i> Written Estimate</div>
                            </div>
                            <div class="col-6">
                                <div class="cp-city-dark-pill"><i class="bi bi-check-circle-fill cp-text-sky"></i> GST &amp; Bilty (LR)</div>
                            </div>
                            <div class="col-6">
                                <div class="cp-city-dark-pill"><i class="bi bi-check-circle-fill cp-text-sky"></i> GPS Tracked Trucks</div>
                            </div>
                        </div>

                        <a href="#homeQuoteForm" class="btn cp-btn-pill-blue">
                            <span>Request written <?= esc($city) ?> quote</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-7" data-animate="bottom" data-delay="2">
                    <div class="row g-3">
                        <?php foreach ($cityFactors as $factor): ?>
                            <div class="col-md-6">
                                <div class="cp-factor-card">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <span class="cp-factor-num mb-0"><?= esc($factor['num']) ?></span>
                                        <span class="cp-rate-badge"><?= esc($factor['tag']) ?></span>
                                    </div>
                                    <h3 class="h6 fw-bold text-white mb-2"><?= esc($factor['title']) ?></h3>
                                    <p class="small text-white-50 mb-0 lh-lg"><?= esc($factor['text']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
