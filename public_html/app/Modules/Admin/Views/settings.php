<div class="row g-4">
    <div class="col-lg-6">
        <div class="cp-admin-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Admin Profile</h2>
            <form method="post" action="<?= admin_url('settings/profile') ?>" class="d-grid gap-3">
                <?= csrf_field() ?>
                <div>
                    <label class="form-label small fw-semibold mb-1">Display Name</label>
                    <input type="text" name="name" value="<?= esc($adminName) ?>" class="form-control form-control-sm" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Username</label>
                    <input type="text" name="username" value="<?= esc($adminUsername) ?>" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-sm cp-btn-primary">Update Profile</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="cp-admin-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Change Password</h2>
            <form method="post" action="<?= admin_url('settings/password') ?>" class="d-grid gap-3">
                <?= csrf_field() ?>
                <div>
                    <label class="form-label small fw-semibold mb-1">Current Password</label>
                    <input type="password" name="current_password" class="form-control form-control-sm" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">New Password (min 6 chars)</label>
                    <input type="password" name="new_password" class="form-control form-control-sm" minlength="6" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control form-control-sm" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-sm cp-btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</div>
