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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-person-badge me-2"></i>Member Details
    </h1>
    <div>
        <a href="<?= base_url('admin/members/edit/' . $member['id']) ?>" class="btn btn-primary me-2">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Members
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <?php if ($member['photo']): ?>
                    <img src="<?= base_url($member['photo']) ?>" 
                         alt="<?= esc($member['full_name']) ?>" 
                         class="rounded-circle mb-3"
                         style="width: 150px; height: 150px; object-fit: cover; border: 3px solid var(--antique-gold);">
                <?php else: ?>
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 150px; height: 150px; border: 3px solid var(--antique-gold);">
                        <i class="bi bi-person fs-1 text-secondary"></i>
                    </div>
                <?php endif; ?>
                
                <h4 style="font-family: var(--font-heading);"><?= esc($member['full_name']) ?></h4>
                <p class="text-muted"><?= esc($member['position'] ?? 'No Position') ?></p>
                
                <div class="divider">◆ ◇ ◆</div>
                
                <div>
                    <span class="badge status-badge bg-<?= $member['membership_status'] === 'active' ? 'success' : ($member['membership_status'] === 'pending' ? 'warning' : ($member['membership_status'] === 'suspended' ? 'danger' : 'secondary')) ?>">
                        <?= ucfirst($member['membership_status']) ?>
                    </span>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">Member since: <?= date('F d, Y', strtotime($member['created_at'])) ?></small>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-envelope me-1"></i>Contact</h5>
            </div>
            <div class="card-body">
                <p><i class="bi bi-envelope me-2" style="color: var(--antique-gold);"></i> <?= esc($member['email']) ?></p>
                <p><i class="bi bi-phone me-2" style="color: var(--antique-gold);"></i> <?= esc($member['phone']) ?></p>
                <?php if ($member['address']): ?>
                    <p><i class="bi bi-geo-alt me-2" style="color: var(--antique-gold);"></i> <?= esc($member['address']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i>Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-label">Date of Birth</div>
                        <div class="detail-value"><?= $member['date_of_birth'] ? date('F d, Y', strtotime($member['date_of_birth'])) : 'N/A' ?></div>
                        
                        <div class="detail-label">Gender</div>
                        <div class="detail-value"><?= ucfirst($member['gender'] ?? 'N/A') ?></div>
                        
                        <div class="detail-label">Nationality</div>
                        <div class="detail-value"><?= esc($member['nationality'] ?? 'N/A') ?></div>
                        
                        <div class="detail-label">Marital Status</div>
                        <div class="detail-value"><?= ucfirst($member['marital_status'] ?? 'N/A') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-label">Occupation</div>
                        <div class="detail-value"><?= esc($member['occupation'] ?? 'N/A') ?></div>
                        
                        <div class="detail-label">Educational Level</div>
                        <div class="detail-value"><?= esc($member['educational_level'] ?? 'N/A') ?></div>
                        
                        <div class="detail-label">Position</div>
                        <div class="detail-value"><?= esc($member['position'] ?? 'N/A') ?></div>
                        
                        <div class="detail-label">Member Since</div>
                        <div class="detail-value"><?= date('F d, Y H:i', strtotime($member['created_at'])) ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($member['emergency_contact']): ?>
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-heart me-1"></i>Emergency Contact</h5>
                </div>
                <div class="card-body">
                    <?= nl2br(esc($member['emergency_contact'])) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($member['notes']): ?>
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-sticky me-1"></i>Notes</h5>
                </div>
                <div class="card-body">
                    <?= nl2br(esc($member['notes'])) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <div class="btn-group w-100">
                    <a href="<?= base_url('admin/members/edit/' . $member['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Member
                    </a>
                    <a href="<?= base_url('admin/members/send-email/' . $member['id']) ?>" class="btn btn-warning">
                        <i class="bi bi-envelope me-1"></i>Send Email
                    </a>
                    <button type="button" class="btn btn-danger delete-member"
                            data-id="<?= $member['id'] ?>"
                            data-name="<?= esc($member['full_name']) ?>">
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
                <p>Are you sure you want to delete the member <strong id="deleteMemberName"></strong>?</p>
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
    $('.delete-member').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        $('#deleteMemberName').text(name);
        $('#deleteForm').attr('action', '<?= base_url('admin/members/delete') ?>/' + id);
        $('#deleteModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>