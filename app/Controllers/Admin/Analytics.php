<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AnalyticsModel;

class Analytics extends BaseController
{
    protected $analyticsModel;
    protected $session;

    public function __construct()
    {
        $this->analyticsModel = new AnalyticsModel();
        $this->session = session();
    }

    /**
     * Analytics dashboard
     */
    public function index()
    {
        $days = $this->request->getGet('days') ?? 30;
        $stats = $this->analyticsModel->getStatistics($days);
        
        // Get real-time visitors
        $realTime = $this->analyticsModel->getRealTimeVisitors();
        $todayVisitors = $this->analyticsModel->getTodayVisitors();
        $uniqueToday = $this->analyticsModel->getUniqueVisitorsToday();
        
        // Get bounce rate
        $bounceRate = $this->analyticsModel->getBounceRate();
        
        // Get visit duration
        $duration = $this->analyticsModel->getVisitDuration();
        
        // Get hourly traffic for today
        $hourlyTraffic = $this->analyticsModel->getHourlyTraffic();
        
        $data = [
            'title' => 'Analytics Dashboard',
            'meta_description' => 'Website analytics and statistics',
            'stats' => $stats,
            'real_time' => $realTime,
            'today_visitors' => $todayVisitors,
            'unique_today' => $uniqueToday,
            'bounce_rate' => $bounceRate,
            'duration' => $duration,
            'hourly_traffic' => $hourlyTraffic,
            'days' => $days,
            'chart_data' => $this->prepareChartData($stats),
        ];

        return $this->renderAdminView('admin/analytics/index', $data);
    }

    /**
     * Prepare chart data
     */
    private function prepareChartData($stats)
    {
        $dailyData = $stats['daily'] ?? [];
        
        $labels = [];
        $visitors = [];
        $views = [];
        
        foreach ($dailyData as $day) {
            $labels[] = date('M d', strtotime($day['date']));
            $visitors[] = $day['unique_visitors'];
            $views[] = $day['page_views'];
        }
        
        // Device data
        $deviceLabels = [];
        $deviceData = [];
        $deviceColors = [
            'desktop' => '#4e73df',
            'mobile' => '#1cc88a',
            'tablet' => '#f6c23e',
            'robot' => '#e74a3b',
        ];
        
        foreach ($stats['devices'] as $device) {
            $deviceLabels[] = ucfirst($device['device_type']);
            $deviceData[] = $device['count'];
        }
        
        // Browser data
        $browserLabels = [];
        $browserData = [];
        $browserColors = [
            'Chrome' => '#4285F4',
            'Firefox' => '#FF7139',
            'Safari' => '#00A1F1',
            'Edge' => '#0078D7',
            'Opera' => '#FF1B2D',
        ];
        
        foreach ($stats['browsers'] as $browser) {
            $browserLabels[] = $browser['browser'] ?: 'Unknown';
            $browserData[] = $browser['count'];
        }
        
        return [
            'daily' => [
                'labels' => $labels,
                'visitors' => $visitors,
                'views' => $views,
            ],
            'devices' => [
                'labels' => $deviceLabels,
                'data' => $deviceData,
                'colors' => $deviceColors,
            ],
            'browsers' => [
                'labels' => $browserLabels,
                'data' => $browserData,
                'colors' => $browserColors,
            ],
        ];
    }

    /**
     * Get real-time visitors (AJAX)
     */
    public function getRealTime()
    {
        $realTime = $this->analyticsModel->getRealTimeVisitors();
        
        return $this->response->setJSON([
            'success' => true,
            'visitors' => $realTime,
            'last_update' => date('H:i:s'),
        ]);
    }

    /**
     * Get analytics data for specific date range (AJAX)
     */
    public function getData()
    {
        $days = $this->request->getGet('days') ?? 30;
        $stats = $this->analyticsModel->getStatistics($days);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
            'chart_data' => $this->prepareChartData($stats),
        ]);
    }

    /**
     * Export analytics data to CSV
     */
    public function export()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        if (!$startDate || !$endDate) {
            $startDate = date('Y-m-d H:i:s', strtotime('-30 days'));
            $endDate = date('Y-m-d H:i:s');
        }
        
        $data = $this->analyticsModel
            ->select('page_url, page_title, ip_address, device_type, browser, platform, country, created_at')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->orderBy('created_at', 'DESC')
            ->findAll();
        
        if (empty($data)) {
            return redirect()->back()
                ->with('error', 'No analytics data found to export.');
        }
        
        $csv = "Page URL,Page Title,IP Address,Device,Browser,Platform,Country,Date\n";
        
        foreach ($data as $row) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $row['page_url'],
                str_replace('"', '""', $row['page_title'] ?? ''),
                $row['ip_address'] ?? '',
                $row['device_type'] ?? '',
                $row['browser'] ?? '',
                $row['platform'] ?? '',
                $row['country'] ?? '',
                date('Y-m-d H:i:s', strtotime($row['created_at']))
            );
        }
        
        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="analytics_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Clear old analytics data
     */
    public function clear()
    {
        $days = $this->request->getPost('days') ?? 90;
        
        if (!$this->request->getPost('confirm')) {
            return redirect()->back()
                ->with('error', 'Please confirm the clear action.');
        }

        try {
            $deleted = $this->analyticsModel->cleanOldData($days);

            return redirect()->to('/admin/analytics')
                ->with('success', "{$deleted} analytics records older than {$days} days cleared successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Analytics clear failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to clear analytics data. Please try again.');
        }
    }
}