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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-pencil-square me-2"></i>Edit Event
    </h1>
    <a href="<?= base_url('admin/events') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Events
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
        <form action="<?= base_url('admin/events/update/' . $event['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Event Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                               id="title" 
                               name="title" 
                               value="<?= old('title', $event['title']) ?>"
                               placeholder="Enter event title"
                               required>
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= $errors['title'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug</label>
                        <input type="text" 
                               class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" 
                               id="slug" 
                               name="slug" 
                               value="<?= old('slug', $event['slug']) ?>"
                               placeholder="Leave empty to auto-generate">
                        <?php if (isset($errors['slug'])): ?>
                            <div class="invalid-feedback"><?= $errors['slug'] ?></div>
                        <?php endif; ?>
                        <small class="text-muted">If left empty, slug will be auto-generated from the title.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            Description <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                  id="description" 
                                  name="description" 
                                  rows="6"
                                  placeholder="Enter event description"
                                  required><?= old('description', $event['description']) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= $errors['description'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="venue" class="form-label fw-semibold">Venue</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['venue']) ? 'is-invalid' : '' ?>" 
                                   id="venue" 
                                   name="venue" 
                                   value="<?= old('venue', $event['venue']) ?>"
                                   placeholder="Event venue">
                            <?php if (isset($errors['venue'])): ?>
                                <div class="invalid-feedback"><?= $errors['venue'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label fw-semibold">Address</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" 
                                   id="address" 
                                   name="address" 
                                   value="<?= old('address', $event['address']) ?>"
                                   placeholder="Full address">
                            <?php if (isset($errors['address'])): ?>
                                <div class="invalid-feedback"><?= $errors['address'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-semibold">
                                Start Date & Time <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" 
                                   class="form-control <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="<?= old('start_date', date('Y-m-d\TH:i', strtotime($event['start_date']))) ?>"
                                   required>
                            <?php if (isset($errors['start_date'])): ?>
                                <div class="invalid-feedback"><?= $errors['start_date'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-semibold">End Date & Time</label>
                            <input type="datetime-local" 
                                   class="form-control <?= isset($errors['end_date']) ? 'is-invalid' : '' ?>" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="<?= old('end_date', $event['end_date'] ? date('Y-m-d\TH:i', strtotime($event['end_date'])) : '') ?>">
                            <?php if (isset($errors['end_date'])): ?>
                                <div class="invalid-feedback"><?= $errors['end_date'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Featured Image -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-image me-1"></i>Featured Image</h5>
                        </div>
                        <div class="card-body">
                            <div class="image-preview <?= $event['featured_image'] ? 'has-image' : '' ?>" id="imagePreviewContainer">
                                <?php if ($event['featured_image']): ?>
                                    <img id="imagePreview" src="<?= base_url($event['featured_image']) ?>" alt="Preview">
                                    <button type="button" class="remove-image" id="removeImageBtn">&times;</button>
                                <?php else: ?>
                                    <img id="imagePreview" src="<?= base_url('assets/images/default-event.png') ?>" alt="Preview">
                                <?php endif; ?>
                            </div>
                            <input type="file" 
                                   class="form-control <?= isset($errors['featured_image']) ? 'is-invalid' : '' ?>" 
                                   id="featured_image" 
                                   name="featured_image" 
                                   accept="image/*">
                            <?php if (isset($errors['featured_image'])): ?>
                                <div class="invalid-feedback"><?= $errors['featured_image'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF, WEBP</small>
                            <?php if ($event['featured_image']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current image: <?= basename($event['featured_image']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-toggle-on me-1"></i>Status</h5>
                        </div>
                        <div class="card-body">
                            <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="upcoming" <?= old('status', $event['status']) === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                <option value="ongoing" <?= old('status', $event['status']) === 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
                                <option value="completed" <?= old('status', $event['status']) === 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= old('status', $event['status']) === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <div class="invalid-feedback"><?= $errors['status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update Event
                            </button>
                            <a href="<?= base_url('admin/events') ?>" class="btn btn-secondary w-100">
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
    // Auto-generate slug from title
    $('#title').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        if ($('#slug').val() === '' || $('#slug').data('auto') === true) {
            $('#slug').val(slug);
            $('#slug').data('auto', true);
        }
    });

    // Image preview
    $('#featured_image').on('change', function() {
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
                url: '<?= base_url('admin/events/removeImage/' . $event['id']) ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#imagePreview').attr('src', '<?= base_url('assets/images/default-event.png') ?>');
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