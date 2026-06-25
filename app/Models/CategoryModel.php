<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'slug',
        'description',
        'parent_id',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'slug' => 'required|min_length[2]|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'parent_id' => 'permit_empty|is_natural',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'slug' => [
            'is_unique' => 'This slug already exists. Please use a different one.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get categories with parent name
     */
    public function getCategoriesWithParent()
    {
        return $this->select('categories.*, parent.name as parent_name')
            ->join('categories as parent', 'parent.id = categories.parent_id', 'left')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    /**
     * Get active categories
     */
    public function getActiveCategories()
    {
        return $this->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get category tree
     */
    public function getCategoryTree($parentId = 0, $level = 0)
    {
        $categories = $this->where('parent_id', $parentId)
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->findAll();

        $tree = [];
        foreach ($categories as $category) {
            $category['level'] = $level;
            $category['children'] = $this->getCategoryTree($category['id'], $level + 1);
            $tree[] = $category;
        }

        return $tree;
    }

    /**
     * Get category by slug
     */
    public function getCategoryBySlug($slug)
    {
        return $this->where('slug', $slug)->where('status', 'active')->first();
    }

    /**
     * Generate slug
     */
    public function generateSlug($name)
    {
        $slug = url_title($name, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while ($this->where('slug', $slug)->countAllResults() > 0) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get post count for category
     */
    public function getPostCount($categoryId)
    {
        $postModel = model('App\Models\PostModel');
        return $postModel->where('category_id', $categoryId)
            ->where('status', 'published')
            ->countAllResults();
    }

    /**
     * Get categories with post counts
     */
    public function getCategoriesWithPostCounts()
    {
        $categories = $this->findAll();
        $postModel = model('App\Models\PostModel');

        foreach ($categories as &$category) {
            $category['post_count'] = $postModel->where('category_id', $category['id'])
                ->where('status', 'published')
                ->countAllResults();
        }

        return $categories;
    }
}