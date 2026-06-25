<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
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
    .status-badge {
        font-size: 1rem;
        padding: 6px 20px;
    }
    .event-image {
        width: 100%;
        max-height: 300px;
        object-fit: cover;
        border-radius: 4px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-calendar-event me-2"></i>Event Details
    </h1>
    <div>
        <a href="<?= base_url('admin/events/edit/' . $event['id']) ?>" class="btn btn-primary me-2">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?= base_url('admin/events') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Events
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i>Event Information</h5>
            </div>
            <div class="card-body">
                <?php if ($event['featured_image']): ?>
                    <img src="<?= base_url($event['featured_image']) ?>" 
                         alt="<?= esc($event['title']) ?>" 
                         class="event-image mb-3">
                <?php endif; ?>
                
                <div class="detail-label">Title</div>
                <div class="detail-value"><strong><?= esc($event['title']) ?></strong></div>
                
                <div class="detail-label">Slug</div>
                <div class="detail-value"><code><?= esc($event['slug']) ?></code></div>
                
                <div class="detail-label">Description</div>
                <div class="detail-value"><?= nl2br(esc($event['description'])) ?></div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="detail-label">Venue</div>
                        <div class="detail-value"><?= esc($event['venue'] ?? 'N/A') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-label">Address</div>
                        <div class="detail-value"><?= esc($event['address'] ?? 'N/A') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge status-badge bg-<?= $event['status'] === 'upcoming' ? 'success' : ($event['status'] === 'ongoing' ? 'warning' : ($event['status'] === 'completed' ? 'secondary' : 'danger')) ?>">
                        <?= ucfirst($event['status']) ?>
                    </span>
                </div>
                
                <div class="divider">◆ ◇ ◆</div>
                
                <div class="detail-label">Start Date & Time</div>
                <div class="detail-value"><strong><?= date('F d, Y H:i', strtotime($event['start_date'])) ?></strong></div>
                
                <?php if ($event['end_date']): ?>
                    <div class="detail-label">End Date & Time</div>
                    <div class="detail-value"><strong><?= date('F d, Y H:i', strtotime($event['end_date'])) ?></strong></div>
                <?php endif; ?>
                
                <div class="divider">◆ ◇ ◆</div>
                
                <div class="detail-label">Created</div>
                <div class="detail-value"><small><?= date('F d, Y H:i', strtotime($event['created_at'])) ?></small></div>
                
                <div class="detail-label">Last Updated</div>
                <div class="detail-value"><small><?= date('F d, Y H:i', strtotime($event['updated_at'])) ?></small></div>
            </div>
        </div>
        
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <div class="btn-group w-100">
                    <a href="<?= base_url('admin/events/edit/' . $event['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <button type="button" class="btn btn-danger delete-event"
                            data-id="<?= $event['id'] ?>"
                            data-title="<?= esc($event['title']) ?>">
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
                <p>Are you sure you want to delete the event <strong id="deleteEventTitle"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete Event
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
    $('.delete-event').on('click', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        
        $('#deleteEventTitle').text(title);
        $('#deleteForm').attr('action', '<?= base_url('admin/events/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>