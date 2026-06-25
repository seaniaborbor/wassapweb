<?php

namespace App\Models;

use CodeIgniter\Model;

class TagModel extends Model
{
    protected $table = 'tags';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'slug',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'slug' => 'required|min_length[2]|max_length[100]|is_unique[tags.slug,id,{id}]',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'slug' => [
            'is_unique' => 'This slug already exists. Please use a different one.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active tags
     */
    public function getActiveTags()
    {
        return $this->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get tag by slug
     */
    public function getTagBySlug($slug)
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
     * Get popular tags with post counts
     */
    public function getPopularTags($limit = 10)
    {
        $builder = $this->db->table('tags');
        $builder->select('tags.*, COUNT(post_tags.post_id) as post_count');
        $builder->join('post_tags', 'post_tags.tag_id = tags.id', 'left');
        $builder->where('tags.status', 'active');
        $builder->groupBy('tags.id');
        $builder->orderBy('post_count', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get tags for a post
     */
    public function getTagsForPost($postId)
    {
        return $this->select('tags.*')
            ->join('post_tags', 'post_tags.tag_id = tags.id')
            ->where('post_tags.post_id', $postId)
            ->where('tags.status', 'active')
            ->findAll();
    }

    /**
     * Sync tags for a post
     */
    public function syncPostTags($postId, $tagIds)
    {
        $postTagModel = model('App\Models\PostTagModel');
        
        // Remove all existing tags
        $postTagModel->where('post_id', $postId)->delete();
        
        // Add new tags
        if (!empty($tagIds)) {
            $data = [];
            foreach ($tagIds as $tagId) {
                $data[] = [
                    'post_id' => $postId,
                    'tag_id' => $tagId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
            return $postTagModel->insertBatch($data);
        }
        
        return true;
    }
}