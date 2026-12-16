<?= view('Modules\Contacts\Views\quotemodal') ?>

<nav class="navbar navbar-expand-lg cp-pill-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand cp-navbar-brand d-flex align-items-center py-0" href="<?= site_url() ?>">
            <span class="cp-nav-logo-pill">
                <span class="cp-nav-emblem">
                    <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?> Logo" class="cp-logo-img">
                </span>
                <span class="cp-nav-brand-text">
                    <span class="cp-nav-brand-title">Certified</span>
                    <span class="cp-nav-brand-sub">Packers &amp; Movers</span>
                </span>
            </span>
        </a>

        <div class="d-flex align-items-center gap-2 d-lg-none flex-shrink-0">
            <a href="<?= $phonehtml ?>" class="btn cp-mobile-quote-pill" aria-label="Call <?= esc($phone) ?>">
                <i class="bi bi-telephone-fill"></i>
            </a>
            <button class="navbar-toggler cp-toggler cp-mobile-menu-btn shadow-none d-inline-flex align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#navOffcanvas" aria-controls="navOffcanvas" aria-label="Toggle navigation">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse d-none d-lg-flex justify-content-between align-items-center" id="navbarMainContent">
            <ul class="navbar-nav cp-nav-pill-group mx-auto mb-0 align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link cp-nav-link" href="<?= site_url() ?>">Home</a>
                </li>

                <li class="nav-item dropdown cp-nav-dropdown">
                    <a class="nav-link cp-nav-link dropdown-toggle" href="<?= site_url('services') ?>" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Services
                    </a>
                    <div class="dropdown-menu cp-dropdown-menu cp-dropdown-services" aria-labelledby="servicesDropdown">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="cp-drop-kicker">Relocation &amp; Vehicles</div>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('home-shifting-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-house-door-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Home Shifting</span>
                                        <span class="cp-drop-sub">1 RK to 4 BHK room-by-room moves</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('office-shifting-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-briefcase-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Office Relocation</span>
                                        <span class="cp-drop-sub">IT racks, desks &amp; weekend shifts</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('car-transportation-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-car-front-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Bike &amp; Car Transport</span>
                                        <span class="cp-drop-sub">Enclosed scratch-free carriers</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('packing-unpacking-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-box-seam-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">5-Layer Packing</span>
                                        <span class="cp-drop-sub">Foam, bubble wrap &amp; wood crates</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('loading-unloading-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-truck"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Loading &amp; Unloading</span>
                                        <span class="cp-drop-sub">Trained in-house lifting crew</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('door-to-door-shifting-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-door-open-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Door-to-Door Shifting</span>
                                        <span class="cp-drop-sub">Single-point move coordinator</span>
                                    </span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <div class="cp-drop-kicker">Cargo &amp; Specialty</div>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('air-cargo-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-airplane-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Air Cargo Services</span>
                                        <span class="cp-drop-sub">Domestic &amp; international freight</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('rail-cargo-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-train-front-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Rail &amp; Rajdhani Cargo</span>
                                        <span class="cp-drop-sub">Fast express train parcel links</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('same-day-cargo-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-lightning-charge-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Same Day Cargo</span>
                                        <span class="cp-drop-sub">Priority urgent dispatch</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('transport-cargo-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-box2-fill"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Container Road Cargo</span>
                                        <span class="cp-drop-sub">Closed FTL &amp; PTL trucks</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('warehousing-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-boxes"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Warehousing &amp; Storage</span>
                                        <span class="cp-drop-sub">24/7 CCTV palletized bays</span>
                                    </span>
                                </a>
                                <a class="dropdown-item cp-dropdown-item" href="<?= site_url('transit-insurance-services') ?>">
                                    <span class="cp-drop-icon"><i class="bi bi-shield-check"></i></span>
                                    <span class="cp-drop-text">
                                        <span class="cp-drop-title">Transit Insurance</span>
                                        <span class="cp-drop-sub">All-risk protection &amp; GST bill</span>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="cp-drop-footer mt-3">
                            <a href="<?= site_url('services') ?>" class="cp-drop-footer-link">
                                <span>Explore all services overview</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <a href="<?= site_url('plants-pets-transport-services') ?>" class="cp-drop-footer-link cp-drop-footer-muted">
                                <i class="bi bi-heart-fill text-danger me-1"></i>
                                <span>Plants &amp; Pets Relocation</span>
                            </a>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown cp-nav-dropdown">
                    <a class="nav-link cp-nav-link dropdown-toggle" href="<?= site_url('about') ?>" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        About
                    </a>
                    <div class="dropdown-menu cp-dropdown-menu cp-dropdown-about" aria-labelledby="aboutDropdown">
                        <div class="cp-drop-kicker">About <?= esc($company3) ?></div>
                        <a class="dropdown-item cp-dropdown-item" href="<?= site_url('about') ?>">
                            <span class="cp-drop-icon"><i class="bi bi-building-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Company Profile</span>
                                <span class="cp-drop-sub">15+ years &amp; 8 regional hubs</span>
                            </span>
                        </a>
                        <a class="dropdown-item cp-dropdown-item" href="<?= site_url('why-choose-us') ?>">
                            <span class="cp-drop-icon"><i class="bi bi-patch-check-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Why Choose Us</span>
                                <span class="cp-drop-sub">Trained crews &amp; transparent billing</span>
                            </span>
                        </a>
                        <a class="dropdown-item cp-dropdown-item" href="<?= site_url('testimonials') ?>">
                            <span class="cp-drop-icon"><i class="bi bi-chat-quote-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Testimonials</span>
                                <span class="cp-drop-sub">Verified customer feedback</span>
                            </span>
                        </a>
                        <a class="dropdown-item cp-dropdown-item" href="<?= site_url('clients') ?>">
                            <span class="cp-drop-icon"><i class="bi bi-people-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Our Clients</span>
                                <span class="cp-drop-sub">SBI, Wipro, Infosys &amp; enterprises</span>
                            </span>
                        </a>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link cp-nav-link" href="<?= site_url('our-network') ?>">Network</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cp-nav-link" href="<?= site_url('photo-gallery') ?>">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cp-nav-link" href="<?= site_url('contacts') ?>">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <div class="dropdown cp-nav-dropdown d-none d-lg-block">
                    <button class="btn cp-phone-pill dropdown-toggle d-inline-flex align-items-center gap-2" type="button" id="navPhoneDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bi bi-telephone-fill cp-text-blue"></i>
                        <span><?= esc($phone) ?></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end cp-dropdown-menu cp-phone-megamenu" aria-labelledby="navPhoneDropdown">
                        <div class="cp-phone-hero-card d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                            <div>
                                <div class="cp-phone-hero-eyebrow">Main Helpline &amp; WhatsApp</div>
                                <div class="cp-phone-hero-number"><?= esc($phone) ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?= $phonehtml ?>" class="btn cp-phone-hero-call">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span>Call</span>
                                </a>
                                <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="btn cp-phone-hero-wa">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>WhatsApp</span>
                                </a>
                            </div>
                        </div>

                        <div class="cp-phone-branch-kicker mb-2">Or Call Your Nearest Branch</div>

                        <?php $navBranches = !empty($branches) ? $branches : []; ?>
                        <div class="row g-2 mb-3">
                            <?php foreach ($navBranches as $branch): ?>
                                <div class="col-sm-6">
                                    <a href="<?= esc($branch['phonehtml']) ?>" class="cp-branch-drop-link">
                                        <span class="cp-branch-drop-phone"><?= esc($branch['phone']) ?></span>
                                        <span class="cp-branch-drop-loc">
                                            <?= esc($branch['name']) ?> | <?= esc($branch['badge']) ?>
                                        </span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                            <a href="<?= site_url('contacts') ?>" class="small fw-bold cp-text-blue text-decoration-none d-inline-flex align-items-center gap-1">
                                <span>All <?= count($navBranches) ?> branch addresses</span>
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                            <a href="<?= $mailhtml ?>" class="small text-muted text-decoration-none">
                                <i class="bi bi-envelope-fill me-1"></i> <?= esc($mail) ?>
                            </a>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn cp-btn-blue cp-pill-cta d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <span>Free Quote</span>
                    <i class="bi bi-arrow-up-right"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end d-lg-none cp-offcanvas" tabindex="-1" id="navOffcanvas" aria-labelledby="navOffcanvasLabel">
    <div class="offcanvas-header cp-offcanvas-header">
        <span class="offcanvas-title d-flex align-items-center gap-2" id="navOffcanvasLabel">
            <span class="cp-nav-emblem">
                <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?> Logo" class="cp-logo-img">
            </span>
            <span class="cp-nav-brand-text">
                <span class="cp-nav-brand-title text-white">Certified</span>
                <span class="cp-nav-brand-sub cp-text-sky">Packers &amp; Movers</span>
            </span>
        </span>
        <button type="button" class="cp-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="offcanvas-body cp-offcanvas-body p-3">
        <div class="cp-drop-kicker mb-2">Navigation</div>
        <ul class="navbar-nav gap-1">
            <li class="nav-item">
                <a class="nav-link cp-mobile-link" href="<?= site_url() ?>">
                    <span class="cp-drop-icon"><i class="bi bi-house-door-fill"></i></span>
                    <span>Home</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link cp-mobile-link justify-content-between" href="#mobileServicesDropdown" data-bs-toggle="collapse" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <span class="cp-drop-icon"><i class="bi bi-box-seam-fill"></i></span>
                        <span>Services</span>
                    </span>
                    <i class="bi bi-chevron-down small cp-mobile-chevron"></i>
                </a>
                <div class="collapse" id="mobileServicesDropdown">
                    <div class="cp-mobile-drop-panel">
                        <a href="<?= site_url('services') ?>" class="cp-mobile-subfeatured mb-2">
                            <span class="d-flex align-items-center gap-2">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-grid-fill"></i></span>
                                <span>All Services Overview</span>
                            </span>
                            <i class="bi bi-arrow-up-right"></i>
                        </a>

                        <div class="cp-drop-kicker">Relocation &amp; Vehicles</div>
                        <div class="cp-mobile-subgrid mb-2">
                            <a class="cp-mobile-subtile" href="<?= site_url('home-shifting-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-house-door-fill"></i></span>
                                <span>Home Shifting</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('office-shifting-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-briefcase-fill"></i></span>
                                <span>Office Moves</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('car-transportation-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-car-front-fill"></i></span>
                                <span>Car &amp; Bike</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('packing-unpacking-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-box-seam-fill"></i></span>
                                <span>5-Layer Packing</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('loading-unloading-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-truck"></i></span>
                                <span>Loading Crew</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('door-to-door-shifting-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-door-open-fill"></i></span>
                                <span>Door-to-Door</span>
                            </a>
                        </div>

                        <div class="cp-drop-kicker">Cargo &amp; Specialty</div>
                        <div class="cp-mobile-subgrid">
                            <a class="cp-mobile-subtile" href="<?= site_url('air-cargo-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-airplane-fill"></i></span>
                                <span>Air Cargo</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('rail-cargo-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-train-front-fill"></i></span>
                                <span>Rail Cargo</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('same-day-cargo-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-lightning-charge-fill"></i></span>
                                <span>Same Day</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('transport-cargo-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-box2-fill"></i></span>
                                <span>Road Freight</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('warehousing-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-boxes"></i></span>
                                <span>Warehousing</span>
                            </a>
                            <a class="cp-mobile-subtile" href="<?= site_url('transit-insurance-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-shield-check"></i></span>
                                <span>Insurance</span>
                            </a>
                            <a class="cp-mobile-subtile cp-mobile-subtile-wide" href="<?= site_url('plants-pets-transport-services') ?>">
                                <span class="cp-mobile-subtile-icon"><i class="bi bi-heart-fill text-danger"></i></span>
                                <span>Plants &amp; Pets Relocation</span>
                            </a>
                        </div>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link cp-mobile-link justify-content-between" href="#mobileAboutDropdown" data-bs-toggle="collapse" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <span class="cp-drop-icon"><i class="bi bi-building-fill"></i></span>
                        <span>About Us</span>
                    </span>
                    <i class="bi bi-chevron-down small cp-mobile-chevron"></i>
                </a>
                <div class="collapse" id="mobileAboutDropdown">
                    <div class="cp-mobile-drop-panel">
                        <a class="cp-mobile-subrow" href="<?= site_url('about') ?>">
                            <span class="cp-mobile-subtile-icon"><i class="bi bi-building-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Company Profile</span>
                                <span class="cp-drop-sub">15+ years &amp; 8 regional hubs</span>
                            </span>
                        </a>
                        <a class="cp-mobile-subrow" href="<?= site_url('why-choose-us') ?>">
                            <span class="cp-mobile-subtile-icon"><i class="bi bi-patch-check-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Why Choose Us</span>
                                <span class="cp-drop-sub">Verified crews &amp; GST billing</span>
                            </span>
                        </a>
                        <a class="cp-mobile-subrow" href="<?= site_url('testimonials') ?>">
                            <span class="cp-mobile-subtile-icon"><i class="bi bi-chat-quote-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Testimonials</span>
                                <span class="cp-drop-sub">Verified customer feedback</span>
                            </span>
                        </a>
                        <a class="cp-mobile-subrow" href="<?= site_url('clients') ?>">
                            <span class="cp-mobile-subtile-icon"><i class="bi bi-people-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">Our Clients</span>
                                <span class="cp-drop-sub">Banks, IT &amp; enterprises</span>
                            </span>
                        </a>
                        <a class="cp-mobile-subrow" href="<?= site_url('faqs') ?>">
                            <span class="cp-mobile-subtile-icon"><i class="bi bi-question-circle-fill"></i></span>
                            <span class="cp-drop-text">
                                <span class="cp-drop-title">FAQs</span>
                                <span class="cp-drop-sub">Pricing, packing &amp; insurance</span>
                            </span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link cp-mobile-link" href="<?= site_url('our-network') ?>">
                    <span class="cp-drop-icon"><i class="bi bi-diagram-3-fill"></i></span>
                    <span>Pan-India Network</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link cp-mobile-link" href="<?= site_url('photo-gallery') ?>">
                    <span class="cp-drop-icon"><i class="bi bi-images"></i></span>
                    <span>Photo Gallery</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link cp-mobile-link" href="<?= site_url('contacts') ?>">
                    <span class="cp-drop-icon"><i class="bi bi-geo-alt-fill"></i></span>
                    <span>Contact &amp; Branches</span>
                </a>
            </li>
        </ul>

        <div class="cp-branch-hq-card p-3 mt-3">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <span class="cp-phone-hero-eyebrow mb-0">24/7 Dispatch Desk</span>
                <span class="cp-dot-pulse"></span>
            </div>
            <p class="small text-white-50 mb-3">Speak with our nearest hub for a quick moving estimate.</p>
            <div class="d-grid gap-2">
                <button type="button" class="btn cp-btn-pill-blue justify-content-between" data-bs-dismiss="offcanvas" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <span>Get Free Estimate</span>
                    <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                </button>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-glass w-100 justify-content-center px-2">
                            <i class="bi bi-telephone-fill"></i>
                            <span>Call</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="btn cp-btn-pill-glass w-100 justify-content-center px-2">
                            <i class="bi bi-whatsapp text-success"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
                <a href="<?= $mailhtml ?>" class="small text-white-50 text-decoration-none text-center pt-1">
                    <i class="bi bi-envelope-fill cp-text-sky me-1"></i> <?= esc($mail) ?>
                </a>
            </div>
        </div>
    </div>
</div>
