<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .image-preview {
        border: 2px dashed #d8cdbd;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        margin-bottom: 15px;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ivory);
        position: relative;
    }
    .image-preview img {
        max-height: 180px;
        max-width: 100%;
    }
    .image-preview .remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--burgundy);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        display: none;
        font-size: 1.2rem;
        line-height: 1;
    }
    .image-preview.has-image .remove-image {
        display: block;
    }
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
        <i class="bi bi-pencil-square me-2"></i>Edit Gallery Image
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
        <form action="<?= base_url('admin/gallery/update/' . $item['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-info-circle me-2"></i>Image Information</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">
                                Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                                   id="title" 
                                   name="title" 
                                   value="<?= old('title', $item['title']) ?>"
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
                                      placeholder="Enter image description"><?= old('description', $item['description']) ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback"><?= $errors['description'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Category</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['category']) ? 'is-invalid' : '' ?>" 
                                   id="category" 
                                   name="category" 
                                   value="<?= old('category', $item['category']) ?>"
                                   placeholder="e.g., Events, Projects, Community">
                            <?php if (isset($errors['category'])): ?>
                                <div class="invalid-feedback"><?= $errors['category'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">You can use existing categories or create new ones.</small>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-toggle-on me-2"></i>Status</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" <?= old('status', $item['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status', $item['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <div class="invalid-feedback"><?= $errors['status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-image me-1"></i>Image</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="image-preview <?= $item['image'] ? 'has-image' : '' ?>" id="imagePreviewContainer">
                                <?php if ($item['image']): ?>
                                    <img id="imagePreview" src="<?= base_url($item['image']) ?>" alt="Preview">
                                    <button type="button" class="remove-image" id="removeImageBtn">&times;</button>
                                <?php else: ?>
                                    <img id="imagePreview" src="<?= base_url('assets/images/default-image.png') ?>" alt="Preview">
                                <?php endif; ?>
                            </div>
                            <input type="file" 
                                   class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*">
                            <?php if (isset($errors['image'])): ?>
                                <div class="invalid-feedback"><?= $errors['image'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF, WEBP</small>
                            <?php if ($item['image']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current image: <?= basename($item['image']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm mt-3">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update Image
                            </button>
                            <a href="<?= base_url('admin/gallery') ?>" class="btn btn-secondary w-100">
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

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Image preview
    $('#image').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
                $('#imagePreviewContainer').addClass('has-image');
                $('#imagePreviewContainer').css('border-color', 'var(--forest-green)');
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image
    $('#removeImageBtn').on('click', function() {
        if (confirm('Are you sure you want to remove this image?')) {
            $.ajax({
                url: '<?= base_url('admin/gallery/removeImage/' . $item['id']) ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#imagePreview').attr('src', '<?= base_url('assets/images/default-image.png') ?>');
                        $('#imagePreviewContainer').removeClass('has-image');
                        $('#imagePreviewContainer').css('border-color', '#d8cdbd');
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Failed to remove image.');
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>