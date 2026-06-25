<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Backup Manager<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-archive me-2"></i>Backup Manager
            <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
        </h1>
        <div>
            <button type="button" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#cleanModal">
                <i class="bi bi-brush me-1"></i>Clean Old Backups
            </button>
            <button type="button" class="btn btn-primary me-2" id="createDatabaseBackup">
                <i class="bi bi-database me-1"></i>Backup Database
            </button>
            <button type="button" class="btn btn-success" id="createFullBackup">
                <i class="bi bi-archive me-1"></i>Full Backup
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Backups</h6>
                    <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Completed</h6>
                    <h2 class="mb-0"><?= $statistics['completed'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Failed</h6>
                    <h2 class="mb-0"><?= $statistics['failed'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Size</h6>
                    <h2 class="mb-0"><?= $statistics['total_size'] ?? '0 KB' ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="backupTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($backups)): ?>
                            <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($backup['name']) ?></strong>
                                        <?php if ($backup['notes']): ?>
                                            <br>
                                            <small class="text-muted"><?= esc($backup['notes']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $backup['type'] === 'database' ? 'info' : ($backup['type'] === 'full' ? 'success' : 'warning') ?>">
                                            <?= ucfirst($backup['type']) ?>
                                        </span>
                                    </td>
                                    <td><?= $backup['file_size'] ?? 'N/A' ?></td>
                                    <td>
                                        <span class="badge bg-<?= $backup['status'] === 'completed' ? 'success' : ($backup['status'] === 'failed' ? 'danger' : 'warning') ?>">
                                            <?= ucfirst($backup['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y H:i', strtotime($backup['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/backup/download/' . $backup['id']) ?>" 
                                               class="btn btn-outline-success">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <?php if ($backup['status'] === 'completed'): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-warning restore-backup"
                                                        data-id="<?= $backup['id'] ?>"
                                                        data-name="<?= esc($backup['name']) ?>">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-backup"
                                                    data-id="<?= $backup['id'] ?>"
                                                    data-name="<?= esc($backup['name']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-archive fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No backups found. Create your first backup!</p>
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
                <p>Are you sure you want to delete the backup <strong id="deleteBackupName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Restore Modal -->
<div class="modal fade" id="restoreModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Restore</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Warning: Restoring will overwrite current data.
                </p>
                <p>Are you sure you want to restore <strong id="restoreBackupName"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="restoreForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Restore Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Clean Modal -->
<div class="modal fade" id="cleanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clean Old Backups</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/backup/clean') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Warning: This will delete old backups.
                    </p>
                    <div class="mb-3">
                        <label for="keep" class="form-label">Keep recent backups</label>
                        <input type="number" class="form-control" id="keep" name="keep" value="10" min="1" max="100">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="confirm" name="confirm" value="1" required>
                        <label class="form-check-label" for="confirm">
                            I understand and want to clean old backups
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="cleanButton" disabled>
                        <i class="bi bi-brush me-1"></i>Clean Old Backups
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#backupTable').DataTable({
        pageLength: 25,
        order: [[4, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        }
    });

    // Delete backup
    $('.delete-backup').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteBackupName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/backup/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Restore backup
    $('.restore-backup').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#restoreBackupName').text(name);
        $('#restoreForm').attr('action', '<?= base_url('admin/backup/restore') ?>/' + id);
        $('#restoreModal').modal('show');
    });

    // Enable clean button only when checkbox is checked
    $('#confirm').on('change', function() {
        $('#cleanButton').prop('disabled', !this.checked);
    });

    // Create database backup
    $('#createDatabaseBackup').on('click', function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-spinner bi-spin me-1"></i>Creating...');
        
        $.ajax({
            url: '<?= base_url('admin/backup/create-database') ?>',
            type: 'POST',
            data: {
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
                toastr.error('Failed to create backup.');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-database me-1"></i>Backup Database');
            }
        });
    });

    // Create full backup
    $('#createFullBackup').on('click', function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-spinner bi-spin me-1"></i>Creating...');
        
        $.ajax({
            url: '<?= base_url('admin/backup/create-full') ?>',
            type: 'POST',
            data: {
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
                toastr.error('Failed to create full backup.');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-archive me-1"></i>Full Backup');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>