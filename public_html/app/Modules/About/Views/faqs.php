<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<?php
$pageFaqs = [
    ['q' => 'How do I get an accurate moving quote?', 'a' => 'Call or message us on WhatsApp to set up a free video walkthrough or a home visit. Once our coordinator notes your furniture, box count, floor access, and destination, we send a written itemized quote before pickup day.'],
    ['q' => 'What services does ' . $company3 . ' handle?', 'a' => 'We handle house shifting, office relocation, enclosed car and bike transport, domestic and international air cargo, Rajdhani Express rail parcel, same-day urgent cargo, indoor plants and pets transport, CCTV warehousing, and optional declared-value transit insurance.'],
    ['q' => 'How are moving and cargo charges calculated?', 'a' => 'Charges depend on goods volume (1 BHK, 2 BHK, 3 BHK, or cargo weight), distance, truck or mode chosen (road, rail, or air), packing grade, floor stairs without a lift, and optional insurance cover. Your quote lists base freight, GST, tolls, and stair work upfront.'],
    ['q' => 'Do I get a GST invoice and Bilty / Lorry Receipt (LR) for transfer claims?', 'a' => 'Yes. Every household, office, and vehicle booking includes a packing inventory list, official GST invoice, and Bilty / Lorry Receipt (LR) suitable for bank, PSU, and corporate transfer claims.'],
    ['q' => 'How are TVs, refrigerators, and wooden furniture packed?', 'a' => 'Glass items are wrapped piece by piece in bubble wrap, LED TVs go upright in foam sleeves and wooden crates, and wooden beds or dining tables are dismantled, padded with corrugated roll sheets, and sealed in stretch film before loading.'],
    ['q' => 'What documents are required for car and bike transport?', 'a' => 'Keep photocopies of your vehicle Registration Certificate (RC), valid insurance policy, PUC certificate, and an ID proof ready. We also fill out a pickup inspection sheet noting odometer reading and body marks.'],
    ['q' => 'Can I store my household goods if my new home is not ready?', 'a' => 'Yes. Our regional warehouse hubs offer CCTV-monitored, palletized storage bays on flexible weekly or monthly stays with doorstep pickup and redelivery.'],
];
?>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="cp-faq-sticky" data-animate="bottom" data-delay="1">
                    <?= view('Modules\Contacts\Views\_faq_sidebar', ['faqCity' => '']) ?>
                </div>
            </div>
            <div class="col-lg-7" data-animate="bottom" data-delay="2">
                <div class="cp-faq-card-group accordion" id="pageFaqAccordion">
                    <?php foreach ($pageFaqs as $idx => $faq):
                        $collapseId = 'pageFaqItem' . ($idx + 1);
                        $isFirst = ($idx === 0);
                    ?>
                        <div class="accordion-item">
                            <h3 class="m-0">
                                <button class="cp-faq-row-btn" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="<?= $isFirst ? 'true' : 'false' ?>" aria-controls="<?= $collapseId ?>">
                                    <span><?= esc($faq['q']) ?></span>
                                    <span class="cp-faq-plus"><i class="bi bi-plus-lg"></i></span>
                                </button>
                            </h3>
                            <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>" data-bs-parent="#pageFaqAccordion">
                                <div class="pb-3 small text-muted lh-lg">
                                    <?= esc($faq['a']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
