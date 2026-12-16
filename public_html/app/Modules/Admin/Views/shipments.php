<div class="row g-4">
    <div class="col-lg-4">
        <div class="cp-admin-card p-4">
            <h2 class="h6 fw-bold mb-3">Create / Update Shipment</h2>
            <form method="post" action="<?= admin_url('shipments/save') ?>" class="d-grid gap-2">
                <?= csrf_field() ?>
                <div>
                    <label class="form-label small fw-semibold mb-1">Tracking ID / Reference *</label>
                    <input type="text" name="tracking_id" class="form-control form-control-sm" placeholder="e.g. CPM-1024" required>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">LR / Bilty No.</label>
                        <input type="text" name="lr_no" class="form-control form-control-sm" placeholder="LR-2601">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">GR No.</label>
                        <input type="text" name="gr_no" class="form-control form-control-sm" placeholder="GR-2601">
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-1">Customer Name</label>
                    <input type="text" name="c_name" class="form-control form-control-sm" placeholder="Client name">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">From City</label>
                        <input type="text" name="ship_from" class="form-control form-control-sm" placeholder="Navi Mumbai">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">To City</label>
                        <input type="text" name="ship_to" class="form-control form-control-sm" placeholder="Delhi">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Move Type</label>
                        <input type="text" name="ship_type" class="form-control form-control-sm" value="Household Shifting">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Expected Delivery</label>
                        <input type="date" name="ex_del_date" class="form-control form-control-sm">
                    </div>
                </div>
                <button type="submit" class="btn btn-sm cp-btn-primary mt-2 py-2">Save Shipment</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="d-grid gap-3">
            <?php if (empty($shipments)): ?>
                <div class="cp-admin-card p-4 text-center text-muted small">No shipments created yet.</div>
            <?php else: foreach ($shipments as $s):
                $sId = (int) $s['id'];
                $cpList = $checkpoints[$sId] ?? [];
            ?>
                <div class="cp-admin-card p-4">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="small fw-bold text-primary"><?= esc($s['tracking_id'] ?: $s['lr_no'] ?: $s['gr_no']) ?></div>
                            <h3 class="h6 fw-bold mb-1"><?= esc($s['c_name'] ?: 'Customer Shipment') ?></h3>
                            <div class="small text-muted d-flex flex-wrap align-items-center gap-1 mt-1">
                                <span><?= esc($s['ship_from'] ?: '-') ?></span>
                                <i class="bi bi-arrow-right text-primary"></i>
                                <span><?= esc($s['ship_to'] ?: '-') ?></span>
                                <span class="cp-chip-badge ms-1"><?= esc($s['ship_type'] ?: 'Household Shifting') ?></span>
                                <?php if (!empty($s['ex_del_date'])): ?>
                                    <span class="cp-meta-tag"><i class="bi bi-calendar3"></i>ETA <?= esc($s['ex_del_date']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cp-action-group">
                            <button type="button" class="cp-action-btn cp-action-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#addCheckpointModal"
                                data-fill-modal="addCheckpointModal"
                                data-payload="<?= esc(json_encode(['sh_id' => $sId])) ?>">
                                <i class="bi bi-plus-lg"></i><span>Add Update</span>
                            </button>
                            <form method="post" action="<?= admin_url('shipments/delete/' . $sId) ?>" data-confirm="Delete shipment and timeline?">
                                <?= csrf_field() ?>
                                <button type="submit" class="cp-action-btn cp-action-delete" aria-label="Delete shipment" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <?php if (empty($cpList)): ?>
                        <p class="small text-muted mb-0">No timeline checkpoints added yet.</p>
                    <?php else: ?>
                        <div class="d-grid gap-2">
                            <?php foreach ($cpList as $cp): ?>
                                <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 bg-light small">
                                    <div>
                                        <span class="fw-bold text-dark"><?= esc($cp['place'] ?: 'Hub Update') ?></span>
                                        <span class="text-muted ms-2"><?= esc(trim(($cp['date'] ?? '') . ' ' . ($cp['time'] ?? ''))) ?></span>
                                        <div class="text-muted"><?= esc($cp['remarks'] ?? '') ?></div>
                                    </div>
                                    <form method="post" action="<?= admin_url('shipments/checkpoint-delete/' . (int) $cp['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" aria-label="Delete update"><i class="bi bi-x-circle"></i></button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="addCheckpointModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h2 class="h6 fw-bold mb-0">Add Tracking Checkpoint</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= admin_url('shipments/checkpoint-add') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="sh_id">
                <div class="modal-body d-grid gap-3">
                    <div>
                        <label class="form-label small fw-semibold">Current Location / Hub *</label>
                        <input type="text" name="place" class="form-control" placeholder="e.g. Pune Transit Hub" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Date</label>
                            <input type="date" name="date" value="<?= date('Y-m-d') ?>" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Time</label>
                            <input type="text" name="time" value="<?= date('h:i A') ?>" class="form-control">
                        </div>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Status Remarks *</label>
                        <textarea name="remarks" rows="2" class="form-control" placeholder="e.g. Loaded onto closed container and departed." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-sm cp-btn-primary px-4">Add Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
