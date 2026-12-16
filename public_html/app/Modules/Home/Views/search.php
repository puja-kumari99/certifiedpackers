<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="h3 cp-section-title mb-3">Search <?= $company3 ?></h2>
                <p class="text-muted mb-4">
                    Looking for packers and movers in your city or specialized cargo services? Browse our Pan-India network or request a quick quote below.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= site_url('services') ?>" class="btn cp-btn-blue">Browse All Services</a>
                    <a href="<?= site_url('our-network') ?>" class="btn cp-btn-outline-blue">Explore City Network</a>
                    <a href="<?= site_url('contacts') ?>" class="btn cp-btn-black">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>
