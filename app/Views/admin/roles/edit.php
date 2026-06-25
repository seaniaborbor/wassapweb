<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Edit Role<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-pencil-square me-2"></i>Edit Role: <?= esc($role['name']) ?>
        </h1>
        <a href="<?= base_url('admin/roles') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Roles
        </a>
    </div>

    <?php if (isset($errors) && is_array($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($role['is_system']): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            This is a system role. Some fields may be restricted.
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/roles/update/' . $role['id']) ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                <i class="bi bi-tag me-1"></i>Role Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                   id="name" 
                                   name="name" 
                                   value="<?= old('name', $role['name']) ?>"
                                   placeholder="Enter role name"
                                   <?= $role['is_system'] ? 'readonly' : '' ?>
                                   required>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= $errors['name'] ?></div>
                            <?php endif; ?>
                            <?php if ($role['is_system']): ?>
                                <small class="text-muted">System role names cannot be changed.</small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">
                                <i class="bi bi-info-circle me-1"></i>Description
                            </label>
                            <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                      id="description" 
                                      name="description" 
                                      rows="3"
                                      placeholder="Enter role description"><?= old('description', $role['description']) ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback"><?= $errors['description'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bi bi-lock me-1"></i>Assign Permissions
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($permissions)): ?>
                            <?php foreach ($permissions as $module => $perms): ?>
                                <div class="mb-3">
                                    <h6 class="text-uppercase text-muted small fw-bold">
                                        <?= ucfirst($module) ?>
                                        <button type="button" class="btn btn-sm btn-link select-module" data-module="<?= $module ?>">
                                            Select All
                                        </button>
                                    </h6>
                                    <div class="row">
                                        <?php foreach ($perms as $permission): ?>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input type="checkbox" 
                                                           class="form-check-input permission-check" 
                                                           id="perm_<?= $permission['id'] ?>"
                                                           name="permissions[]" 
                                                           value="<?= $permission['id'] ?>"
                                                           <?= in_array($permission['id'], $assignedPermissions) ? 'checked' : '' ?>
                                                           <?= $role['is_system'] ? 'disabled' : '' ?>>
                                                    <label class="form-check-label small" for="perm_<?= $permission['id'] ?>">
                                                        <?= ucfirst(str_replace('_', ' ', $permission['name'])) ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">No permissions available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary" <?= $role['is_system'] ? 'disabled' : '' ?>>
                            <i class="bi bi-save me-1"></i>Update Role
                        </button>
                        <a href="<?= base_url('admin/roles') ?>" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Select all permissions in a module
    $('.select-module').on('click', function(e) {
        e.preventDefault();
        const module = $(this).data('module');
        const parentDiv = $(this).closest('.mb-3');
        const checkboxes = parentDiv.find('.permission-check:not(:disabled)');
        const allChecked = checkboxes.length === checkboxes.filter(':checked').length;
        
        checkboxes.prop('checked', !allChecked);
    });

    // Update select all button text
    $('.permission-check').on('change', function() {
        const parentDiv = $(this).closest('.mb-3');
        const checkboxes = parentDiv.find('.permission-check:not(:disabled)');
        const allChecked = checkboxes.length === checkboxes.filter(':checked').length;
        const selectBtn = parentDiv.find('.select-module');
        
        if (allChecked && checkboxes.length > 0) {
            selectBtn.text('Deselect All');
        } else {
            selectBtn.text('Select All');
        }
    });
});
</script>
<?= $this->endSection() ?>