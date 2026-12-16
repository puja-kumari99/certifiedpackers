<div class="cp-inner-card p-4">
    <span class="cp-eyebrow mb-1">Explore Services</span>
    <p class="h6 fw-bold text-dark mb-3 pb-2 border-bottom">
        All Relocation &amp; Cargo Services
    </p>
    <div>
        <?php
        $link = strtolower((string) (service('uri')->getSegments()[0] ?? ''));
        $sidebarServices = array(
            array('link' => 'home-shifting-services', 'label' => 'Home Shifting', 'icon' => 'bi-house-door'),
            array('link' => 'office-shifting-services', 'label' => 'Office Relocation', 'icon' => 'bi-briefcase'),
            array('link' => 'car-transportation-services', 'label' => 'Bike & Car Transport', 'icon' => 'bi-car-front'),
            array('link' => 'air-cargo-services', 'label' => 'Domestic & Intl Air Cargo', 'icon' => 'bi-airplane'),
            array('link' => 'rail-cargo-services', 'label' => 'Rail & Rajdhani Cargo', 'icon' => 'bi-train-front'),
            array('link' => 'same-day-cargo-services', 'label' => 'Same Day & Urgent Cargo', 'icon' => 'bi-lightning-charge'),
            array('link' => 'transport-cargo-services', 'label' => 'Transport & Container Cargo', 'icon' => 'bi-truck'),
            array('link' => 'plants-pets-transport-services', 'label' => 'Plants & Pets Transport', 'icon' => 'bi-heart'),
            array('link' => 'packing-unpacking-services', 'label' => 'Packing & Unpacking', 'icon' => 'bi-box-seam'),
            array('link' => 'loading-unloading-services', 'label' => 'Loading & Unloading', 'icon' => 'bi-arrow-down-up'),
            array('link' => 'door-to-door-shifting-services', 'label' => 'Door-to-Door Shifting', 'icon' => 'bi-door-open'),
            array('link' => 'warehousing-services', 'label' => 'Warehousing & Storage', 'icon' => 'bi-boxes'),
            array('link' => 'transit-insurance-services', 'label' => 'Transit Insurance', 'icon' => 'bi-shield-check')
        );
        foreach ($sidebarServices as $s):
            $isActive = ($s['link'] === $link) ? 'active' : '';
        ?>
            <a href="<?= site_url($s['link']) ?>" class="cp-service-sidebar-link <?= $isActive ?>">
                <i class="bi <?= $s['icon'] ?>"></i>
                <span><?= esc($s['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
