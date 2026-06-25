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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-upload me-2"></i>Import Subscribers
    </h1>
    <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Subscribers
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('admin/newsletters/process-import') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload CSV File</label>
                        <div class="upload-area" id="uploadArea">
                            <i class="bi bi-cloud-upload"></i>
                            <p class="mt-2">Click or drag CSV file here</p>
                            <small class="text-muted">File must contain "email" column. Optional: "name" column</small>
                        </div>
                        <input type="file" 
                               class="form-control d-none" 
                               id="csv_file" 
                               name="csv_file" 
                               accept=".csv"
                               required>
                        <div id="fileInfo" class="mt-2" style="display: none;">
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> File selected: <span id="fileName"></span></span>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>CSV Format Requirements:</strong>
                        <ul class="mb-0 mt-1">
                            <li>File must be in CSV format</li>
                            <li>Must contain an <strong>"email"</strong> column</li>
                            <li>Optional: <strong>"name"</strong> column</li>
                            <li>First row should be headers</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i>Import Guide</h5>
                        </div>
                        <div class="card-body">
                            <h6>Sample CSV Format:</h6>
                            <pre class="bg-light p-2" style="border-radius: 4px; font-size: 0.85rem;">
email,name
john@example.com,John Doe
jane@example.com,Jane Smith
                            </pre>
                            <ul class="list-unstyled mt-3">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Valid email addresses only
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Duplicate emails will be skipped
                                </li>
                                <li>
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Name field is optional
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary" id="importBtn">
                        <i class="bi bi-upload me-1"></i>Import Subscribers
                    </button>
                    <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary ms-2">
                        Cancel
                    </a>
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
        $('#csv_file').click();
    });

    // File selected
    $('#csv_file').on('change', function() {
        const file = this.files[0];
        if (file) {
            $('#fileName').text(file.name);
            $('#fileInfo').show();
            $('#uploadArea i').removeClass('bi-cloud-upload').addClass('bi-check-circle text-success');
            $('#uploadArea p').text('File ready to import');
            $('#importBtn').prop('disabled', false);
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
            $('#csv_file')[0].files = files;
            $('#csv_file').trigger('change');
        }
    });
});
</script>
<?= $this->endSection() ?>