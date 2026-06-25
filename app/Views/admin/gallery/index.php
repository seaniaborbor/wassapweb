<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Manage Gallery<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-images me-2"></i>Manage Gallery
            <span class="badge bg-primary ms-2"><?= $total_items ?? 0 ?></span>
        </h1>
        <div>
            <a href="<?= base_url('admin/gallery/bulk-upload') ?>" class="btn btn-info me-2">
                <i class="bi bi-upload me-1"></i>Bulk Upload
            </a>
            <a href="<?= base_url('admin/gallery/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Add Image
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
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Images</h6>
                    <h2 class="mb-0"><?= $total_items ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Active Images</h6>
                    <h2 class="mb-0"><?= $active_items ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Categories</h6>
                    <h2 class="mb-0"><?= count($categories ?? []) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter by Category -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter by Category</label>
                    <select class="form-select" id="categoryFilter">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= esc($category['category']) ?>">
                                <?= esc($category['category']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="galleryTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Order</th>
                            <th style="width: 100px;">Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $item): ?>
                                <tr data-id="<?= $item['id'] ?>" data-category="<?= esc($item['category']) ?>">
                                    <td>
                                        <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor: move;"></i>
                                        <span class="order-number"><?= $item['order'] ?? 0 ?></span>
                                    </td>
                                    <td>
                                        <?php if ($item['image']): ?>
                                            <img src="<?= base_url($item['image']) ?>" 
                                                 alt="<?= esc($item['title']) ?>" 
                                                 class="rounded"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="bi bi-image text-secondary fs-2"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= esc($item['title']) ?></strong>
                                        <?php if ($item['description']): ?>
                                            <br>
                                            <small class="text-muted"><?= esc(substr($item['description'], 0, 50)) ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($item['category']): ?>
                                            <span class="badge bg-info"><?= esc($item['category']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Uncategorized</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm <?= $item['status'] === 'active' ? 'btn-success' : 'btn-secondary' ?> toggle-status"
                                                data-id="<?= $item['id'] ?>"
                                                data-status="<?= $item['status'] ?>">
                                            <?= ucfirst($item['status']) ?>
                                        </button>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y', strtotime($item['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/gallery/edit/' . $item['id']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-item"
                                                    data-id="<?= $item['id'] ?>"
                                                    data-title="<?= esc($item['title']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-images fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No images found. Upload your first image!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?= $pager->links() ?>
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
                <p>Are you sure you want to delete the image <strong id="deleteItemTitle"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Image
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
    const table = $('#galleryTable').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        }
    });

    // Category filter
    $('#categoryFilter').on('change', function() {
        const category = $(this).val();
        if (category) {
            table.column(3).search(category).draw();
        } else {
            table.column(3).search('').draw();
        }
    });

    // Delete item
    $('.delete-item').on('click', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        
        $('#deleteItemTitle').text(title);
        $('#deleteForm').attr('action', '<?= base_url('admin/gallery/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Toggle status
    $('.toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        
        $.ajax({
            url: '<?= base_url('admin/gallery/toggleStatus') ?>/' + id,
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
    const tbody = $('#galleryTable tbody');
    if (tbody.children().length > 1) {
        tbody.sortable({
            handle: '.drag-handle',
            update: function() {
                const order = {};
                $('#galleryTable tbody tr').each(function(index) {
                    order[$(this).data('id')] = index + 1;
                    $(this).find('.order-number').text(index + 1);
                });
                
                $.ajax({
                    url: '<?= base_url('admin/gallery/updateOrder') ?>',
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