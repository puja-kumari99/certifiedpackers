<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-animate="bottom" data-delay="1">
                <div class="cp-about-media">
                    <img src="<?= base_url('assets/images/gallery/gallery1.webp') ?>" alt="<?= esc($company3) ?> crew loading packed boxes and furniture" class="img-fluid w-100 cp-about-img" loading="lazy">
                    <div class="cp-about-badge-float position-absolute bottom-0 start-0 m-3 p-3">
                        <p class="h4 fw-bold mb-0">8 Hubs Pan-India</p>
                        <p class="small mb-0 opacity-75">Navi Mumbai | Delhi NCR | Hyderabad</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-animate="bottom" data-delay="2">
                <span class="cp-eyebrow mb-2">Company Profile</span>
                <h2 class="cp-display-h2 mb-3">Home Shifting, Office Moves &amp; <strong class="fw-bold">Cargo Across India</strong></h2>
                <p class="cp-lead-copy mb-3">
                    <?= esc($company3) ?> coordinates local and intercity household shifting, corporate office moves, enclosed car and bike transport, CCTV warehousing, and domestic or international air and rail cargo across India.
                </p>
                <p class="small text-muted mb-4 lh-lg">
                    If you are moving a 1BHK apartment inside Navi Mumbai or Delhi NCR, shifting IT workstations in Gurugram or Noida, or sending parcels to Hyderabad, our regional desk handles the pre-move video survey, 5-layer packing materials, Bilty (LR) paperwork, and GST invoice under one supervisor.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="cp-inner-card-tint p-3 h-100">
                            <span class="cp-bento-icon-box bg-white mb-2"><i class="bi bi-bullseye"></i></span>
                            <h3 class="h6 fw-bold text-dark mb-1">How We Quote</h3>
                            <p class="small text-muted mb-0">Check actual inventory, floors, and distance first, then issue a written itemized estimate before move day.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="cp-inner-card-tint p-3 h-100">
                            <span class="cp-bento-icon-box bg-white mb-2"><i class="bi bi-eye-fill"></i></span>
                            <h3 class="h6 fw-bold text-dark mb-1">How We Deliver</h3>
                            <p class="small text-muted mb-0">Clear packing lists, closed-body GPS-tracked trucks, Bilty (LR) copies, and steady coordinator support.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
                        <span>Request Free Estimate</span>
                        <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                    </button>
                    <a href="<?= site_url('contacts') ?>" class="btn cp-btn-pill-white">
                        <span>Our 8 Branches</span>
                        <span class="cp-arrow-badge"><i class="bi bi-geo-alt-fill"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4" data-animate="bottom" data-delay="1">
            <div class="col-lg-6">
                <span class="cp-eyebrow mb-2">People &amp; Systems</span>
                <h2 class="cp-display-h2 mb-0">How We Keep <strong class="fw-bold">Every Move Organized</strong></h2>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <p class="cp-lead-copy mb-0">
                    Each booking runs through our own regional dispatch offices with regular packing staff, enclosed carriers, and one coordinator from pickup to unloading.
                </p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-3" data-animate="bottom" data-delay="1">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-box-seam-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">5-Layer Packing Crew</h3>
                    <p class="small text-muted mb-0 lh-base">Corrugated roll sheets, bubble wrap, EPE foam, stretch film, and custom wooden crates for glass and TVs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-animate="bottom" data-delay="2">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-shield-check"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Insurance &amp; Bilty</h3>
                    <p class="small text-muted mb-0 lh-base">Optional declared-value transit cover alongside itemized GST bills and Lorry Receipt (LR) paperwork.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-animate="bottom" data-delay="3">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-airplane-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">Road, Rail &amp; Air Fleet</h3>
                    <p class="small text-muted mb-0 lh-base">Closed-body container trucks, Rajdhani Express rail parcel, and priority air cargo options.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-animate="bottom" data-delay="4">
                <div class="cp-inner-card p-4 h-100">
                    <span class="cp-bento-icon-box mb-3"><i class="bi bi-geo-alt-fill"></i></span>
                    <h3 class="h6 fw-bold text-dark mb-2">GPS Fleet Tracking</h3>
                    <p class="small text-muted mb-0 lh-base">Live vehicle tracking on intercity highway routes plus direct phone and WhatsApp status checks.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('Modules\About\Views\work_process') ?>
<?= view('Modules\About\Views\clients_widget') ?>
