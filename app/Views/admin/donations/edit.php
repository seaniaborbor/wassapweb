<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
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
        <i class="bi bi-pencil-square me-2"></i>Edit Donation
    </h1>
    <a href="<?= base_url('admin/donations') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Donations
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
        <form action="<?= base_url('admin/donations/update/' . $donation['id']) ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-person me-2"></i>Donor Information</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="donor_name" class="form-label fw-semibold">
                                Donor Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['donor_name']) ? 'is-invalid' : '' ?>" 
                                   id="donor_name" 
                                   name="donor_name" 
                                   value="<?= old('donor_name', $donation['donor_name']) ?>"
                                   placeholder="Enter donor's full name"
                                   required>
                            <?php if (isset($errors['donor_name'])): ?>
                                <div class="invalid-feedback"><?= $errors['donor_name'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email', $donation['email']) ?>"
                                       placeholder="email@example.com"
                                       required>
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
                                       value="<?= old('phone', $donation['phone']) ?>"
                                       placeholder="+1234567890">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="text-muted"><i class="bi bi-currency-dollar me-2"></i>Donation Details</h5>
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label fw-semibold">
                                    Amount <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" 
                                           class="form-control <?= isset($errors['amount']) ? 'is-invalid' : '' ?>" 
                                           id="amount" 
                                           name="amount" 
                                           value="<?= old('amount', $donation['amount']) ?>"
                                           placeholder="0.00"
                                           step="0.01"
                                           min="0.01"
                                           required>
                                    <?php if (isset($errors['amount'])): ?>
                                        <div class="invalid-feedback"><?= $errors['amount'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label fw-semibold">
                                    Payment Method <span class="text-danger">*</span>
                                </label>
                                <select class="form-select <?= isset($errors['payment_method']) ? 'is-invalid' : '' ?>" 
                                        id="payment_method" 
                                        name="payment_method" 
                                        required>
                                    <option value="">Select Payment Method</option>
                                    <option value="bank_transfer" <?= old('payment_method', $donation['payment_method']) === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                    <option value="paypal" <?= old('payment_method', $donation['payment_method']) === 'paypal' ? 'selected' : '' ?>>PayPal</option>
                                    <option value="stripe" <?= old('payment_method', $donation['payment_method']) === 'stripe' ? 'selected' : '' ?>>Stripe</option>
                                    <option value="mpesa" <?= old('payment_method', $donation['payment_method']) === 'mpesa' ? 'selected' : '' ?>>M-Pesa</option>
                                    <option value="cash" <?= old('payment_method', $donation['payment_method']) === 'cash' ? 'selected' : '' ?>>Cash</option>
                                </select>
                                <?php if (isset($errors['payment_method'])): ?>
                                    <div class="invalid-feedback"><?= $errors['payment_method'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="transaction_id" class="form-label fw-semibold">Transaction ID</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['transaction_id']) ? 'is-invalid' : '' ?>" 
                                   id="transaction_id" 
                                   name="transaction_id" 
                                   value="<?= old('transaction_id', $donation['transaction_id']) ?>"
                                   placeholder="Enter transaction ID if available">
                            <?php if (isset($errors['transaction_id'])): ?>
                                <div class="invalid-feedback"><?= $errors['transaction_id'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label fw-semibold">Notes</label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Additional notes about the donation"><?= old('notes', $donation['notes']) ?></textarea>
                            <?php if (isset($errors['notes'])): ?>
                                <div class="invalid-feedback"><?= $errors['notes'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-toggle-on me-1"></i>Verification Status</h5>
                        </div>
                        <div class="card-body">
                            <select class="form-select <?= isset($errors['verification_status']) ? 'is-invalid' : '' ?>" 
                                    id="verification_status" 
                                    name="verification_status" 
                                    required>
                                <option value="pending" <?= old('verification_status', $donation['verification_status']) === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="verified" <?= old('verification_status', $donation['verification_status']) === 'verified' ? 'selected' : '' ?>>Verified</option>
                                <option value="rejected" <?= old('verification_status', $donation['verification_status']) === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                            <?php if (isset($errors['verification_status'])): ?>
                                <div class="invalid-feedback"><?= $errors['verification_status'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Select "Verified" to send confirmation email to donor.</small>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-save me-1"></i>Update Donation
                            </button>
                            <a href="<?= base_url('admin/donations') ?>" class="btn btn-secondary w-100">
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
    // Auto-format amount
    $('#amount').on('blur', function() {
        const value = parseFloat($(this).val());
        if (!isNaN(value) && value > 0) {
            $(this).val(value.toFixed(2));
        }
    });
});
</script>
<?= $this->endSection() ?>