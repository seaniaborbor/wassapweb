<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagModel;

class Tags extends BaseController
{
    protected $tagModel;
    protected $session;

    public function __construct()
    {
        $this->tagModel = new TagModel();
        $this->session = session();
    }

    /**
     * List all tags
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Tags',
            'meta_description' => 'Manage blog tags',
            'tags' => $this->tagModel->paginate(20),
            'pager' => $this->tagModel->pager,
            'total_tags' => $this->tagModel->countAll(),
        ];

        return $this->renderAdminView('admin/tags/index', $data);
    }

    /**
     * Create new tag form
     */
    public function create()
    {
        $data = [
            'title' => 'Create New Tag',
            'meta_description' => 'Create a new blog tag',
        ];

        return $this->renderAdminView('admin/tags/create', $data);
    }

    /**
     * Store new tag
     */
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'slug' => 'permit_empty|min_length[2]|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Generate slug if not provided
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->tagModel->generateSlug($this->request->getPost('name'));
            }

            $tagData = [
                'name' => $this->request->getPost('name'),
                'slug' => $slug,
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->tagModel->insert($tagData)) {
                throw new \Exception('Failed to create tag.');
            }

            return redirect()->to('/admin/tags')
                ->with('success', 'Tag created successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Tag creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create tag. Please try again.');
        }
    }

    /**
     * Edit tag form
     */
    public function edit($id)
    {
        $tag = $this->tagModel->find($id);
        
        if (!$tag) {
            return redirect()->to('/admin/tags')
                ->with('error', 'Tag not found.');
        }

        $data = [
            'title' => 'Edit Tag',
            'meta_description' => 'Edit blog tag',
            'tag' => $tag,
        ];

        return $this->renderAdminView('admin/tags/edit', $data);
    }

    /**
     * Update tag
     */
    public function update($id)
    {
        $tag = $this->tagModel->find($id);
        
        if (!$tag) {
            return redirect()->to('/admin/tags')
                ->with('error', 'Tag not found.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Generate slug if not provided
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->tagModel->generateSlug($this->request->getPost('name'));
            }

            $tagData = [
                'name' => $this->request->getPost('name'),
                'slug' => $slug.'-'.rand(1000, 9999), // Append random number to ensure uniqueness
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->tagModel->update($id, $tagData)) {
                throw new \Exception('Failed to update tag.');
            }

            return redirect()->to('/admin/tags')
                ->with('success', 'Tag updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Tag update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update tag. Please try again.');
        }
    }

    /**
     * Delete tag
     */
    public function delete($id)
    {
        $tag = $this->tagModel->find($id);
        
        if (!$tag) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tag not found.',
            ]);
        }

        try {
            // Delete tag (soft delete)
            if (!$this->tagModel->delete($id)) {
                throw new \Exception('Failed to delete tag.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Tag deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Tag deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete tag.',
            ]);
        }
    }

    /**
     * Get tags for select2 (AJAX)
     */
    public function search()
    {
        $query = $this->request->getGet('q');
        
        if (!$query) {
            return $this->response->setJSON([]);
        }

        $tags = $this->tagModel->like('name', $query)
            ->where('status', 'active')
            ->limit(10)
            ->findAll();

        $result = [];
        foreach ($tags as $tag) {
            $result[] = [
                'id' => $tag['id'],
                'text' => $tag['name'],
            ];
        }

        return $this->response->setJSON($result);
    }
}