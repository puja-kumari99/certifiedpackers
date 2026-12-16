<div class="modal fade" id="qteModal" tabindex="-1" aria-labelledby="qteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered cp-quote-modal-dialog">
    <div class="modal-content border-0 shadow-lg overflow-hidden rounded-4">
      <div class="row g-0">
        <div class="col-lg-5 cp-modal-sidebar p-4 p-lg-4 d-flex flex-column justify-content-between text-white">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-3 mb-lg-4">
              <div class="d-flex align-items-center gap-2">
                <span class="cp-modal-logo-wrap">
                  <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= $company3 ?> Logo" class="cp-modal-logo">
                </span>
                <span class="fw-bold small lh-sm"><?= $company3 ?></span>
              </div>
              <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <p class="fs-4 fw-bold mb-2">Get a Free Moving Estimate</p>
            <p class="small text-white-50 mb-4 d-none d-sm-block">
              Fill in your details and our relocation team will get back to you with a transparent, no-obligation quote.
            </p>

            <div class="d-none d-lg-grid gap-3 mb-4">
              <div class="d-flex align-items-center gap-3">
                <span class="cp-modal-feat-icon"><i class="bi bi-shield-check"></i></span>
                <span class="small fw-semibold">No hidden charges</span>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="cp-modal-feat-icon"><i class="bi bi-clock-fill"></i></span>
                <span class="small fw-semibold">Response within 30 mins</span>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="cp-modal-feat-icon"><i class="bi bi-truck"></i></span>
                <span class="small fw-semibold">Pan-India coverage</span>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span class="cp-modal-feat-icon"><i class="bi bi-headset"></i></span>
                <span class="small fw-semibold">24/7 customer support</span>
              </div>
            </div>
          </div>

          <div class="pt-3 border-top border-white border-opacity-25 d-none d-lg-block">
            <a href="<?= $phonehtml ?>" class="text-white text-decoration-none fw-bold d-inline-flex align-items-center gap-2">
              <i class="bi bi-telephone-fill"></i>
              <span><?= $phone ?></span>
            </a>
          </div>
        </div>

        <div class="col-lg-7 bg-white p-4 p-lg-4">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h5 class="modal-title fw-bold text-dark mb-0" id="qteModalLabel">Request a Quote</h5>
            <button type="button" class="cp-modal-close d-none d-lg-inline-flex align-items-center justify-content-center" data-bs-dismiss="modal" aria-label="Close">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>

          <form method="post" id="quotemodal" class="ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="resultquotemodal">
            <div class="mb-3 field-wrap">
              <label for="modalQuoteName" class="cp-modal-label">Your Name</label>
              <div class="input-group cp-modal-input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" class="form-control cp-form-control" name="name" id="modalQuoteName" placeholder="Enter your full name">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-6 field-wrap">
                <label for="modalQuotePhone" class="cp-modal-label">Mobile Number</label>
                <div class="input-group cp-modal-input-group">
                  <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                  <input type="tel" class="form-control cp-form-control" name="phone" id="modalQuotePhone" placeholder="Your mobile number" minlength="10" maxlength="10">
                </div>
              </div>
              <div class="col-sm-6 field-wrap">
                <label for="modalQuoteEmail" class="cp-modal-label">Email Address</label>
                <div class="input-group cp-modal-input-group">
                  <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                  <input type="email" class="form-control cp-form-control" name="email" id="modalQuoteEmail" placeholder="Your email address">
                </div>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-6 field-wrap">
                <label for="mfrom" class="cp-modal-label">Moving From</label>
                <div class="input-group cp-modal-input-group">
                  <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                  <input type="text" class="form-control cp-form-control" name="mfrom" id="mfrom" placeholder="Origin city" value="<?= !empty($city) ? esc($city) : '' ?>">
                </div>
              </div>
              <div class="col-sm-6 field-wrap">
                <label for="mto" class="cp-modal-label">Moving To</label>
                <div class="input-group cp-modal-input-group">
                  <span class="input-group-text"><i class="bi bi-crosshair"></i></span>
                  <input type="text" class="form-control cp-form-control" name="mto" id="mto" placeholder="Destination city">
                </div>
              </div>
            </div>

            <div class="mb-3 field-wrap">
              <label for="modalQuoteMessage" class="cp-modal-label">
                Message <span class="text-muted text-none fw-normal">(Optional)</span>
              </label>
              <div class="input-group cp-modal-input-group align-items-start">
                <span class="input-group-text pt-2"><i class="bi bi-chat-dots-fill"></i></span>
                <textarea name="message" id="modalQuoteMessage" class="form-control cp-form-control" rows="3" placeholder="Any specific requirements or questions..."></textarea>
              </div>
            </div>

            <div id="resultquotemodal" class="mb-3"></div>

            <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
              <button type="reset" class="btn cp-modal-clear px-3 py-2" data-clear-target="#resultquotemodal">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Clear
              </button>
              <button type="submit" id="submitbquotemodal" class="btn cp-btn-blue px-4 py-2 text-uppercase small fw-bold">
                <i class="bi bi-send-fill me-2"></i> Submit Enquiry
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
