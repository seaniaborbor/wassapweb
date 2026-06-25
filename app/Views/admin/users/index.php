<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-people me-2"></i>Manage Users
        <span class="badge bg-primary ms-2"><?= $total_users ?? 0 ?></span>
    </h1>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Create New User
    </a>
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

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td>
                                    <strong><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                </td>
                                <td><?= esc($user['email']) ?></td>
                                <td><?= esc($user['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <?php 
                                    $roles = explode(',', $user['roles'] ?? '');
                                    foreach ($roles as $role): 
                                        if (!empty($role)): 
                                    ?>
                                        <span class="badge bg-info me-1"><?= esc($role) ?></span>
                                    <?php 
                                        endif; 
                                    endforeach; 
                                    ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $user['status'] === 'active' ? 'success' : ($user['status'] === 'inactive' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['id'] != session()->get('userId')): ?>
                                            <button type="button" 
                                                    class="btn btn-outline-<?= $user['status'] === 'active' ? 'warning' : 'success' ?> toggle-status"
                                                    data-id="<?= $user['id'] ?>"
                                                    data-status="<?= $user['status'] ?>">
                                                <i class="bi bi-<?= $user['status'] === 'active' ? 'pause' : 'play' ?>"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-user"
                                                    data-id="<?= $user['id'] ?>"
                                                    data-name="<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-people fs-1 d-block text-muted"></i>
                                <p class="text-muted mt-2">No users found.</p>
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
                <p>Are you sure you want to delete the user <strong id="deleteUserName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete User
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
    $('#usersTable').DataTable({
        pageLength: 25,
        order: [[0, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        },
        columnDefs: [
            { orderable: false, targets: [7] }
        ]
    });

    // Delete user
    $('.delete-user').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteUserName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/users/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Toggle status
    $('.toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        
        $.ajax({
            url: '<?= base_url('admin/users/toggleStatus') ?>/' + id,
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
                    badge.removeClass('badge-success badge-warning badge-danger');
                    badge.addClass(newStatus === 'active' ? 'badge-success' : (newStatus === 'inactive' ? 'badge-warning' : 'badge-danger'));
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