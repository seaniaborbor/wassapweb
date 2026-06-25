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
        position: relative;
    }
    .image-preview img {
        max-height: 180px;
        max-width: 100%;
    }
    .image-preview .remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--burgundy);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        display: none;
        font-size: 1.2rem;
        line-height: 1;
    }
    .image-preview.has-image .remove-image {
        display: block;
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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-pencil-square me-2"></i>Edit Post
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

<form action="<?= base_url('admin/posts/update/' . $post['id']) ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">
    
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
                               value="<?= old('title', $post['title']) ?>"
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
                               value="<?= old('slug', $post['slug']) ?>"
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
                        <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" 
                                  id="content" 
                                  name="content" 
                                  rows="12"
                                  placeholder="Write your post content here..."
                                  required><?= old('content', $post['content']) ?></textarea>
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
                                  placeholder="Brief summary of the post"><?= old('excerpt', $post['excerpt']) ?></textarea>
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
                                   value="<?= old('meta_title', $post['meta_title']) ?>"
                                   placeholder="SEO Title">
                            <small class="text-muted">Recommended: 50-60 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label fw-semibold">Meta Description</label>
                            <textarea class="form-control" 
                                      id="meta_description" 
                                      name="meta_description" 
                                      rows="2"
                                      placeholder="SEO Description"><?= old('meta_description', $post['meta_description']) ?></textarea>
                            <small class="text-muted">Recommended: 150-160 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="meta_keywords" 
                                   name="meta_keywords" 
                                   value="<?= old('meta_keywords', $post['meta_keywords']) ?>"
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
                    <div class="image-preview <?= $post['featured_image'] ? 'has-image' : '' ?>" id="imagePreviewContainer">
                        <?php if ($post['featured_image']): ?>
                            <img id="imagePreview" src="<?= base_url($post['featured_image']) ?>" alt="Preview">
                            <button type="button" class="remove-image" id="removeImageBtn">&times;</button>
                        <?php else: ?>
                            <img id="imagePreview" src="<?= base_url('assets/images/default-image.png') ?>" alt="Preview">
                        <?php endif; ?>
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
                    <?php if ($post['featured_image']): ?>
                        <div class="mt-2">
                            <small class="text-muted">Current image: <?= basename($post['featured_image']) ?></small>
                        </div>
                    <?php endif; ?>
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
                            <option value="<?= $category['id'] ?>" <?= old('category_id', $post['category_id']) == $category['id'] ? 'selected' : '' ?>>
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
                        <?php if (!empty($postTagIds)): ?>
                            <?php foreach ($postTagIds as $tagId): ?>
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
                        <option value="draft" <?= old('status', $post['status']) === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= old('status', $post['status']) === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="archived" <?= old('status', $post['status']) === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <div class="invalid-feedback"><?= $errors['status'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-save me-1"></i>Update Post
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
<script>
$(document).ready(function() {
    // Auto-generate slug from title
    $('#title').on('keyup', function() {
        const title = $(this).val();
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        if ($('#slug').val() === '' || $('#slug').data('auto') === true) {
            $('#slug').val(slug);
            $('#slug').data('auto', true);
        }
    });

    // Image preview
    $('#featured_image').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
                $('#imagePreviewContainer').addClass('has-image');
                $('#imagePreviewContainer').css('border-color', 'var(--forest-green)');
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image
    $('#removeImageBtn').on('click', function() {
        if (confirm('Are you sure you want to remove this image?')) {
            $.ajax({
                url: '<?= base_url('admin/posts/removeImage/' . $post['id']) ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#imagePreview').attr('src', '<?= base_url('assets/images/default-image.png') ?>');
                        $('#imagePreviewContainer').removeClass('has-image');
                        $('#imagePreviewContainer').css('border-color', '#d8cdbd');
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    toastr.error('Failed to remove image.');
                }
            });
        }
    });

    // Tags functionality
    let selectedTags = [];

    // Initialize selected tags from existing values
    <?php if (!empty($postTagIds)): ?>
        <?php foreach ($postTagIds as $tagId): ?>
            selectedTags.push(<?= $tagId ?>);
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
});
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
// Initialize CKEditor for post content when available
document.addEventListener('DOMContentLoaded', function() {
    const contentEl = document.querySelector('#content');
    if (contentEl) {
        ClassicEditor.create(contentEl).catch(err => console.error(err));
    }
});
</script>
<?= $this->endSection() ?>