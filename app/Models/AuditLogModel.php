<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'user_id',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'old_data',
        'new_data',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    protected $validationRules = [
        'user_id' => 'permit_empty|is_natural',
        'action' => 'required|max_length[255]',
        'module' => 'required|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'ip_address' => 'permit_empty|max_length[45]',
        'user_agent' => 'permit_empty|max_length[255]',
    ];
    
    protected $validationMessages = [
        'action' => [
            'required' => 'Action is required.',
        ],
        'module' => [
            'required' => 'Module is required.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Log an action
     */
    public function log($userId, $action, $module, $description = null, $oldData = null, $newData = null)
    {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => service('request')->getUserAgent()->getAgentString(),
            'old_data' => $oldData ? json_encode($oldData) : null,
            'new_data' => $newData ? json_encode($newData) : null,
        ];
        
        return $this->insert($data);
    }

    /**
     * Get logs by user
     */
    public function getLogsByUser($userId, $limit = 50)
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get logs by module
     */
    public function getLogsByModule($module, $limit = 50)
    {
        return $this->where('module', $module)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get logs by action
     */
    public function getLogsByAction($action, $limit = 50)
    {
        return $this->where('action', $action)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get logs by date range
     */
    public function getLogsByDateRange($startDate, $endDate, $limit = 100)
    {
        return $this->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get audit statistics
     */
    public function getStatistics($days = 30)
    {
        $startDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        // Total logs
        $total = $this->countAll();
        
        // Logs by module
        $moduleStats = $this->select('module, COUNT(*) as count')
            ->where('created_at >=', $startDate)
            ->groupBy('module')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->findAll();
        
        // Logs by action
        $actionStats = $this->select('action, COUNT(*) as count')
            ->where('created_at >=', $startDate)
            ->groupBy('action')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->findAll();
        
        // Logs by user
        $userStats = $this->select('user_id, COUNT(*) as count')
            ->where('created_at >=', $startDate)
            ->where('user_id IS NOT NULL')
            ->groupBy('user_id')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->findAll();
        
        // Daily logs
        $dailyStats = $this->getDailyLogs($days);
        
        return [
            'total' => $total,
            'by_module' => $moduleStats,
            'by_action' => $actionStats,
            'by_user' => $userStats,
            'daily' => $dailyStats,
        ];
    }

    /**
     * Get daily logs
     */
    public function getDailyLogs($days = 7)
    {
        $builder = $this->db->table('audit_logs');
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
     * Clean old logs
     */
    public function cleanLogs($days = 90)
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        return $this->where('created_at <', $cutoffDate)->delete();
    }

    /**
     * Get recent logs for dashboard
     */
    public function getRecentLogs($limit = 10)
    {
        return $this->select('audit_logs.*, CONCAT(users.first_name, " ", users.last_name) as user_name')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Export logs to CSV
     */
    public function exportToCSV($startDate = null, $endDate = null)
    {
        $builder = $this->select('audit_logs.*, CONCAT(users.first_name, " ", users.last_name) as user_name')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->orderBy('created_at', 'DESC');
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        if ($endDate) {
            $builder->where('created_at <=', $endDate);
        }
        
        $logs = $builder->findAll();
        
        if (empty($logs)) {
            return null;
        }
        
        $csv = "Date,User,Action,Module,Description,IP Address\n";
        
        foreach ($logs as $log) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s"' . "\n",
                date('Y-m-d H:i:s', strtotime($log['created_at'])),
                $log['user_name'] ?? 'System',
                $log['action'],
                $log['module'],
                str_replace('"', '""', $log['description'] ?? ''),
                $log['ip_address'] ?? ''
            );
        }
        
        return $csv;
    }

    /**
     * Get log count by user
     */
    public function getLogCountByUser($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    /**
     * Search logs
     */
    public function searchLogs($keyword, $limit = 50)
    {
        return $this->like('action', $keyword)
            ->orLike('module', $keyword)
            ->orLike('description', $keyword)
            ->orLike('ip_address', $keyword)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}