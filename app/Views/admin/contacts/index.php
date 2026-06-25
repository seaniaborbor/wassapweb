<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Contact Messages<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-envelope me-2"></i>Contact Messages
            <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
        </h1>
        <div>
            <a href="<?= base_url('admin/contacts/export') ?>" class="btn btn-success me-2">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <button type="button" class="btn btn-danger" id="bulkDeleteBtn">
                <i class="bi bi-trash me-1"></i>Delete Selected
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Messages</h6>
                    <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Unread</h6>
                    <h2 class="mb-0"><?= $statistics['unread'] ?? 0 ?></h2>
                    <small><?= $statistics['unread_percentage'] ?? 0 ?>%</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Read</h6>
                    <h2 class="mb-0"><?= $statistics['read'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Replied</h6>
                    <h2 class="mb-0"><?= $statistics['replied'] ?? 0 ?></h2>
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
                           placeholder="Search by name, email, or subject" 
                           value="<?= $search ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="unread" <?= $currentStatus === 'unread' ? 'selected' : '' ?>>Unread</option>
                        <option value="read" <?= $currentStatus === 'read' ? 'selected' : '' ?>>Read</option>
                        <option value="replied" <?= $currentStatus === 'replied' ? 'selected' : '' ?>>Replied</option>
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
                    <a href="<?= base_url('admin/contacts') ?>" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="contactsTable">
                    <thead>
                        <tr>
                            <th width="30">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $message): ?>
                                <tr class="<?= $message['status'] === 'unread' ? 'fw-bold' : '' ?>">
                                    <td>
                                        <input type="checkbox" name="ids[]" value="<?= $message['id'] ?>" class="message-checkbox">
                                    </td>
                                    <td>
                                        <strong><?= esc($message['name']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= esc($message['email']) ?></small>
                                        <?php if ($message['phone']): ?>
                                            <br>
                                            <small class="text-muted"><?= esc($message['phone']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= esc($message['subject']) ?>
                                        <br>
                                        <small class="text-muted"><?= esc(substr($message['message'], 0, 50)) ?>...</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $message['status'] === 'unread' ? 'danger' : ($message['status'] === 'read' ? 'warning' : 'success') ?>">
                                            <?= ucfirst($message['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y H:i', strtotime($message['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/contacts/view/' . $message['id']) ?>" 
                                               class="btn btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/contacts/reply/' . $message['id']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-reply"></i>
                                            </a>
                                            <?php if ($message['status'] === 'unread'): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-success mark-read"
                                                        data-id="<?= $message['id'] ?>">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-message"
                                                    data-id="<?= $message['id'] ?>"
                                                    data-name="<?= esc($message['name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-envelope fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No messages found.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?= $pager->links() ?>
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
                <p>Are you sure you want to delete the message from <strong id="deleteMessageName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Delete Modal -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the selected messages?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="bulkDeleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete All Selected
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
    // Select all checkboxes
    $('#selectAll').on('change', function() {
        $('.message-checkbox').prop('checked', $(this).prop('checked'));
    });

    // Delete message
    $('.delete-message').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteMessageName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/contacts/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Mark as read
    $('.mark-read').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        const row = btn.closest('tr');
        
        $.ajax({
            url: '<?= base_url('admin/contacts/markRead') ?>/' + id,
            type: 'POST',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    row.removeClass('fw-bold');
                    const badge = row.find('.badge');
                    badge.removeClass('bg-danger');
                    badge.addClass('bg-warning');
                    badge.text('Read');
                    btn.remove();
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to mark as read.');
            }
        });
    });

    // Bulk delete
    $('#bulkDeleteBtn').on('click', function() {
        const ids = $('.message-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (ids.length === 0) {
            toastr.warning('Please select at least one message.');
            return;
        }
        
        $('#bulkDeleteForm').find('input[name="ids"]').remove();
        ids.forEach(function(id) {
            $('#bulkDeleteForm').append('<input type="hidden" name="ids[]" value="' + id + '">');
        });
        
        $('#bulkDeleteModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>