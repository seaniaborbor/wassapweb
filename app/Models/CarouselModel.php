<?php

namespace App\Models;

use CodeIgniter\Model;

class CarouselModel extends Model
{
    protected $table = 'carousel';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'title',
        'subtitle',
        'description',
        'image',
        'button_text',
        'button_link',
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
        'subtitle' => 'permit_empty|max_length[255]',
        'description' => 'permit_empty|max_length[500]',
        'button_text' => 'permit_empty|max_length[100]',
        'button_link' => 'permit_empty|max_length[255]',
        'order' => 'permit_empty|integer',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'title' => [
            'required' => 'Please enter a title for the slide.',
            'min_length' => 'Title must be at least 2 characters long.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active slides
     */
    public function getActiveSlides()
    {
        return $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->orderBy('created_at', 'DESC')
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
     * Get featured slides (limited)
     */
    public function getFeaturedSlides($limit = 5)
    {
        return $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Count active slides
     */
    public function countActive()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Reorder slides
     */
    public function reorder($orderData)
    {
        $this->db->transStart();

        try {
            foreach ($orderData as $id => $order) {
                $this->update($id, ['order' => $order]);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Failed to reorder slides.');
            }

            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Carousel reorder failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get slides with button info for frontend
     */
    public function getSlidesForFrontend()
    {
        $slides = $this->getActiveSlides();
        
        foreach ($slides as &$slide) {
            // Parse button link if it contains variables
            if ($slide['button_link']) {
                $slide['button_link'] = $this->parseButtonLink($slide['button_link']);
            }
        }
        
        return $slides;
    }

    /**
     * Parse button link for dynamic variables
     */
    private function parseButtonLink($link)
    {
        // Replace {base_url} with actual base URL
        $link = str_replace('{base_url}', base_url(), $link);
        
        // Replace {site_url} with site URL
        $link = str_replace('{site_url}', site_url(), $link);
        
        return $link;
    }

    /**
     * Get random slides
     */
    public function getRandomSlides($limit = 3)
    {
        return $this->where('status', 'active')
            ->orderBy('RAND()')
            ->limit($limit)
            ->findAll();
    }
}