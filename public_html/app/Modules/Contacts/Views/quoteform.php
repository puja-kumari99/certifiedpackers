<form method="post" id="qteheroform" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="qteresult">
    <div class="mb-3">
        <span class="cp-quote-label d-block">Relocation Type</span>
        <?php $heroMoveTypes = ['Home Shifting', 'Office Move', 'Car / Bike', 'Air & Rail Cargo']; ?>
        <div class="cp-hero-seg-group">
            <?php foreach ($heroMoveTypes as $idx => $mType):
                $heroTypeId = 'heroMoveType' . ($idx + 1);
            ?>
                <div class="cp-hero-seg-item">
                    <input type="radio" class="cp-chip-input" name="service_type" id="<?= $heroTypeId ?>" value="<?= esc($mType) ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                    <label class="cp-hero-seg-label" for="<?= $heroTypeId ?>"><?= esc($mType) ?></label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row g-2 g-sm-3 mb-2 mb-sm-3">
        <div class="col-sm-6 field-wrap">
            <label for="heroQuoteName" class="cp-quote-label">Your Name</label>
            <input type="text" id="heroQuoteName" class="form-control cp-quote-input" placeholder="Full name" name="name">
        </div>
        <div class="col-sm-6 field-wrap">
            <label for="heroQuotePhone" class="cp-quote-label">Mobile Number</label>
            <input type="tel" id="heroQuotePhone" class="form-control cp-quote-input" placeholder="10-digit mobile" name="phone" minlength="10" maxlength="10">
        </div>
    </div>

    <div class="row g-2 g-sm-3 mb-2 mb-sm-3">
        <div class="col-sm-6 field-wrap">
            <label for="heroQuoteFrom" class="cp-quote-label">Moving From</label>
            <input type="text" id="heroQuoteFrom" class="form-control cp-quote-input" placeholder="Origin city" name="mfrom" value="<?= !empty($city) ? esc($city) : '' ?>">
        </div>
        <div class="col-sm-6 field-wrap">
            <label for="heroQuoteTo" class="cp-quote-label">Moving To</label>
            <input type="text" id="heroQuoteTo" class="form-control cp-quote-input" placeholder="Destination city" name="mto">
        </div>
    </div>

    <div class="row g-2 g-sm-3 mb-3">
        <div class="col-sm-6 field-wrap">
            <label for="heroQuoteDate" class="cp-quote-label">Moving Date</label>
            <input type="date" id="heroQuoteDate" class="form-control cp-quote-input" name="moving_date" aria-label="Moving Date">
        </div>
        <div class="col-sm-6 field-wrap">
            <label for="heroQuoteEmail" class="cp-quote-label">Email <span class="text-muted fw-normal text-none">(Optional)</span></label>
            <input type="email" id="heroQuoteEmail" class="form-control cp-quote-input" placeholder="name@email.com" name="email">
        </div>
    </div>

    <button id="qtesubmitbtn" type="submit" class="btn cp-btn-pill-blue w-100 justify-content-between py-2 ps-4 pe-2">
        <span>Get Instant Quote</span>
        <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
    </button>
    <div id="qteresult" class="mt-2"></div>
</form>
