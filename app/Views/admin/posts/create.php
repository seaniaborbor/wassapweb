<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .image-preview {
        border: 2px dashed #d8cdbd;
        padding: 20px;
        text-align: center;
        border-radius: 4px;
        margin-bottom: 15px;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--ivory);
    }
    .image-preview img {
        max-height: 180px;
        max-width: 100%;
    }
    .tag-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px;
        border: 1px solid #d8cdbd;
        min-height: 50px;
        border-radius: 4px;
        background: var(--ivory);
    }
    .tag-item {
        background: var(--parchment);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #d8cdbd;
    }
    .tag-item .remove-tag {
        cursor: pointer;
        color: var(--burgundy);
        font-weight: bold;
    }
    /* CKEditor styling */
    .ck-editor__editable {
        min-height: 300px !important;
    }
    .ck.ck-editor {
        width: 100% !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-plus-circle me-2"></i>Create New Post
    </h1>
    <a href="<?= base_url('admin/posts') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Posts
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

<form action="<?= base_url('admin/posts/store') ?>" method="POST" enctype="multipart/form-data" id="postForm">
    <?= csrf_field() ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" 
                               id="title" 
                               name="title" 
                               value="<?= old('title') ?>"
                               placeholder="Enter post title"
                               required>
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= $errors['title'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold">Slug</label>
                        <input type="text" 
                               class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" 
                               id="slug" 
                               name="slug" 
                               value="<?= old('slug') ?>"
                               placeholder="Leave empty to auto-generate">
                        <?php if (isset($errors['slug'])): ?>
                            <div class="invalid-feedback"><?= $errors['slug'] ?></div>
                        <?php endif; ?>
                        <small class="text-muted">If left empty, slug will be auto-generated from the title.</small>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label fw-semibold">
                            Content <span class="text-danger">*</span>
                        </label>
                        <!-- Removed required attribute to fix CKEditor validation issue -->
                        <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" 
                                  id="content" 
                                  name="content" 
                                  rows="12"
                                  placeholder="Write your post content here..."><?= old('content') ?></textarea>
                        <?php if (isset($errors['content'])): ?>
                            <div class="invalid-feedback"><?= $errors['content'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label fw-semibold">Excerpt</label>
                        <textarea class="form-control <?= isset($errors['excerpt']) ? 'is-invalid' : '' ?>" 
                                  id="excerpt" 
                                  name="excerpt" 
                                  rows="3"
                                  placeholder="Brief summary of the post"><?= old('excerpt') ?></textarea>
                        <?php if (isset($errors['excerpt'])): ?>
                            <div class="invalid-feedback"><?= $errors['excerpt'] ?></div>
                        <?php endif; ?>
                        <small class="text-muted">A short summary of the post. Max 500 characters.</small>
                    </div>

                    <!-- SEO Section -->
                    <div class="mt-4">
                        <h5 class="text-muted"><i class="bi bi-search me-2"></i>SEO Settings</h5>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="meta_title" class="form-label fw-semibold">Meta Title</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="meta_title" 
                                   name="meta_title" 
                                   value="<?= old('meta_title') ?>"
                                   placeholder="SEO Title">
                            <small class="text-muted">Recommended: 50-60 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label fw-semibold">Meta Description</label>
                            <textarea class="form-control" 
                                      id="meta_description" 
                                      name="meta_description" 
                                      rows="2"
                                      placeholder="SEO Description"><?= old('meta_description') ?></textarea>
                            <small class="text-muted">Recommended: 150-160 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="meta_keywords" 
                                   name="meta_keywords" 
                                   value="<?= old('meta_keywords') ?>"
                                   placeholder="keyword1, keyword2, keyword3">
                            <small class="text-muted">Comma separated keywords</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Featured Image -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-image me-1"></i>Featured Image</h5>
                </div>
                <div class="card-body">
                    <div class="image-preview" id="imagePreviewContainer">
                        <img id="imagePreview" src="<?= base_url('assets/images/default-image.png') ?>" alt="Preview">
                    </div>
                    <input type="file" 
                           class="form-control <?= isset($errors['featured_image']) ? 'is-invalid' : '' ?>" 
                           id="featured_image" 
                           name="featured_image" 
                           accept="image/*">
                    <?php if (isset($errors['featured_image'])): ?>
                        <div class="invalid-feedback"><?= $errors['featured_image'] ?></div>
                    <?php endif; ?>
                    <small class="text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF, WEBP</small>
                </div>
            </div>

            <!-- Category -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-tags me-1"></i>Category</h5>
                </div>
                <div class="card-body">
                    <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" 
                            id="category_id" 
                            name="category_id" 
                            required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?>
                        <div class="invalid-feedback"><?= $errors['category_id'] ?></div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <a href="<?= base_url('admin/categories/create') ?>" target="_blank">
                            <i class="bi bi-plus-circle me-1"></i>Add New Category
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-bookmarks me-1"></i>Tags</h5>
                </div>
                <div class="card-body">
                    <div class="tag-container" id="tagContainer">
                        <?php if (old('tags')): ?>
                            <?php foreach (old('tags') as $tagId): ?>
                                <?php foreach ($tags as $tag): ?>
                                    <?php if ($tag['id'] == $tagId): ?>
                                        <span class="tag-item">
                                            <?= esc($tag['name']) ?>
                                            <span class="remove-tag" data-id="<?= $tag['id'] ?>">&times;</span>
                                        </span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <select class="form-select mt-2" id="tagSelect">
                        <option value="">Select Tag</option>
                        <?php foreach ($tags as $tag): ?>
                            <option value="<?= $tag['id'] ?>"><?= esc($tag['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div id="selectedTagsContainer"></div>
                    <div class="mt-2">
                        <a href="<?= base_url('admin/tags/create') ?>" target="_blank">
                            <i class="bi bi-plus-circle me-1"></i>Add New Tag
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-toggle-on me-1"></i>Status</h5>
                </div>
                <div class="card-body">
                    <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                            id="status" 
                            name="status" 
                            required>
                        <option value="draft" <?= old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= old('status') === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="archived" <?= old('status') === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <div class="invalid-feedback"><?= $errors['status'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2" id="submitBtn">
                        <i class="bi bi-save me-1"></i>Create Post
                    </button>
                    <a href="<?= base_url('admin/posts') ?>" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i>Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- CKEditor CSS -->
<style>
    .ck-editor__editable {
        min-height: 300px !important;
    }
    .ck.ck-editor {
        width: 100% !important;
    }
</style>

<!-- CKEditor JS -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
$(document).ready(function() {
    // Initialize CKEditor
    let editor;
    ClassicEditor
        .create(document.querySelector('#content'), {
            toolbar: {
                items: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'underline',
                    'strikethrough',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'outdent',
                    'indent',
                    '|',
                    'blockQuote',
                    'insertTable',
                    'link',
                    '|',
                    'undo',
                    'redo'
                ]
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            language: 'en'
        })
        .then(newEditor => {
            editor = newEditor;
            console.log('CKEditor initialized successfully');
        })
        .catch(error => {
            console.error('CKEditor initialization failed:', error);
        });

    // Auto-generate slug from title
    $('#title').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#slug').val(slug);
    });

    // Image preview
    $('#featured_image').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
                $('#imagePreviewContainer').css('border-color', 'var(--forest-green)');
            };
            reader.readAsDataURL(file);
        }
    });

    // Tags functionality
    let selectedTags = [];

    // Initialize selected tags from old values
    <?php if (old('tags')): ?>
        <?php $oldTags = old('tags'); if (!is_array($oldTags)) { $oldTags = explode(',', $oldTags); } ?>
        <?php foreach ($oldTags as $tagId): ?>
            <?php $tagId = trim($tagId); if ($tagId !== ''): ?>
                selectedTags.push(<?= (int) $tagId ?>);
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    function updateTagContainer() {
        const container = $('#tagContainer');
        const hiddenContainer = $('#selectedTagsContainer');
        container.empty();
        hiddenContainer.empty();
        selectedTags.forEach(function(tagId) {
            const tagName = $('#tagSelect option[value="' + tagId + '"]').text();
            if (tagName) {
                container.append(
                    '<span class="tag-item">' + tagName + 
                    '<span class="remove-tag" data-id="' + tagId + '">&times;</span></span>'
                );
                hiddenContainer.append(
                    '<input type="hidden" name="tags[]" value="' + tagId + '">'
                );
            }
        });
    }

    $('#tagSelect').on('change', function() {
        const tagId = parseInt($(this).val());
        if (tagId && !selectedTags.includes(tagId)) {
            selectedTags.push(tagId);
            updateTagContainer();
        }
        $(this).val('');
    });

    $(document).on('click', '.remove-tag', function() {
        const tagId = parseInt($(this).data('id'));
        selectedTags = selectedTags.filter(id => id !== tagId);
        updateTagContainer();
    });

    updateTagContainer();

    // Before form submit, update the textarea with CKEditor content
    $('#postForm').on('submit', function(e) {
        // Get CKEditor content and update textarea
        if (editor) {
            const data = editor.getData();
            $('#content').val(data);
            console.log('CKEditor content saved to textarea');
        }
        
        // Check if content is empty
        const contentVal = $('#content').val().trim();
        if (!contentVal || contentVal === '<p>&nbsp;</p>' || contentVal === '<p><br></p>' || contentVal === '<p>​</p>') {
            e.preventDefault();
            toastr.error('Please enter post content.');
            // Focus on CKEditor
            if (editor) {
                editor.editing.view.focus();
            }
            return false;
        }
        
        // Show loading state
        $('#submitBtn').prop('disabled', true).html('<i class="bi bi-spinner bi-spin me-1"></i>Saving...');
        
        return true;
    });
});
</script>
<?= $this->endSection() ?>