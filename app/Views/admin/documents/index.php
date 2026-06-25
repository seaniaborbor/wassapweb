<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    .file-icon {
        font-size: 2rem;
        width: 50px;
        text-align: center;
    }
    .file-icon.text-pdf { color: #dc3545; }
    .file-icon.text-word { color: #0d6efd; }
    .file-icon.text-excel { color: #198754; }
    .file-icon.text-ppt { color: #ffc107; }
    .file-icon.text-image { color: #0dcaf0; }
    .file-icon.text-zip { color: #6c757d; }
    .file-icon.text-text { color: #6c757d; }
    .file-icon.text-code { color: #6c757d; }
    .file-icon.text-default { color: #6c757d; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-files me-2"></i>Manage Documents
        <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
    </h1>
    <div>
        <a href="<?= base_url('admin/documents/export') ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
        <a href="<?= base_url('admin/documents/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Upload Document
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
                <h6>Total Documents</h6>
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
                <h6>Inactive</h6>
                <h2 class="mb-0"><?= $statistics['inactive'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Total Downloads</h6>
                <h2 class="mb-0"><?= $statistics['total_downloads'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Search</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Search by title, description, or category" 
                       value="<?= $search ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['category']) ?>" <?= ($currentCategory ?? '') === $cat['category'] ? 'selected' : '' ?>>
                            <?= esc($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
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
                <a href="<?= base_url('admin/documents') ?>" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="documentsTable">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Downloads</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($documents)): ?>
                        <?php foreach ($documents as $doc): ?>
                            <?php 
                            $ext = pathinfo($doc['file_name'], PATHINFO_EXTENSION);
                            $iconClass = 'text-default';
                            if (in_array($ext, ['pdf'])) $iconClass = 'text-pdf';
                            elseif (in_array($ext, ['doc', 'docx'])) $iconClass = 'text-word';
                            elseif (in_array($ext, ['xls', 'xlsx'])) $iconClass = 'text-excel';
                            elseif (in_array($ext, ['ppt', 'pptx'])) $iconClass = 'text-ppt';
                            elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) $iconClass = 'text-image';
                            elseif (in_array($ext, ['zip', 'rar'])) $iconClass = 'text-zip';
                            elseif (in_array($ext, ['txt', 'csv'])) $iconClass = 'text-text';
                            elseif (in_array($ext, ['html', 'css', 'js', 'json'])) $iconClass = 'text-code';
                            ?>
                            <tr>
                                <td>
                                    <div class="file-icon <?= $iconClass ?>">
                                        <i class="bi <?= $doc['file_icon'] ?? 'bi-file-earmark' ?>"></i>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= esc($doc['title']) ?></strong>
                                    <?php if ($doc['description']): ?>
                                        <br>
                                        <small class="text-muted"><?= esc(substr($doc['description'], 0, 60)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($doc['category']): ?>
                                        <span class="badge bg-info"><?= esc($doc['category']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Uncategorized</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($doc['file_size']) ?></td>
                                <td><?= number_format($doc['downloads'] ?? 0) ?></td>
                                <td>
                                    <span class="badge badge-<?= $doc['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($doc['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('M d, Y', strtotime($doc['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/documents/view/' . $doc['id']) ?>" 
                                           class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/documents/download/' . $doc['id']) ?>" 
                                           class="btn btn-outline-success">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <a href="<?= base_url('admin/documents/edit/' . $doc['id']) ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger delete-document"
                                                data-id="<?= $doc['id'] ?>"
                                                data-title="<?= esc($doc['title']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-files fs-1 d-block text-muted"></i>
                                <p class="text-muted mt-2">No documents found. Upload your first document!</p>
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
                <p>Are you sure you want to delete the document <strong id="deleteDocumentTitle"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Document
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
    $('#documentsTable').DataTable({
        pageLength: 25,
        order: [[6, 'desc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        },
        columnDefs: [
            { orderable: false, targets: [0, 7] }
        ]
    });

    $('.delete-document').on('click', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        
        $('#deleteDocumentTitle').text(title);
        $('#deleteForm').attr('action', '<?= base_url('admin/documents/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>