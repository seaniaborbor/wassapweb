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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-pencil-square me-2"></i>Edit Member
    </h1>
    <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Members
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
        <form action="<?= base_url('admin/members/update/' . $member['id']) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="<?= old('full_name', $member['full_name']) ?>"
                                   placeholder="Enter full name"
                                   required>
                            <?php if (isset($errors['full_name'])): ?>
                                <div class="invalid-feedback"><?= $errors['full_name'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                   id="email" 
                                   name="email" 
                                   value="<?= old('email', $member['email']) ?>"
                                   placeholder="email@example.com"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-semibold">
                                Phone <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                                   id="phone" 
                                   name="phone" 
                                   value="<?= old('phone', $member['phone']) ?>"
                                   placeholder="+1234567890"
                                   required>
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" 
                                   class="form-control <?= isset($errors['date_of_birth']) ? 'is-invalid' : '' ?>" 
                                   id="date_of_birth" 
                                   name="date_of_birth" 
                                   value="<?= old('date_of_birth', $member['date_of_birth']) ?>">
                            <?php if (isset($errors['date_of_birth'])): ?>
                                <div class="invalid-feedback"><?= $errors['date_of_birth'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label fw-semibold">Gender</label>
                            <select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" 
                                    id="gender" 
                                    name="gender">
                                <option value="">Select Gender</option>
                                <option value="male" <?= old('gender', $member['gender']) === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= old('gender', $member['gender']) === 'female' ? 'selected' : '' ?>>Female</option>
                                <option value="other" <?= old('gender', $member['gender']) === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                            <?php if (isset($errors['gender'])): ?>
                                <div class="invalid-feedback"><?= $errors['gender'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nationality" class="form-label fw-semibold">Nationality</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['nationality']) ? 'is-invalid' : '' ?>" 
                                   id="nationality" 
                                   name="nationality" 
                                   value="<?= old('nationality', $member['nationality']) ?>"
                                   placeholder="e.g., American">
                            <?php if (isset($errors['nationality'])): ?>
                                <div class="invalid-feedback"><?= $errors['nationality'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Address</label>
                        <textarea class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" 
                                  id="address" 
                                  name="address" 
                                  rows="2"
                                  placeholder="Enter full address"><?= old('address', $member['address']) ?></textarea>
                        <?php if (isset($errors['address'])): ?>
                            <div class="invalid-feedback"><?= $errors['address'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="position" class="form-label fw-semibold">Position</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['position']) ? 'is-invalid' : '' ?>" 
                                   id="position" 
                                   name="position" 
                                   value="<?= old('position', $member['position']) ?>"
                                   placeholder="e.g., Director">
                            <?php if (isset($errors['position'])): ?>
                                <div class="invalid-feedback"><?= $errors['position'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="occupation" class="form-label fw-semibold">Occupation</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['occupation']) ? 'is-invalid' : '' ?>" 
                                   id="occupation" 
                                   name="occupation" 
                                   value="<?= old('occupation', $member['occupation']) ?>"
                                   placeholder="e.g., Engineer">
                            <?php if (isset($errors['occupation'])): ?>
                                <div class="invalid-feedback"><?= $errors['occupation'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="educational_level" class="form-label fw-semibold">Educational Level</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['educational_level']) ? 'is-invalid' : '' ?>" 
                                   id="educational_level" 
                                   name="educational_level" 
                                   value="<?= old('educational_level', $member['educational_level']) ?>"
                                   placeholder="e.g., Bachelor's Degree">
                            <?php if (isset($errors['educational_level'])): ?>
                                <div class="invalid-feedback"><?= $errors['educational_level'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="marital_status" class="form-label fw-semibold">Marital Status</label>
                            <select class="form-select <?= isset($errors['marital_status']) ? 'is-invalid' : '' ?>" 
                                    id="marital_status" 
                                    name="marital_status">
                                <option value="">Select Status</option>
                                <option value="single" <?= old('marital_status', $member['marital_status']) === 'single' ? 'selected' : '' ?>>Single</option>
                                <option value="married" <?= old('marital_status', $member['marital_status']) === 'married' ? 'selected' : '' ?>>Married</option>
                                <option value="divorced" <?= old('marital_status', $member['marital_status']) === 'divorced' ? 'selected' : '' ?>>Divorced</option>
                                <option value="widowed" <?= old('marital_status', $member['marital_status']) === 'widowed' ? 'selected' : '' ?>>Widowed</option>
                            </select>
                            <?php if (isset($errors['marital_status'])): ?>
                                <div class="invalid-feedback"><?= $errors['marital_status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="emergency_contact" class="form-label fw-semibold">Emergency Contact</label>
                        <textarea class="form-control <?= isset($errors['emergency_contact']) ? 'is-invalid' : '' ?>" 
                                  id="emergency_contact" 
                                  name="emergency_contact" 
                                  rows="2"
                                  placeholder="Name, Phone, Relationship"><?= old('emergency_contact', $member['emergency_contact']) ?></textarea>
                        <?php if (isset($errors['emergency_contact'])): ?>
                            <div class="invalid-feedback"><?= $errors['emergency_contact'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Notes</label>
                        <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>" 
                                  id="notes" 
                                  name="notes" 
                                  rows="2"
                                  placeholder="Additional notes about the member"><?= old('notes', $member['notes']) ?></textarea>
                        <?php if (isset($errors['notes'])): ?>
                            <div class="invalid-feedback"><?= $errors['notes'] ?></div>
                        <?php endif; ?>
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

                    <!-- Membership Status -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-toggle-on me-1"></i>Membership Status</h5>
                        </div>
                        <div class="card-body">
                            <select class="form-select <?= isset($errors['membership_status']) ? 'is-invalid' : '' ?>" 
                                    id="membership_status" 
                                    name="membership_status" 
                                    required>
                                <option value="pending" <?= old('membership_status', $member['membership_status']) === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="active" <?= old('membership_status', $member['membership_status']) === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="suspended" <?= old('membership_status', $member['membership_status']) === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                <option value="expired" <?= old('membership_status', $member['membership_status']) === 'expired' ? 'selected' : '' ?>>Expired</option>
                            </select>
                            <?php if (isset($errors['membership_status'])): ?>
                                <div class="invalid-feedback"><?= $errors['membership_status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update Member
                            </button>
                            <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary w-100">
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
                url: '<?= base_url('admin/members/removePhoto/' . $member['id']) ?>',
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