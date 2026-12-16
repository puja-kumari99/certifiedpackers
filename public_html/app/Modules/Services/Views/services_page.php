<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<?php
$allServices = [
    ['title' => 'Home Shifting', 'tag' => 'Most booked', 'icon' => 'bi-house-door-fill', 'desc' => '1 RK flats to 4 BHK homes packed room by room with bubble wrap, cartons, and bed reassembly.', 'img' => 'assets/images/gallery/gallery2.webp', 'url' => 'home-shifting-services'],
    ['title' => 'Office Relocation', 'tag' => 'Weekend shifts', 'icon' => 'bi-briefcase-fill', 'desc' => 'Workstations, IT racks, monitors, and office files shifted on planned weekend schedules.', 'img' => 'assets/images/gallery/gallery3.webp', 'url' => 'office-shifting-services'],
    ['title' => 'Car & Bike Transport', 'tag' => 'Enclosed fleet', 'icon' => 'bi-car-front-fill', 'desc' => 'Enclosed trailers with wheel stoppers and safety belts, plus foam-crated bike transport.', 'img' => 'assets/images/gallery/gallery8.webp', 'url' => 'car-transportation-services'],
    ['title' => 'Domestic & Intl Air Cargo', 'tag' => 'Air freight', 'icon' => 'bi-airplane-fill', 'desc' => 'Airport-to-door domestic and international air freight for time-bound boxes and parcels.', 'img' => 'assets/images/home/air-cargo.webp', 'url' => 'air-cargo-services'],
    ['title' => 'Rail & Rajdhani Cargo', 'tag' => 'Express train', 'icon' => 'bi-train-front-fill', 'desc' => 'Express railway parcel and Rajdhani train cargo linking major metro cities.', 'img' => 'assets/images/gallery/gallery1.webp', 'url' => 'rail-cargo-services'],
    ['title' => 'Same Day Urgent Cargo', 'tag' => 'Priority courier', 'icon' => 'bi-lightning-charge-fill', 'desc' => 'Time-bound pickup and same-day dispatch for urgent parcels and commercial boxes.', 'img' => 'assets/images/gallery/gallery7.webp', 'url' => 'same-day-cargo-services'],
    ['title' => 'Packing & Unpacking', 'tag' => '5-layer wrap', 'icon' => 'bi-box-seam-fill', 'desc' => 'Corrugated rolls, bubble wrap, stretch film, and wooden crating for glass and appliances.', 'img' => 'assets/images/gallery/gallery4.webp', 'url' => 'packing-unpacking-services'],
    ['title' => 'Road Container Cargo', 'tag' => 'FTL & PTL', 'icon' => 'bi-truck', 'desc' => 'Lockable closed-body container trucks running FTL and shared highway corridors.', 'img' => 'assets/images/gallery/gallery6.webp', 'url' => 'transport-cargo-services'],
    ['title' => 'Warehousing & Storage', 'tag' => 'CCTV 24/7', 'icon' => 'bi-boxes', 'desc' => 'Clean palletized storage bays across Navi Mumbai, NCR & Hyderabad.', 'img' => 'assets/images/home/warehouse-storage.webp', 'url' => 'warehousing-services'],
    ['title' => 'Plants & Pets Transport', 'tag' => 'Dedicated care', 'icon' => 'bi-heart-fill', 'desc' => 'Ventilated road or air movement arranged calmly for indoor plants and household pets.', 'img' => 'assets/images/gallery/gallery5.webp', 'url' => 'plants-pets-transport-services'],
    ['title' => 'Transit Insurance', 'tag' => 'Declared value', 'icon' => 'bi-shield-check', 'desc' => 'Optional declared-value transit cover with itemized GST bills and Bilty (LR) copies.', 'img' => 'assets/images/gallery/gallery6.webp', 'url' => 'transit-insurance-services'],
    ['title' => 'Door-to-Door Shifting', 'tag' => 'Single point', 'icon' => 'bi-door-open-fill', 'desc' => 'Origin pickup to final unloading led by one supervisor and itemized inventory list.', 'img' => 'assets/images/gallery/gallery7.webp', 'url' => 'door-to-door-shifting-services'],
    ['title' => 'Loading & Unloading', 'tag' => 'Careful gear', 'icon' => 'bi-arrow-down-up', 'desc' => 'Trained crew using trolleys, ramps, and cargo belts for appliances and heavy furniture.', 'img' => 'assets/images/gallery/gallery1.webp', 'url' => 'loading-unloading-services'],
];
?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4 pb-lg-2" data-animate="bottom" data-delay="1">
            <div class="col-lg-7">
                <span class="cp-eyebrow mb-2">All Moving &amp; Cargo Options</span>
                <h2 class="cp-display-h2 mb-0">Relocation &amp; Cargo Services <strong class="fw-bold">by <?= esc($company3) ?></strong></h2>
            </div>
            <div class="col-lg-5">
                <p class="cp-lead-copy mb-0">
                    Pick any service below to see how we pack, load, transport, and document household goods, offices, vehicles, and urgent cargo across India.
                </p>
            </div>
        </div>

        <div class="row g-3 g-lg-4">
            <?php foreach ($allServices as $idx => $srv):
                $srvNum = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
            ?>
                <div class="col-12 col-sm-6 col-lg-4" data-animate="bottom" data-delay="<?= ($idx % 3) + 1 ?>">
                    <a href="<?= site_url($srv['url']) ?>" class="cp-srv-card">
                        <div class="cp-srv-media">
                            <img src="<?= base_url($srv['img']) ?>" alt="<?= esc($srv['title']) ?> handled by <?= esc($company3) ?>" loading="lazy">
                            <div class="cp-srv-scrim"></div>
                            <span class="cp-srv-tag"><?= esc($srv['tag']) ?></span>
                            <span class="cp-srv-num"><?= esc($srvNum) ?></span>
                        </div>
                        <div class="cp-srv-body">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="cp-srv-icon"><i class="bi <?= esc($srv['icon']) ?>"></i></span>
                                <h3 class="cp-srv-title mb-0"><?= esc($srv['title']) ?></h3>
                            </div>
                            <p class="cp-srv-desc mb-3"><?= esc($srv['desc']) ?></p>
                            <div class="cp-srv-foot">
                                <span class="cp-srv-more">View details</span>
                                <span class="cp-srv-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= view('Modules\About\Views\work_process') ?>
