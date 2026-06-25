<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-envelope-paper me-2"></i>Newsletter Subscribers
        <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
    </h1>
    <div>
        <a href="<?= base_url('admin/newsletters/send') ?>" class="btn btn-warning me-2">
            <i class="bi bi-send me-1"></i>Send Newsletter
        </a>
        <a href="<?= base_url('admin/newsletters/import') ?>" class="btn btn-info me-2">
            <i class="bi bi-upload me-1"></i>Import
        </a>
        <a href="<?= base_url('admin/newsletters/export') ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Export
        </a>
        <a href="<?= base_url('admin/newsletters/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add Subscriber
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
                <h6>Total Subscribers</h6>
                <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Active</h6>
                <h2 class="mb-0"><?= $statistics['active'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h6>Unsubscribed</h6>
                <h2 class="mb-0"><?= $statistics['unsubscribed'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Active %</h6>
                <h2 class="mb-0"><?= $statistics['active_percentage'] ?? 0 ?>%</h2>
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
                       placeholder="Search by email or name" 
                       value="<?= $search ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" <?= ($currentStatus ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="unsubscribed" <?= ($currentStatus ?? '') === 'unsubscribed' ? 'selected' : '' ?>>Unsubscribed</option>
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
                <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="subscribersTable">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Subscribed Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($subscribers)): ?>
                        <?php foreach ($subscribers as $subscriber): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($subscriber['email']) ?></strong>
                                </td>
                                <td><?= esc($subscriber['name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $subscriber['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($subscriber['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('M d, Y H:i', strtotime($subscriber['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/newsletters/edit/' . $subscriber['id']) ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-<?= $subscriber['status'] === 'active' ? 'warning' : 'success' ?> toggle-status"
                                                data-id="<?= $subscriber['id'] ?>"
                                                data-status="<?= $subscriber['status'] ?>">
                                            <i class="bi bi-<?= $subscriber['status'] === 'active' ? 'pause' : 'play' ?>"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-outline-danger delete-subscriber"
                                                data-id="<?= $subscriber['id'] ?>"
                                                data-email="<?= esc($subscriber['email']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-envelope-paper fs-1 d-block text-muted"></i>
                                <p class="text-muted mt-2">No subscribers found.</p>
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
                <p>Are you sure you want to delete the subscriber <strong id="deleteSubscriberEmail"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Subscriber
                    </button>
                </form>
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
    $('#subscribersTable').DataTable({
        pageLength: 25,
        order: [[3, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        },
        columnDefs: [
            { orderable: false, targets: [4] }
        ]
    });

    // Delete subscriber
    $('.delete-subscriber').on('click', function() {
        const id = $(this).data('id');
        const email = $(this).data('email');
        
        $('#deleteSubscriberEmail').text(email);
        $('#deleteForm').attr('action', '<?= base_url('admin/newsletters/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Toggle status
    $('.toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        
        $.ajax({
            url: '<?= base_url('admin/newsletters/toggleStatus') ?>/' + id,
            type: 'POST',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const newStatus = response.status;
                    btn.data('status', newStatus);
                    btn.removeClass('btn-outline-success btn-outline-warning');
                    btn.addClass(newStatus === 'active' ? 'btn-outline-warning' : 'btn-outline-success');
                    btn.html('<i class="bi bi-' + (newStatus === 'active' ? 'pause' : 'play') + '"></i>');
                    
                    // Update status badge
                    const row = btn.closest('tr');
                    const badge = row.find('.badge');
                    badge.removeClass('bg-success bg-secondary');
                    badge.addClass(newStatus === 'active' ? 'bg-success' : 'bg-secondary');
                    badge.text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                    
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to update status.');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>