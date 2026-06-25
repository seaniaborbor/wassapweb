<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--gold);
        margin: 0 auto 15px;
    }
    .profile-photo-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: var(--parchment);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: var(--gold);
        border: 3px solid var(--gold);
        margin: 0 auto 15px;
        opacity: 0.4;
    }
    .photo-upload-area {
        border: 2px dashed #d8cdbd;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        background: var(--ivory);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .photo-upload-area:hover {
        border-color: var(--antique-gold);
        background: var(--parchment);
    }
    .photo-upload-area i {
        font-size: 2rem;
        color: var(--antique-gold);
        opacity: 0.5;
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
        <i class="bi bi-person-circle me-2"></i>My Profile
    </h1>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($errors) && is_array($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Photo -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-image me-1"></i>Profile Photo</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($user['profile_image']): ?>
                    <img src="<?= base_url($user['profile_image']) ?>" 
                         alt="Profile Photo" 
                         class="profile-photo">
                    <button type="button" class="btn btn-danger btn-sm mt-2" id="removeImageBtn">
                        <i class="bi bi-trash me-1"></i>Remove Photo
                    </button>
                <?php else: ?>
                    <div class="profile-photo-placeholder">
                        <i class="bi bi-person"></i>
                    </div>
                <?php endif; ?>
                
                <div class="photo-upload-area mt-3" onclick="document.getElementById('profile_image_file').click()">
                    <i class="bi bi-cloud-upload"></i>
                    <p class="mt-2 mb-0">Click to upload new photo</p>
                    <small class="text-muted">Max size: 2MB. Allowed: JPG, PNG, GIF, WEBP</small>
                </div>
                <input type="file" 
                       class="d-none" 
                       id="profile_image_file" 
                       name="profile_image" 
                       accept="image/*">
                <div id="uploadStatus" class="mt-2" style="display: none;">
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> File selected</span>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i>Account Info</h5>
            </div>
            <div class="card-body">
                <div class="detail-label">Role</div>
                <div class="detail-value">
                    <?php $roles = session()->get('userRoles') ?? ['Guest']; ?>
                    <?php foreach ($roles as $role): ?>
                        <span class="badge bg-primary me-1"><?= esc($role) ?></span>
                    <?php endforeach; ?>
                </div>
                <div class="detail-label mt-2">Member Since</div>
                <div class="detail-value"><?= date('F d, Y', strtotime($user['created_at'])) ?></div>
                <div class="detail-label mt-2">Last Login</div>
                <div class="detail-value"><?= $user['last_login'] ? date('F d, Y H:i', strtotime($user['last_login'])) : 'First time' ?></div>
                <div class="detail-label mt-2">Status</div>
                <div class="detail-value">
                    <span class="badge badge-<?= $user['status'] === 'active' ? 'success' : ($user['status'] === 'inactive' ? 'warning' : 'danger') ?>">
                        <?= ucfirst($user['status']) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Update Profile Form -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-pencil me-1"></i>Edit Profile</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/profile/update') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label fw-semibold">
                                First Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" 
                                   id="first_name" 
                                   name="first_name" 
                                   value="<?= old('first_name', $user['first_name']) ?>"
                                   required>
                            <?php if (isset($errors['first_name'])): ?>
                                <div class="invalid-feedback"><?= $errors['first_name'] ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label fw-semibold">
                                Last Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>" 
                                   id="last_name" 
                                   name="last_name" 
                                   value="<?= old('last_name', $user['last_name']) ?>"
                                   required>
                            <?php if (isset($errors['last_name'])): ?>
                                <div class="invalid-feedback"><?= $errors['last_name'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               value="<?= old('email', $user['email']) ?>"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input type="text" 
                               class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                               id="phone" 
                               name="phone" 
                               value="<?= old('phone', $user['phone']) ?>"
                               placeholder="+1234567890">
                        <?php if (isset($errors['phone'])): ?>
                            <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Update Profile
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-key me-1"></i>Change Password</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/profile/update-password') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>" 
                               id="current_password" 
                               name="current_password" 
                               placeholder="Enter current password"
                               required>
                        <?php if (isset($errors['current_password'])): ?>
                            <div class="invalid-feedback"><?= $errors['current_password'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="new_password" class="form-label fw-semibold">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" 
                                   id="new_password" 
                                   name="new_password" 
                                   placeholder="Enter new password (min 8 chars)"
                                   required>
                            <?php if (isset($errors['new_password'])): ?>
                                <div class="invalid-feedback"><?= $errors['new_password'] ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label fw-semibold">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   placeholder="Confirm new password"
                                   required>
                            <?php if (isset($errors['confirm_password'])): ?>
                                <div class="invalid-feedback"><?= $errors['confirm_password'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-key me-1"></i>Change Password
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
    // Profile image preview
    $('#profile_image_file').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update preview
                const photoCard = $('.profile-photo, .profile-photo-placeholder').closest('.card-body');
                photoCard.find('.profile-photo, .profile-photo-placeholder').replaceWith(
                    '<img src="' + e.target.result + '" alt="Profile Photo" class="profile-photo">'
                );
                $('#uploadStatus').show();
                $('#removeImageBtn').show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Photo upload area click
    $('.photo-upload-area').on('click', function() {
        $('#profile_image_file').click();
    });
});
</script>
<?= $this->endSection() ?>