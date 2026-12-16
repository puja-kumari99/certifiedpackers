<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Admin Sign In') ?> | <?= esc($company3) ?></title>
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
    <main class="cp-admin-login-wrap">
        <div class="cp-admin-login-card">
            <div class="cp-admin-login-banner">
                <div class="d-flex align-items-center gap-3">
                    <span class="cp-admin-emblem">
                        <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="<?= esc($company3) ?> Logo">
                    </span>
                    <div>
                        <div class="small text-info fw-semibold text-uppercase">Admin Console</div>
                        <h1 class="h5 fw-bold mb-0"><?= esc($company3) ?></h1>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger small py-2 mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= admin_url('login/check') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="adminUser" class="form-label small fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person-fill text-muted"></i></span>
                            <input type="text" id="adminUser" name="username" class="form-control" placeholder="Enter username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="adminPass" class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-muted"></i></span>
                            <input type="password" id="adminPass" name="password" class="form-control" placeholder="Enter password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn cp-btn-primary w-100 py-2">
                        Sign In to Dashboard <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-3 pt-3 border-top">
                    <a href="<?= site_url() ?>" class="small text-decoration-none text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Back to public website
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
