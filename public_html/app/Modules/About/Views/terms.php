<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="cp-surface-band py-5">
    <div class="container cp-legal-container py-lg-2">
        <div class="cp-inner-card p-3 p-sm-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <span class="cp-eyebrow mb-1">Service Agreement</span>
                <div class="h6 fw-bold text-dark mb-0">Relocation &amp; Transport Terms of Service</div>
            </div>
            <span class="cp-branch-pill-badge">Effective: October 2026</span>
        </div>

        <div class="cp-inner-card p-4 p-lg-5">
            <div class="cp-legal-callout mb-4">
                <p class="small mb-0">
                    <strong>Service Agreement:</strong> By booking a relocation quote, signing a consignment note (G.R. / Bilty), or engaging the packing and shifting services of <strong><?= esc($company3) ?></strong>, you agree to the terms outlined below.
                </p>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">1</span>
                    <span>Quotations, Surveys &amp; Pricing Estimates</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Inventory Basis:</strong> Moving quotes are prepared based on the article list shared during the physical or video pre-move survey.</li>
                    <li><strong>Supplemental Charges:</strong> Extra items added on moving day, unnotified long carries exceeding 50 feet, or missing elevator access on upper floors may incur supplementary labor fees.</li>
                    <li><strong>Specialized Technician Services:</strong> Uninstallation and re-installation of split ACs, geysers, wall-mounted TVs, and modular fittings are handled as itemized add-ons.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">2</span>
                    <span>Prohibited &amp; Restricted Articles</span>
                </h2>
                <p class="small text-muted mb-2">For highway and regulatory safety, vehicles strictly prohibit transporting:</p>
                <ul class="small text-muted lh-lg mb-2">
                    <li>Combustible liquids, gas cylinders, fuel cans, kerosene, fireworks, or hazardous chemicals.</li>
                    <li>Cash currency, jewelry, bearer bonds, original share certificates, or critical legal documents.</li>
                    <li>Perishable foodstuffs, contraband substances, or unlicensed weapons.</li>
                </ul>
                <p class="small fw-semibold text-danger mb-0">The client assumes sole legal responsibility if undisclosed prohibited items are placed inside cartons.</p>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">3</span>
                    <span>Packaging &amp; Vehicle Transport Guidelines</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Vehicle Relocation:</strong> Cars and two-wheelers must maintain under 5 liters of fuel for fire safety, with existing marks recorded in a pre-move inspection checklist.</li>
                    <li><strong>Electronic Appliances:</strong> Refrigerators should be defrosted 24 hours prior to packing and washing machines drained completely before loading.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">4</span>
                    <span>Transit Insurance &amp; Claims Procedure</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Claim Window:</strong> Visible exterior transit damage must be noted on the delivery consignment copy and reported to <?= esc($company3) ?> within 48 hours of delivery.</li>
                    <li><strong>Documentation:</strong> Claim reviews require clear damage photographs, original purchase proof where applicable, and the signed inventory manifest.</li>
                    <li><strong>Exclusions:</strong> Internal mechanical defects unrelated to physical impact or self-packed cartons are excluded from carrier insurance.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">5</span>
                    <span>Payment Terms &amp; Rescheduling</span>
                </h2>
                <ul class="small text-muted lh-lg mb-0">
                    <li><strong>Payment Milestones:</strong> Bookings require a confirmation token, with the transit balance settled at loading or prior to unloading as agreed.</li>
                    <li><strong>Rescheduling:</strong> Moving dates can be shifted without penalty when notified at least 48 hours prior to scheduled crew arrival.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h2 class="h5 fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="cp-legal-num">6</span>
                    <span>Force Majeure &amp; Transit Delays</span>
                </h2>
                <p class="small text-muted lh-lg mb-0">
                    <?= esc($company3) ?> is not liable for transit schedule disruptions caused by events beyond operational control, including severe weather, road blockades, highway restrictions, or regional transport strikes.
                </p>
            </div>

            <div class="cp-inner-card-tint p-4 mt-4">
                <h3 class="h6 fw-bold text-dark mb-2">Have Questions About Our Terms?</h3>
                <p class="small text-muted mb-3">Our customer support team is always available to clarify relocation agreements:</p>
                <div class="row g-2 small">
                    <div class="col-sm-6"><strong>Company:</strong> <?= esc($company3) ?></div>
                    <div class="col-sm-6"><strong>Email:</strong> <a href="<?= $mailhtml ?>" class="cp-text-blue fw-semibold text-decoration-none"><?= esc($mail) ?></a></div>
                    <div class="col-sm-6"><strong>Customer Care:</strong> <a href="<?= $phonehtml ?>" class="cp-text-blue fw-semibold text-decoration-none"><?= esc($phone) ?></a></div>
                    <?php if (!empty($address)): ?>
                        <div class="col-12"><strong>Head Office:</strong> <?= esc($address) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
