<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\PostTagModel;

class Posts extends BaseController
{
    protected $postModel;
    protected $categoryModel;
    protected $tagModel;
    protected $postTagModel;
    protected $session;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->categoryModel = new CategoryModel();
        $this->tagModel = new TagModel();
        $this->postTagModel = new PostTagModel();
        $this->session = session();
    }

    /**
     * List all posts
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        $builder = $this->postModel->orderBy('created_at', 'DESC');

        if ($status) {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('content', $search)
                ->orLike('excerpt', $search);
        }

        $data = [
            'title' => 'Manage Posts',
            'meta_description' => 'Manage blog posts',
            'posts' => $builder->paginate($perPage),
            'pager' => $this->postModel->pager,
            'total_posts' => $this->postModel->countAll(),
            'perPage' => $perPage,
            'currentPage' => $page,
            'lastPage' => ceil($this->postModel->countAll() / $perPage),
            'statusCounts' => $this->postModel->getPostCountByStatus(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/posts/index', $data);
    }

    /**
     * Create new post form
     */
    public function create()
    {
        $data = [
            'title' => 'Create New Post',
            'meta_description' => 'Create a new blog post',
            'categories' => $this->categoryModel->getActiveCategories(),
            'tags' => $this->tagModel->getActiveTags(),
        ];

        return $this->renderAdminView('admin/posts/create', $data);
    }

    /**
     * Store new post - FIXED VERSION
     */
    public function store()
    {
        // Debug: Log all POST data
        log_message('debug', 'POST data: ' . print_r($this->request->getPost(), true));

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'slug' => 'permit_empty|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'excerpt' => 'permit_empty|max_length[500]',
            'category_id' => 'required|is_natural',
            'status' => 'required|in_list[draft,published,archived]',
            'tags' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            log_message('error', 'Validation errors: ' . print_r($this->validator->getErrors(), true));
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Start transaction
        $this->postModel->db->transStart();

        try {
            // Generate slug if not provided
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->postModel->generateSlug($this->request->getPost('title'));
            }

            // Prepare post data
            $postData = [
                'title' => $this->request->getPost('title'),
                'slug' => $slug,
                'content' => $this->request->getPost('content'),
                'excerpt' => $this->request->getPost('excerpt'),
                'category_id' => (int) $this->request->getPost('category_id'),
                'author_id' => (int) $this->session->get('userId'),
                'status' => $this->request->getPost('status'),
                'meta_title' => $this->request->getPost('meta_title') ?? $this->request->getPost('title'),
                'meta_description' => $this->request->getPost('meta_description'),
                'meta_keywords' => $this->request->getPost('meta_keywords'),
            ];

            // Set published_at if status is published
            if ($postData['status'] === 'published') {
                $postData['published_at'] = date('Y-m-d H:i:s');
            }

            // Handle featured image
            $featuredImage = $this->handleFeaturedImage();
            if ($featuredImage) {
                $postData['featured_image'] = $featuredImage;
            }

            // Insert post
            $postId = $this->postModel->insert($postData);

            if (!$postId) {
                $errors = $this->postModel->errors();
                log_message('error', 'Model insert failed. Errors: ' . print_r($errors, true));
                throw new \Exception('Failed to create post: ' . print_r($errors, true));
            }

            // Handle tags
            $tagIds = $this->normalizeTagIds($this->request->getPost('tags'));
            if (!empty($tagIds)) {
                $this->tagModel->syncPostTags($postId, $tagIds);
            }

            // Complete transaction
            $this->postModel->db->transComplete();

            if ($this->postModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/posts')
                ->with('success', 'Post created successfully.');

        } catch (\Exception $e) {
            $this->postModel->db->transRollback();
            log_message('error', 'Post creation exception: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create post: ' . $e->getMessage());
        }
    }

    /**
     * Edit post form
     */
    public function edit($id)
    {
        $post = $this->postModel->find($id);
        
        if (!$post) {
            return redirect()->to('/admin/posts')
                ->with('error', 'Post not found.');
        }

        $data = [
            'title' => 'Edit Post',
            'meta_description' => 'Edit blog post',
            'post' => $post,
            'categories' => $this->categoryModel->getActiveCategories(),
            'tags' => $this->tagModel->getActiveTags(),
            'postTags' => $this->tagModel->getTagsForPost($id),
            'postTagIds' => array_column($this->tagModel->getTagsForPost($id), 'id'),
        ];

        return $this->renderAdminView('admin/posts/edit', $data);
    }

    /**
     * Update post
     */
    public function update($id)
    {
        $post = $this->postModel->find($id);
        
        if (!$post) {
            return redirect()->to('/admin/posts')
                ->with('error', 'Post not found.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'slug' => "permit_empty|min_length[3]|max_length[255]|is_unique[posts.slug,id,{$id}]",
            'content' => 'required|min_length[10]',
            'excerpt' => 'permit_empty|max_length[500]',
            'category_id' => 'required|is_natural',
            'status' => 'required|in_list[draft,published,archived]',
            'tags' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->postModel->db->transStart();

        try {
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->postModel->generateSlug($this->request->getPost('title'));
            }

            $postData = [
                'title' => $this->request->getPost('title'),
                'slug' => $slug,
                'content' => $this->request->getPost('content'),
                'excerpt' => $this->request->getPost('excerpt'),
                'category_id' => (int) $this->request->getPost('category_id'),
                'status' => $this->request->getPost('status'),
                'meta_title' => $this->request->getPost('meta_title') ?? $this->request->getPost('title'),
                'meta_description' => $this->request->getPost('meta_description'),
                'meta_keywords' => $this->request->getPost('meta_keywords'),
            ];

            if ($postData['status'] === 'published' && $post['status'] !== 'published') {
                $postData['published_at'] = date('Y-m-d H:i:s');
            }

            $featuredImage = $this->handleFeaturedImage($post['featured_image']);
            if ($featuredImage) {
                $postData['featured_image'] = $featuredImage;
            }

            if (!$this->postModel->update($id, $postData)) {
                throw new \Exception('Failed to update post.');
            }

            $tagIds = $this->normalizeTagIds($this->request->getPost('tags'));
            $this->tagModel->syncPostTags($id, $tagIds);

            $this->postModel->db->transComplete();

            if ($this->postModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/posts')
                ->with('success', 'Post updated successfully.');

        } catch (\Exception $e) {
            $this->postModel->db->transRollback();
            log_message('error', 'Post update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update post. Please try again.');
        }
    }

    /**
     * Delete post
     */
    public function delete($id)
    {
        $post = $this->postModel->find($id);
        
        if (!$post) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Post not found.',
            ]);
        }

        try {
            if (!$this->postModel->delete($id)) {
                throw new \Exception('Failed to delete post.');
            }

            $this->postTagModel->where('post_id', $id)->delete();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Post deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Post deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete post.',
            ]);
        }
    }

    /**
     * Remove featured image
     */
    public function removeImage($id)
    {
        $post = $this->postModel->find($id);
        
        if (!$post) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Post not found.',
            ]);
        }

        try {
            if ($post['featured_image'] && file_exists(WRITEPATH . '../public/' . $post['featured_image'])) {
                unlink(WRITEPATH . '../public/' . $post['featured_image']);
            }

            $this->postModel->update($id, ['featured_image' => null]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image removed successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Image removal failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove image.',
            ]);
        }
    }

    /**
     * Handle featured image upload
     */
    private function handleFeaturedImage($oldImage = null)
    {
        $file = $this->request->getFile('featured_image');
        
        if (!$file || !$file->isValid()) {
            return $oldImage;
        }

        $maxSize = 5 * 1024 * 1024;
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $oldImage;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $oldImage;
        }

        try {
            $newName = 'post_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/posts/';

            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            if ($oldImage && file_exists(WRITEPATH . '../public/' . $oldImage)) {
                unlink(WRITEPATH . '../public/' . $oldImage);
            }

            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Featured image upload failed: ' . $e->getMessage());
            return $oldImage;
        }
    }

    /**
     * Normalize tags submitted as array or comma-separated string.
     */
    private function normalizeTagIds($tagInput)
    {
        if (is_array($tagInput)) {
            return array_values(array_filter(array_map('intval', $tagInput), function ($id) {
                return $id > 0;
            }));
        }

        if (is_string($tagInput)) {
            $tagIds = array_filter(array_map('trim', explode(',', $tagInput)));
            return array_values(array_filter(array_map('intval', $tagIds), function ($id) {
                return $id > 0;
            }));
        }

        return [];
    }
}