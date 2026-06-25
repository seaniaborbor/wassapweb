<?php

if (!function_exists('get_theme_css')) {
    /**
     * Get theme CSS URL
     */
    function get_theme_css()
    {
        if (file_exists(ROOTPATH . 'public/assets/css/theme-custom.css')) {
            return base_url('assets/css/theme-custom.css') . '?v=' . filemtime(ROOTPATH . 'public/assets/css/theme-custom.css');
        }
        return '';
    }
}

if (!function_exists('get_theme_js')) {
    /**
     * Get theme JS URL
     */
    function get_theme_js()
    {
        if (file_exists(ROOTPATH . 'public/assets/js/theme-custom.js')) {
            return base_url('assets/js/theme-custom.js') . '?v=' . filemtime(ROOTPATH . 'public/assets/js/theme-custom.js');
        }
        return '';
    }
}

if (!function_exists('get_theme_color')) {
    /**
     * Get theme color
     */
    function get_theme_color($key, $default = '#667eea')
    {
        $themeModel = model('App\Models\ThemeModel');
        $settings = $themeModel->getThemeSettings();
        
        return $settings['colors'][$key] ?? $default;
    }
}

if (!function_exists('get_theme_setting')) {
    /**
     * Get theme setting
     */
    function get_theme_setting($key, $default = null)
    {
        $themeModel = model('App\Models\ThemeModel');
        $settings = $themeModel->getThemeSettings();
        
        // Handle nested keys with dot notation
        $keys = explode('.', $key);
        $value = $settings;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        
        return $value;
    }
}