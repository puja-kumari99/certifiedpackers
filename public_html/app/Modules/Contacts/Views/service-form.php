<div class="cp-quote-card cp-quote-card-flat overflow-hidden">
    <div class="cp-bg-black text-white text-center py-3 px-3">
        <p class="h5 mb-0 fw-bold">
            <i class="bi bi-send-fill cp-text-blue me-2"></i> Get Free Quote
        </p>
    </div>

    <div class="p-4">
        <form method="post" id="cityform" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="cityresult">
            <div class="row g-3">
                <div class="col-lg-6 field-wrap">
                    <div class="input-group">
                        <span class="input-group-text cp-input-icon">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input type="text" name="name" class="form-control cp-form-control" placeholder="Full Name">
                    </div>
                </div>
                <div class="col-lg-6 field-wrap">
                    <div class="input-group">
                        <span class="input-group-text cp-input-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </span>
                        <input type="tel" name="phone" class="form-control cp-form-control" placeholder="10-Digit Mobile" minlength="10" maxlength="10">
                    </div>
                </div>
                <div class="col-lg-6 field-wrap">
                    <div class="input-group">
                        <span class="input-group-text cp-input-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </span>
                        <input type="text" name="mfrom" class="form-control cp-form-control" placeholder="Moving From" value="<?= !empty($city) ? esc($city) : '' ?>">
                    </div>
                </div>
                <div class="col-lg-6 field-wrap">
                    <div class="input-group">
                        <span class="input-group-text cp-input-icon">
                            <i class="bi bi-pin-map-fill"></i>
                        </span>
                        <input type="text" name="mto" class="form-control cp-form-control" placeholder="Moving To">
                    </div>
                </div>
                <div class="col-6 field-wrap">
                    <input type="date" name="moving_date" class="form-control cp-form-control" aria-label="Moving Date">
                </div>
                <div class="col-6 field-wrap">
                    <select name="service_type" class="form-select cp-form-control" aria-label="Service Type">
                        <option value="" selected>Service Type</option>
                        <option value="Household Shifting">Household Shifting</option>
                        <option value="Office Relocation">Office Relocation</option>
                        <option value="Car / Bike Transport">Car / Bike Transport</option>
                        <option value="Air / Rail Cargo">Air / Rail Cargo</option>
                    </select>
                </div>
                <div class="col-12 d-grid">
                    <button type="submit" id="citysubmitbtn" class="btn cp-btn-blue py-2">
                        <i class="bi bi-send-fill me-2"></i> Get Free Estimate
                    </button>
                </div>
            </div>
            <div class="mt-3" id="cityresult"></div>
        </form>
    </div>

    <div class="bg-white border-top text-center py-2">
        <small class="text-muted fw-semibold">
            <i class="bi bi-shield-check cp-text-blue me-1"></i> 100% Safe, Insured &amp; Transparent Pricing
        </small>
    </div>
</div>
