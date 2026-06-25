<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'category_id',
        'author_id',
        'status',
        'views',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
        'excerpt' => 'permit_empty|max_length[500]',
        'content' => 'required',
        'category_id' => 'required|is_natural',
        'author_id' => 'required|is_natural',
        'status' => 'required|in_list[draft,published,archived]',
        'published_at' => 'permit_empty|valid_date',
    ];
    
    protected $validationMessages = [
        'slug' => [
            'is_unique' => 'This slug already exists. Please use a different one.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get posts with author and category
     */
    public function getPostsWithDetails($limit = null, $offset = 0, $status = null)
    {
        $builder = $this->db->table('posts');
        $builder->select('posts.*, 
                         CONCAT(users.first_name, " ", users.last_name) as author_name,
                         categories.name as category_name,
                         categories.slug as category_slug,
                         COUNT(DISTINCT post_tags.tag_id) as tag_count')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->join('post_tags', 'post_tags.post_id = posts.id', 'left')
            ->where('posts.deleted_at', null);

        if ($status) {
            $builder->where('posts.status', $status);
        }

        $builder->groupBy('posts.id')
            ->orderBy('posts.created_at', 'DESC');

        if ($limit) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Get post by slug
     */
    public function getPostBySlug($slug)
    {
        $builder = $this->db->table('posts');
        $builder->select('posts.*, 
                         CONCAT(users.first_name, " ", users.last_name) as author_name,
                         users.email as author_email,
                         categories.name as category_name,
                         categories.slug as category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.slug', $slug)
            ->where('posts.status', 'published')
            ->where('posts.deleted_at', null);

        return $builder->get()->getRowArray();
    }

    /**
     * Get published posts
     */
    public function getPublishedPosts($limit = null, $offset = 0)
    {
        return $this->getPostsWithDetails($limit, $offset, 'published');
    }

    /**
     * Get recent posts
     */
    public function getRecentPosts($limit = 5)
    {
        return $this->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get related posts
     */
    public function getRelatedPosts($postId, $categoryId, $limit = 3)
    {
        return $this->where('category_id', $categoryId)
            ->where('id !=', $postId)
            ->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Increment view count
     */
    public function incrementViews($postId)
    {
        return $this->set('views', 'views + 1', false)
            ->where('id', $postId)
            ->update();
    }

    /**
     * Search posts
     */
    public function searchPosts($keyword, $limit = 20)
    {
        return $this->like('title', $keyword)
            ->orLike('content', $keyword)
            ->orLike('excerpt', $keyword)
            ->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get posts by category
     */
    public function getPostsByCategory($categoryId, $limit = null, $offset = 0)
    {
        return $this->where('category_id', $categoryId)
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get posts by tag
     */
    public function getPostsByTag($tagId, $limit = null, $offset = 0)
    {
        $builder = $this->db->table('posts');
        $builder->select('posts.*')
            ->join('post_tags', 'post_tags.post_id = posts.id')
            ->where('post_tags.tag_id', $tagId)
            ->where('posts.status', 'published')
            ->where('posts.deleted_at', null)
            ->orderBy('posts.published_at', 'DESC')
            ->limit($limit, $offset);

        return $builder->get()->getResultArray();
    }

    /**
     * Get archive months
     */
    public function getArchiveMonths()
    {
        $builder = $this->db->table('posts');
        $builder->select("DATE_FORMAT(published_at, '%Y-%m') as month_year, 
                         DATE_FORMAT(published_at, '%M %Y') as month_year_formatted, 
                         COUNT(*) as post_count")
            ->where('status', 'published')
            ->where('deleted_at', null)
            ->groupBy('month_year')
            ->orderBy('month_year', 'DESC');

        return $builder->get()->getResultArray();
    }

    /**
     * Get posts by archive month
     */
    public function getPostsByArchiveMonth($year, $month, $limit = null, $offset = 0)
    {
        return $this->where('status', 'published')
            ->where('YEAR(published_at)', $year)
            ->where('MONTH(published_at)', $month)
            ->orderBy('published_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get post count by status
     */
    public function getPostCountByStatus()
    {
        $builder = $this->db->table('posts');
        $builder->select('status, COUNT(*) as count')
            ->groupBy('status');

        $results = $builder->get()->getResultArray();
        $counts = [];

        foreach ($results as $result) {
            $counts[$result['status']] = $result['count'];
        }

        return $counts;
    }

    /**
     * Generate slug
     */
    public function generateSlug($title)
    {
        $slug = url_title($title, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while ($this->where('slug', $slug)->countAllResults() > 0) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get total published posts count
     */
    public function getTotalPublishedPosts()
    {
        return $this->where('status', 'published')
            ->where('deleted_at', null)
            ->countAllResults();
    }
}