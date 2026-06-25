<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .upload-area {
        border: 2px dashed #d8cdbd;
        padding: 40px;
        text-align: center;
        border-radius: 4px;
        background: var(--ivory);
        cursor: pointer;
        transition: all 0.3s ease;
        min-height: 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .upload-area:hover {
        border-color: var(--antique-gold);
        background: var(--parchment);
    }
    .upload-area i {
        font-size: 3rem;
        color: var(--antique-gold);
        opacity: 0.5;
    }
    .upload-area.has-file {
        border-color: var(--forest-green);
        background: rgba(47, 93, 80, 0.05);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-upload me-2"></i>Upload Document
    </h1>
    <a href="<?= base_url('admin/documents') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Documents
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
        <form action="<?= base_url('admin/documents/store') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Document Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                               id="title" 
                               name="title" 
                               value="<?= old('title') ?>"
                               placeholder="Enter document title"
                               required>
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= $errors['title'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                  id="description" 
                                  name="description" 
                                  rows="4"
                                  placeholder="Enter document description"><?= old('description') ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= $errors['description'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label fw-semibold">Category</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['category']) ? 'is-invalid' : '' ?>" 
                                   id="category" 
                                   name="category" 
                                   value="<?= old('category') ?>"
                                   placeholder="e.g., Reports, Policies, Forms">
                            <?php if (isset($errors['category'])): ?>
                                <div class="invalid-feedback"><?= $errors['category'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">You can use existing categories or create new ones.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <div class="invalid-feedback"><?= $errors['status'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-file-earmark me-1"></i>Upload File</h5>
                        </div>
                        <div class="card-body">
                            <div class="upload-area" id="uploadArea">
                                <i class="bi bi-cloud-upload"></i>
                                <p class="mt-2 mb-0">Click or drag file here</p>
                                <small class="text-muted">Max size: 10MB</small>
                            </div>
                            <input type="file" 
                                   class="form-control d-none" 
                                   id="file" 
                                   name="file" 
                                   required>
                            <div id="fileInfo" class="mt-2" style="display: none;">
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i> 
                                    <span id="fileName"></span>
                                </span>
                            </div>
                            <?php if (isset($errors['file'])): ?>
                                <div class="text-danger mt-2"><?= $errors['file'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted mt-2 d-block">Allowed: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, CSV, JPG, PNG, GIF, ZIP, RAR</small>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-upload me-1"></i>Upload Document
                            </button>
                            <a href="<?= base_url('admin/documents') ?>" class="btn btn-secondary w-100">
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
    // Upload area click
    $('#uploadArea').on('click', function() {
        $('#file').click();
    });

    // File selected
    $('#file').on('change', function() {
        const file = this.files[0];
        if (file) {
            const size = (file.size / 1024 / 1024).toFixed(2);
            $('#fileName').text(file.name + ' (' + size + ' MB)');
            $('#fileInfo').show();
            $('#uploadArea').addClass('has-file');
            $('#uploadArea i').removeClass('bi-cloud-upload').addClass('bi-file-earmark-check');
            $('#uploadArea p').text(file.name);
        }
    });

    // Drag and drop
    const uploadArea = document.getElementById('uploadArea');
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--antique-gold)';
        this.style.background = 'var(--parchment)';
    });
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = '#d8cdbd';
        this.style.background = 'var(--ivory)';
    });
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#d8cdbd';
        this.style.background = 'var(--ivory)';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            $('#file')[0].files = files;
            $('#file').trigger('change');
        }
    });
});
</script>
<?= $this->endSection() ?>