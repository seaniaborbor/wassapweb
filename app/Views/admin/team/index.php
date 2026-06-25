<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Manage Team<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-people me-2"></i>Manage Team
            <span class="badge bg-primary ms-2"><?= $total_members ?? 0 ?></span>
        </h1>
        <a href="<?= base_url('admin/team/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add Team Member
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

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Members</h6>
                    <h2 class="mb-0"><?= $total_members ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Active Members</h6>
                    <h2 class="mb-0"><?= $active_members ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Inactive Members</h6>
                    <h2 class="mb-0"><?= ($total_members ?? 0) - ($active_members ?? 0) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="teamTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Order</th>
                            <th style="width: 80px;">Photo</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($members)): ?>
                            <?php foreach ($members as $member): ?>
                                <tr data-id="<?= $member['id'] ?>">
                                    <td>
                                        <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor: move;"></i>
                                        <span class="order-number"><?= $member['order'] ?? 0 ?></span>
                                    </td>
                                    <td>
                                        <?php if ($member['photo']): ?>
                                            <img src="<?= base_url($member['photo']) ?>" 
                                                 alt="<?= esc($member['name']) ?>" 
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
                                        <strong><?= esc($member['name']) ?></strong>
                                    </td>
                                    <td><?= esc($member['position']) ?></td>
                                    <td>
                                        <?php if ($member['email']): ?>
                                            <a href="mailto:<?= esc($member['email']) ?>" class="text-decoration-none me-1">
                                                <i class="bi bi-envelope"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($member['phone']): ?>
                                            <a href="tel:<?= esc($member['phone']) ?>" class="text-decoration-none">
                                                <i class="bi bi-phone"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm <?= $member['status'] === 'active' ? 'btn-success' : 'btn-secondary' ?> toggle-status"
                                                data-id="<?= $member['id'] ?>"
                                                data-status="<?= $member['status'] ?>">
                                            <?= ucfirst($member['status']) ?>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/team/edit/' . $member['id']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-member"
                                                    data-id="<?= $member['id'] ?>"
                                                    data-name="<?= esc($member['name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-people fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No team members found. Add your first team member!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
                <p>Are you sure you want to delete the team member <strong id="deleteMemberName"></strong>?</p>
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
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#teamTable').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        }
    });

    // Delete member
    $('.delete-member').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteMemberName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/team/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Toggle status
    $('.toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        const currentStatus = btn.data('status');
        
        $.ajax({
            url: '<?= base_url('admin/team/toggleStatus') ?>/' + id,
            type: 'POST',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const newStatus = response.status;
                    btn.data('status', newStatus);
                    btn.text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1));
                    btn.removeClass('btn-success btn-secondary');
                    btn.addClass(newStatus === 'active' ? 'btn-success' : 'btn-secondary');
                    
                    // Show success message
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

    // Sortable functionality
    const table = $('#teamTable tbody');
    if (table.children().length > 1) {
        table.sortable({
            handle: '.drag-handle',
            update: function() {
                const order = {};
                $('#teamTable tbody tr').each(function(index) {
                    order[$(this).data('id')] = index + 1;
                    $(this).find('.order-number').text(index + 1);
                });
                
                $.ajax({
                    url: '<?= base_url('admin/team/updateOrder') ?>',
                    type: 'POST',
                    data: {
                        'order': order,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Failed to update order.');
                    }
                });
            }
        });
    }
});
</script>
<?= $this->endSection() ?>