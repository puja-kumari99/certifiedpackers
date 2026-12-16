<div class="d-flex justify-content-between align-items-center d-md-none mb-2">
    <span class="small fw-semibold cp-text-blue">
        <i class="bi bi-arrow-left-right me-1"></i> Swipe to browse all 8 offices
    </span>
    <span class="cp-branch-pill-badge">8 Branches</span>
</div>

<div class="row g-3 cp-office-grid">
    <?php foreach (($branches ?? array()) as $idx => $branch):
        $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
    ?>
        <div class="col-10 col-sm-6 col-lg-3 cp-office-col" data-animate="bottom" data-delay="<?= ($idx % 4) + 1 ?>">
            <div class="cp-branch-arch-card">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="cp-branch-num"><?= esc($num) ?></span>
                    <span class="cp-branch-pill-badge"><?= esc($branch['badge']) ?></span>
                </div>
                <h3 class="h6 fw-bold text-dark mb-1 text-truncate" title="<?= esc($branch['name']) ?>">
                    <?= esc($branch['name']) ?>
                </h3>
                <p class="small text-muted mb-3 flex-grow-1 lh-base">
                    <i class="bi bi-geo-alt-fill cp-text-blue me-1"></i> <?= esc($branch['address']) ?>
                </p>
                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                    <a href="<?= esc($branch['phonehtml']) ?>" class="cp-branch-call-pill">
                        <i class="bi bi-telephone-fill cp-text-blue"></i>
                        <span><?= esc($branch['phone']) ?></span>
                    </a>
                    <div class="d-inline-flex align-items-center gap-1">
                        <a href="<?= $whatsapphtml ?>" target="_blank" rel="noopener" class="cp-branch-mini-action" aria-label="WhatsApp <?= esc($branch['name']) ?>">
                            <i class="bi bi-whatsapp text-success"></i>
                        </a>
                        <a href="mailto:<?= esc($branch['email']) ?>" class="cp-branch-mini-action" aria-label="Email <?= esc($branch['name']) ?>">
                            <i class="bi bi-envelope-fill"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
