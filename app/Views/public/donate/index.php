<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .donate-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .donate-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/donate-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .donate-hero .container {
        position: relative;
        z-index: 1;
    }
    .donate-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .donate-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .donate-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .donate-hero .hero-stats .stat-item {
        text-align: center;
    }
    .donate-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .donate-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .donate-section {
        padding: 60px 0;
        background: var(--cream);
    }

    /* Impact Examples */
    .impact-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 40px;
    }
    .impact-item {
        background: white;
        border: 1px solid #ded7c9;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .impact-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .impact-item .impact-icon {
        font-size: 2rem;
        color: var(--gold);
        display: block;
        margin-bottom: 5px;
    }
    .impact-item .impact-amount {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--navy);
    }
    .impact-item .impact-desc {
        color: var(--earth);
        font-size: 0.9rem;
        margin: 0;
    }

    /* Donation Form */
    .donation-form-wrapper {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px;
        margin-bottom: 30px;
    }
    .donation-form-wrapper .form-title {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 5px;
    }
    .donation-form-wrapper .form-subtitle {
        color: var(--earth);
        margin-bottom: 25px;
    }
    .donation-form-wrapper .form-control {
        border-radius: 0;
        border: 1px solid #ded7c9;
        padding: 12px 15px;
        font-family: var(--font-body);
    }
    .donation-form-wrapper .form-control:focus {
        border-color: var(--gold);
        box-shadow: none;
    }
    .donation-form-wrapper .form-control.is-invalid {
        border-color: var(--burgundy);
    }
    .donation-form-wrapper .invalid-feedback {
        color: var(--burgundy);
        font-family: var(--font-caption);
        font-size: 0.8rem;
    }
    .donation-form-wrapper .btn-submit {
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
        width: 100%;
    }
    .donation-form-wrapper .btn-submit:hover {
        background: var(--gold);
        color: var(--navy);
        transform: translateY(-2px);
    }

    .donation-form-wrapper .amount-presets {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .donation-form-wrapper .amount-presets .preset-btn {
        flex: 1;
        min-width: 60px;
        padding: 10px;
        border: 1px solid #ded7c9;
        background: transparent;
        color: var(--navy);
        font-family: var(--font-stats);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }
    .donation-form-wrapper .amount-presets .preset-btn:hover,
    .donation-form-wrapper .amount-presets .preset-btn.active {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    /* Recent Donations */
    .recent-donations {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
    }
    .recent-donations h5 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .recent-donations .donation-item {
        padding: 8px 0;
        border-bottom: 1px solid #f0ece4;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .recent-donations .donation-item:last-child {
        border-bottom: none;
    }
    .recent-donations .donation-item .donor-name {
        color: var(--navy);
        font-weight: 500;
    }
    .recent-donations .donation-item .donor-amount {
        font-family: var(--font-stats);
        color: var(--gold);
        font-weight: 700;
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

    @media (max-width: 768px) {
        .impact-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .donation-form-wrapper {
            padding: 20px;
        }
        .donation-form-wrapper .form-title {
            font-size: 1.4rem;
        }
        .donation-form-wrapper .amount-presets .preset-btn {
            min-width: 50px;
            padding: 8px;
            font-size: 0.85rem;
        }
        .donate-hero .hero-stats {
            gap: 15px;
        }
        .donate-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 480px) {
        .impact-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Donate Hero -->
<section class="donate-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Support WASSAP's Programs</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 700px; line-height: 1.8;">
                    Your donation supports scholarships, vocational training, and community projects that empower Liberia's youth toward productive futures.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= number_format($totalDonations ?? 0) ?></span>
                        <span class="stat-label">Donations Received</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">$<?= number_format($totalAmount ?? 0, 0) ?></span>
                        <span class="stat-label">Total Raised</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">45+</span>
                        <span class="stat-label">Communities Supported</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Donate Section -->
<section class="donate-section">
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

        <div class="row">
            <div class="col-lg-7">
                <!-- Impact Examples -->
                <h3 style="font-family: var(--font-heading); color: var(--navy);">Your Impact</h3>
                <p style="color: var(--earth); margin-bottom: 20px;">See how your donation makes a difference:</p>
                <div class="impact-grid">
                    <?php foreach ($impactExamples as $impact): ?>
                    <div class="impact-item" data-aos="fade-up">
                        <span class="impact-icon"><i class="bi <?= $impact['icon'] ?>"></i></span>
                        <div class="impact-amount">$<?= $impact['amount'] ?></div>
                        <p class="impact-desc"><?= esc($impact['description']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Recent Donations -->
                <?php if (!empty($recentDonations)): ?>
                <div class="recent-donations" data-aos="fade-up">
                    <h5><i class="bi bi-clock-history me-2" style="color: var(--gold);"></i>Recent Donations</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Thank you to our generous supporters</p>
                    <?php foreach ($recentDonations as $donation): ?>
                    <div class="donation-item">
                        <span class="donor-name"><?= esc($donation['donor_name']) ?></span>
                        <span class="donor-amount">$<?= number_format($donation['amount'], 2) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5">
                <!-- Donation Form -->
                <div class="donation-form-wrapper" data-aos="fade-left">
                    <h3 class="form-title">Make a Donation</h3>
                    <p class="form-subtitle">Your support makes a difference.</p>

                    <form action="<?= base_url('donate/submit') ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="donor_name" class="form-label fw-semibold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['donor_name']) ? 'is-invalid' : '' ?>" 
                                   id="donor_name" 
                                   name="donor_name" 
                                   value="<?= old('donor_name') ?>"
                                   placeholder="Your full name"
                                   required>
                            <?php if (isset($errors['donor_name'])): ?>
                                <div class="invalid-feedback"><?= $errors['donor_name'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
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

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                                   id="phone" 
                                   name="phone" 
                                   value="<?= old('phone') ?>"
                                   placeholder="+123 456 7890">
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount <span class="text-danger">*</span></label>
                            <div class="amount-presets mb-2">
                                <button type="button" class="preset-btn" data-amount="10">$10</button>
                                <button type="button" class="preset-btn" data-amount="25">$25</button>
                                <button type="button" class="preset-btn active" data-amount="50">$50</button>
                                <button type="button" class="preset-btn" data-amount="100">$100</button>
                                <button type="button" class="preset-btn" data-amount="250">$250</button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text" style="border-radius: 0; border-color: #ded7c9; background: var(--paper);">$</span>
                                <input type="number" 
                                       class="form-control <?= isset($errors['amount']) ? 'is-invalid' : '' ?>" 
                                       id="amount" 
                                       name="amount" 
                                       value="<?= old('amount', 50) ?>"
                                       placeholder="0.00"
                                       step="0.01"
                                       min="0.01"
                                       required>
                                <?php if (isset($errors['amount'])): ?>
                                    <div class="invalid-feedback"><?= $errors['amount'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label fw-semibold">
                                Payment Method <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= isset($errors['payment_method']) ? 'is-invalid' : '' ?>" 
                                    id="payment_method" 
                                    name="payment_method" 
                                    required>
                                <option value="">Select Payment Method</option>
                                <option value="bank_transfer" <?= old('payment_method') === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                <option value="paypal" <?= old('payment_method') === 'paypal' ? 'selected' : '' ?>>PayPal</option>
                                <option value="stripe" <?= old('payment_method') === 'stripe' ? 'selected' : '' ?>>Stripe</option>
                                <option value="mpesa" <?= old('payment_method') === 'mpesa' ? 'selected' : '' ?>>M-Pesa</option>
                                <option value="cash" <?= old('payment_method') === 'cash' ? 'selected' : '' ?>>Cash</option>
                            </select>
                            <?php if (isset($errors['payment_method'])): ?>
                                <div class="invalid-feedback"><?= $errors['payment_method'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="purpose" class="form-label fw-semibold">Donation Purpose</label>
                            <select class="form-select" id="purpose" name="purpose">
                                <option value="">Select Purpose (Optional)</option>
                                <option value="general" <?= old('purpose') === 'general' ? 'selected' : '' ?>>General Support</option>
                                <option value="education" <?= old('purpose') === 'education' ? 'selected' : '' ?>>Education Programs</option>
                                <option value="health" <?= old('purpose') === 'health' ? 'selected' : '' ?>>Health Initiatives</option>
                                <option value="emergency" <?= old('purpose') === 'emergency' ? 'selected' : '' ?>>Emergency Relief</option>
                                <option value="community" <?= old('purpose') === 'community' ? 'selected' : '' ?>>Community Development</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label fw-semibold">Additional Notes</label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Any additional information about your donation"><?= old('notes') ?></textarea>
                            <?php if (isset($errors['notes'])): ?>
                                <div class="invalid-feedback"><?= $errors['notes'] ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="bi bi-heart me-2"></i>Donate Now
                        </button>

                        <p class="text-muted text-center mt-3" style="font-size: 0.8rem;">
                            <i class="bi bi-shield-check me-1"></i> Your donation is secure and confidential
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <div class="section-divider">◆ ◇ ◆</div>

        <!-- Why Donate -->
        <div class="row text-center">
            <div class="col-lg-4 mb-4" data-aos="fade-up">
                <div class="impact-item" style="padding: 30px;">
                    <span class="impact-icon" style="font-size: 2.5rem;"><i class="bi bi-shield-check"></i></span>
                    <h5 style="font-family: var(--font-heading); color: var(--navy); margin-top: 10px;">100% Transparency</h5>
                    <p style="color: var(--earth);">We are committed to full transparency in how your donations are used.</p>
                </div>
            </div>
            <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="impact-item" style="padding: 30px;">
                    <span class="impact-icon" style="font-size: 2.5rem;"><i class="bi bi-file-earmark-text"></i></span>
                    <h5 style="font-family: var(--font-heading); color: var(--navy); margin-top: 10px;">Tax Deductible</h5>
                    <p style="color: var(--earth);">All donations are tax-deductible. You will receive a receipt for your records.</p>
                </div>
            </div>
            <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="impact-item" style="padding: 30px;">
                    <span class="impact-icon" style="font-size: 2.5rem;"><i class="bi bi-graph-up"></i></span>
                    <h5 style="font-family: var(--font-heading); color: var(--navy); margin-top: 10px;">Real Impact</h5>
                    <p style="color: var(--earth);">Your donation directly supports communities in need around the world.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Amount preset buttons
    $('.preset-btn').on('click', function() {
        $('.preset-btn').removeClass('active');
        $(this).addClass('active');
        const amount = $(this).data('amount');
        $('#amount').val(amount);
    });

    // Custom amount input - remove active preset when custom amount is entered
    $('#amount').on('input', function() {
        const value = parseFloat($(this).val());
        if (value > 0) {
            $('.preset-btn').removeClass('active');
            // Highlight if matches a preset
            $('.preset-btn').each(function() {
                if (parseFloat($(this).data('amount')) === value) {
                    $(this).addClass('active');
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>