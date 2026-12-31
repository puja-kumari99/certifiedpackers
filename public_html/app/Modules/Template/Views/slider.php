<div class="cp-hero-outer">
    <section class="cp-hero-stage<?= !empty($city) ? ' cp-hero-city' : '' ?>">
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">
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

                <div class="col-12 col-lg-5 col-xl-5">
                    <aside class="cp-hero-side-quote ms-lg-auto" aria-label="Free moving quote">
                        <div class="cp-hero-side-status">
                            <span><i class="bi bi-circle-fill"></i> Direct Coordinator Estimate</span>
                            <span><i class="bi bi-clock-fill"></i> 15-Min Reply</span>
                        </div>

                        <div class="cp-hero-side-panel">
                            <header class="cp-hero-side-heading">
                                <span class="cp-hero-side-kicker">Quick Estimate</span>
                                <h2>Get your free moving quote</h2>
                                <p>Share a few details and we’ll send an itemized estimate.</p>
                            </header>

                            <form method="post" id="heroSideQuoteForm" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="heroSideQuoteResult">
                                <div class="cp-hero-side-grid">
                                    <div class="field-wrap">
                                        <label for="heroSideName">Your Name</label>
                                        <input type="text" id="heroSideName" name="name" placeholder="Full name">
                                    </div>
                                    <div class="field-wrap">
                                        <label for="heroSidePhone">Mobile Number</label>
                                        <input type="tel" id="heroSidePhone" name="phone" placeholder="10-digit mobile" minlength="10" maxlength="10">
                                    </div>
                                    <div class="field-wrap">
                                        <label for="heroSideFrom">Moving From</label>
                                        <input type="text" id="heroSideFrom" name="mfrom" placeholder="Origin city" value="<?= !empty($city) ? esc($city) : '' ?>">
                                    </div>
                                    <div class="field-wrap">
                                        <label for="heroSideTo">Moving To</label>
                                        <input type="text" id="heroSideTo" name="mto" placeholder="Destination city">
                                    </div>
                                </div>

                                <fieldset class="cp-hero-side-services">
                                    <legend>Move / Service Size</legend>
                                    <?php $heroSideSizes = ['1 RK / 1 BHK', '2 BHK', '3 BHK', '4 BHK or villa', 'Office', 'Car or bike', 'Air / Rail cargo']; ?>
                                    <div class="cp-hero-side-chips">
                                        <?php foreach ($heroSideSizes as $i => $size):
                                            $chipId = 'heroSideChip' . ($i + 1);
                                        ?>
                                            <div>
                                                <input type="radio" name="service_type" id="<?= $chipId ?>" value="<?= esc($size) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                                                <label for="<?= $chipId ?>"><?= esc($size) ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>

                                <div class="cp-hero-side-grid cp-hero-side-grid-bottom">
                                    <div class="field-wrap">
                                        <label for="heroSideDate">Moving Date <span>(optional)</span></label>
                                        <input type="date" id="heroSideDate" name="moving_date">
                                    </div>
                                    <div class="field-wrap">
                                        <label for="heroSideEmail">Email <span>(optional)</span></label>
                                        <input type="email" id="heroSideEmail" name="email" placeholder="For written quote">
                                    </div>
                                </div>

                                <button type="submit" class="cp-hero-side-submit">
                                    <span>Get my free quote</span>
                                    <i class="bi bi-arrow-up-right"></i>
                                </button>
                                <div id="heroSideQuoteResult" class="cp-hero-side-result"></div>

                                <p class="cp-hero-side-call">
                                    Prefer to talk? <a href="<?= $phonehtml ?>">Call <?= esc($phone) ?></a> <span>|</span> No spam calls.
                                </p>
                            </form>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</div>
