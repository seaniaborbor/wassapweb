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
    .reset-card .form-control.is-invalid {
        border-color: var(--burgundy);
    }
    .reset-card .invalid-feedback {
        color: var(--burgundy);
        font-family: var(--font-caption);
        font-size: 0.8rem;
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
    .reset-card .password-strength {
        height: 4px;
        border-radius: 2px;
        margin-top: 5px;
        transition: all 0.3s ease;
        background: #e9ecef;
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
            <h2>Reset Password</h2>
            <span class="ornament">◆ ◇ ◆</span>
            <p>Create a new password for your account</p>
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

        <form action="<?= base_url('reset-password/update') ?>" method="POST">
            <?= csrf_field() ?>
            
            <input type="hidden" name="token" value="<?= $token ?? '' ?>">
            <input type="hidden" name="email" value="<?= $email ?? '' ?>">
            
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    <i class="bi bi-key me-1"></i> New Password
                </label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" 
                           id="password" 
                           name="password"
                           placeholder="Enter new password (min 8 characters)"
                           required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-radius: 0; border-color: #ded7c9;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="password-strength" id="passwordStrength"></div>
                <small class="text-muted">Password must be at least 8 characters long.</small>
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback d-block"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="password_confirm" class="form-label fw-semibold">
                    <i class="bi bi-key me-1"></i> Confirm Password
                </label>
                <input type="password" 
                       class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" 
                       id="password_confirm" 
                       name="password_confirm"
                       placeholder="Confirm your password"
                       required>
                <?php if (isset($errors['password_confirm'])): ?>
                    <div class="invalid-feedback"><?= $errors['password_confirm'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-reset">
                <i class="bi bi-check-circle me-2"></i> Reset Password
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

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            passwordInput.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const strength = document.getElementById('passwordStrength');
        const password = this.value;
        
        if (password.length === 0) {
            strength.style.width = '0%';
            strength.style.background = '#e9ecef';
            return;
        }
        
        let score = 0;
        if (password.length >= 8) score += 25;
        if (password.match(/[a-z]/)) score += 25;
        if (password.match(/[A-Z]/)) score += 25;
        if (password.match(/[0-9]/) || password.match(/[^a-zA-Z0-9]/)) score += 25;
        
        strength.style.width = score + '%';
        
        if (score <= 25) {
            strength.style.background = '#dc3545';
        } else if (score <= 50) {
            strength.style.background = '#ffc107';
        } else if (score <= 75) {
            strength.style.background = '#17a2b8';
        } else {
            strength.style.background = '#28a745';
        }
    });
});
</script>
<?= $this->endSection() ?>