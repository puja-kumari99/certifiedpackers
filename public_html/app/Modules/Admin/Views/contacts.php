<div class="cp-admin-card cp-table-card">
    <div class="p-3 px-lg-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <h2 class="h6 fw-bold mb-0">Contact Form Enquiries</h2>
            <span class="cp-chip-badge"><?= count($contacts) ?></span>
        </div>
        <div class="small text-muted">Newest messages listed first</div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>Enquiry</th>
                    <th>Sender</th>
                    <th>Message &amp; Notes</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-5">No contact enquiries yet.</td></tr>
                <?php else: foreach ($contacts as $c):
                    $st = (string) ($c['status'] ?: 'new');
                    $tsRaw = (string) ($c['timestamp'] ?? '');
                    $tsUnix = $tsRaw !== '' ? strtotime($tsRaw) : false;
                    $dateText = $tsUnix ? date('d M Y', $tsUnix) : '-';
                    $timeText = $tsUnix ? date('h:i A', $tsUnix) : '';
                ?>
                    <tr>
                        <td class="cp-col-nowrap">
                            <div class="fw-bold text-dark">#<?= (int) $c['id'] ?></div>
                            <div class="text-muted"><?= esc($dateText) ?></div>
                            <?php if ($timeText !== ''): ?>
                                <div class="text-muted"><?= esc($timeText) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1"><?= esc($c['name']) ?></div>
                            <div class="cp-col-nowrap mb-1">
                                <a href="tel:<?= esc($c['phone']) ?>" class="text-decoration-none fw-medium">
                                    <i class="bi bi-telephone-fill me-1"></i><?= esc($c['phone']) ?>
                                </a>
                            </div>
                            <?php if (!empty($c['email'])): ?>
                                <div class="text-muted"><?= esc($c['email']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="text-dark"><?= esc($c['message'] ?: '-') ?></div>
                            <?php if (!empty($c['notes'])): ?>
                                <div class="cp-note-box mt-2">
                                    <span class="fw-semibold">Note:</span> <?= esc($c['notes']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="cp-status-pill cp-status-<?= esc($st) ?>"><?= esc($st) ?></span>
                        </td>
                        <td class="text-end">
                            <div class="cp-action-group">
                                <button type="button" class="cp-action-btn cp-action-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#contactEditModal"
                                    data-fill-modal="contactEditModal"
                                    data-payload="<?= esc(json_encode([
                                        'id'     => $c['id'],
                                        'status' => $st,
                                        'notes'  => $c['notes'] ?? '',
                                    ])) ?>">
                                    <i class="bi bi-pencil-square"></i><span>Update</span>
                                </button>
                                <form method="post" action="<?= admin_url('contacts/delete/' . (int) $c['id']) ?>" data-confirm="Delete contact enquiry #<?= (int) $c['id'] ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="cp-action-btn cp-action-delete" aria-label="Delete contact enquiry #<?= (int) $c['id'] ?>" title="Delete">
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

<div class="modal fade" id="contactEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h2 class="h6 fw-bold mb-0">Update Contact Enquiry</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= admin_url('contacts/update') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="new">New</option>
                            <option value="replied">Replied</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Internal Note</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Coordinator reply or follow-up details"></textarea>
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
