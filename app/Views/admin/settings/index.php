<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .color-picker-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .color-picker-wrapper input[type="color"] {
        width: 50px;
        height: 38px;
        padding: 3px;
        border: 1px solid #d8cdbd;
        cursor: pointer;
    }
    .color-picker-wrapper input[type="text"] {
        flex: 1;
    }
    .image-preview {
        max-width: 150px;
        max-height: 150px;
        border: 1px solid #d8cdbd;
        padding: 5px;
        margin-top: 10px;
    }
    .settings-tabs .nav-link {
        color: var(--earth);
        border-radius: 0;
        border: 1px solid transparent;
    }
    .settings-tabs .nav-link:hover {
        border-color: #d8cdbd;
        color: var(--navy);
    }
    .settings-tabs .nav-link.active {
        background: var(--parchment);
        border-color: #d8cdbd;
        border-bottom-color: transparent;
        color: var(--navy);
    }
    .upload-area {
        border: 2px dashed #d8cdbd;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        background: var(--ivory);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .upload-area:hover {
        border-color: var(--antique-gold);
        background: var(--parchment);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-gear me-2"></i>Website Settings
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

<!-- Settings Tabs -->
<ul class="nav nav-tabs settings-tabs mb-4" id="settingsTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'general' ? 'active' : '' ?>" 
                id="general-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#general" 
                type="button" 
                role="tab">
            <i class="bi bi-globe me-1"></i>General
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'contact' ? 'active' : '' ?>" 
                id="contact-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#contact" 
                type="button" 
                role="tab">
            <i class="bi bi-envelope me-1"></i>Contact
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'social' ? 'active' : '' ?>" 
                id="social-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#social" 
                type="button" 
                role="tab">
            <i class="bi bi-share me-1"></i>Social
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'appearance' ? 'active' : '' ?>" 
                id="appearance-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#appearance" 
                type="button" 
                role="tab">
            <i class="bi bi-palette me-1"></i>Appearance
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'seo' ? 'active' : '' ?>" 
                id="seo-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#seo" 
                type="button" 
                role="tab">
            <i class="bi bi-search me-1"></i>SEO
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'email' ? 'active' : '' ?>" 
                id="email-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#email" 
                type="button" 
                role="tab">
            <i class="bi bi-envelope-paper me-1"></i>Email
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= $activeTab == 'system' ? 'active' : '' ?>" 
                id="system-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#system" 
                type="button" 
                role="tab">
            <i class="bi bi-gear me-1"></i>System
        </button>
    </li>
</ul>

<form action="<?= base_url('admin/settings/update') ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="tab-content" id="settingsTabContent">
        
        <!-- ============================================ -->
        <!-- GENERAL TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'general' ? 'show active' : '' ?>" 
             id="general" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_name" class="form-label fw-semibold">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" 
                                   value="<?= $settings['site_name'] ?? 'Organization CMS' ?>" 
                                   placeholder="Enter site name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_title" class="form-label fw-semibold">Site Title</label>
                            <input type="text" class="form-control" id="site_title" name="site_title" 
                                   value="<?= $settings['site_title'] ?? 'Organization CMS' ?>" 
                                   placeholder="Enter site title">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="site_description" class="form-label fw-semibold">Site Description</label>
                            <textarea class="form-control" id="site_description" name="site_description" rows="3" 
                                      placeholder="Enter site description"><?= $settings['site_description'] ?? '' ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- CONTACT TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'contact' ? 'show active' : '' ?>" 
             id="contact" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="text" class="form-control" id="site_phone" name="site_phone" 
                                   value="<?= $settings['site_phone'] ?? '' ?>" 
                                   placeholder="+1234567890">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="site_email" name="site_email" 
                                   value="<?= $settings['site_email'] ?? '' ?>" 
                                   placeholder="info@example.com">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="site_address" class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" id="site_address" name="site_address" rows="3" 
                                      placeholder="Enter full address"><?= $settings['site_address'] ?? '' ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SOCIAL TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'social' ? 'show active' : '' ?>" 
             id="social" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_facebook" class="form-label fw-semibold">
                                <i class="bi bi-facebook text-primary me-1"></i>Facebook
                            </label>
                            <input type="url" class="form-control" id="site_facebook" name="site_facebook" 
                                   value="<?= $settings['site_facebook'] ?? '' ?>" 
                                   placeholder="https://facebook.com/yourpage">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_twitter" class="form-label fw-semibold">
                                <i class="bi bi-twitter text-info me-1"></i>Twitter
                            </label>
                            <input type="url" class="form-control" id="site_twitter" name="site_twitter" 
                                   value="<?= $settings['site_twitter'] ?? '' ?>" 
                                   placeholder="https://twitter.com/yourhandle">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_instagram" class="form-label fw-semibold">
                                <i class="bi bi-instagram text-danger me-1"></i>Instagram
                            </label>
                            <input type="url" class="form-control" id="site_instagram" name="site_instagram" 
                                   value="<?= $settings['site_instagram'] ?? '' ?>" 
                                   placeholder="https://instagram.com/yourpage">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_linkedin" class="form-label fw-semibold">
                                <i class="bi bi-linkedin text-primary me-1"></i>LinkedIn
                            </label>
                            <input type="url" class="form-control" id="site_linkedin" name="site_linkedin" 
                                   value="<?= $settings['site_linkedin'] ?? '' ?>" 
                                   placeholder="https://linkedin.com/company/yourcompany">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_youtube" class="form-label fw-semibold">
                                <i class="bi bi-youtube text-danger me-1"></i>YouTube
                            </label>
                            <input type="url" class="form-control" id="site_youtube" name="site_youtube" 
                                   value="<?= $settings['site_youtube'] ?? '' ?>" 
                                   placeholder="https://youtube.com/yourchannel">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- APPEARANCE TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'appearance' ? 'show active' : '' ?>" 
             id="appearance" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="text-muted mb-3">Logo & Favicon</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_logo" class="form-label fw-semibold">Site Logo</label>
                            <div class="upload-area" onclick="document.getElementById('logo_upload').click()">
                                <i class="bi bi-cloud-upload" style="font-size: 2rem;"></i>
                                <p class="mt-2">Click to upload logo</p>
                            </div>
                            <input type="file" class="d-none" id="logo_upload" name="logo" accept="image/*">
                            <input type="hidden" id="site_logo" name="site_logo" value="<?= $settings['site_logo'] ?? '' ?>">
                            <?php if (!empty($settings['site_logo'])): ?>
                                <img src="<?= base_url($settings['site_logo']) ?>" class="image-preview" id="logo_preview">
                            <?php else: ?>
                                <img src="" class="image-preview" id="logo_preview" style="display: none;">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_favicon" class="form-label fw-semibold">Favicon</label>
                            <div class="upload-area" onclick="document.getElementById('favicon_upload').click()">
                                <i class="bi bi-cloud-upload" style="font-size: 2rem;"></i>
                                <p class="mt-2">Click to upload favicon</p>
                            </div>
                            <input type="file" class="d-none" id="favicon_upload" name="favicon" accept="image/*">
                            <input type="hidden" id="site_favicon" name="site_favicon" value="<?= $settings['site_favicon'] ?? '' ?>">
                            <?php if (!empty($settings['site_favicon'])): ?>
                                <img src="<?= base_url($settings['site_favicon']) ?>" class="image-preview" id="favicon_preview" style="width: 50px; height: 50px;">
                            <?php else: ?>
                                <img src="" class="image-preview" id="favicon_preview" style="display: none; width: 50px; height: 50px;">
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>
                    <h5 class="text-muted mb-3">Colors</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_primary_color" class="form-label fw-semibold">Primary Color</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="color" class="form-control form-control-color" id="site_primary_color" 
                                       name="site_primary_color" value="<?= $settings['site_primary_color'] ?? '#667eea' ?>" 
                                       style="width: 50px; height: 38px; padding: 3px;">
                                <input type="text" class="form-control" id="site_primary_color_text" 
                                       value="<?= $settings['site_primary_color'] ?? '#667eea' ?>" placeholder="#hexcolor">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_secondary_color" class="form-label fw-semibold">Secondary Color</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="color" class="form-control form-control-color" id="site_secondary_color" 
                                       name="site_secondary_color" value="<?= $settings['site_secondary_color'] ?? '#764ba2' ?>" 
                                       style="width: 50px; height: 38px; padding: 3px;">
                                <input type="text" class="form-control" id="site_secondary_color_text" 
                                       value="<?= $settings['site_secondary_color'] ?? '#764ba2' ?>" placeholder="#hexcolor">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SEO TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'seo' ? 'show active' : '' ?>" 
             id="seo" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="site_keywords" class="form-label fw-semibold">Meta Keywords</label>
                            <textarea class="form-control" id="site_keywords" name="site_keywords" rows="3" 
                                      placeholder="Enter comma-separated keywords"><?= $settings['site_keywords'] ?? '' ?></textarea>
                            <small class="text-muted">Comma separated keywords for SEO</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- EMAIL TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'email' ? 'show active' : '' ?>" 
             id="email" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mail_protocol" class="form-label fw-semibold">Mail Protocol</label>
                            <select class="form-select" id="mail_protocol" name="mail_protocol">
                                <option value="smtp" <?= ($settings['mail_protocol'] ?? 'smtp') === 'smtp' ? 'selected' : '' ?>>SMTP</option>
                                <option value="sendmail" <?= ($settings['mail_protocol'] ?? '') === 'sendmail' ? 'selected' : '' ?>>Sendmail</option>
                                <option value="mail" <?= ($settings['mail_protocol'] ?? '') === 'mail' ? 'selected' : '' ?>>PHP Mail</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mail_host" class="form-label fw-semibold">SMTP Host</label>
                            <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                   value="<?= $settings['mail_host'] ?? '' ?>" 
                                   placeholder="smtp.example.com">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_port" class="form-label fw-semibold">SMTP Port</label>
                            <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                   value="<?= $settings['mail_port'] ?? '587' ?>" 
                                   placeholder="587">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_encryption" class="form-label fw-semibold">Encryption</label>
                            <select class="form-select" id="mail_encryption" name="mail_encryption">
                                <option value="tls" <?= ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                <option value="" <?= ($settings['mail_encryption'] ?? '') === '' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_username" class="form-label fw-semibold">SMTP Username</label>
                            <input type="text" class="form-control" id="mail_username" name="mail_username" 
                                   value="<?= $settings['mail_username'] ?? '' ?>" 
                                   placeholder="username">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_password" class="form-label fw-semibold">SMTP Password</label>
                            <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                   value="<?= $settings['mail_password'] ?? '' ?>" 
                                   placeholder="Enter password">
                            <small class="text-muted">Leave blank to keep current password</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_from_email" class="form-label fw-semibold">From Email</label>
                            <input type="email" class="form-control" id="mail_from_email" name="mail_from_email" 
                                   value="<?= $settings['mail_from_email'] ?? '' ?>" 
                                   placeholder="admin@example.com">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mail_from_name" class="form-label fw-semibold">From Name</label>
                            <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" 
                                   value="<?= $settings['mail_from_name'] ?? '' ?>" 
                                   placeholder="Organization Name">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="button" class="btn btn-info" id="testEmail">
                            <i class="bi bi-envelope-check me-1"></i>Test Email Configuration
                        </button>
                        <div id="emailTestResult" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- SYSTEM TAB -->
        <!-- ============================================ -->
        <div class="tab-pane fade <?= $activeTab == 'system' ? 'show active' : '' ?>" 
             id="system" 
             role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="site_timezone" class="form-label fw-semibold">Timezone</label>
                            <select class="form-select" id="site_timezone" name="site_timezone">
                                <option value="UTC" <?= ($settings['site_timezone'] ?? 'UTC') === 'UTC' ? 'selected' : '' ?>>UTC</option>
                                <option value="Africa/Nairobi" <?= ($settings['site_timezone'] ?? '') === 'Africa/Nairobi' ? 'selected' : '' ?>>Africa/Nairobi</option>
                                <option value="Africa/Lagos" <?= ($settings['site_timezone'] ?? '') === 'Africa/Lagos' ? 'selected' : '' ?>>Africa/Lagos</option>
                                <option value="America/New_York" <?= ($settings['site_timezone'] ?? '') === 'America/New_York' ? 'selected' : '' ?>>America/New_York</option>
                                <option value="America/Los_Angeles" <?= ($settings['site_timezone'] ?? '') === 'America/Los_Angeles' ? 'selected' : '' ?>>America/Los_Angeles</option>
                                <option value="Europe/London" <?= ($settings['site_timezone'] ?? '') === 'Europe/London' ? 'selected' : '' ?>>Europe/London</option>
                                <option value="Europe/Paris" <?= ($settings['site_timezone'] ?? '') === 'Europe/Paris' ? 'selected' : '' ?>>Europe/Paris</option>
                                <option value="Asia/Dubai" <?= ($settings['site_timezone'] ?? '') === 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai</option>
                                <option value="Asia/Kolkata" <?= ($settings['site_timezone'] ?? '') === 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata</option>
                                <option value="Asia/Singapore" <?= ($settings['site_timezone'] ?? '') === 'Asia/Singapore' ? 'selected' : '' ?>>Asia/Singapore</option>
                                <option value="Australia/Sydney" <?= ($settings['site_timezone'] ?? '') === 'Australia/Sydney' ? 'selected' : '' ?>>Australia/Sydney</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="site_date_format" class="form-label fw-semibold">Date Format</label>
                            <select class="form-select" id="site_date_format" name="site_date_format">
                                <option value="Y-m-d" <?= ($settings['site_date_format'] ?? 'Y-m-d') === 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD</option>
                                <option value="m/d/Y" <?= ($settings['site_date_format'] ?? '') === 'm/d/Y' ? 'selected' : '' ?>>MM/DD/YYYY</option>
                                <option value="d/m/Y" <?= ($settings['site_date_format'] ?? '') === 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY</option>
                                <option value="F d, Y" <?= ($settings['site_date_format'] ?? '') === 'F d, Y' ? 'selected' : '' ?>>Month DD, YYYY</option>
                                <option value="d F Y" <?= ($settings['site_date_format'] ?? '') === 'd F Y' ? 'selected' : '' ?>>DD Month YYYY</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    <h5 class="text-muted mb-3">Site Settings</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="site_maintenance_mode" value="0">
                                <input type="checkbox" class="form-check-input" id="site_maintenance_mode" 
                                       name="site_maintenance_mode" value="1" 
                                       <?= ($settings['site_maintenance_mode'] ?? '0') == '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="site_maintenance_mode">Maintenance Mode</label>
                            </div>
                            <small class="text-muted">Enable to show maintenance page to visitors</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="site_registration_enabled" value="0">
                                <input type="checkbox" class="form-check-input" id="site_registration_enabled" 
                                       name="site_registration_enabled" value="1" 
                                       <?= ($settings['site_registration_enabled'] ?? '1') == '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="site_registration_enabled">Enable Registration</label>
                            </div>
                            <small class="text-muted">Allow new user registration on the site</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Save All Settings
                    </button>
                    <button type="button" class="btn btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#resetModal">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset to Default
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Reset Modal -->
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/settings/reset') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Warning: This will delete all current settings and restore default values.
                    </p>
                    <p>This action cannot be undone.</p>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="confirmReset" name="confirm" value="1" required>
                        <label class="form-check-label" for="confirmReset">
                            I understand and want to reset all settings
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="resetButton" disabled>
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Enable reset button only when checkbox is checked
    $('#confirmReset').on('change', function() {
        $('#resetButton').prop('disabled', !this.checked);
    });

    // Color picker sync
    function syncColorPicker(colorId, textId) {
        const colorInput = document.getElementById(colorId);
        const textInput = document.getElementById(textId);
        if (colorInput && textInput) {
            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });
            textInput.addEventListener('input', function() {
                colorInput.value = this.value;
            });
        }
    }
    syncColorPicker('site_primary_color', 'site_primary_color_text');
    syncColorPicker('site_secondary_color', 'site_secondary_color_text');

    // Logo preview
    $('#logo_upload').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#logo_preview').attr('src', e.target.result).show();
                $('#site_logo').val(e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Favicon preview
    $('#favicon_upload').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#favicon_preview').attr('src', e.target.result).show();
                $('#site_favicon').val(e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Test email configuration
    $('#testEmail').on('click', function() {
        const btn = $(this);
        const resultDiv = $('#emailTestResult');
        
        btn.prop('disabled', true).html('<i class="bi bi-spinner bi-spin me-1"></i>Sending...');
        resultDiv.html('');
        
        $.ajax({
            url: '<?= base_url('admin/settings/testEmail') ?>',
            type: 'POST',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    resultDiv.html('<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' + response.message + '</div>');
                } else {
                    resultDiv.html('<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>' + response.message + '</div>');
                }
            },
            error: function() {
                resultDiv.html('<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>Failed to send test email.</div>');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-envelope-check me-1"></i>Test Email Configuration');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>