<div class="cp-admin-card p-3 p-lg-4 mb-4">
    <form method="get" action="<?= admin_url('bookings') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="bkQ" class="form-label small fw-semibold mb-1">Search Leads</label>
            <input type="text" id="bkQ" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Name, phone, city, or service">
        </div>
        <div class="col-sm-4 col-md-3">
            <label for="bkStatus" class="form-label small fw-semibold mb-1">Lead Status</label>
            <select id="bkStatus" name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="not_converted" <?= $status === 'not_converted' ? 'selected' : '' ?>>Not Converted</option>
                <option value="contacted" <?= $status === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                <option value="converted" <?= $status === 'converted' ? 'selected' : '' ?>>Converted</option>
                <option value="dropped" <?= $status === 'dropped' ? 'selected' : '' ?>>Dropped</option>
            </select>
        </div>
        <div class="col-sm-4 col-md-2">
            <label for="bkRange" class="form-label small fw-semibold mb-1">Date</label>
            <select id="bkRange" name="range" class="form-select form-select-sm">
                <option value="">All Time</option>
                <option value="today" <?= $range === 'today' ? 'selected' : '' ?>>Today</option>
                <option value="month" <?= $range === 'month' ? 'selected' : '' ?>>This Month</option>
            </select>
        </div>
        <div class="col-sm-4 col-md-3 d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-sm cp-btn-primary px-3">Filter</button>
            <a href="<?= admin_url('bookings') ?>" class="btn btn-sm btn-light border">Reset</a>
            <a href="<?= admin_url('bookings/export') ?>" class="btn btn-sm btn-outline-success ms-auto"><i class="bi bi-download me-1"></i>CSV</a>
        </div>
    </form>
</div>

<div class="cp-admin-card cp-table-card">
    <div class="p-3 px-lg-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Quote &amp; Booking Requests</h2>
            <span class="cp-chip-badge"><?= count($bookings) ?></span>
        </div>
        <div class="small text-muted">Newest leads listed first</div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Client &amp; Contact</th>
                    <th>Route &amp; Move Info</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5">No matching booking enquiries found.</td></tr>
                <?php else: foreach ($bookings as $b):
                    $st = (string) ($b['status'] ?: 'not_converted');
                    $tsRaw = (string) ($b['timestamp'] ?? '');
                    $tsUnix = $tsRaw !== '' ? strtotime($tsRaw) : false;
                    $dateText = $tsUnix ? date('d M Y', $tsUnix) : '-';
                    $timeText = $tsUnix ? date('h:i A', $tsUnix) : '';
                    $moveRaw = (string) ($b['date'] ?? '');
                    $moveUnix = $moveRaw !== '' ? strtotime($moveRaw) : false;
                    $moveText = $moveUnix ? date('d M Y', $moveUnix) : $moveRaw;
                ?>
                    <tr>
                        <td class="cp-col-nowrap">
                            <div class="fw-bold text-dark">#<?= (int) $b['id'] ?></div>
                            <div class="text-muted"><?= esc($dateText) ?></div>
                            <?php if ($timeText !== ''): ?>
                                <div class="text-muted"><?= esc($timeText) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1"><?= esc($b['name']) ?></div>
                            <div class="cp-col-nowrap mb-1">
                                <a href="tel:<?= esc($b['phone']) ?>" class="text-decoration-none fw-medium">
                                    <i class="bi bi-telephone-fill me-1"></i><?= esc($b['phone']) ?>
                                </a>
                            </div>
                            <?php if (!empty($b['email'])): ?>
                                <div class="text-muted"><?= esc($b['email']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark mb-1">
                                <span><?= esc($b['mfrom'] ?: 'Origin') ?></span>
                                <i class="bi bi-arrow-right text-primary mx-1"></i>
                                <span><?= esc($b['mto'] ?: 'Destination') ?></span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                <span class="cp-chip-badge"><?= esc($b['category'] ?: 'Relocation') ?></span>
                                <?php if ($moveText !== ''): ?>
                                    <span class="cp-meta-tag"><i class="bi bi-calendar3"></i><?= esc($moveText) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($b['source_page']) && strpos((string) $b['source_page'], 'http') !== 0): ?>
                                    <span class="cp-meta-tag"><?= esc($b['source_page']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($b['msg'])): ?>
                                <div class="text-muted"><?= esc($b['msg']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($b['notes'])): ?>
                                <div class="cp-note-box mt-2">
                                    <span class="fw-semibold">Note:</span> <?= esc($b['notes']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="cp-status-pill cp-status-<?= esc($st) ?>"><?= esc(str_replace('_', ' ', $st)) ?></span>
                            <?php if (!empty($b['drop_reason'])): ?>
                                <div class="text-muted cp-status-note mt-1"><?= esc($b['drop_reason']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="cp-action-group">
                                <button type="button" class="cp-action-btn cp-action-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#bookingEditModal"
                                    data-fill-modal="bookingEditModal"
                                    data-payload="<?= esc(json_encode([
                                        'id'          => $b['id'],
                                        'status'      => $st,
                                        'drop_reason' => $b['drop_reason'] ?? '',
                                        'notes'       => $b['notes'] ?? '',
                                    ])) ?>">
                                    <i class="bi bi-pencil-square"></i><span>Update</span>
                                </button>
                                <?php if ($st !== 'converted'): ?>
                                    <form method="post" action="<?= admin_url('bookings/convert/' . (int) $b['id']) ?>" data-confirm="Create a tracking shipment for booking #<?= (int) $b['id'] ?>?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="cp-action-btn cp-action-convert" title="Convert to Shipment">
                                            <i class="bi bi-truck"></i><span>Convert</span>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= admin_url('bookings/delete/' . (int) $b['id']) ?>" data-confirm="Delete booking #<?= (int) $b['id'] ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="cp-action-btn cp-action-delete" aria-label="Delete booking #<?= (int) $b['id'] ?>" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="bookingEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h2 class="h6 fw-bold mb-0">Update Booking Lead</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= admin_url('bookings/update') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="not_converted">Not Converted</option>
                            <option value="contacted">Contacted</option>
                            <option value="converted">Converted</option>
                            <option value="dropped">Dropped</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Drop / Follow-up Reason</label>
                        <input type="text" name="drop_reason" class="form-control" placeholder="e.g. Callback scheduled, Price mismatch">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Coordinator Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Survey details, truck size, or notes"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm cp-btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
