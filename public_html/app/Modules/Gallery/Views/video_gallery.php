<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4">
                    <?php if (!empty($videos)): ?>
                        <?php foreach ($videos as $video): ?>
                            <div class="col-md-6">
                                <div class="cp-inner-card h-100 overflow-hidden">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="<?= esc($video->video_url ?? '') ?>"
                                                title="<?= esc($video->title ?? '') ?>"
                                                allowfullscreen
                                                class="border-0"></iframe>
                                    </div>
                                    <?php if (!empty($video->title)): ?>
                                        <div class="p-3">
                                            <h3 class="h6 fw-bold text-dark mb-0"><?= esc($video->title) ?></h3>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="cp-inner-card-tint text-center p-5">
                                <span class="cp-bento-icon-box mx-auto mb-3"><i class="bi bi-camera-video-fill"></i></span>
                                <h2 class="h5 fw-bold text-dark mb-1">Videos Coming Soon</h2>
                                <p class="small text-muted mb-0">Explore our live relocation photo showcase in the meantime.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cp-inner-card p-4 mb-3">
                    <span class="cp-eyebrow mb-1">Media Gallery</span>
                    <h3 class="h6 fw-bold text-dark mb-3">Quick Navigation</h3>
                    <div class="d-grid gap-1">
                        <a href="<?= site_url('photo-gallery') ?>" class="cp-service-sidebar-link">
                            <i class="bi bi-camera"></i>
                            <span>Photo Gallery</span>
                        </a>
                        <a href="<?= site_url('video-gallery') ?>" class="cp-service-sidebar-link active">
                            <i class="bi bi-play-circle"></i>
                            <span>Video Gallery</span>
                        </a>
                    </div>
                </div>

                <div class="cp-branch-hq-card p-4">
                    <span class="cp-phone-hero-eyebrow d-block mb-1">Need Assistance?</span>
                    <h3 class="h5 fw-bold text-white mb-2">Speak With Our Move Desk</h3>
                    <p class="small text-white-50 mb-3">Feel free to reach out to our team for relocation quotes and support.</p>
                    <div class="d-grid gap-2">
                        <?php if (!empty($phone)): ?>
                            <a href="<?= $phonehtml ?>" class="btn cp-btn-pill-blue justify-content-between">
                                <span><?= esc($phone) ?></span>
                                <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-telephone-fill"></i></span>
                            </a>
                        <?php endif; ?>
                        <a href="<?= site_url('contacts') ?>" class="btn cp-btn-pill-glass justify-content-between">
                            <span>Contact &amp; Branches</span>
                            <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
