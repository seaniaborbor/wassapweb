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
        <i class="bi bi-pencil-square me-2"></i>Edit FAQ
    </h1>
    <a href="<?= base_url('admin/faqs') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to FAQs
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
        <form action="<?= base_url('admin/faqs/update/' . $faq['id']) ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="question" class="form-label fw-semibold">
                            Question <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['question']) ? 'is-invalid' : '' ?>" 
                               id="question" 
                               name="question" 
                               value="<?= old('question', $faq['question']) ?>"
                               placeholder="Enter the frequently asked question"
                               required>
                        <?php if (isset($errors['question'])): ?>
                            <div class="invalid-feedback"><?= $errors['question'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="answer" class="form-label fw-semibold">
                            Answer <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control <?= isset($errors['answer']) ? 'is-invalid' : '' ?>" 
                                  id="answer" 
                                  name="answer" 
                                  rows="6"
                                  placeholder="Enter the answer to the question"
                                  required><?= old('answer', $faq['answer']) ?></textarea>
                        <?php if (isset($errors['answer'])): ?>
                            <div class="invalid-feedback"><?= $errors['answer'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold">Category</label>
                        <input type="text" 
                               class="form-control <?= isset($errors['category']) ? 'is-invalid' : '' ?>" 
                               id="category" 
                               name="category" 
                               value="<?= old('category', $faq['category']) ?>"
                               placeholder="e.g., General, Membership, Donations">
                        <?php if (isset($errors['category'])): ?>
                            <div class="invalid-feedback"><?= $errors['category'] ?></div>
                        <?php endif; ?>
                        <small class="text-muted">You can use existing categories or create new ones.</small>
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
                                <option value="active" <?= old('status', $faq['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status', $faq['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <div class="invalid-feedback"><?= $errors['status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update FAQ
                            </button>
                            <a href="<?= base_url('admin/faqs') ?>" class="btn btn-secondary w-100">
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