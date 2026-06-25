<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-people me-2"></i>Manage Members
        <span class="badge bg-primary ms-2"><?= $total_members ?? 0 ?></span>
    </h1>
    <div>
        <a href="<?= base_url('admin/members/export') ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
        <a href="<?= base_url('admin/members/create') ?>" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Add Member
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
    <div class="col-md-2">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total</h6>
                <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Active</h6>
                <h2 class="mb-0"><?= $statistics['active'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>Pending</h6>
                <h2 class="mb-0"><?= $statistics['pending'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6>Suspended</h6>
                <h2 class="mb-0"><?= $statistics['suspended'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h6>Expired</h6>
                <h2 class="mb-0"><?= $statistics['expired'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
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
                       placeholder="Search by name, email, or phone" 
                       value="<?= $search ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" <?= ($currentStatus ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="pending" <?= ($currentStatus ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="suspended" <?= ($currentStatus ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                    <option value="expired" <?= ($currentStatus ?? '') === 'expired' ? 'selected' : '' ?>>Expired</option>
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
                <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (!empty($members)): ?>
            <form id="bulkActionForm">
                <div class="table-responsive">
                    <table class="table table-hover" id="membersTable">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $member): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="<?= $member['id'] ?>" class="member-checkbox">
                                    </td>
                                    <td>
                                        <?php if ($member['photo']): ?>
                                            <img src="<?= base_url($member['photo']) ?>" 
                                                 alt="<?= esc($member['full_name']) ?>" 
                                                 class="rounded-circle"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-person text-secondary"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= esc($member['full_name']) ?></strong>
                                    </td>
                                    <td><?= esc($member['email']) ?></td>
                                    <td><?= esc($member['phone']) ?></td>
                                    <td><?= esc($member['position']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $member['membership_status'] === 'active' ? 'success' : ($member['membership_status'] === 'pending' ? 'warning' : ($member['membership_status'] === 'suspended' ? 'danger' : 'secondary')) ?>">
                                            <?= ucfirst($member['membership_status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y', strtotime($member['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/members/view/' . $member['id']) ?>" 
                                               class="btn btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/members/edit/' . $member['id']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('admin/members/send-email/' . $member['id']) ?>" 
                                               class="btn btn-outline-warning">
                                                <i class="bi bi-envelope"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-member"
                                                    data-id="<?= $member['id'] ?>"
                                                    data-name="<?= esc($member['full_name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="btn-group">
                            <button type="button" class="btn btn-success" id="bulkActivate">
                                <i class="bi bi-check-circle me-1"></i>Activate
                            </button>
                            <button type="button" class="btn btn-warning" id="bulkSuspend">
                                <i class="bi bi-ban me-1"></i>Suspend
                            </button>
                            <button type="button" class="btn btn-secondary" id="bulkExpire">
                                <i class="bi bi-clock me-1"></i>Expire
                            </button>
                            <button type="button" class="btn btn-danger" id="bulkDelete">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <?= $pager->links() ?? '' ?>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-people fs-1 d-block text-muted"></i>
                <p class="text-muted mt-2">No members found.</p>
            </div>
        <?php endif; ?>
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
                <p>Are you sure you want to delete the member <strong id="deleteMemberName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Member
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
    $('#membersTable').DataTable({
        pageLength: 25,
        order: [[7, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        },
        columnDefs: [
            { orderable: false, targets: [0, 1, 8] }
        ]
    });

    // Select all checkboxes
    $('#selectAll').on('change', function() {
        $('.member-checkbox').prop('checked', $(this).prop('checked'));
    });

    // Delete member
    $('.delete-member').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteMemberName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/members/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Bulk actions
    function bulkAction(status) {
        const ids = $('.member-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (ids.length === 0) {
            toastr.warning('Please select at least one member.');
            return;
        }
        
        if (!confirm('Are you sure you want to update the status of ' + ids.length + ' members?')) {
            return;
        }
        
        $.ajax({
            url: '<?= base_url('admin/members/bulkStatusUpdate') ?>',
            type: 'POST',
            data: {
                ids: ids,
                status: status,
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
                toastr.error('Failed to update members.');
            }
        });
    }

    $('#bulkActivate').on('click', function() { bulkAction('active'); });
    $('#bulkSuspend').on('click', function() { bulkAction('suspended'); });
    $('#bulkExpire').on('click', function() { bulkAction('expired'); });
    
    $('#bulkDelete').on('click', function() {
        const ids = $('.member-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (ids.length === 0) {
            toastr.warning('Please select at least one member.');
            return;
        }
        
        if (!confirm('Are you sure you want to delete ' + ids.length + ' members? This action cannot be undone.')) {
            return;
        }
        
        $.ajax({
            url: '<?= base_url('admin/members/bulkDelete') ?>',
            type: 'POST',
            data: {
                ids: ids,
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
                toastr.error('Failed to delete members.');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>