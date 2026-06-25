<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .photo-preview {
        border: 2px dashed #d8cdbd;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        margin-bottom: 15px;
        min-height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ivory);
        position: relative;
    }
    .photo-preview img {
        max-height: 160px;
        max-width: 100%;
        border-radius: 50%;
    }
    .photo-preview .remove-photo {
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
    .photo-preview.has-photo .remove-photo {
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
        <i class="bi bi-pencil-square me-2"></i>Edit Team Member
    </h1>
    <a href="<?= base_url('admin/team') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Team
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
        <form action="<?= base_url('admin/team/update/' . $member['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-person me-2"></i>Personal Information</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                   id="name" 
                                   name="name" 
                                   value="<?= old('name', $member['name']) ?>"
                                   placeholder="Enter full name"
                                   required>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= $errors['name'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label fw-semibold">
                                Position <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['position']) ? 'is-invalid' : '' ?>" 
                                   id="position" 
                                   name="position" 
                                   value="<?= old('position', $member['position']) ?>"
                                   placeholder="e.g., CEO, Manager"
                                   required>
                            <?php if (isset($errors['position'])): ?>
                                <div class="invalid-feedback"><?= $errors['position'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label fw-semibold">Biography</label>
                            <textarea class="form-control <?= isset($errors['bio']) ? 'is-invalid' : '' ?>" 
                                      id="bio" 
                                      name="bio" 
                                      rows="4"
                                      placeholder="Write a brief biography"><?= old('bio', $member['bio']) ?></textarea>
                            <?php if (isset($errors['bio'])): ?>
                                <div class="invalid-feedback"><?= $errors['bio'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Maximum 1000 characters.</small>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-envelope me-2"></i>Contact Information</h5>
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input type="email" 
                                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email', $member['email']) ?>"
                                       placeholder="email@example.com">
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="text" 
                                       class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                                       id="phone" 
                                       name="phone" 
                                       value="<?= old('phone', $member['phone']) ?>"
                                       placeholder="+1234567890">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-share me-2"></i>Social Media</h5>
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="facebook" class="form-label fw-semibold">
                                    <i class="bi bi-facebook text-primary"></i> Facebook
                                </label>
                                <input type="url" 
                                       class="form-control <?= isset($errors['facebook']) ? 'is-invalid' : '' ?>" 
                                       id="facebook" 
                                       name="facebook" 
                                       value="<?= old('facebook', $member['facebook']) ?>"
                                       placeholder="https://facebook.com/username">
                                <?php if (isset($errors['facebook'])): ?>
                                    <div class="invalid-feedback"><?= $errors['facebook'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="twitter" class="form-label fw-semibold">
                                    <i class="bi bi-twitter text-info"></i> Twitter
                                </label>
                                <input type="url" 
                                       class="form-control <?= isset($errors['twitter']) ? 'is-invalid' : '' ?>" 
                                       id="twitter" 
                                       name="twitter" 
                                       value="<?= old('twitter', $member['twitter']) ?>"
                                       placeholder="https://twitter.com/username">
                                <?php if (isset($errors['twitter'])): ?>
                                    <div class="invalid-feedback"><?= $errors['twitter'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="linkedin" class="form-label fw-semibold">
                                    <i class="bi bi-linkedin text-primary"></i> LinkedIn
                                </label>
                                <input type="url" 
                                       class="form-control <?= isset($errors['linkedin']) ? 'is-invalid' : '' ?>" 
                                       id="linkedin" 
                                       name="linkedin" 
                                       value="<?= old('linkedin', $member['linkedin']) ?>"
                                       placeholder="https://linkedin.com/in/username">
                                <?php if (isset($errors['linkedin'])): ?>
                                    <div class="invalid-feedback"><?= $errors['linkedin'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="instagram" class="form-label fw-semibold">
                                    <i class="bi bi-instagram text-danger"></i> Instagram
                                </label>
                                <input type="url" 
                                       class="form-control <?= isset($errors['instagram']) ? 'is-invalid' : '' ?>" 
                                       id="instagram" 
                                       name="instagram" 
                                       value="<?= old('instagram', $member['instagram']) ?>"
                                       placeholder="https://instagram.com/username">
                                <?php if (isset($errors['instagram'])): ?>
                                    <div class="invalid-feedback"><?= $errors['instagram'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Photo Upload -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-image me-1"></i>Profile Photo</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="photo-preview <?= $member['photo'] ? 'has-photo' : '' ?>" id="photoPreviewContainer">
                                <?php if ($member['photo']): ?>
                                    <img id="photoPreview" src="<?= base_url($member['photo']) ?>" alt="Profile Photo">
                                    <button type="button" class="remove-photo" id="removePhotoBtn">&times;</button>
                                <?php else: ?>
                                    <img id="photoPreview" src="<?= base_url('assets/images/default-avatar.png') ?>" alt="Profile Photo">
                                <?php endif; ?>
                            </div>
                            <input type="file" 
                                   class="form-control <?= isset($errors['photo']) ? 'is-invalid' : '' ?>" 
                                   id="photo" 
                                   name="photo" 
                                   accept="image/*">
                            <?php if (isset($errors['photo'])): ?>
                                <div class="invalid-feedback"><?= $errors['photo'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Max size: 2MB. Allowed: JPG, PNG, GIF, WEBP</small>
                            <?php if ($member['photo']): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current photo: <?= basename($member['photo']) ?></small>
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
                                <option value="active" <?= old('status', $member['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status', $member['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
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
                                <i class="bi bi-save me-1"></i>Update Member
                            </button>
                            <a href="<?= base_url('admin/team') ?>" class="btn btn-secondary w-100">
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
    // Preview photo
    $('#photo').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#photoPreview').attr('src', e.target.result);
                $('#photoPreviewContainer').addClass('has-photo');
                $('#photoPreviewContainer').css('border-color', 'var(--forest-green)');
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove photo
    $('#removePhotoBtn').on('click', function() {
        if (confirm('Are you sure you want to remove this photo?')) {
            $.ajax({
                url: '<?= base_url('admin/team/removePhoto/' . $member['id']) ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#photoPreview').attr('src', '<?= base_url('assets/images/default-avatar.png') ?>');
                        $('#photoPreviewContainer').removeClass('has-photo');
                        $('#photoPreviewContainer').css('border-color', '#d8cdbd');
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Failed to remove photo.');
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>