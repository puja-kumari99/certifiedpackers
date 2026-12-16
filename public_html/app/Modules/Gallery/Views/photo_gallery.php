<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-animate="bottom" data-delay="1">
            <div>
                <span class="cp-eyebrow mb-2">Visual Showcase</span>
                <h2 class="cp-display-h2 mb-1">Packing, Fleet &amp; <strong class="fw-bold">Relocation Gallery</strong></h2>
                <p class="cp-lead-copy mb-0">
                    See how <?= esc($company3) ?> handles household packing, vehicle carriers, and container cargo operations.
                </p>
            </div>
            <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
                <span>Book a Free Survey</span>
                <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
            </button>
        </div>

        <div class="row g-3 g-lg-4" id="gallery">
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <div class="col-lg-3 col-md-6" data-animate="bottom" data-delay="<?= (($i - 1) % 4) + 1 ?>">
                    <div class="cp-gallery-card shadow-sm" data-bs-toggle="modal" data-bs-target="#galleryModal" data-img="<?= base_url('assets/images/gallery/gallery' . $i . '.webp') ?>">
                        <img src="<?= base_url('assets/images/gallery/gallery' . $i . '.webp') ?>" loading="lazy" alt="<?= esc($company3) ?> Relocation Gallery Image <?= $i ?>" class="w-100 cp-gallery-img">
                        <div class="cp-gallery-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <i class="bi bi-zoom-in text-white display-6"></i>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0 position-relative">
            <button type="button" class="cp-gallery-close shadow d-flex align-items-center justify-content-center border-0" data-bs-dismiss="modal" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="modal-body p-0 text-center">
                <img src="" id="galleryModalImage" class="cp-gallery-modal-img rounded-4 shadow-lg" alt="Full size relocation gallery photo">
            </div>
        </div>
    </div>
</div>
