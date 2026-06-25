<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsletterModel extends Model
{
    protected $table = 'newsletters';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'email',
        'name',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'email' => 'required|valid_email|max_length[255]|is_unique[newsletters.email,id,{id}]',
        'name' => 'permit_empty|max_length[255]',
        'status' => 'required|in_list[active,unsubscribed]',
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already subscribed.',
            'valid_email' => 'Please enter a valid email address.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active subscribers
     */
    public function getActiveSubscribers($limit = null, $offset = 0)
    {
        $builder = $this->where('status', 'active')
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get subscriber by email
     */
    public function getSubscriberByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Subscribe email
     */
    public function subscribe($email, $name = null)
    {
        // Check if already exists
        $existing = $this->where('email', $email)->first();
        
        if ($existing) {
            // If unsubscribed, reactivate
            if ($existing['status'] === 'unsubscribed') {
                return $this->update($existing['id'], [
                    'status' => 'active',
                    'name' => $name ?? $existing['name'],
                ]);
            }
            return false; // Already active
        }
        
        // New subscription
        return $this->insert([
            'email' => $email,
            'name' => $name,
            'status' => 'active',
        ]);
    }

    /**
     * Unsubscribe email
     */
    public function unsubscribe($email)
    {
        $subscriber = $this->where('email', $email)->first();
        
        if (!$subscriber) {
            return false;
        }
        
        return $this->update($subscriber['id'], ['status' => 'unsubscribed']);
    }

    /**
     * Get subscriber count
     */
    public function getSubscriberCount()
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Get subscriber statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('status', 'active')->countAllResults();
        $unsubscribed = $this->where('status', 'unsubscribed')->countAllResults();
        
        // Get recent subscriptions
        $recent = $this->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        // Get daily subscriptions for last 7 days
        $daily = $this->getDailySubscriptions();
        
        return [
            'total' => $total,
            'active' => $active,
            'unsubscribed' => $unsubscribed,
            'recent' => $recent,
            'daily' => $daily,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get daily subscriptions
     */
    public function getDailySubscriptions($days = 7)
    {
        $builder = $this->db->table('newsletters');
        $builder->select("DATE(created_at) as date, COUNT(*) as count")
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->groupBy('date')
            ->orderBy('date', 'ASC');
        
        $results = $builder->get()->getResultArray();
        
        // Fill in missing dates
        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $found = false;
            
            foreach ($results as $result) {
                if ($result['date'] === $date) {
                    $data[] = [
                        'date' => $date,
                        'count' => (int)$result['count'],
                    ];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $data[] = [
                    'date' => $date,
                    'count' => 0,
                ];
            }
        }
        
        return $data;
    }

    /**
     * Export subscribers to CSV
     */
    public function exportToCSV($status = null)
    {
        $builder = $this->select('email, name, status, created_at');
        
        if ($status) {
            $builder->where('status', $status);
        }
        
        $subscribers = $builder->orderBy('created_at', 'DESC')->findAll();
        
        if (empty($subscribers)) {
            return null;
        }
        
        $csv = "Email,Name,Status,Subscribed Date\n";
        
        foreach ($subscribers as $subscriber) {
            $csv .= sprintf(
                '"%s","%s","%s","%s"' . "\n",
                $subscriber['email'],
                str_replace('"', '""', $subscriber['name'] ?? ''),
                ucfirst($subscriber['status']),
                date('Y-m-d H:i', strtotime($subscriber['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get subscribers for email blast
     */
    public function getSubscribersForBlast($limit = 100, $offset = 0)
    {
        return $this->select('email, name')
            ->where('status', 'active')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Search subscribers
     */
    public function searchSubscribers($keyword, $limit = 20)
    {
        return $this->like('email', $keyword)
            ->orLike('name', $keyword)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Bulk import subscribers
     */
    public function bulkImport($subscribers)
    {
        $imported = 0;
        $failed = 0;
        $errors = [];
        
        foreach ($subscribers as $subscriber) {
            $email = trim($subscriber['email'] ?? '');
            $name = trim($subscriber['name'] ?? '');
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $failed++;
                $errors[] = "Invalid email: {$email}";
                continue;
            }
            
            // Check if exists
            $existing = $this->where('email', $email)->first();
            
            if ($existing) {
                if ($existing['status'] === 'unsubscribed') {
                    $this->update($existing['id'], [
                        'status' => 'active',
                        'name' => $name ?: $existing['name'],
                    ]);
                    $imported++;
                } else {
                    $failed++;
                    $errors[] = "Email already subscribed: {$email}";
                }
            } else {
                $this->insert([
                    'email' => $email,
                    'name' => $name,
                    'status' => 'active',
                ]);
                $imported++;
            }
        }
        
        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }

    /**
     * Get subscribers by date range
     */
    public function getSubscribersByDateRange($startDate, $endDate)
    {
        return $this->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}