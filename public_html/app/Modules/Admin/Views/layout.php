<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?> | <?= esc($company3) ?> Admin</title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/icon/favicon-32x32.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/images/icon/favicon-16x16.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-16x16.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/images/icon/apple-touch-icon.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/apple-touch-icon.png') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/icon/favicon-32x32.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-32x32.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/admin.css') ?>">
</head>
<body class="cp-admin-body">
    <div class="cp-admin-backdrop" id="cpAdminBackdrop"></div>

    <div class="cp-admin-shell">
        <aside class="cp-admin-sidebar" id="cpAdminSidebar">
            <a href="<?= admin_url() ?>" class="cp-admin-brand">
                <span class="cp-admin-emblem">
                    <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?>">
                </span>
                <div class="min-w-0">
                    <div class="fw-bold small text-truncate"><?= esc($adminName) ?></div>
                    <div class="small opacity-75 text-truncate">Admin Console</div>
                </div>
            </a>

            <div class="cp-admin-kicker">Operations</div>
            <a href="<?= admin_url() ?>" class="cp-admin-nav-link <?= $activeNav === 'dashboard' ? 'active' : '' ?>">
                <span><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</span>
            </a>
            <a href="<?= admin_url('bookings') ?>" class="cp-admin-nav-link <?= $activeNav === 'bookings' ? 'active' : '' ?>">
                <span><i class="bi bi-calendar-check-fill me-2"></i>Bookings &amp; Quotes</span>
                <?php if (($badges['newBookings'] ?? 0) > 0): ?>
                    <span class="cp-admin-nav-badge"><?= (int) $badges['newBookings'] ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= admin_url('contacts') ?>" class="cp-admin-nav-link <?= $activeNav === 'contacts' ? 'active' : '' ?>">
                <span><i class="bi bi-envelope-fill me-2"></i>Contact Enquiries</span>
                <?php if (($badges['newContacts'] ?? 0) > 0): ?>
                    <span class="cp-admin-nav-badge"><?= (int) $badges['newContacts'] ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= admin_url('shipments') ?>" class="cp-admin-nav-link <?= $activeNav === 'shipments' ? 'active' : '' ?>">
                <span><i class="bi bi-truck-front-fill me-2"></i>Shipments &amp; Tracking</span>
            </a>

            <div class="cp-admin-kicker mt-3">System</div>
            <a href="<?= admin_url('settings') ?>" class="cp-admin-nav-link <?= $activeNav === 'settings' ? 'active' : '' ?>">
                <span><i class="bi bi-gear-fill me-2"></i>Settings</span>
            </a>
            <a href="<?= admin_url('logs') ?>" class="cp-admin-nav-link <?= $activeNav === 'logs' ? 'active' : '' ?>">
                <span><i class="bi bi-activity me-2"></i>Activity Logs</span>
            </a>

            <div class="mt-auto pt-3 border-top border-white border-opacity-10 d-grid gap-2">
                <a href="<?= site_url() ?>" target="_blank" rel="noopener" class="cp-admin-nav-link">
                    <span><i class="bi bi-box-arrow-up-right me-2"></i>View Website</span>
                </a>
                <a href="<?= admin_url('logout') ?>" class="cp-admin-nav-link cp-admin-logout-link">
                    <span><i class="bi bi-box-arrow-left me-2"></i>Sign Out</span>
                </a>
            </div>
        </aside>

        <div class="cp-admin-main">
            <header class="cp-admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-light border d-lg-none" id="cpAdminSidebarToggle" aria-label="Toggle Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0"><?= esc($pageTitle) ?></h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="small fw-bold text-dark lh-sm"><?= esc($adminName) ?></div>
                        <div class="small text-muted lh-sm">@<?= esc($adminUsername) ?></div>
                    </div>
                </div>
            </header>

            <main class="cp-admin-content">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                        <?= esc(session()->getFlashdata('success')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                        <?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= view($contentView) ?>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/admin.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/admin.js') ?>"></script>
</body>
</html>
