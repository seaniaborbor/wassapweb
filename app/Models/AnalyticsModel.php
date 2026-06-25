<?php

namespace App\Models;

use CodeIgniter\Model;

class AnalyticsModel extends Model
{
    protected $table = 'analytics';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'page_url',
        'page_title',
        'ip_address',
        'user_agent',
        'referrer',
        'session_id',
        'device_type',
        'browser',
        'platform',
        'country',
        'city',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    protected $validationRules = [
        'page_url' => 'required|max_length[255]',
        'page_title' => 'permit_empty|max_length[255]',
        'ip_address' => 'permit_empty|max_length[45]',
        'user_agent' => 'permit_empty|max_length[255]',
        'referrer' => 'permit_empty|max_length[255]',
        'session_id' => 'required|max_length[100]',
        'device_type' => 'permit_empty|max_length[50]',
        'browser' => 'permit_empty|max_length[50]',
        'platform' => 'permit_empty|max_length[50]',
        'country' => 'permit_empty|max_length[100]',
        'city' => 'permit_empty|max_length[100]',
    ];
    
    protected $skipValidation = false;

    /**
     * Get page views for a date range
     */
    public function getPageViews($startDate, $endDate, $limit = null)
    {
        $builder = $this->select('page_url, COUNT(*) as views')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->groupBy('page_url')
            ->orderBy('views', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get daily visitors
     */
    public function getDailyVisitors($days = 30)
    {
        $builder = $this->db->table('analytics');
        $builder->select("DATE(created_at) as date, 
                         COUNT(DISTINCT session_id) as unique_visitors, 
                         COUNT(*) as page_views")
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
                        'unique_visitors' => (int)$result['unique_visitors'],
                        'page_views' => (int)$result['page_views'],
                    ];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $data[] = [
                    'date' => $date,
                    'unique_visitors' => 0,
                    'page_views' => 0,
                ];
            }
        }
        
        return $data;
    }

    /**
     * Get device statistics
     */
    public function getDeviceStats($startDate = null)
    {
        $builder = $this->select('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->orderBy('count', 'DESC');
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        
        $results = $builder->findAll();
        $total = array_sum(array_column($results, 'count'));
        
        foreach ($results as &$result) {
            $result['percentage'] = $total > 0 ? round(($result['count'] / $total) * 100, 2) : 0;
        }
        
        return $results;
    }

    /**
     * Get browser statistics
     */
    public function getBrowserStats($startDate = null)
    {
        $builder = $this->select('browser, COUNT(*) as count')
            ->where('browser !=', '')
            ->groupBy('browser')
            ->orderBy('count', 'DESC')
            ->limit(10);
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        
        return $builder->findAll();
    }

    /**
     * Get platform statistics
     */
    public function getPlatformStats($startDate = null)
    {
        $builder = $this->select('platform, COUNT(*) as count')
            ->where('platform !=', '')
            ->groupBy('platform')
            ->orderBy('count', 'DESC')
            ->limit(10);
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        
        return $builder->findAll();
    }

    /**
     * Get top referrers
     */
    public function getTopReferrers($limit = 10, $startDate = null)
    {
        $builder = $this->select('referrer, COUNT(*) as count')
            ->where('referrer !=', '')
            ->groupBy('referrer')
            ->orderBy('count', 'DESC')
            ->limit($limit);
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        
        return $builder->findAll();
    }

    /**
     * Get analytics statistics - FIXED
     */
    public function getStatistics($days = 30)
    {
        $startDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        // Total page views
        $totalViews = $this->where('created_at >=', $startDate)->countAllResults();
        
        // Unique visitors - FIXED: distinct() with no parameter
        $uniqueVisitors = $this->where('created_at >=', $startDate)
            ->distinct()
            ->select('session_id')
            ->countAllResults();
        
        // Average views per visitor
        $avgViews = $uniqueVisitors > 0 ? round($totalViews / $uniqueVisitors, 2) : 0;
        
        // Most visited pages
        $topPages = $this->getPageViews($startDate, date('Y-m-d H:i:s'), 10);
        
        // Daily stats
        $dailyStats = $this->getDailyVisitors($days);
        
        // Device stats
        $deviceStats = $this->getDeviceStats($startDate);
        
        // Browser stats
        $browserStats = $this->getBrowserStats($startDate);
        
        // Referrer stats
        $referrerStats = $this->getTopReferrers(5, $startDate);
        
        return [
            'total_views' => $totalViews,
            'unique_visitors' => $uniqueVisitors,
            'avg_views' => $avgViews,
            'top_pages' => $topPages,
            'daily' => $dailyStats,
            'devices' => $deviceStats,
            'browsers' => $browserStats,
            'referrers' => $referrerStats,
        ];
    }

    /**
     * Get real-time visitors (last 5 minutes)
     */
    public function getRealTimeVisitors()
    {
        $startDate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        
        return $this->where('created_at >=', $startDate)
            ->countAllResults();
    }

    /**
     * Get today's visitors
     */
    public function getTodayVisitors()
    {
        $startDate = date('Y-m-d 00:00:00');
        
        return $this->where('created_at >=', $startDate)
            ->countAllResults();
    }

    /**
     * Get unique visitors today - FIXED
     */
    public function getUniqueVisitorsToday()
    {
        $startDate = date('Y-m-d 00:00:00');
        
        return $this->where('created_at >=', $startDate)
            ->distinct()
            ->select('session_id')
            ->countAllResults();
    }

    /**
     * Track page visit
     */
    public function trackVisit($pageUrl, $pageTitle = null, $sessionId = null)
    {
        $request = service('request');
        $agent = $request->getUserAgent();
        
        // Get session ID as string
        if (empty($sessionId)) {
            $sessionId = session_id();
        }
        
        $data = [
            'page_url' => (string) $pageUrl,
            'page_title' => (string) ($pageTitle ?: $pageUrl),
            'ip_address' => (string) $request->getIPAddress(),
            'user_agent' => (string) $agent->getAgentString(),
            'referrer' => (string) ($request->getServer('HTTP_REFERER') ?? ''),
            'session_id' => (string) $sessionId,
            'device_type' => (string) $this->getDeviceTypeFromAgent($agent),
            'browser' => (string) ($agent->getBrowser() ?? ''),
            'platform' => (string) ($agent->getPlatform() ?? ''),
        ];
        
        return $this->insert($data);
    }

    /**
     * Get device type from user agent
     */
    private function getDeviceTypeFromAgent($agent)
    {
        $agentString = (string) $agent->getAgentString();
        
        // Check for tablet
        $tabletKeywords = ['iPad', 'Tablet', 'SM-T', 'KFAPWA', 'Nexus 7', 'Nexus 10', 'Xoom'];
        foreach ($tabletKeywords as $keyword) {
            if (stripos($agentString, $keyword) !== false) {
                return 'tablet';
            }
        }
        
        if ($agent->isMobile()) {
            return 'mobile';
        }
        
        return 'desktop';
    }

    /**
     * Get visit duration statistics
     */
    public function getVisitDuration()
    {
        $builder = $this->db->table('analytics');
        $builder->select('session_id, MIN(created_at) as first_visit, MAX(created_at) as last_visit')
            ->groupBy('session_id')
            ->having('COUNT(*) > 1');
        
        $sessions = $builder->get()->getResultArray();
        
        if (empty($sessions)) {
            return ['avg_duration' => 0, 'sessions' => []];
        }
        
        $totalDuration = 0;
        $sessionData = [];
        
        foreach ($sessions as $session) {
            $first = strtotime($session['first_visit']);
            $last = strtotime($session['last_visit']);
            $duration = $last - $first;
            
            if ($duration > 0) {
                $totalDuration += $duration;
                $sessionData[] = [
                    'session_id' => $session['session_id'],
                    'duration' => $duration,
                    'duration_formatted' => $this->formatDuration($duration),
                ];
            }
        }
        
        $avgDuration = count($sessionData) > 0 ? round($totalDuration / count($sessionData)) : 0;
        
        return [
            'avg_duration' => $avgDuration,
            'avg_duration_formatted' => $this->formatDuration($avgDuration),
            'sessions' => $sessionData,
        ];
    }

    /**
     * Format duration
     */
    private function formatDuration($seconds)
    {
        if ($seconds < 60) {
            return $seconds . 's';
        } elseif ($seconds < 3600) {
            $minutes = floor($seconds / 60);
            $secs = $seconds % 60;
            return "{$minutes}m {$secs}s";
        } else {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            return "{$hours}h {$minutes}m";
        }
    }

    /**
     * Get bounce rate - FIXED
     */
    public function getBounceRate()
    {
        // Sessions with only 1 page view
        $builder = $this->db->table('analytics');
        $builder->select('session_id, COUNT(*) as page_count')
            ->groupBy('session_id')
            ->having('page_count = 1');
        
        $bounceSessions = $builder->countAllResults();
        
        // Total sessions - FIXED
        $totalSessions = $this->distinct()
            ->select('session_id')
            ->countAllResults();
        
        $bounceRate = $totalSessions > 0 ? round(($bounceSessions / $totalSessions) * 100, 2) : 0;
        
        return [
            'bounce_sessions' => $bounceSessions,
            'total_sessions' => $totalSessions,
            'bounce_rate' => $bounceRate,
        ];
    }

    /**
     * Get hourly traffic
     */
    public function getHourlyTraffic($date = null)
    {
        $date = $date ?: date('Y-m-d');
        
        $builder = $this->db->table('analytics');
        $builder->select('HOUR(created_at) as hour, COUNT(*) as views')
            ->where('DATE(created_at)', $date)
            ->groupBy('hour')
            ->orderBy('hour', 'ASC');
        
        $results = $builder->get()->getResultArray();
        
        $data = [];
        for ($i = 0; $i < 24; $i++) {
            $found = false;
            foreach ($results as $result) {
                if ((int)$result['hour'] === $i) {
                    $data[] = [
                        'hour' => $i,
                        'views' => (int)$result['views'],
                    ];
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $data[] = [
                    'hour' => $i,
                    'views' => 0,
                ];
            }
        }
        
        return $data;
    }

    /**
     * Clean old analytics data
     */
    public function cleanOldData($days = 90)
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        return $this->where('created_at <', $cutoffDate)->delete();
    }

    /**
     * Get geolocation from IP
     */
    private function getGeolocation($ip)
    {
        // Skip local IPs
        if (in_array($ip, ['127.0.0.1', '::1', 'localhost']) || strpos($ip, '192.168.') === 0) {
            return null;
        }
        
        try {
            // Use free IP API (ip-api.com)
            $response = file_get_contents("http://ip-api.com/json/{$ip}");
            if ($response) {
                $data = json_decode($response, true);
                if ($data && $data['status'] === 'success') {
                    return [
                        'country' => $data['country'],
                        'city' => $data['city'],
                    ];
                }
            }
        } catch (\Exception $e) {
            // Silently fail
        }
        
        return null;
    }
}