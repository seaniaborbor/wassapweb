<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .login-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
        background: var(--paper);
    }
    .login-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px;
        max-width: 440px;
        width: 100%;
    }
    .login-card .login-logo {
        text-align: center;
        margin-bottom: 30px;
    }
    .login-card .login-logo h2 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 700;
        margin: 0;
    }
    .login-card .login-logo .ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        display: block;
        margin-top: 5px;
    }
    .login-card .login-logo p {
        color: var(--earth);
        font-size: 0.9rem;
        margin-top: 5px;
    }
    .login-card .form-control {
        border-radius: 0;
        border: 1px solid #ded7c9;
        padding: 12px 15px;
        font-family: var(--font-body);
    }
    .login-card .form-control:focus {
        border-color: var(--gold);
        box-shadow: none;
    }
    .login-card .form-control.is-invalid {
        border-color: var(--burgundy);
    }
    .login-card .invalid-feedback {
        color: var(--burgundy);
        font-family: var(--font-caption);
        font-size: 0.8rem;
    }
    .login-card .btn-login {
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
    .login-card .btn-login:hover {
        background: var(--gold);
        color: var(--navy);
        transform: translateY(-2px);
    }
    .login-card .form-check-input:checked {
        background-color: var(--navy);
        border-color: var(--navy);
    }
    .login-card .form-check-label {
        font-size: 0.9rem;
        color: var(--earth);
    }
    .login-card .forgot-link {
        color: var(--earth);
        font-size: 0.9rem;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .login-card .forgot-link:hover {
        color: var(--gold);
    }
    .login-card .register-info {
        font-size: 0.9rem;
        color: var(--earth);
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

<div class="login-wrapper">
    <div class="login-card" data-aos="fade-up">
        <div class="login-logo">
            <h2>Heritage Trust</h2>
            <span class="ornament">◆ ◇ ◆</span>
            <p>Sign in to your account</p>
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

        <form action="<?= base_url('login/authenticate') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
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
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    <i class="bi bi-key me-1"></i> Password
                </label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" 
                           id="password" 
                           name="password"
                           placeholder="Enter your password"
                           required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-radius: 0; border-color: #ded7c9;">
                        <i class="bi bi-eye"></i>
                    </button>
                    <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback"><?= $errors['password'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="<?= base_url('forgot-password') ?>" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
            </button>

            <div class="text-center mt-3">
                <p class="register-info mb-0">
                    Need an account? Contact your system administrator.
                </p>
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
});
</script>
<?= $this->endSection() ?>