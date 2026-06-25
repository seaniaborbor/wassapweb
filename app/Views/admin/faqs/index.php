<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Manage FAQs<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-question-circle me-2"></i>Manage FAQs
            <span class="badge bg-primary ms-2"><?= $statistics['total'] ?? 0 ?></span>
        </h1>
        <div>
            <a href="<?= base_url('admin/faqs/preview') ?>" class="btn btn-info me-2" target="_blank">
                <i class="bi bi-eye me-1"></i>Preview
            </a>
            <a href="<?= base_url('admin/faqs/export') ?>" class="btn btn-success me-2">
                <i class="bi bi-download me-1"></i>Export
            </a>
            <a href="<?= base_url('admin/faqs/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Add FAQ
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total FAQs</h6>
                    <h2 class="mb-0"><?= $statistics['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Active</h6>
                    <h2 class="mb-0"><?= $statistics['active'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Inactive</h6>
                    <h2 class="mb-0"><?= $statistics['inactive'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Categories</h6>
                    <h2 class="mb-0"><?= count($statistics['categories'] ?? []) ?></h2>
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
                           placeholder="Search by question or answer" 
                           value="<?= $search ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc($cat['category']) ?>" <?= $currentCategory === $cat['category'] ? 'selected' : '' ?>>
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
                    <a href="<?= base_url('admin/faqs') ?>" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="faqsTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Order</th>
                            <th>Question</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($faqs)): ?>
                            <?php foreach ($faqs as $faq): ?>
                                <tr data-id="<?= $faq['id'] ?>">
                                    <td>
                                        <i class="bi bi-grip-vertical drag-handle text-muted" style="cursor: move;"></i>
                                        <span class="order-number"><?= $faq['order'] ?? 0 ?></span>
                                    </td>
                                    <td>
                                        <strong><?= esc($faq['question']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= esc(substr($faq['answer'], 0, 100)) ?>...</small>
                                    </td>
                                    <td>
                                        <?php if ($faq['category']): ?>
                                            <span class="badge bg-info"><?= esc($faq['category']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Uncategorized</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm <?= $faq['status'] === 'active' ? 'btn-success' : 'btn-secondary' ?> toggle-status"
                                                data-id="<?= $faq['id'] ?>"
                                                data-status="<?= $faq['status'] ?>">
                                            <?= ucfirst($faq['status']) ?>
                                        </button>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y', strtotime($faq['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/faqs/edit/' . $faq['id']) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-faq"
                                                    data-id="<?= $faq['id'] ?>"
                                                    data-question="<?= esc($faq['question']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-question-circle fs-1 d-block text-muted"></i>
                                    <p class="text-muted mt-2">No FAQs found. Add your first FAQ!</p>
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
                <p>Are you sure you want to delete the FAQ: <strong id="deleteFaqQuestion"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete FAQ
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
    const table = $('#faqsTable').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
        }
    });

    // Delete FAQ
    $('.delete-faq').on('click', function() {
        const id = $(this).data('id');
        const question = $(this).data('question');
        
        $('#deleteFaqQuestion').text(question);
        $('#deleteForm').attr('action', '<?= base_url('admin/faqs/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });

    // Toggle status
    $('.toggle-status').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        
        $.ajax({
            url: '<?= base_url('admin/faqs/toggleStatus') ?>/' + id,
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
    const tbody = $('#faqsTable tbody');
    if (tbody.children().length > 1) {
        tbody.sortable({
            handle: '.drag-handle',
            update: function() {
                const order = {};
                $('#faqsTable tbody tr').each(function(index) {
                    order[$(this).data('id')] = index + 1;
                    $(this).find('.order-number').text(index + 1);
                });
                
                $.ajax({
                    url: '<?= base_url('admin/faqs/updateOrder') ?>',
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