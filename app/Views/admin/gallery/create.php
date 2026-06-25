<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Add Gallery Image<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-plus-circle me-2"></i>Add Gallery Image
        </h1>
        <a href="<?= base_url('admin/gallery') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Gallery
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
            <form action="<?= base_url('admin/gallery/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">
                                Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                                   id="title" 
                                   name="title" 
                                   value="<?= old('title') ?>"
                                   placeholder="Enter image title"
                                   required>
                            <?php if (isset($errors['title'])): ?>
                                <div class="invalid-feedback"><?= $errors['title'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                      id="description" 
                                      name="description" 
                                      rows="4"
                                      placeholder="Enter image description"><?= old('description') ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback"><?= $errors['description'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label fw-semibold">Category</label>
                                <input type="text" 
                                       class="form-control <?= isset($errors['category']) ? 'is-invalid' : '' ?>" 
                                       id="category" 
                                       name="category" 
                                       value="<?= old('category') ?>"
                                       placeholder="e.g., Events, Team, Products">
                                <?php if (isset($errors['category'])): ?>
                                    <div class="invalid-feedback"><?= $errors['category'] ?></div>
                                <?php endif; ?>
                                <small class="text-muted">You can use existing categories or create new ones.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                        id="status" 
                                        name="status">
                                    <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <?php if (isset($errors['status'])): ?>
                                    <div class="invalid-feedback"><?= $errors['status'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-image me-1"></i>Upload Image
                                </h5>
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <div class="image-preview mb-3">
                                        <img id="imagePreview" 
                                             src="<?= base_url('assets/images/default-image.png') ?>" 
                                             alt="Image Preview" 
                                             class="img-fluid rounded border"
                                             style="max-height: 200px;">
                                    </div>
                                    <input type="file" 
                                           class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" 
                                           id="image" 
                                           name="image" 
                                           accept="image/*"
                                           required>
                                    <?php if (isset($errors['image'])): ?>
                                        <div class="invalid-feedback"><?= $errors['image'] ?></div>
                                    <?php endif; ?>
                                    <small class="text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF, WEBP</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Upload Image
                        </button>
                        <a href="<?= base_url('admin/gallery') ?>" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Preview image
    $('#image').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?= $this->endSection() ?>