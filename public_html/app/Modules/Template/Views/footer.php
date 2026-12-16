<div class="cp-footer-outer">
    <footer class="cp-footer-stage">
        <div class="container py-4 py-lg-5 px-lg-4">
            <div class="cp-footer-cta-strip pb-4 mb-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-7">
                        <span class="cp-eyebrow mb-2">Plan Your Relocation</span>
                        <p class="h4 fw-bold text-white mb-1">Ready for a safe, on-time move across India?</p>
                        <p class="small text-white-50 mb-0">
                            Speak directly with a move coordinator for household shifting, office relocation, car carrier, or air &amp; rail cargo estimates.
                        </p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
                            <span>Get a Free Quote</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                        </button>
                        <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-glass">
                            <span>Call <?= esc($phone) ?></span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-telephone-fill"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="cp-footer-logo-wrap">
                            <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?> Logo" class="cp-footer-logo">
                        </span>
                        <div class="min-w-0">
                            <span class="d-block cp-footer-brand-name"><?= esc($company3) ?></span>
                            <span class="small cp-text-blue fw-semibold">Relocation &amp; Cargo Experts</span>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-3">
                        Safe, insured home shifting, office relocation, vehicle transport, and air, rail &amp; road cargo services from 8 regional hubs.
                    </p>
                    <ul class="cp-footer-links mb-3">
                        <li><a href="<?= $phonehtml ?>"><i class="bi bi-telephone-fill cp-text-blue"></i> <?= esc($phone) ?></a></li>
                        <li><a href="<?= $phonehtml1 ?>"><i class="bi bi-telephone-fill cp-text-blue"></i> <?= esc($phone1) ?></a></li>
                        <li><a href="<?= $mailhtml ?>"><i class="bi bi-envelope-fill cp-text-blue"></i> <?= esc($mail) ?></a></li>
                        <li><a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp text-success"></i> WhatsApp Support</a></li>
                    </ul>
                    <div class="cp-footer-hours small">
                        <div class="d-flex align-items-center gap-2 text-white fw-semibold mb-1">
                            <i class="bi bi-clock-fill cp-text-blue"></i> 24/7 Moving Helpline
                        </div>
                        <div class="text-white-50">GST Billing &amp; Insured Pan-India Relocation</div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <p class="cp-footer-col-title">Company</p>
                    <ul class="cp-footer-links">
                        <li><a href="<?= site_url() ?>"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="<?= site_url('about') ?>"><i class="bi bi-chevron-right"></i> About Us</a></li>
                        <li><a href="<?= site_url('why-choose-us') ?>"><i class="bi bi-chevron-right"></i> Why Choose Us</a></li>
                        <li><a href="<?= site_url('services') ?>"><i class="bi bi-chevron-right"></i> All Services</a></li>
                        <li><a href="<?= site_url('clients') ?>"><i class="bi bi-chevron-right"></i> Our Clients</a></li>
                        <li><a href="<?= site_url('our-network') ?>"><i class="bi bi-chevron-right"></i> Pan-India Network</a></li>
                        <li><a href="<?= site_url('photo-gallery') ?>"><i class="bi bi-chevron-right"></i> Photo Gallery</a></li>
                        <li><a href="<?= site_url('testimonials') ?>"><i class="bi bi-chevron-right"></i> Testimonials</a></li>
                        <li><a href="<?= site_url('contacts') ?>"><i class="bi bi-chevron-right"></i> Contact Directory</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <p class="cp-footer-col-title">Services</p>
                    <ul class="cp-footer-links">
                        <li><a href="<?= site_url('home-shifting-services') ?>"><i class="bi bi-chevron-right"></i> Home Shifting</a></li>
                        <li><a href="<?= site_url('office-shifting-services') ?>"><i class="bi bi-chevron-right"></i> Office Relocation</a></li>
                        <li><a href="<?= site_url('car-transportation-services') ?>"><i class="bi bi-chevron-right"></i> Car &amp; Bike Transport</a></li>
                        <li><a href="<?= site_url('air-cargo-services') ?>"><i class="bi bi-chevron-right"></i> Domestic &amp; Intl Air Cargo</a></li>
                        <li><a href="<?= site_url('rail-cargo-services') ?>"><i class="bi bi-chevron-right"></i> Rail &amp; Rajdhani Cargo</a></li>
                        <li><a href="<?= site_url('same-day-cargo-services') ?>"><i class="bi bi-chevron-right"></i> Same Day &amp; Urgent Cargo</a></li>
                        <li><a href="<?= site_url('transport-cargo-services') ?>"><i class="bi bi-chevron-right"></i> Transport &amp; Container Cargo</a></li>
                        <li><a href="<?= site_url('plants-pets-transport-services') ?>"><i class="bi bi-chevron-right"></i> Plants &amp; Pets Transport</a></li>
                        <li><a href="<?= site_url('warehousing-services') ?>"><i class="bi bi-chevron-right"></i> Warehousing &amp; Insurance</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <p class="cp-footer-col-title">Key Branch Hubs</p>
                    <div class="d-grid gap-2">
                        <?php
                        $footerBranches = !empty($branches) ? array_slice($branches, 0, 3) : [];
                        foreach ($footerBranches as $branch):
                        ?>
                        <div class="cp-footer-hub-card">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-white small"><?= esc($branch['name']) ?></span>
                                <span class="badge cp-bg-blue"><?= esc($branch['badge']) ?></span>
                            </div>
                            <p class="cp-footer-branch-addr text-white-50 mb-1"><?= esc($branch['address']) ?></p>
                            <a href="<?= esc($branch['phonehtml']) ?>" class="small text-decoration-none text-white fw-semibold">
                                <i class="bi bi-telephone-fill cp-text-blue me-1"></i> <?= esc($branch['phone']) ?>
                            </a>
                        </div>
                        <?php endforeach; ?>
                        <a href="<?= site_url('contacts') ?>" class="btn cp-btn-pill-glass justify-content-between mt-1">
                            <span>View all 8 branch addresses</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="cp-footer-stage-bottom py-3">
            <div class="container px-lg-4">
                <div class="row align-items-center g-2">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0 small text-white-50">
                            <i class="bi bi-c-circle me-1"></i> <?= date('Y') ?> <strong class="text-white"><?= esc($company3) ?></strong>. All Rights Reserved.
                            <span class="mx-2">|</span>
                            <a href="<?= site_url('privacy-policy') ?>" class="text-white-50 text-decoration-none">Privacy</a>
                            <span class="mx-1">/</span>
                            <a href="<?= site_url('terms-and-conditions') ?>" class="text-white-50 text-decoration-none">Terms</a>
                        </p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="d-inline-flex gap-2">
                            <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="cp-social-btn" aria-label="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="<?= $phonehtml ?>" class="cp-social-btn" aria-label="Call Helpline">
                                <i class="bi bi-telephone-fill"></i>
                            </a>
                            <a href="<?= $mailhtml ?>" class="cp-social-btn" aria-label="Email">
                                <i class="bi bi-envelope-fill"></i>
                            </a>
                            <a href="<?= site_url('contacts') ?>" class="cp-social-btn" aria-label="Locations">
                                <i class="bi bi-geo-alt-fill"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>

<div class="cp-floating-actions d-none d-lg-flex">
    <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="cp-floating-btn cp-floating-whatsapp" aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <a href="<?= $phonehtml ?>" class="cp-floating-btn cp-floating-call" aria-label="Call <?= esc($phone) ?>">
        <i class="bi bi-telephone-fill"></i>
    </a>
</div>

<div class="cp-mobile-dock-wrap d-lg-none">
    <nav class="cp-mobile-dock" aria-label="Mobile quick actions">
        <a href="<?= $phonehtml ?>" class="cp-dock-item">
            <i class="bi bi-telephone"></i>
            <span>Call</span>
        </a>
        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="cp-dock-item cp-dock-wa">
            <i class="bi bi-whatsapp"></i>
            <span>WhatsApp</span>
        </a>
        <a href="<?= site_url() ?>#homeBranches" class="cp-dock-item">
            <i class="bi bi-geo-alt"></i>
            <span>Branches</span>
        </a>
        <button type="button" class="cp-dock-cta" data-bs-toggle="modal" data-bs-target="#qteModal">
            <span>Free Quote</span>
            <i class="bi bi-arrow-up-right"></i>
        </button>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/form.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/form.js') ?>"></script>
<script src="<?= base_url('assets/js/script.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/script.js') ?>"></script>
</body>
</html>
