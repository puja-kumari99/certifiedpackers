<div class="cp-admin-card cp-table-card">
    <div class="p-3 px-lg-4 border-bottom d-flex align-items-center gap-2">
        <h2 class="h6 fw-bold mb-0">Recent Admin Audit Logs</h2>
        <span class="cp-chip-badge"><?= count($logs) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>When</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No activity logged yet.</td></tr>
                <?php else: foreach ($logs as $l): ?>
                    <tr>
                        <td><?= esc(($l['date'] ?? '') . ' ' . ($l['time'] ?? '')) ?></td>
                        <td class="fw-semibold">@<?= esc($l['user'] ?? 'admin') ?></td>
                        <td class="fw-bold text-dark"><?= esc($l['data_title'] ?? '') ?></td>
                        <td class="text-muted text-break"><?= esc(substr((string) ($l['data'] ?? ''), 0, 180)) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
