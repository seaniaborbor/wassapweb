<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('title') ?>Send Newsletter<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-send me-2"></i>Send Newsletter
        </h1>
        <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Subscribers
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

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        You have <strong><?= $subscriberCount ?? 0 ?></strong> active subscribers. This email will be sent to all active subscribers.
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="<?= base_url('admin/newsletters/sendBulk') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">
                                Subject <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" 
                                   id="subject" 
                                   name="subject" 
                                   value="<?= old('subject') ?>"
                                   placeholder="Enter newsletter subject"
                                   required>
                            <?php if (isset($errors['subject'])): ?>
                                <div class="invalid-feedback"><?= $errors['subject'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label fw-semibold">
                                Content <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" 
                                      id="content" 
                                      name="content" 
                                      rows="10"
                                      placeholder="Write your newsletter content here..."
                                      required><?= old('content') ?></textarea>
                            <?php if (isset($errors['content'])): ?>
                                <div class="invalid-feedback"><?= $errors['content'] ?></div>
                            <?php endif; ?>
                            <small class="text-muted">
                                HTML tags are allowed. The unsubscribe link will be added automatically.
                            </small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="test_mode" name="test_mode" value="1">
                                <label class="form-check-label" for="test_mode">
                                    <i class="bi bi-bug me-1"></i> Test Mode (Send only to test email)
                                </label>
                            </div>
                        </div>

                        <div class="mb-3" id="testEmailDiv" style="display: none;">
                            <label for="test_email" class="form-label fw-semibold">Test Email Address</label>
                            <input type="email" 
                                   class="form-control" 
                                   id="test_email" 
                                   name="test_email" 
                                   value="<?= session()->get('userEmail') ?>"
                                   placeholder="Enter test email address">
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary" id="sendBtn">
                                <i class="bi bi-send me-1"></i>Send Newsletter
                            </button>
                            <button type="button" class="btn btn-info ms-2" id="previewBtn">
                                <i class="bi bi-eye me-1"></i>Preview
                            </button>
                            <a href="<?= base_url('admin/newsletters') ?>" class="btn btn-secondary ms-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-1"></i>Tips
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Keep it concise</strong>
                            <p class="text-muted small mt-1">Get to the point quickly to keep readers engaged.</p>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Use compelling subject lines</strong>
                            <p class="text-muted small mt-1">Your subject line determines if your email gets opened.</p>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Include clear calls to action</strong>
                            <p class="text-muted small mt-1">Tell readers what you want them to do next.</p>
                        </li>
                        <li>
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Test before sending</strong>
                            <p class="text-muted small mt-1">Always send a test email first to check formatting.</p>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-shield me-1"></i>Best Practices
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <span class="badge bg-primary me-2">1</span>
                            Personalize with subscriber name
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-primary me-2">2</span>
                            Keep emails mobile-friendly
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-primary me-2">3</span>
                            Include unsubscribe link
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-primary me-2">4</span>
                            Avoid spam trigger words
                        </li>
                        <li>
                            <span class="badge bg-primary me-2">5</span>
                            Track open and click rates
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Toggle test email field
    $('#test_mode').on('change', function() {
        if ($(this).is(':checked')) {
            $('#testEmailDiv').slideDown();
        } else {
            $('#testEmailDiv').slideUp();
        }
    });

    // Preview newsletter
    $('#previewBtn').on('click', function() {
        const subject = $('#subject').val() || 'Newsletter Preview';
        const content = $('#content').val() || 'This is a preview of your newsletter content.';
        
        // Open preview in new window
        const previewWindow = window.open('', '_blank', 'width=800,height=600');
        if (previewWindow) {
            previewWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${subject}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
                        .preview-header { background: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
                        .preview-content { line-height: 1.6; }
                        .preview-footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 12px; color: #6c757d; }
                        .unsubscribe { color: #6c757d; }
                    </style>
                </head>
                <body>
                    <div class="preview-header">
                        <h2>${subject}</h2>
                        <small class="text-muted">Preview Mode</small>
                    </div>
                    <div class="preview-content">
                        ${content.replace(/\n/g, '<br>')}
                    </div>
                    <div class="preview-footer">
                        <p>This is a preview of your newsletter. The actual email will include unsubscribe links.</p>
                        <p class="unsubscribe">You received this email because you subscribed to our newsletter.</p>
                    </div>
                </body>
                </html>
            `);
            previewWindow.document.close();
        } else {
            toastr.warning('Please allow popups for this site to preview the newsletter.');
        }
    });

    // Confirm before sending
    $('#sendBtn').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const isTest = $('#test_mode').is(':checked');
        
        if (!isTest) {
            const subscriberCount = <?= $subscriberCount ?? 0 ?>;
            if (!confirm(`Are you sure you want to send this newsletter to ${subscriberCount} subscribers?`)) {
                return;
            }
        }
        
        form.submit();
    });
});
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
// Initialize CKEditor for newsletter content
document.addEventListener('DOMContentLoaded', function() {
    const contentEl = document.querySelector('#content');
    if (contentEl) {
        ClassicEditor.create(contentEl, {
            // Keep minimal toolbar suitable for email content
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo' ]
        }).catch(err => console.error(err));
    }
});
</script>
<?= $this->endSection() ?>