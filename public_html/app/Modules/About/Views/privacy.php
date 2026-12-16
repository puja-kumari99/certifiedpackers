<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="cp-surface-band py-5">
    <div class="container cp-legal-container py-lg-2">
        <div class="cp-inner-card p-3 p-sm-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="cp-eyebrow mb-1">Document Policy</span>
                <div class="h6 fw-bold text-dark mb-0">Data Protection &amp; User Privacy Commitment</div>
            </div>
            <span class="cp-branch-pill-badge">Last Updated: October 2026</span>
        </div>

        <div class="cp-inner-card p-4 p-lg-5">
            <div class="cp-legal-callout mb-4">
                <p class="small mb-0">
                    <strong>Privacy Commitment:</strong> At <strong><?= esc($company3) ?></strong>, we respect and protect the privacy of all clients, website visitors, and corporate partners when booking our relocation, storage, and cargo services.
                </p>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">1</span>
                    <span>Information We Collect</span>
                </h2>
                <p class="small text-muted mb-2">When you request a quotation, book a survey, or engage our relocation services, we may collect:</p>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Contact Identifiers:</strong> Full name, phone number, mobile number, and email address.</li>
                    <li><strong>Relocation Coordinates:</strong> Origin pickup address, floor details, destination delivery address, and preferred moving dates.</li>
                    <li><strong>Consignment Inventory:</strong> Household goods list, fragile items, vehicle registration numbers, and declared valuations.</li>
                    <li><strong>Billing Information:</strong> GST numbers for corporate clients, payment confirmations, and transit invoice details.</li>
                    <li><strong>Technical Analytics:</strong> Browser type, IP address, and anonymized usage logs to protect form submissions.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">2</span>
                    <span>How We Use Your Data</span>
                </h2>
                <p class="small text-muted mb-2">Collected customer information is used solely for operational fulfillment:</p>
                <ul class="small text-muted lh-lg mb-0">
                    <li>Generating transparent itemized moving estimates and scheduling pre-move physical or video surveys.</li>
                    <li>Dispatching trained packing staff, enclosed vehicles, and coordinators to your pickup address.</li>
                    <li>Facilitating all-risk transit insurance coverage with verified insurance partners.</li>
                    <li>Sending critical SMS and WhatsApp notifications regarding dispatch and delivery ETAs.</li>
                    <li>Resolving client queries, feedback, and post-delivery assistance.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">3</span>
                    <span>Strict No-Spam &amp; Zero Third-Party Sale Policy</span>
                </h2>
                <p class="small text-muted lh-lg mb-2">
                    <strong>We do not sell, rent, trade, or monetize your personal information to third-party telemarketers or external agencies.</strong> Data is accessed only by authorized operations personnel involved in fulfilling your relocation.
                </p>
                <p class="small text-muted lh-lg mb-0">
                    External sharing is limited strictly to verified transit drivers, insurance adjusters, or statutory legal compliance where mandatory.
                </p>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">4</span>
                    <span>Data Security &amp; Storage</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li>SSL/TLS cryptographic encryption on web forms and backend submission endpoints.</li>
                    <li>Restricted administrative database access controlled by role-based authorization.</li>
                    <li>Routine maintenance and security reviews to protect customer booking records.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">5</span>
                    <span>Your Privacy Rights</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Review &amp; Rectify:</strong> Request a summary of your stored contact records or ask us to update inaccurate details.</li>
                    <li><strong>Data Erasure:</strong> Request deletion of contact records once relocation and statutory audit windows conclude.</li>
                    <li><strong>Opt-Out:</strong> Unsubscribe from non-essential updates at any time.</li>
                </ul>
            </div>

            <div class="cp-inner-card-tint p-4 mt-4">
                <h3 class="h6 fw-bold text-dark mb-2">Have Privacy Questions or Concerns?</h3>
                <p class="small text-muted mb-3">Contact our privacy compliance desk anytime:</p>
                <div class="row g-2 small">
                    <div class="col-sm-6"><strong>Organization:</strong> <?= esc($company3) ?></div>
                    <div class="col-sm-6"><strong>Support Email:</strong> <a href="<?= $mailhtml ?>" class="cp-text-blue fw-semibold text-decoration-none"><?= esc($mail) ?></a></div>
                    <div class="col-sm-6"><strong>Helpline:</strong> <a href="<?= $phonehtml ?>" class="cp-text-blue fw-semibold text-decoration-none"><?= esc($phone) ?></a></div>
                    <?php if (!empty($address)): ?>
                        <div class="col-12"><strong>Address:</strong> <?= esc($address) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
