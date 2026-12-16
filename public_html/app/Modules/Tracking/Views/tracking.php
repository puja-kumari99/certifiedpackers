<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="cp-surface-band py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold fs-3">Consignment Tracking</h2>
                        <p class="text-muted small">Enter your Tracking ID, LR No., or Reference Number.</p>
                    </div>

                    <form id="trackingForm" data-endpoint="<?= site_url('tracking/track') ?>">
                        <div class="input-group input-group-lg mb-3">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-primary"></i>
                            </span>
                            <input type="text"
                                   id="trackingInput"
                                   name="trackingNumber"
                                   class="form-control border-start-0"
                                   placeholder="Enter Tracking Number..."
                                   required
                                   autocomplete="off">
                            <button class="btn btn-primary px-4 fw-bold" type="submit" id="trackBtn">
                                Track <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>

                    <div id="trackingLoader" class="text-center py-4 d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted small mt-2 mb-0">Searching records...</p>
                    </div>

                    <div id="trackingError" class="alert alert-danger d-none mt-3" role="alert"></div>
                </div>

                <div id="trackingResult" class="d-none">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 border-bottom mb-3">
                            <div>
                                <span class="text-muted small d-block">Tracking Number</span>
                                <h4 class="fw-bold mb-0 text-primary" id="resLrNo">-</h4>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold" id="resStatus">Active</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6 col-md-3">
                                <div class="p-2 rounded bg-light">
                                    <span class="text-muted small d-block">Client / Name</span>
                                    <strong class="text-dark" id="resCustomer">-</strong>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-2 rounded bg-light">
                                    <span class="text-muted small d-block">From</span>
                                    <strong class="text-dark" id="resFrom">-</strong>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-2 rounded bg-light">
                                    <span class="text-muted small d-block">To</span>
                                    <strong class="text-dark" id="resTo">-</strong>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-2 rounded bg-light">
                                    <span class="text-muted small d-block">Date</span>
                                    <strong class="text-dark" id="resDeliveryDate">-</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold fs-5 mb-4"><i class="bi bi-clock-history text-primary me-2"></i> Timeline &amp; Updates</h5>
                        <div id="timelineList" class="tracking-timeline position-relative ps-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
