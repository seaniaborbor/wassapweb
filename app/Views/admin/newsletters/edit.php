<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .form-section {
        background: var(--parchment);
        padding: 20px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-pencil-square me-2"></i>Edit Subscriber
    </h1>
    <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Subscribers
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

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('admin/newsletters/update/' . $subscriber['id']) ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-person me-2"></i>Subscriber Information</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                   id="email" 
                                   name="email" 
                                   value="<?= old('email', $subscriber['email']) ?>"
                                   placeholder="subscriber@example.com"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                   id="name" 
                                   name="name" 
                                   value="<?= old('name', $subscriber['name']) ?>"
                                   placeholder="Enter subscriber's full name">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= $errors['name'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-toggle-on me-1"></i>Status</h5>
                        </div>
                        <div class="card-body">
                            <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" <?= old('status', $subscriber['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="unsubscribed" <?= old('status', $subscriber['status']) === 'unsubscribed' ? 'selected' : '' ?>>Unsubscribed</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <div class="invalid-feedback"><?= $errors['status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update Subscriber
                            </button>
                            <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary w-100">
                                <i class="bi bi-arrow-left me-1"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>