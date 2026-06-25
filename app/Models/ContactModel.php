<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table = 'contacts';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'email' => 'required|valid_email|max_length[255]',
        'phone' => 'permit_empty|max_length[20]',
        'subject' => 'required|min_length[3]|max_length[255]',
        'message' => 'required|min_length[10]',
        'status' => 'required|in_list[unread,read,replied]',
    ];
    
    protected $validationMessages = [
        'name' => [
            'required' => 'Name is required.',
        ],
        'email' => [
            'valid_email' => 'Please enter a valid email address.',
        ],
        'subject' => [
            'required' => 'Subject is required.',
        ],
        'message' => [
            'required' => 'Message is required.',
            'min_length' => 'Message must be at least 10 characters long.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get unread messages
     */
    public function getUnreadMessages($limit = null)
    {
        $builder = $this->where('status', 'unread')
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get messages by status
     */
    public function getMessagesByStatus($status, $limit = null, $offset = 0)
    {
        $builder = $this->where('status', $status)
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get message statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $unread = $this->where('status', 'unread')->countAllResults();
        $read = $this->where('status', 'read')->countAllResults();
        $replied = $this->where('status', 'replied')->countAllResults();
        
        // Get messages by date for chart
        $daily = $this->getDailyMessages();
        
        return [
            'total' => $total,
            'unread' => $unread,
            'read' => $read,
            'replied' => $replied,
            'daily' => $daily,
            'unread_percentage' => $total > 0 ? round(($unread / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get daily messages
     */
    public function getDailyMessages($days = 7)
    {
        $builder = $this->db->table('contacts');
        $builder->select("DATE(created_at) as date, COUNT(*) as count")
            ->where('created_at >=', date('Y-m-d', strtotime("-$days days")))
            ->where('deleted_at', null)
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
     * Mark message as read
     */
    public function markAsRead($id)
    {
        return $this->update($id, ['status' => 'read']);
    }

    /**
     * Mark message as replied
     */
    public function markAsReplied($id)
    {
        return $this->update($id, ['status' => 'replied']);
    }

    /**
     * Get recent messages
     */
    public function getRecentMessages($limit = 5)
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Search messages
     */
    public function searchMessages($keyword, $limit = 20)
    {
        return $this->like('name', $keyword)
            ->orLike('email', $keyword)
            ->orLike('subject', $keyword)
            ->orLike('message', $keyword)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Export messages to CSV
     */
    public function exportToCSV($status = null)
    {
        $builder = $this->select('name, email, phone, subject, message, status, created_at');
        
        if ($status) {
            $builder->where('status', $status);
        }
        
        $messages = $builder->orderBy('created_at', 'DESC')->findAll();
        
        if (empty($messages)) {
            return null;
        }
        
        $csv = "Name,Email,Phone,Subject,Message,Status,Date\n";
        
        foreach ($messages as $message) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                str_replace('"', '""', $message['name']),
                $message['email'],
                $message['phone'] ?? '',
                str_replace('"', '""', $message['subject']),
                str_replace('"', '""', $message['message']),
                ucfirst($message['status']),
                date('Y-m-d H:i', strtotime($message['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get messages for API
     */
    public function getMessagesForAPI($limit = 100, $offset = 0)
    {
        return $this->select('id, name, email, subject, message, status, created_at')
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Count messages by status
     */
    public function countByStatus()
    {
        $builder = $this->db->table('contacts');
        $builder->select('status, COUNT(*) as count')
            ->where('deleted_at', null)
            ->groupBy('status');
        
        $results = $builder->get()->getResultArray();
        $counts = [];
        
        foreach ($results as $result) {
            $counts[$result['status']] = $result['count'];
        }
        
        return $counts;
    }

    /**
     * Get messages by date range
     */
    public function getMessagesByDateRange($startDate, $endDate)
    {
        return $this->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get unique senders
     */
    public function getUniqueSenders()
    {
        return $this->select('email, name, COUNT(*) as message_count')
            ->groupBy('email')
            ->orderBy('message_count', 'DESC')
            ->findAll();
    }

    /**
     * Auto-reply to contact message
     */
    public function sendAutoReply($id)
    {
        $message = $this->find($id);
        
        if (!$message || $message['status'] !== 'unread') {
            return false;
        }

        try {
            $emailService = \Config\Services::email();
            
            $emailService->setTo($message['email']);
            $emailService->setSubject('Thank you for contacting us');
            
            $replyMessage = view('admin/contacts/auto_reply', [
                'name' => $message['name'],
                'subject' => $message['subject'],
                'message' => $message['message'],
            ]);
            
            $emailService->setMessage($replyMessage);
            $emailService->send();
            
            // Mark as replied
            $this->markAsReplied($id);
            
            return true;
            
        } catch (\Exception $e) {
            log_message('error', 'Auto-reply failed: ' . $e->getMessage());
            return false;
        }
    }
}