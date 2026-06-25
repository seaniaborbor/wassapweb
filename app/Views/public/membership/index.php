<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .membership-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .membership-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/membership-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .membership-hero .container {
        position: relative;
        z-index: 1;
    }
    .membership-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .membership-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .membership-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .membership-hero .hero-stats .stat-item {
        text-align: center;
    }
    .membership-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .membership-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .membership-section {
        padding: 60px 0;
        background: var(--cream);
    }

    /* Benefits */
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 50px;
    }
    .benefit-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .benefit-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .benefit-card .benefit-icon {
        font-size: 2.5rem;
        color: var(--gold);
        display: block;
        margin-bottom: 10px;
    }
    .benefit-card h5 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .benefit-card p {
        color: var(--earth);
        font-size: 0.9rem;
        line-height: 1.6;
        margin: 0;
    }

    /* Categories */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 50px;
    }
    .category-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
    }
    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .category-card.recommended {
        border-color: var(--gold);
        border-width: 2px;
    }
    .category-card .recommended-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: var(--gold);
        color: var(--navy);
        padding: 2px 12px;
        font-family: var(--font-caption);
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .category-card h4 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .category-card .price {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        margin: 10px 0;
    }
    .category-card ul {
        list-style: none;
        padding: 0;
        margin: 15px 0;
        text-align: left;
    }
    .category-card ul li {
        padding: 5px 0;
        color: var(--earth);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .category-card ul li::before {
        content: '✓';
        color: var(--gold);
        font-weight: 700;
    }
    .category-card .btn-select {
        background: var(--navy);
        color: white;
        border: none;
        padding: 10px 30px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        cursor: pointer;
        width: 100%;
        border-radius: 0;
    }
    .category-card .btn-select:hover {
        background: var(--gold);
        color: var(--navy);
    }
    .category-card.recommended .btn-select {
        background: var(--gold);
        color: var(--navy);
    }
    .category-card.recommended .btn-select:hover {
        background: var(--navy);
        color: white;
    }

    /* Registration Form */
    .registration-form-wrapper {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px;
    }
    .registration-form-wrapper .form-title {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 5px;
    }
    .registration-form-wrapper .form-subtitle {
        color: var(--earth);
        margin-bottom: 25px;
    }
    .registration-form-wrapper .form-control {
        border-radius: 0;
        border: 1px solid #ded7c9;
        padding: 12px 15px;
        font-family: var(--font-body);
    }
    .registration-form-wrapper .form-control:focus {
        border-color: var(--gold);
        box-shadow: none;
    }
    .registration-form-wrapper .form-control.is-invalid {
        border-color: var(--burgundy);
    }
    .registration-form-wrapper .invalid-feedback {
        color: var(--burgundy);
        font-family: var(--font-caption);
        font-size: 0.8rem;
    }
    .registration-form-wrapper .btn-submit {
        background: var(--navy);
        color: white;
        border: none;
        padding: 14px 40px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border-radius: 0;
        cursor: pointer;
    }
    .registration-form-wrapper .btn-submit:hover {
        background: var(--gold);
        color: var(--navy);
        transform: translateY(-2px);
    }

    .photo-preview {
        border: 2px dashed #ded7c9;
        padding: 15px;
        text-align: center;
        border-radius: 4px;
        min-height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ivory);
        margin-bottom: 10px;
    }
    .photo-preview img {
        max-height: 120px;
        max-width: 100%;
        border-radius: 50%;
    }

    .section-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin: 40px 0;
        opacity: 0.4;
    }
    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #d8cdbd;
        margin: 0 20px;
    }

    .alert-success {
        background: rgba(47, 93, 80, 0.1);
        border: 1px solid var(--forest);
        color: var(--forest);
        border-radius: 0;
        padding: 15px 20px;
    }
    .alert-danger {
        background: rgba(106, 46, 46, 0.1);
        border: 1px solid var(--burgundy);
        color: var(--burgundy);
        border-radius: 0;
        padding: 15px 20px;
    }

    @media (max-width: 992px) {
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .categories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .benefits-grid {
            grid-template-columns: 1fr;
        }
        .categories-grid {
            grid-template-columns: 1fr;
        }
        .registration-form-wrapper {
            padding: 20px;
        }
        .registration-form-wrapper .form-title {
            font-size: 1.4rem;
        }
        .membership-hero .hero-stats {
            gap: 15px;
        }
        .membership-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Membership Hero -->
<section class="membership-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Join Our Community</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Become a member of Heritage Trust and join a global community committed to 
                    humanitarian development and lasting social impact.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= number_format($totalMembers ?? 0) ?></span>
                        <span class="stat-label">Total Members</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= number_format($activeMembers ?? 0) ?></span>
                        <span class="stat-label">Active Members</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">45+</span>
                        <span class="stat-label">Countries</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Membership Section -->
<section class="membership-section">
    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($errors) && is_array($errors)): ?>
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Membership Benefits -->
        <h2 class="section-title">Membership Benefits</h2>
        <p class="section-subtitle">What you get as a member</p>

        <div class="benefits-grid">
            <?php foreach ($benefits as $benefit): ?>
            <div class="benefit-card" data-aos="fade-up">
                <span class="benefit-icon"><i class="bi <?= $benefit['icon'] ?>"></i></span>
                <h5><?= esc($benefit['title']) ?></h5>
                <p><?= esc($benefit['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="section-divider">◆ ◇ ◆</div>

        <!-- Membership Categories -->
        <h2 class="section-title">Membership Plans</h2>
        <p class="section-subtitle">Choose the plan that fits you best</p>

        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
            <div class="category-card <?= $category['recommended'] ? 'recommended' : '' ?>" data-aos="fade-up">
                <?php if ($category['recommended']): ?>
                <span class="recommended-badge">Recommended</span>
                <?php endif; ?>
                <h4><?= esc($category['name']) ?></h4>
                <div class="price"><?= esc($category['price']) ?></div>
                <ul>
                    <?php foreach ($category['features'] as $feature): ?>
                    <li><?= esc($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn-select" onclick="document.getElementById('membershipForm').scrollIntoView({behavior:'smooth'})">
                    Select Plan
                </button>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="section-divider">◆ ◇ ◆</div>

        <!-- Registration Form -->
        <div id="membershipForm" class="registration-form-wrapper" data-aos="fade-up">
            <h3 class="form-title">Register as a Member</h3>
            <p class="form-subtitle">Fill in the details below to join our community.</p>

            <form action="<?= base_url('membership/register') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="full_name" class="form-label fw-semibold">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" 
                               id="full_name" 
                               name="full_name" 
                               value="<?= old('full_name') ?>"
                               placeholder="Your full name"
                               required>
                        <?php if (isset($errors['full_name'])): ?>
                            <div class="invalid-feedback"><?= $errors['full_name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               value="<?= old('email') ?>"
                               placeholder="your@email.com"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-semibold">
                            Phone Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                               id="phone" 
                               name="phone" 
                               value="<?= old('phone') ?>"
                               placeholder="+123 456 7890"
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
                               value="<?= old('date_of_birth') ?>">
                        <?php if (isset($errors['date_of_birth'])): ?>
                            <div class="invalid-feedback"><?= $errors['date_of_birth'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gender" class="form-label fw-semibold">Gender</label>
                        <select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                            <option value="other" <?= old('gender') === 'other' ? 'selected' : '' ?>>Other</option>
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
                               value="<?= old('nationality') ?>"
                               placeholder="Your nationality">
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
                              placeholder="Your full address"><?= old('address') ?></textarea>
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
                               value="<?= old('position') ?>"
                               placeholder="Your position/title">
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
                               value="<?= old('occupation') ?>"
                               placeholder="Your occupation">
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
                               value="<?= old('educational_level') ?>"
                               placeholder="Your highest education level">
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
                            <option value="single" <?= old('marital_status') === 'single' ? 'selected' : '' ?>>Single</option>
                            <option value="married" <?= old('marital_status') === 'married' ? 'selected' : '' ?>>Married</option>
                            <option value="divorced" <?= old('marital_status') === 'divorced' ? 'selected' : '' ?>>Divorced</option>
                            <option value="widowed" <?= old('marital_status') === 'widowed' ? 'selected' : '' ?>>Widowed</option>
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
                              placeholder="Name, Phone, Relationship"><?= old('emergency_contact') ?></textarea>
                    <?php if (isset($errors['emergency_contact'])): ?>
                        <div class="invalid-feedback"><?= $errors['emergency_contact'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label fw-semibold">Passport Photo</label>
                        <div class="photo-preview" id="photoPreviewContainer">
                            <img id="photoPreview" src="<?= base_url('assets/images/default-avatar.png') ?>" alt="Preview">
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
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input <?= isset($errors['terms']) ? 'is-invalid' : '' ?>" 
                           id="terms" name="terms" value="1" <?= old('terms') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="<?= base_url('terms-conditions') ?>" target="_blank">Terms and Conditions</a> 
                        and <a href="<?= base_url('privacy-policy') ?>" target="_blank">Privacy Policy</a>
                        <span class="text-danger">*</span>
                    </label>
                    <?php if (isset($errors['terms'])): ?>
                        <div class="invalid-feedback d-block"><?= $errors['terms'] ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-person-plus me-2"></i>Submit Application
                </button>
            </form>
        </div>
    </div>
</section>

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
                $('#photoPreviewContainer').css('border-color', 'var(--forest-green)');
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?= $this->endSection() ?>