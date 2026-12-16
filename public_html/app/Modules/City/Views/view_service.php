<?php
$safeStateSlug = !empty($stateSlug) ? $stateSlug : strtolower(str_replace(' ', '-', (string) $state));
$st = strtolower(str_replace(' ', '-', (string) $state));
$ctlink = strtolower(str_replace(' ', '-', (string) $city));
$cities = [];
$lat = '';
$lon = '';
$state_code = 'IN';

include __DIR__ . '/city_content.php';

if (is_file(__DIR__ . "/data/$st.php")) {
    include __DIR__ . "/data/$st.php";
}
foreach ($cities as $ct) {
    if (($ct['nm'] ?? '') == $city) {
        $lat = $ct['lat'] ?? '';
        $lon = $ct['lon'] ?? '';
        $state_code = $ct['sc'] ?? 'IN';
        break;
    }
}

$nearbyCities = [];
if (!empty($cities) && is_array($cities)) {
    foreach ($cities as $ctItem) {
        $ctName = trim((string) ($ctItem['nm'] ?? ''));
        if ($ctName === '' || strcasecmp($ctName, (string) $city) === 0) {
            continue;
        }
        $nearbyCities[] = $ctName;
        if (count($nearbyCities) >= 16) {
            break;
        }
    }
}
?>

<?php include __DIR__ . '/../../Template/Views/slider.php'; ?>

<section class="cp-metrics-strip py-4 bg-white border-bottom">
    <div class="container">
        <div class="row g-2 g-md-3">
            <div class="col-6 col-lg-3">
                <div class="cp-metric-tile">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="cp-metric-icon"><i class="bi bi-camera-video-fill"></i></span>
                        <span class="cp-metric-kicker">Pre-Move Check</span>
                    </div>
                    <div class="cp-metric-val">Same-Day</div>
                    <div class="cp-metric-lbl">Video survey in <?= esc($city) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-metric-tile">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="cp-metric-icon"><i class="bi bi-layers-fill"></i></span>
                        <span class="cp-metric-kicker">Packing Material</span>
                    </div>
                    <div class="cp-metric-val">5 Layers</div>
                    <div class="cp-metric-lbl">Foam, bubble, film &amp; crates</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-metric-tile">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="cp-metric-icon"><i class="bi bi-receipt"></i></span>
                        <span class="cp-metric-kicker">Claim Ready</span>
                    </div>
                    <div class="cp-metric-val">GST &amp; LR</div>
                    <div class="cp-metric-lbl">Bilty &amp; optional cover</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-metric-tile">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="cp-metric-icon"><i class="bi bi-geo-alt-fill"></i></span>
                        <span class="cp-metric-kicker">Fleet Dispatch</span>
                    </div>
                    <div class="cp-metric-val">GPS Live</div>
                    <div class="cp-metric-lbl">8 regional hubs in India</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row g-4 g-lg-5 align-items-center mb-4" data-animate="bottom" data-delay="1">
            <?php if ($htmlcontent !== ''): ?>
                <div class="col-lg-6">
                    <?= $htmlcontent ?>
                </div>
            <?php endif; ?>

            <?php if ($htmlcontent1 !== ''): ?>
                <div class="col-lg-6">
                    <div class="cp-inner-card p-4">
                        <?= $htmlcontent1 ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($htmlcontent2 !== ''): ?>
            <div class="cp-inner-card p-4 mb-4" data-animate="bottom" data-delay="1">
                <?= $htmlcontent2 ?>
            </div>
        <?php endif; ?>

        <div class="row g-3" data-animate="bottom" data-delay="2">
            <div class="col-sm-6 col-lg-3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-person-badge-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Regular Packing Crew</h3>
                    <p class="small text-muted lh-lg mb-0">
                        Our packers and furniture carpenters know how to dismantle heavy beds, wrap glass tops, and label cartons room by room.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-building-check"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Small Tempos for Tight Lanes</h3>
                    <p class="small text-muted lh-lg mb-0">
                        When a 17ft truck can't enter narrow residential gates in <?= esc($city) ?>, we use feeder tempos so boxes don't sit outside.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-truck-front-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Closed Containers &amp; Trailers</h3>
                    <p class="small text-muted lh-lg mb-0">
                        Intercity goods travel in lockable closed-body containers with GPS tracking, while cars move inside enclosed trailers.
                    </p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-file-earmark-check-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Bilty, GST Bill &amp; Insurance</h3>
                    <p class="small text-muted lh-lg mb-0">
                        We provide written quotes, GST invoices, Bilty (LR) copies for transfer claims, and <a href="<?= site_url('transit-insurance-services') ?>" class="cp-text-blue fw-semibold text-decoration-none">optional declared-value transit insurance</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-start g-4 g-lg-5">
            <?php if ($htmlcontent3 !== ''): ?>
                <div class="col-lg-6" data-animate="bottom" data-delay="1">
                    <?= $htmlcontent3 ?>
                    <div class="d-flex flex-wrap gap-3 pt-2 border-top">
                        <span class="small fw-semibold text-dark d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill cp-text-blue"></i> Free Video / Home Survey
                        </span>
                        <span class="small fw-semibold text-dark d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill cp-text-blue"></i> Written Quote Before Pickup
                        </span>
                        <span class="small fw-semibold text-dark d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill cp-text-blue"></i> GST Invoice &amp; Bilty (LR)
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="<?= $htmlcontent3 !== '' ? 'col-lg-6' : 'col-12' ?>" data-animate="bottom" data-delay="2">
                <?php include __DIR__ . '/../../Contacts/Views/_home_quote_card.php'; ?>
            </div>
        </div>
    </div>
</section>
<?php if (
    stripos($city, 'dwarka') !== false ||
    stripos($city, 'lajpat nagar') !== false ||
    stripos($state, 'delhi') !== false
): ?>

<?php if (isset($htmlcontent5)): ?>
<section class="py-4 bg-light">
    <div class="container">
        <?= $htmlcontent5 ?>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<?php include __DIR__ . '/city_why_choose.php'; ?>

<?php if (
    stripos($city, 'dwarka') !== false ||
    stripos($city, 'lajpat nagar') !== false ||
    stripos($state, 'delhi') !== false
): ?>

<?php if (isset($htmlcontent6)): ?>
<section class="py-4 bg-light">
    <div class="container">
        <?= $htmlcontent6 ?>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>
<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4 pb-lg-2" data-animate="bottom" data-delay="1">
            <div class="col-lg-7">
                <span class="cp-eyebrow mb-2">Services in <?= esc($city) ?></span>
                <h2 class="cp-display-h2 mb-0">Services Available <strong class="fw-bold">in <?= esc($city) ?></strong></h2>
            </div>
            <div class="col-lg-5">
                <p class="cp-lead-copy mb-0">
                    Pick a specific service below to see packing steps, vehicle options, and booking details for <?= esc($city) ?>, <?= esc($state) ?>.
                </p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="1">
                <a href="<?= site_url('home-shifting-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/gallery/gallery2.webp') ?>" alt="House shifting crew packing living room furniture in <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">Most booked</span>
                        <span class="cp-srv-num">01</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-house-door-fill"></i></span>
                            <h3 class="cp-srv-title mb-0">House Shifting in <?= esc($city) ?></h3>
                        </div>
                        <p class="cp-srv-desc mb-3">1 RK flats to 4 BHK houses in <?= esc($city) ?> packed room by room with cartons, bubble wrap, and bed reassembly.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="2">
                <a href="<?= site_url('office-shifting-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/gallery/gallery3.webp') ?>" alt="Office relocation packing boxes and workstations in <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">Weekend shifts</span>
                        <span class="cp-srv-num">02</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-briefcase-fill"></i></span>
                            <h3 class="cp-srv-title mb-0">Office Relocation</h3>
                        </div>
                        <p class="cp-srv-desc mb-3">Workstations, monitors, server racks, and office files shifted across <?= esc($city) ?> commercial hubs on schedule.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="3">
                <a href="<?= site_url('car-transportation-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/gallery/gallery8.webp') ?>" alt="Private car loaded inside an enclosed vehicle carrier in <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">Enclosed fleet</span>
                        <span class="cp-srv-num">03</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-car-front-fill"></i></span>
                            <h3 class="cp-srv-title mb-0">Car &amp; Bike Transport</h3>
                        </div>
                        <p class="cp-srv-desc mb-3">Door-to-door enclosed car trailers and crated two-wheeler transport from <?= esc($city) ?> with inspection logs.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="1">
                <a href="<?= site_url('air-cargo-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/home/air-cargo.webp') ?>" alt="Air cargo cartons loaded for express dispatch from <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">Express transit</span>
                        <span class="cp-srv-num">04</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-airplane-fill"></i></span>
                            <h3 class="cp-srv-title mb-0">Air &amp; Rajdhani Cargo</h3>
                        </div>
                        <p class="cp-srv-desc mb-3">Urgent domestic air freight and Rajdhani Express rail parcel dispatch from <?= esc($city) ?> for time-bound boxes.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="2">
                <a href="<?= site_url('packing-unpacking-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/gallery/gallery4.webp') ?>" alt="Household appliances wrapped in corrugated rolls and waterproof film in <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">Multi-layer</span>
                        <span class="cp-srv-num">05</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-box-seam-fill"></i></span>
                            <h3 class="cp-srv-title mb-0">5-Layer Packing Crew</h3>
                        </div>
                        <p class="cp-srv-desc mb-3">Corrugated rolls, bubble wrap, EPE foam sheets, stretch film, and wooden crating for glass and appliances.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="3">
                <a href="<?= site_url('warehousing-services') ?>" class="cp-srv-card">
                    <div class="cp-srv-media">
                        <img src="<?= base_url('assets/images/home/warehouse-storage.webp') ?>" alt="Clean palletized household storage bays serving <?= esc($city) ?>" loading="lazy">
                        <div class="cp-srv-scrim"></div>
                        <span class="cp-srv-tag">CCTV 24/7</span>
                        <span class="cp-srv-num">06</span>
                    </div>
                    <div class="cp-srv-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="cp-srv-icon"><i class="bi bi-boxes"></i></span>
                            <h3 class="cp-srv-title mb-0">Warehousing &amp; Storage</h3>
                        </div>
                        <p class="cp-srv-desc mb-3">Palletized storage bays for short or extended stays alongside optional transit insurance on intercity bookings.</p>
                        <div class="cp-srv-foot">
                            <span class="cp-srv-more">View details</span>
                            <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<?php if (
    (
        stripos($city, 'dwarka') !== false ||
        stripos($city, 'lajpat nagar') !== false ||
        stripos($state, 'delhi') !== false
    ) &&
    isset($htmlcontent7)
): ?>
<section class="py-4 bg-light">
    <div class="container">
        <?= $htmlcontent7 ?>
    </div>
</section>
<?php endif; ?>
<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row g-4 align-items-stretch">
            <div class="<?= $htmlcontent4 !== '' ? 'col-lg-6' : 'col-12' ?>" data-animate="bottom" data-delay="1">
                <div class="cp-corridor-card cp-corridor-ice p-4 h-100 d-flex flex-column">
                    <span class="cp-eyebrow mb-2">Packing Materials</span>
                    <h2 class="h4 fw-bold text-dark mb-2">How Fragile Items, TVs, and Furniture Are Packed</h2>
                    <p class="small text-muted lh-lg mb-3">
                        Will your LED TV or glass table survive a bumpy highway trip? Yes, when it isn't tossed loosely onto bare truck floors. Glass crockery gets bubble-wrapped piece by piece, TVs go into foam sleeves and corrugated cartons upright, and furniture gets wrapped in five layers before loading.
                    </p>
                    <div class="d-grid gap-2 mt-auto">
                        <div class="cp-seo-check-row bg-white">
                            <span class="cp-layer-num mb-0">01</span>
                            <div>
                                <div class="small fw-bold text-dark">Corrugated Roll Sheets</div>
                                <div class="small text-muted">Wraps wooden bed frames, almirahs, and dining tables against scrapes.</div>
                            </div>
                        </div>
                        <div class="cp-seo-check-row bg-white">
                            <span class="cp-layer-num mb-0">02</span>
                            <div>
                                <div class="small fw-bold text-dark">High-Density Bubble Wrap</div>
                                <div class="small text-muted">Individually cushions LED TVs, glass bowls, mirrors, and fragile decor.</div>
                            </div>
                        </div>
                        <div class="cp-seo-check-row bg-white">
                            <span class="cp-layer-num mb-0">03</span>
                            <div>
                                <div class="small fw-bold text-dark">EPE Foam Padding</div>
                                <div class="small text-muted">Adds soft corner protection around refrigerators, ovens, and monitor screens.</div>
                            </div>
                        </div>
                        <div class="cp-seo-check-row bg-white">
                            <span class="cp-layer-num mb-0">04</span>
                            <div>
                                <div class="small fw-bold text-dark">Waterproof Stretch Film</div>
                                <div class="small text-muted">Seals every wrapped piece tightly against dust, rain, and coastal moisture.</div>
                            </div>
                        </div>
                        <div class="cp-seo-check-row bg-white">
                            <span class="cp-layer-num mb-0">05</span>
                            <div>
                                <div class="small fw-bold text-dark">Carton Boxes &amp; Wood Crates</div>
                                <div class="small text-muted">Heavy-duty taped cartons and custom wooden crating for marble tops or fragile electronics.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($htmlcontent4 !== ''): ?>
                <div class="col-lg-6" data-animate="bottom" data-delay="2">
                    <div class="cp-inner-card p-4 h-100 d-flex flex-column">
                        <?= $htmlcontent4 ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($nearbyCities)): ?>
            <div class="cp-inner-card-tint p-4 mt-4" data-animate="bottom" data-delay="2">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <span class="cp-eyebrow mb-1"><?= esc($state) ?> Network</span>
                        <h2 class="h5 fw-bold text-dark mb-0">Nearby Areas &amp; Cities Covered Around <?= esc($city) ?></h2>
                    </div>
                    <a href="<?= site_url('city/' . $safeStateSlug) ?>" class="small fw-semibold text-decoration-none cp-text-blue">
                        View all <?= esc($state) ?> cities <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($nearbyCities as $nearName):
                        $nearSlug = urlencode(strtolower(str_replace(' ', '-', $nearName)));
                    ?>
                        <a href="<?= site_url($nearSlug . '-packers-movers-' . urlencode($safeStateSlug)) ?>" class="cp-mini-city-pill">
                            Packers &amp; Movers in <?= esc($nearName) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../../About/Views/work_process.php'; ?>

<?php include __DIR__ . '/testimonial_widget.php'; ?>

<?php include __DIR__ . '/city_faqs.php'; ?>

<?php include __DIR__ . '/city_map.php'; ?>
<?php if (
    (
        stripos($city, 'dwarka') !== false ||
        stripos($city, 'lajpat nagar') !== false ||
        stripos($state, 'delhi') !== false
    ) &&
    isset($htmlcontent8)
): ?>
<section class="py-4 bg-light">
    <div class="container">
        <?= $htmlcontent8 ?>
    </div>
</section>
<?php endif; ?>
