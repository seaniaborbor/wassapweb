<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-coin me-2"></i>Manage Donations
        <span class="badge bg-primary ms-2"><?= $statistics['total_donations'] ?? 0 ?></span>
    </h1>
    <div>
        <a href="<?= base_url('admin/donations/export') ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
        <a href="<?= base_url('admin/donations/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add Donation
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Donations</h6>
                <h2 class="mb-0"><?= $statistics['total_donations'] ?? 0 ?></h2>
                <small>$<?= number_format($statistics['total_amount'] ?? 0, 2) ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Verified</h6>
                <h2 class="mb-0"><?= $statistics['verified'] ?? 0 ?></h2>
                <small>$<?= number_format($statistics['verified_amount'] ?? 0, 2) ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>Pending</h6>
                <h2 class="mb-0"><?= $statistics['pending'] ?? 0 ?></h2>
                <small>$<?= number_format($statistics['pending_amount'] ?? 0, 2) ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6>Rejected</h6>
                <h2 class="mb-0"><?= $statistics['rejected'] ?? 0 ?></h2>
                <small>$<?= number_format($statistics['rejected_amount'] ?? 0, 2) ?></small>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Search</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Search by donor name, email, or transaction ID" 
                       value="<?= $search ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="verified" <?= ($currentStatus ?? '') === 'verified' ? 'selected' : '' ?>>Verified</option>
                    <option value="pending" <?= ($currentStatus ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="rejected" <?= ($currentStatus ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <a href="<?= base_url('admin/donations') ?>" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="donationsTable">
                <thead>
                    <tr>
                        <th>Donor</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($donations)): ?>
                        <?php foreach ($donations as $donation): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($donation['donor_name']) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= esc($donation['email']) ?></small>
                                    <?php if ($donation['phone']): ?>
                                        <br>
                                        <small class="text-muted"><?= esc($donation['phone']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong>$<?= number_format($donation['amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= str_replace('_', ' ', ucfirst($donation['payment_method'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <code><?= esc($donation['transaction_id'] ?? 'N/A') ?></code>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $donation['verification_status'] === 'verified' ? 'success' : ($donation['verification_status'] === 'pending' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($donation['verification_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('M d, Y H:i', strtotime($donation['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/donations/view/' . $donation['id']) ?>" 
                                           class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/donations/edit/' . $donation['id']) ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($donation['verification_status'] === 'pending'): ?>
                                            <button type="button" 
                                                    class="btn btn-outline-success verify-donation"
                                                    data-id="<?= $donation['id'] ?>"
                                                    data-name="<?= esc($donation['donor_name']) ?>">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger reject-donation"
                                                    data-id="<?= $donation['id'] ?>"
                                                    data-name="<?= esc($donation['donor_name']) ?>">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" 
                                                class="btn btn-outline-danger delete-donation"
                                                data-id="<?= $donation['id'] ?>"
                                                data-name="<?= esc($donation['donor_name']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-coin fs-1 d-block text-muted"></i>
                                <p class="text-muted mt-2">No donations found.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?= $pager->links() ?? '' ?>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the donation from <strong id="deleteDonationName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Donation
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Verify Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verify Donation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Verify donation from <strong id="verifyDonationName"></strong></p>
                <form id="verifyForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">Transaction ID</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id" 
                               placeholder="Enter transaction ID (optional)">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmVerify">
                    <i class="bi bi-check-circle me-1"></i>Verify
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Donation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Reject donation from <strong id="rejectDonationName"></strong></p>
                <form id="rejectForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Reason (optional)</label>
                        <textarea class="form-control" id="reject_reason" name="reason" rows="3" 
                                  placeholder="Enter rejection reason"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmReject">
                    <i class="bi bi-x-circle me-1"></i>Reject
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#donationsTable').DataTable({
        pageLength: 25,
        order: [[5, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        },
        columnDefs: [
            { orderable: false, targets: [6] }
        ]
    });

    // Delete donation
    $('.delete-donation').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteDonationName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/donations/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Verify donation
    let verifyId = null;
    $('.verify-donation').on('click', function() {
        verifyId = $(this).data('id');
        $('#verifyDonationName').text($(this).data('name'));
        $('#transaction_id').val('');
        $('#verifyModal').modal('show');
    });

    $('#confirmVerify').on('click', function() {
        const transactionId = $('#transaction_id').val();
        
        $.ajax({
            url: '<?= base_url('admin/donations/verify') ?>/' + verifyId,
            type: 'POST',
            data: {
                transaction_id: transactionId,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to verify donation.');
            }
        });
        $('#verifyModal').modal('hide');
    });

    // Reject donation
    let rejectId = null;
    $('.reject-donation').on('click', function() {
        rejectId = $(this).data('id');
        $('#rejectDonationName').text($(this).data('name'));
        $('#reject_reason').val('');
        $('#rejectModal').modal('show');
    });

    $('#confirmReject').on('click', function() {
        const reason = $('#reject_reason').val();
        
        $.ajax({
            url: '<?= base_url('admin/donations/reject') ?>/' + rejectId,
            type: 'POST',
            data: {
                reason: reason,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to reject donation.');
            }
        });
        $('#rejectModal').modal('hide');
    });
});
</script>
<?= $this->endSection() ?>