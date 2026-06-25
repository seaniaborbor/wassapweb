<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Add Team Member<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-person-plus me-2"></i>Add Team Member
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
            <form action="<?= base_url('admin/team/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Personal Information -->
                        <h5 class="text-muted mb-3">Personal Information</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                       id="name" 
                                       name="name" 
                                       value="<?= old('name') ?>"
                                       placeholder="Enter full name"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['name'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="position" class="form-label fw-semibold">
                                    Position <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?= isset($errors['position']) ? 'is-invalid' : '' ?>" 
                                       id="position" 
                                       name="position" 
                                       value="<?= old('position') ?>"
                                       placeholder="e.g., CEO, Manager"
                                       required>
                                <?php if (isset($errors['position'])): ?>
                                    <div class="invalid-feedback"><?= $errors['position'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label fw-semibold">Biography</label>
                            <textarea class="form-control <?= isset($errors['bio']) ? 'is-invalid' : '' ?>" 
                                      id="bio" 
                                      name="bio" 
                                      rows="4"
                                      placeholder="Write a brief biography"><?= old('bio') ?></textarea>
                            <?php if (isset($errors['bio'])): ?>
                                <div class="invalid-feedback"><?= $errors['bio'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Maximum 1000 characters.</small>
                        </div>

                        <!-- Contact Information -->
                        <h5 class="text-muted mb-3 mt-4">Contact Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input type="email" 
                                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email') ?>"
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
                                       value="<?= old('phone') ?>"
                                       placeholder="+1234567890">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <h5 class="text-muted mb-3 mt-4">Social Media</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="facebook" class="form-label fw-semibold">
                                    <i class="bi bi-facebook text-primary"></i> Facebook
                                </label>
                                <input type="url" 
                                       class="form-control <?= isset($errors['facebook']) ? 'is-invalid' : '' ?>" 
                                       id="facebook" 
                                       name="facebook" 
                                       value="<?= old('facebook') ?>"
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
                                       value="<?= old('twitter') ?>"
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
                                       value="<?= old('linkedin') ?>"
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
                                       value="<?= old('instagram') ?>"
                                       placeholder="https://instagram.com/username">
                                <?php if (isset($errors['instagram'])): ?>
                                    <div class="invalid-feedback"><?= $errors['instagram'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Photo Upload -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-image me-1"></i>Profile Photo
                                </h5>
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <div class="photo-preview mb-3">
                                        <img id="photoPreview" 
                                             src="<?= base_url('assets/images/default-avatar.png') ?>" 
                                             alt="Profile Photo" 
                                             class="rounded-circle border"
                                             style="width: 150px; height: 150px; object-fit: cover;">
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
                                </div>

                                <div class="mt-3">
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
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Add Team Member
                        </button>
                        <a href="<?= base_url('admin/team') ?>" class="btn btn-secondary ms-2">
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
    // Preview photo
    $('#photo').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#photoPreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?= $this->endSection() ?>