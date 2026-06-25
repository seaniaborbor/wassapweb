<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Audit Logs<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-clock-history me-2"></i>Audit Logs
            <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
        </h1>
        <div>
            <a href="<?= base_url('admin/audit/export') ?>" class="btn btn-success me-2">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#clearModal">
                <i class="bi bi-eraser me-1"></i>Clear Old Logs
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Logs</h6>
                    <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">This Month</h6>
                    <h2 class="mb-0">
                        <?php 
                        $monthly = array_sum(array_column($statistics['daily'] ?? [], 'count'));
                        echo $monthly;
                        ?>
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Modules</h6>
                    <h2 class="mb-0"><?= count($statistics['by_module'] ?? []) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Actions</h6>
                    <h2 class="mb-0"><?= count($statistics['by_action'] ?? []) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Search</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search logs..." 
                           value="<?= $search ?? '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Module</label>
                    <select name="module" class="form-select">
                        <option value="">All Modules</option>
                        <?php foreach ($modules as $module): ?>
                            <option value="<?= esc($module) ?>" <?= $currentModule === $module ? 'selected' : '' ?>>
                                <?= ucfirst(esc($module)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Action</label>
                    <select name="action" class="form-select">
                        <option value="">All Actions</option>
                        <?php foreach ($actions as $action): ?>
                            <option value="<?= esc($action) ?>" <?= $currentAction === $action ? 'selected' : '' ?>>
                                <?= ucfirst(esc($action)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Date</label>
                    <input type="date" name="date" class="form-control" value="<?= $currentDate ?? '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="auditTable">
                    <thead>
                        <tr>
                            <th>Date/Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($logs)): ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td>
                                        <small><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($log['user_name']): ?>
                                            <?= esc($log['user_name']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= get_audit_color($log['action']) ?>">
                                            <i class="bi <?= get_audit_icon($log['action']) ?> me-1"></i>
                                            <?= ucfirst($log['action']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= ucfirst($log['module']) ?></span>
                                    </td>
                                    <td>
                                        <?= esc($log['description']) ?>
                                    </td>
                                    <td>
                                        <code><?= esc($log['ip_address']) ?></code>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/audit/view/' . $log['id']) ?>" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-clock-history fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No audit logs found.</p>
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

<!-- Clear Logs Modal -->
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clear Old Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/audit/clear') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Warning: This will permanently delete old audit logs.
                    </p>
                    <div class="mb-3">
                        <label for="days" class="form-label">Delete logs older than (days)</label>
                        <input type="number" class="form-control" id="days" name="days" value="90" min="1" max="365">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="confirm" name="confirm" value="1" required>
                        <label class="form-check-label" for="confirm">
                            I understand and want to delete these logs
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="clearButton" disabled>
                        <i class="bi bi-eraser me-1"></i>Clear Logs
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
    // Enable clear button only when checkbox is checked
    $('#confirm').on('change', function() {
        $('#clearButton').prop('disabled', !this.checked);
    });

    // Initialize DataTable
    $('#auditTable').DataTable({
        pageLength: 50,
        order: [[0, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        }
    });
});
</script>
<?= $this->endSection() ?>