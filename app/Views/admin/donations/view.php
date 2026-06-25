<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .detail-label {
        font-family: var(--font-caption);
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        color: var(--sepia);
    }
    .detail-value {
        font-size: 1rem;
        margin-bottom: 10px;
    }
    .status-badge {
        font-size: 1rem;
        padding: 6px 20px;
    }
    .amount-display {
        font-family: var(--font-heading);
        font-size: 2.5rem;
        color: var(--forest-green);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-coin me-2"></i>Donation Details
    </h1>
    <div>
        <a href="<?= base_url('admin/donations/edit/' . $donation['id']) ?>" class="btn btn-primary me-2">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?= base_url('admin/donations') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Donations
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <div class="amount-display">$<?= number_format($donation['amount'], 2) ?></div>
                <div class="divider">◆ ◇ ◆</div>
                <div>
                    <span class="badge status-badge bg-<?= $donation['verification_status'] === 'verified' ? 'success' : ($donation['verification_status'] === 'pending' ? 'warning' : 'danger') ?>">
                        <?= ucfirst($donation['verification_status']) ?>
                    </span>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Donated on: <?= date('F d, Y H:i', strtotime($donation['created_at'])) ?></small>
                </div>
                <div class="mt-2">
                    <small class="text-muted">Payment: <?= str_replace('_', ' ', ucfirst($donation['payment_method'])) ?></small>
                </div>
                <?php if ($donation['transaction_id']): ?>
                    <div class="mt-2">
                        <small class="text-muted">Transaction: <code><?= esc($donation['transaction_id']) ?></code></small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-person me-1"></i>Donor Information</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">Donor Name</div>
                <div class="detail-value"><strong><?= esc($donation['donor_name']) ?></strong></div>
                
                <div class="detail-label">Email</div>
                <div class="detail-value"><a href="mailto:<?= esc($donation['email']) ?>"><?= esc($donation['email']) ?></a></div>
                
                <?php if ($donation['phone']): ?>
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><a href="tel:<?= esc($donation['phone']) ?>"><?= esc($donation['phone']) ?></a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <?php if ($donation['notes']): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-sticky me-1"></i>Notes</h5>
                </div>
                <div class="card-body">
                    <?= nl2br(esc($donation['notes'])) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-clock-history me-1"></i>Timeline</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">Created</div>
                <div class="detail-value"><?= date('F d, Y H:i:s', strtotime($donation['created_at'])) ?></div>
                
                <div class="detail-label">Last Updated</div>
                <div class="detail-value"><?= date('F d, Y H:i:s', strtotime($donation['updated_at'])) ?></div>
            </div>
        </div>
        
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <div class="btn-group w-100">
                    <a href="<?= base_url('admin/donations/edit/' . $donation['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Donation
                    </a>
                    <?php if ($donation['verification_status'] === 'pending'): ?>
                        <button type="button" class="btn btn-success verify-donation"
                                data-id="<?= $donation['id'] ?>"
                                data-name="<?= esc($donation['donor_name']) ?>">
                            <i class="bi bi-check-circle me-1"></i>Verify
                        </button>
                        <button type="button" class="btn btn-danger reject-donation"
                                data-id="<?= $donation['id'] ?>"
                                data-name="<?= esc($donation['donor_name']) ?>">
                            <i class="bi bi-x-circle me-1"></i>Reject
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-danger delete-donation"
                            data-id="<?= $donation['id'] ?>"
                            data-name="<?= esc($donation['donor_name']) ?>">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>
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
<script>
$(document).ready(function() {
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