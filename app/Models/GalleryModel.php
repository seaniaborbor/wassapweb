<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table = 'gallery';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'title',
        'description',
        'image',
        'category',
        'order',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'title' => 'required|min_length[2]|max_length[255]',
        'description' => 'permit_empty|max_length[500]',
        'category' => 'permit_empty|max_length[100]',
        'order' => 'permit_empty|integer',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'title' => [
            'required' => 'Please enter a title for the image.',
            'min_length' => 'Title must be at least 2 characters long.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active gallery items
     */
    public function getActiveItems($limit = null, $offset = 0)
    {
        $builder = $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get gallery items by category
     */
    public function getItemsByCategory($category, $limit = null)
    {
        $builder = $this->where('status', 'active')
            ->where('category', $category)
            ->orderBy('order', 'ASC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        return $this->select('category')
            ->distinct()
            ->where('status', 'active')
            ->where('category !=', '')
            ->orderBy('category', 'ASC')
            ->findAll();
    }

    /**
     * Get next order number
     */
    public function getNextOrder()
    {
        $result = $this->selectMax('order')->first();
        return ($result['order'] ?? 0) + 1;
    }

    /**
     * Get random gallery items
     */
    public function getRandomItems($limit = 6)
    {
        return $this->where('status', 'active')
            ->orderBy('RAND()')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get recent gallery items
     */
    public function getRecentItems($limit = 6)
    {
        return $this->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Count active items
     */
    public function countActive()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Count items by category
     */
    public function countByCategory($category)
    {
        return $this->where('status', 'active')
            ->where('category', $category)
            ->countAllResults();
    }
}