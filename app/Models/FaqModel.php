<?php

namespace App\Models;

use CodeIgniter\Model;

class FaqModel extends Model
{
    protected $table = 'faqs';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'question',
        'answer',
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
        'question' => 'required|min_length[5]|max_length[255]',
        'answer' => 'required|min_length[10]',
        'category' => 'permit_empty|max_length[100]',
        'order' => 'permit_empty|integer',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'question' => [
            'required' => 'FAQ question is required.',
            'min_length' => 'Question must be at least 5 characters long.',
        ],
        'answer' => [
            'required' => 'FAQ answer is required.',
            'min_length' => 'Answer must be at least 10 characters long.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active FAQs
     */
    public function getActiveFaqs($category = null)
    {
        $builder = $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->orderBy('created_at', 'ASC');
        
        if ($category) {
            $builder->where('category', $category);
        }
        
        return $builder->findAll();
    }

    /**
     * Get FAQs by category
     */
    public function getFaqsByCategory($category, $limit = null)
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
     * Get FAQ statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('status', 'active')->countAllResults();
        $inactive = $this->where('status', 'inactive')->countAllResults();
        $categories = $this->getCategories();
        
        // Get FAQs by category
        $categoryStats = [];
        foreach ($categories as $cat) {
            $count = $this->where('category', $cat['category'])
                ->where('status', 'active')
                ->countAllResults();
            $categoryStats[] = [
                'category' => $cat['category'],
                'count' => $count,
            ];
        }
        
        // Get recent FAQs
        $recent = $this->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'categories' => $categoryStats,
            'recent' => $recent,
        ];
    }

    /**
     * Search FAQs
     */
    public function searchFaqs($keyword, $limit = 20)
    {
        return $this->like('question', $keyword)
            ->orLike('answer', $keyword)
            ->orLike('category', $keyword)
            ->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Reorder FAQs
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
                throw new \Exception('Failed to reorder FAQs.');
            }

            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'FAQ reorder failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Export FAQs to CSV
     */
    public function exportToCSV($category = null)
    {
        $builder = $this->select('question, answer, category, status, order, created_at');
        
        if ($category) {
            $builder->where('category', $category);
        }
        
        $faqs = $builder->orderBy('order', 'ASC')->findAll();
        
        if (empty($faqs)) {
            return null;
        }
        
        $csv = "Question,Answer,Category,Status,Order,Date\n";
        
        foreach ($faqs as $faq) {
            $csv .= sprintf(
                '"%s","%s","%s","%s",%d,"%s"' . "\n",
                str_replace('"', '""', $faq['question']),
                str_replace('"', '""', $faq['answer']),
                $faq['category'] ?? '',
                ucfirst($faq['status']),
                $faq['order'] ?? 0,
                date('Y-m-d H:i', strtotime($faq['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get FAQs for API
     */
    public function getFaqsForAPI($limit = 100, $offset = 0, $category = null)
    {
        $builder = $this->select('id, question, answer, category, order')
            ->where('status', 'active')
            ->orderBy('order', 'ASC');
        
        if ($category) {
            $builder->where('category', $category);
        }
        
        return $builder->limit($limit, $offset)->findAll();
    }

    /**
     * Get popular FAQs (most viewed - if you have a views field)
     */
    public function getPopularFaqs($limit = 5)
    {
        // If you have a views field, use it
        // Otherwise, return recent FAQs
        return $this->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get FAQs by date range
     */
    public function getFaqsByDateRange($startDate, $endDate)
    {
        return $this->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->findAll();
    }

    /**
     * Check if category exists
     */
    public function categoryExists($category)
    {
        return $this->where('category', $category)->countAllResults() > 0;
    }

    /**
     * Get category count
     */
    public function getCategoryCount($category)
    {
        return $this->where('category', $category)
            ->where('status', 'active')
            ->countAllResults();
    }
}