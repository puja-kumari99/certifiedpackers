<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="<?= admin_url('bookings') ?>" class="text-decoration-none d-block h-100">
            <div class="cp-kpi-tile">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="cp-kpi-icon"><i class="bi bi-calendar-check-fill"></i></span>
                    <span class="badge bg-warning-subtle text-warning-emphasis"><?= (int) $stats['bookings_new'] ?> new</span>
                </div>
                <div class="cp-kpi-num"><?= (int) $stats['bookings_total'] ?></div>
                <div class="small text-muted">Total Bookings &amp; Quotes</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= admin_url('contacts') ?>" class="text-decoration-none d-block h-100">
            <div class="cp-kpi-tile">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="cp-kpi-icon"><i class="bi bi-envelope-fill"></i></span>
                    <span class="badge bg-primary-subtle text-primary"><?= (int) $stats['contacts_new'] ?> unread</span>
                </div>
                <div class="cp-kpi-num"><?= (int) $stats['contacts_total'] ?></div>
                <div class="small text-muted">Contact Enquiries</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= admin_url('shipments') ?>" class="text-decoration-none d-block h-100">
            <div class="cp-kpi-tile">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="cp-kpi-icon"><i class="bi bi-truck-front-fill"></i></span>
                    <span class="badge bg-success-subtle text-success">Live Tracking</span>
                </div>
                <div class="cp-kpi-num"><?= (int) $stats['shipments_total'] ?></div>
                <div class="small text-muted">Active Shipments</div>
            </div>
        </a>
    </div>
</div>

<div class="cp-admin-card cp-table-card">
    <div class="p-3 px-lg-4 border-bottom d-flex align-items-center justify-content-between">
        <h2 class="h6 fw-bold mb-0">Recent Quote &amp; Booking Requests</h2>
        <a href="<?= admin_url('bookings') ?>" class="small fw-semibold text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Route</th>
                    <th>Service</th>
                    <th class="text-end">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentBookings)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No booking requests yet.</td></tr>
                <?php else: foreach ($recentBookings as $b): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?= esc($b['name']) ?></div>
                            <div class="text-muted"><?= esc($b['phone']) ?></div>
                        </td>
                        <td>
                            <span><?= esc($b['mfrom'] ?: '-') ?></span>
                            <i class="bi bi-arrow-right text-primary mx-1"></i>
                            <span><?= esc($b['mto'] ?: '-') ?></span>
                        </td>
                        <td><span class="cp-chip-badge"><?= esc($b['category'] ?: 'Relocation') ?></span></td>
                        <td class="text-end"><span class="cp-status-pill cp-status-<?= esc($b['status'] ?: 'not_converted') ?>"><?= esc(str_replace('_', ' ', $b['status'] ?: 'not_converted')) ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
