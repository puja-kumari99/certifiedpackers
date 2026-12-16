<form method="post" id="faqform" class="ajax-form" data-url="<?= site_url('contacts/faq') ?>" data-result="resultfaq">
    <div class="row g-3">
        <div class="col-md-6 field-wrap">
            <label for="faqName" class="form-label fw-semibold">Your Name</label>
            <div class="input-group">
                <span class="input-group-text cp-input-icon"><i class="bi bi-person-fill"></i></span>
                <input type="text" class="form-control cp-form-control" id="faqName" name="name" placeholder="Your Name">
            </div>
        </div>
        <div class="col-md-6 field-wrap">
            <label for="faqPhone" class="form-label fw-semibold">Mobile Number</label>
            <div class="input-group">
                <span class="input-group-text cp-input-icon"><i class="bi bi-telephone-fill"></i></span>
                <input type="tel" class="form-control cp-form-control" id="faqPhone" name="phone" placeholder="10-Digit Mobile Number" minlength="10" maxlength="10">
            </div>
        </div>
        <div class="col-12 field-wrap">
            <label for="faqQuestion" class="form-label fw-semibold">Your Question</label>
            <textarea name="question" id="faqQuestion" rows="4" class="form-control cp-form-control" placeholder="Write your relocation or cargo question"></textarea>
        </div>
        <div class="col-12" id="resultfaq"></div>
        <div class="col-12 d-flex gap-2">
            <button id="submitbfaq" type="submit" class="btn cp-btn-blue px-4">
                Submit <i class="bi bi-send-fill ms-1"></i>
            </button>
            <button type="reset" class="btn btn-outline-secondary px-4" data-clear-target="#resultfaq">
                Clear <i class="bi bi-arrow-clockwise ms-1"></i>
            </button>
        </div>
    </div>
</form>
