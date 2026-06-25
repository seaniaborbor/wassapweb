<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .file-preview {
        text-align: center;
        padding: 30px;
        background: var(--parchment);
        border-radius: 4px;
        border: 1px solid #d8cdbd;
    }
    .file-preview i {
        font-size: 5rem;
        color: var(--antique-gold);
    }
    .file-preview .file-name {
        font-family: var(--font-heading);
        font-size: 1.2rem;
        margin-top: 15px;
    }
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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-file-earmark me-2"></i>Document Details
    </h1>
    <div>
        <a href="<?= base_url('admin/documents/download/' . $document['id']) ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Download
        </a>
        <a href="<?= base_url('admin/documents/edit/' . $document['id']) ?>" class="btn btn-primary me-2">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?= base_url('admin/documents') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="file-preview">
                    <i class="bi <?= $file_icon ?? 'bi-file-earmark' ?>"></i>
                    <div class="file-name"><?= esc($document['file_name']) ?></div>
                    <div class="divider">◆ ◇ ◆</div>
                    <div>
                        <span class="badge badge-<?= $document['status'] === 'active' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($document['status']) ?>
                        </span>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">Uploaded: <?= date('F d, Y', strtotime($document['created_at'])) ?></small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i>File Information</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">File Name</div>
                <div class="detail-value"><code><?= esc($document['file_name']) ?></code></div>
                
                <div class="detail-label">File Size</div>
                <div class="detail-value"><?= esc($document['file_size']) ?></div>
                
                <div class="detail-label">File Type</div>
                <div class="detail-value"><?= esc($document['file_type']) ?></div>
                
                <div class="detail-label">Downloads</div>
                <div class="detail-value"><?= number_format($document['downloads'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-file-text me-1"></i>Document Details</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">Title</div>
                <div class="detail-value"><strong><?= esc($document['title']) ?></strong></div>
                
                <?php if ($document['description']): ?>
                    <div class="detail-label">Description</div>
                    <div class="detail-value"><?= nl2br(esc($document['description'])) ?></div>
                <?php endif; ?>
                
                <div class="detail-label">Category</div>
                <div class="detail-value">
                    <?php if ($document['category']): ?>
                        <span class="badge bg-info"><?= esc($document['category']) ?></span>
                    <?php else: ?>
                        <span class="text-muted">Uncategorized</span>
                    <?php endif; ?>
                </div>
                
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $document['status'] === 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($document['status']) ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-clock-history me-1"></i>Timeline</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">Created</div>
                <div class="detail-value"><?= date('F d, Y H:i:s', strtotime($document['created_at'])) ?></div>
                
                <div class="detail-label">Last Updated</div>
                <div class="detail-value"><?= date('F d, Y H:i:s', strtotime($document['updated_at'])) ?></div>
            </div>
        </div>
        
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <div class="btn-group w-100">
                    <a href="<?= base_url('admin/documents/download/' . $document['id']) ?>" class="btn btn-success">
                        <i class="bi bi-download me-1"></i>Download File
                    </a>
                    <a href="<?= base_url('admin/documents/edit/' . $document['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Document
                    </a>
                    <button type="button" class="btn btn-danger delete-document"
                            data-id="<?= $document['id'] ?>"
                            data-title="<?= esc($document['title']) ?>">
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
<script>
$(document).ready(function() {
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