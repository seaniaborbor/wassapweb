<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;
    protected $session;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->session = session();
    }

    /**
     * List all categories
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Categories',
            'meta_description' => 'Manage blog categories',
            'categories' => $this->categoryModel->getCategoriesWithParent(),
            'total_categories' => $this->categoryModel->countAll(),
        ];

        return $this->renderAdminView('admin/categories/index', $data);
    }

    /**
     * Create new category form
     */
    public function create()
    {
        $data = [
            'title' => 'Create New Category',
            'meta_description' => 'Create a new blog category',
            'categories' => $this->categoryModel->getActiveCategories(),
        ];

        return $this->renderAdminView('admin/categories/create', $data);
    }

    /**
     * Store new category
     */
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'slug' => 'permit_empty|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'parent_id' => 'permit_empty|is_natural',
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
                $slug = $this->categoryModel->generateSlug($this->request->getPost('name'));
            }

            $categoryData = [
                'name' => $this->request->getPost('name'),
                'slug' => $slug,
                'description' => $this->request->getPost('description'),
                'parent_id' => $this->request->getPost('parent_id') ?: null,
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->categoryModel->insert($categoryData)) {
                throw new \Exception('Failed to create category.');
            }

            return redirect()->to('/admin/categories')
                ->with('success', 'Category created successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Category creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create category. Please try again.');
        }
    }

    /**
     * Edit category form
     */
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Category not found.');
        }

        $data = [
            'title' => 'Edit Category',
            'meta_description' => 'Edit blog category',
            'category' => $category,
            'categories' => $this->categoryModel->getActiveCategories(),
        ];

        return $this->renderAdminView('admin/categories/edit', $data);
    }

    /**
     * Update category
     */
    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Category not found.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'slug' => "permit_empty|min_length[2]|max_length[100]|is_unique[categories.slug,id,{$id}]",
            'description' => 'permit_empty|max_length[500]',
            'parent_id' => 'permit_empty|is_natural',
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
                $slug = $this->categoryModel->generateSlug($this->request->getPost('name'));
            }

            $categoryData = [
                'name' => $this->request->getPost('name'),
                'slug' => $slug,
                'description' => $this->request->getPost('description'),
                'parent_id' => $this->request->getPost('parent_id') ?: null,
                'status' => $this->request->getPost('status'),
            ];

            // Prevent category from being its own parent
            if ($categoryData['parent_id'] == $id) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Cannot set a category as its own parent.');
            }

            if (!$this->categoryModel->update($id, $categoryData)) {
                throw new \Exception('Failed to update category.');
            }

            return redirect()->to('/admin/categories')
                ->with('success', 'Category updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Category update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update category. Please try again.');
        }
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Category not found.',
            ]);
        }

        // Check if category has posts
        $postModel = model('App\Models\PostModel');
        $postCount = $postModel->where('category_id', $id)->countAllResults();

        if ($postCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete category. There are ' . $postCount . ' posts in this category.',
            ]);
        }

        try {
            // Delete category (soft delete)
            if (!$this->categoryModel->delete($id)) {
                throw new \Exception('Failed to delete category.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Category deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Category deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete category.',
            ]);
        }
    }

    /**
     * Get categories for select dropdown (AJAX)
     */
    public function getOptions()
    {
        $categories = $this->categoryModel->getActiveCategories();
        
        $options = [];
        foreach ($categories as $category) {
            $options[] = [
                'id' => $category['id'],
                'name' => $category['name'],
            ];
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $options,
        ]);
    }

    /**
     * Toggle category status
     */
    public function toggleStatus($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Category not found.',
            ]);
        }

        $newStatus = $category['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->categoryModel->update($id, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update status.',
            ]);
        }
    }

    /**
     * Export categories to CSV
     */
    public function export()
    {
        $categories = $this->categoryModel->findAll();
        
        if (empty($categories)) {
            return redirect()->back()
                ->with('error', 'No categories found to export.');
        }

        $csv = "ID,Name,Slug,Description,Parent ID,Status,Created At\n";
        
        foreach ($categories as $category) {
            $csv .= sprintf(
                '%d,"%s","%s","%s",%d,"%s","%s"' . "\n",
                $category['id'],
                str_replace('"', '""', $category['name']),
                $category['slug'],
                str_replace('"', '""', $category['description'] ?? ''),
                $category['parent_id'] ?? 0,
                $category['status'],
                $category['created_at']
            );
        }
        
        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="categories_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Get category statistics for dashboard
     */
    public function getStats()
    {
        $total = $this->categoryModel->countAll();
        $active = $this->categoryModel->where('status', 'active')->countAllResults();
        $inactive = $this->categoryModel->where('status', 'inactive')->countAllResults();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'total' => $total,
                'active' => $active,
                'inactive' => $inactive,
            ]
        ]);
    }
}