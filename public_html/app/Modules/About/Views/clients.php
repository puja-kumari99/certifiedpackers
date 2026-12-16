<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<?php
$clientLogos = array(
    array('src' => 'sulekha.webp', 'alt' => 'Sulekha'),
    array('src' => 'quikr.webp', 'alt' => 'Quikr'),
    array('src' => 'sbi.webp', 'alt' => 'State Bank of India'),
    array('src' => 'jsw.webp', 'alt' => 'JSW'),
    array('src' => 'bsnl.webp', 'alt' => 'BSNL'),
    array('src' => 'ongc.webp', 'alt' => 'ONGC'),
    array('src' => 'idbi.webp', 'alt' => 'IDBI Bank'),
    array('src' => 'ultratech.webp', 'alt' => 'UltraTech Cement'),
    array('src' => 'navayuga.webp', 'alt' => 'Navayuga Engineering'),
    array('src' => 'wipro.webp', 'alt' => 'Wipro'),
    array('src' => 'accenture.webp', 'alt' => 'Accenture'),
    array('src' => 'hsbc.webp', 'alt' => 'HSBC'),
    array('src' => 'sony.webp', 'alt' => 'Sony'),
    array('src' => 'pepsi.webp', 'alt' => 'Pepsi'),
    array('src' => 'cocacola.webp', 'alt' => 'Coca-Cola'),
    array('src' => 'yesbank.webp', 'alt' => 'YES Bank'),
    array('src' => 'vi.webp', 'alt' => 'Vi Vodafone Idea'),
    array('src' => 'samsung.webp', 'alt' => 'Samsung'),
    array('src' => 'philips.webp', 'alt' => 'Philips'),
    array('src' => 'ibm.webp', 'alt' => 'IBM'),
    array('src' => 'icici.webp', 'alt' => 'ICICI Bank'),
    array('src' => 'infosys.webp', 'alt' => 'Infosys')
);
?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4" data-animate="bottom" data-delay="1">
            <div class="col-lg-7">
                <span class="cp-eyebrow mb-2">Organizations &amp; Families</span>
                <h2 class="cp-display-h2 mb-0">Corporate Moves &amp; <strong class="fw-bold">Household Relocations</strong></h2>
            </div>
            <div class="col-lg-5">
                <p class="cp-lead-copy mb-0">
                    Families, transferred employees from banking and IT sectors, and commercial offices book <?= esc($company3) ?> with itemized GST bills and Bilty (LR) paperwork.
                </p>
            </div>
        </div>

        <div class="row g-3 justify-content-center">
            <?php foreach ($clientLogos as $idx => $client): ?>
                <div class="col-lg-3 col-md-4 col-6" data-animate="bottom" data-delay="<?= ($idx % 4) + 1 ?>">
                    <div class="cp-inner-card p-4 h-100 d-flex align-items-center justify-content-center">
                        <img src="<?= base_url('assets/images/clients/' . $client['src']) ?>" class="img-fluid cp-client-logo" alt="<?= esc($client['alt']) ?> logo" loading="lazy">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
