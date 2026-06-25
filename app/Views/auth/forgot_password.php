<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .reset-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
        background: var(--paper);
    }
    .reset-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px;
        max-width: 440px;
        width: 100%;
    }
    .reset-card .reset-logo {
        text-align: center;
        margin-bottom: 30px;
    }
    .reset-card .reset-logo h2 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 700;
        margin: 0;
    }
    .reset-card .reset-logo .ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        display: block;
        margin-top: 5px;
    }
    .reset-card .reset-logo p {
        color: var(--earth);
        font-size: 0.9rem;
        margin-top: 5px;
    }
    .reset-card .form-control {
        border-radius: 0;
        border: 1px solid #ded7c9;
        padding: 12px 15px;
        font-family: var(--font-body);
    }
    .reset-card .form-control:focus {
        border-color: var(--gold);
        box-shadow: none;
    }
    .reset-card .btn-reset {
        background: var(--navy);
        color: white;
        border: none;
        padding: 14px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border-radius: 0;
        cursor: pointer;
        width: 100%;
    }
    .reset-card .btn-reset:hover {
        background: var(--gold);
        color: var(--navy);
        transform: translateY(-2px);
    }
    .reset-card .back-link {
        color: var(--earth);
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .reset-card .back-link:hover {
        color: var(--gold);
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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="reset-wrapper">
    <div class="reset-card" data-aos="fade-up">
        <div class="reset-logo">
            <h2>Forgot Password</h2>
            <span class="ornament">◆ ◇ ◆</span>
            <p>Enter your email to reset your password</p>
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

        <form action="<?= base_url('forgot-password/send') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold">
                    <i class="bi bi-envelope me-1"></i> Email Address
                </label>
                <input type="email" 
                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                       id="email" 
                       name="email" 
                       value="<?= old('email') ?>"
                       placeholder="Enter your email"
                       required>
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                <?php endif; ?>
                <small class="text-muted">We'll send you a password reset link.</small>
            </div>

            <button type="submit" class="btn-reset">
                <i class="bi bi-envelope-paper me-2"></i> Send Reset Link
            </button>

            <div class="text-center mt-3">
                <a href="<?= base_url('login') ?>" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>