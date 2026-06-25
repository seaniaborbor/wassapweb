<?php

if (!function_exists('track_page_view')) {
    /**
     * Track page view
     */
    function track_page_view($pageUrl, $pageTitle = null)
    {
        $analyticsModel = model('App\Models\AnalyticsModel');
        return $analyticsModel->trackVisit($pageUrl, $pageTitle);
    }
}

if (!function_exists('get_page_views')) {
    /**
     * Get page views count
     */
    function get_page_views($pageUrl, $days = 30)
    {
        $analyticsModel = model('App\Models\AnalyticsModel');
        $startDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        return $analyticsModel->where('page_url', $pageUrl)
            ->where('created_at >=', $startDate)
            ->countAllResults();
    }
}

if (!function_exists('format_duration')) {
    /**
     * Format duration in seconds to readable format
     */
    function format_duration($seconds)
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
}

if (!function_exists('get_device_icon')) {
    /**
     * Get icon for device type
     */
    function get_device_icon($deviceType)
    {
        $icons = [
            'desktop' => 'bi-pc-display',
            'mobile' => 'bi-phone',
            'tablet' => 'bi-tablet',
            'robot' => 'bi-robot',
        ];
        
        return $icons[$deviceType] ?? 'bi-device';
    }
}

if (!function_exists('get_device_color')) {
    /**
     * Get color for device type
     */
    function get_device_color($deviceType)
    {
        $colors = [
            'desktop' => 'primary',
            'mobile' => 'success',
            'tablet' => 'warning',
            'robot' => 'danger',
        ];
        
        return $colors[$deviceType] ?? 'secondary';
    }
}