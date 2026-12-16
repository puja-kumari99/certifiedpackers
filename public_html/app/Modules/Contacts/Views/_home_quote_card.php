<div class="cp-quote-frame" id="homeQuoteForm">
    <div class="cp-quote-banner">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="cp-dot-pulse"></span>
                <span class="small fw-semibold text-white">Direct Coordinator Estimate</span>
            </div>
            <span class="cp-hero-quote-badge">
                <i class="bi bi-clock-fill me-1"></i> 15-Min Reply
            </span>
        </div>
    </div>

    <div class="cp-quote-inner">
        <div class="mb-3 pb-2 border-bottom">
            <h3 class="h5 fw-bold text-dark mb-1">Get your free moving quote</h3>
            <p class="small text-muted mb-0">Share a few details and we will reply with an itemized estimate.</p>
        </div>

        <form method="post" id="homeSplitQuoteForm" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="homeQuoteResult">
            <div class="row g-2 g-sm-3 mb-2 mb-sm-3">
                <div class="col-sm-6 field-wrap">
                    <label for="hqName" class="cp-quote-label">Your Name</label>
                    <input type="text" id="hqName" name="name" class="form-control cp-quote-input" placeholder="Full name">
                </div>
                <div class="col-sm-6 field-wrap">
                    <label for="hqPhone" class="cp-quote-label">Mobile Number</label>
                    <input type="tel" id="hqPhone" name="phone" class="form-control cp-quote-input" placeholder="10-digit mobile" minlength="10" maxlength="10">
                </div>
            </div>

            <div class="row g-2 g-sm-3 mb-3">
                <div class="col-sm-6 field-wrap">
                    <label for="hqFrom" class="cp-quote-label">Moving From</label>
                    <input type="text" id="hqFrom" name="mfrom" class="form-control cp-quote-input" placeholder="e.g. Kharghar / Dwarka" value="<?= !empty($city) ? esc($city) : '' ?>">
                </div>
                <div class="col-sm-6 field-wrap">
                    <label for="hqTo" class="cp-quote-label">Moving To</label>
                    <input type="text" id="hqTo" name="mto" class="form-control cp-quote-input" placeholder="e.g. Hyderabad / Pune">
                </div>
            </div>

            <div class="mb-3">
                <span class="cp-quote-label d-block">Move / Service Size</span>
                <?php $quoteSizes = ['1 RK / 1 BHK', '2 BHK', '3 BHK', '4 BHK or villa', 'Office', 'Car or bike', 'Air / Rail cargo']; ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($quoteSizes as $i => $size):
                        $chipId = 'hqChip' . ($i + 1);
                    ?>
                        <div>
                            <input type="radio" class="cp-chip-input" name="service_type" id="<?= $chipId ?>" value="<?= esc($size) ?>" <?= $i === 0 ? 'checked' : '' ?>>
                            <label class="cp-chip-label" for="<?= $chipId ?>"><?= esc($size) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="row g-2 g-sm-3 mb-3">
                <div class="col-sm-6 field-wrap">
                    <label for="hqDate" class="cp-quote-label">Moving Date <span class="text-muted fw-normal text-none">(optional)</span></label>
                    <input type="date" id="hqDate" name="moving_date" class="form-control cp-quote-input">
                </div>
                <div class="col-sm-6 field-wrap">
                    <label for="hqEmail" class="cp-quote-label">Email <span class="text-muted fw-normal text-none">(optional)</span></label>
                    <input type="email" id="hqEmail" name="email" class="form-control cp-quote-input" placeholder="For written quote">
                </div>
            </div>

            <button type="submit" class="btn cp-btn-pill-navy w-100 justify-content-between py-2 ps-4 pe-2">
                <span>Get my free quote</span>
                <span class="cp-arrow-badge cp-arrow-badge-blue"><i class="bi bi-arrow-up-right"></i></span>
            </button>

            <div id="homeQuoteResult" class="mt-2"></div>

            <p class="text-center small text-muted mb-0 mt-3">
                Prefer to talk? <a href="<?= $phonehtml ?>" class="fw-bold text-dark text-decoration-none">Call <?= esc($phone) ?></a> | No spam calls.
            </p>
        </form>
    </div>
</div>
