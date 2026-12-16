<?php
$clients = array(
    array('src' => 'sulekha.webp', 'alt' => 'Sulekha logo'),
    array('src' => 'quikr.webp', 'alt' => 'Quikr logo'),
    array('src' => 'sbi.webp', 'alt' => 'State Bank of India logo'),
    array('src' => 'jsw.webp', 'alt' => 'JSW logo'),
    array('src' => 'bsnl.webp', 'alt' => 'BSNL logo'),
    array('src' => 'ongc.webp', 'alt' => 'ONGC logo'),
    array('src' => 'idbi.webp', 'alt' => 'IDBI Bank logo'),
    array('src' => 'ultratech.webp', 'alt' => 'UltraTech Cement logo'),
    array('src' => 'navayuga.webp', 'alt' => 'Navayuga Engineering logo'),
    array('src' => 'wipro.webp', 'alt' => 'Wipro logo'),
    array('src' => 'accenture.webp', 'alt' => 'Accenture logo'),
    array('src' => 'hsbc.webp', 'alt' => 'HSBC logo'),
    array('src' => 'sony.webp', 'alt' => 'Sony logo'),
    array('src' => 'pepsi.webp', 'alt' => 'Pepsi logo'),
    array('src' => 'cocacola.webp', 'alt' => 'Coca-Cola logo'),
    array('src' => 'yesbank.webp', 'alt' => 'YES Bank logo'),
    array('src' => 'vi.webp', 'alt' => 'Vi logo'),
    array('src' => 'samsung.webp', 'alt' => 'Samsung logo'),
    array('src' => 'philips.webp', 'alt' => 'Philips logo'),
    array('src' => 'ibm.webp', 'alt' => 'IBM logo'),
    array('src' => 'icici.webp', 'alt' => 'ICICI Bank logo'),
    array('src' => 'infosys.webp', 'alt' => 'Infosys logo')
);
?>
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-animate="bottom" data-delay="1">
            <div>
                <span class="cp-eyebrow mb-2">Organizations &amp; Teams</span>
                <h2 class="cp-display-h2 mb-1">Enterprise Shifts &amp; <strong class="fw-bold">Employee Transfers</strong></h2>
                <p class="small text-muted mb-0">
                    Scheduled office moves, employee transfer household shifting, GST billing, and Bilty (LR) paperwork across India.
                </p>
            </div>
            <a href="<?= site_url('clients') ?>" class="btn cp-btn-pill-white">
                <span>View all clients</span>
                <span class="cp-arrow-badge"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>

        <div class="cp-client-slider overflow-hidden" data-animate="bottom" data-delay="2">
            <div class="cp-client-track">
                <?php foreach ($clients as $client): ?>
                <div class="cp-client-item d-flex align-items-center justify-content-center bg-white rounded-4 border mx-2 p-3">
                    <img src="<?= base_url('assets/images/clients/' . $client['src']) ?>" class="img-fluid cp-client-logo" alt="<?= htmlspecialchars($client['alt']) ?>" loading="lazy">
                </div>
                <?php endforeach; ?>
                <?php foreach ($clients as $client): ?>
                <div class="cp-client-item d-flex align-items-center justify-content-center bg-white rounded-4 border mx-2 p-3">
                    <img src="<?= base_url('assets/images/clients/' . $client['src']) ?>" class="img-fluid cp-client-logo" alt="<?= htmlspecialchars($client['alt']) ?>" loading="lazy">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
