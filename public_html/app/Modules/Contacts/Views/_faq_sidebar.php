<?php
$faqIntroText = isset($faqCity) && $faqCity !== ''
    ? 'Everything you need to know about packing, moving, and cargo services in ' . $faqCity . '. Need a custom estimate? Reach out directly.'
    : 'Clear answers about relocation charges, packing quality, transit insurance, and cargo dispatch.';
?>
<div class="cp-faq-sticky">
    <span class="cp-eyebrow mb-2">Got Questions?</span>
    <h2 class="cp-display-h2 mb-3">
        Frequently Asked <strong class="fw-bold d-lg-block">Questions</strong>
    </h2>
    <p class="cp-lead-copy mb-4">
        <?= esc($faqIntroText) ?>
    </p>

    <div class="cp-inner-card p-3 mb-4 d-grid gap-2">
        <a href="<?= $phonehtml ?>" class="cp-faq-contact-row">
            <span class="cp-faq-contact-icon"><i class="bi bi-telephone-fill"></i></span>
            <span>
                <span class="cp-faq-contact-label">Call Helpline</span>
                <span class="cp-faq-contact-val"><?= esc($phone) ?></span>
            </span>
        </a>
        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="cp-faq-contact-row">
            <span class="cp-faq-contact-icon"><i class="bi bi-whatsapp"></i></span>
            <span>
                <span class="cp-faq-contact-label">WhatsApp</span>
                <span class="cp-faq-contact-val"><?= esc($phone) ?></span>
            </span>
        </a>
        <a href="<?= $mailhtml ?>" class="cp-faq-contact-row">
            <span class="cp-faq-contact-icon"><i class="bi bi-envelope-fill"></i></span>
            <span>
                <span class="cp-faq-contact-label">Email Desk</span>
                <span class="cp-faq-contact-val"><?= esc($mail) ?></span>
            </span>
        </a>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
            <span>Get Free Quote</span>
            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
        </button>
        <a href="<?= site_url('contacts') ?>" class="btn cp-btn-pill-white">
            <span>All 8 Offices</span>
            <span class="cp-arrow-badge"><i class="bi bi-geo-alt-fill"></i></span>
        </a>
    </div>
</div>
