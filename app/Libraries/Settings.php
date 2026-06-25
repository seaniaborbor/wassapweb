<?php

namespace App\Libraries;

use App\Models\SettingsModel;

class Settings
{
    protected $settingsModel;
    protected $cache;
    protected $settings = [];

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        $this->cache = \Config\Services::cache();
        $this->loadSettings();
    }

    /**
     * Load all settings
     */
    protected function loadSettings()
    {
        // Try to get from cache
        $cached = $this->cache->get('site_settings');
        
        if ($cached !== null) {
            $this->settings = $cached;
            return;
        }

        // Load from database
        $settingsData = $this->settingsModel->findAll();
        
        foreach ($settingsData as $setting) {
            $this->settings[$setting['key']] = $setting['value'];
        }

        // Cache for 1 hour
        $this->cache->save('site_settings', $this->settings, 3600);
    }

    /**
     * Get setting value
     */
    public function get($key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }

    /**
     * Set setting value
     */
    public function set($key, $value)
    {
        $this->settings[$key] = $value;
        
        // Update in database
        $existing = $this->settingsModel->where('key', $key)->first();
        
        if ($existing) {
            $this->settingsModel->update($existing['id'], ['value' => $value]);
        } else {
            $this->settingsModel->insert([
                'key' => $key,
                'value' => $value,
                'group' => 'general',
                'type' => 'text',
                'is_public' => 0,
            ]);
        }

        // Update cache
        $this->cache->save('site_settings', $this->settings, 3600);
        
        return true;
    }

    /**
     * Get all settings
     */
    public function all()
    {
        return $this->settings;
    }

    /**
     * Get settings by group
     */
    public function getGroup($group)
    {
        $grouped = [];
        foreach ($this->settings as $key => $value) {
            $settingGroup = $this->getSettingGroup($key);
            if ($settingGroup === $group) {
                $grouped[$key] = $value;
            }
        }
        return $grouped;
    }

    /**
     * Get setting group
     */
    protected function getSettingGroup($key)
    {
        $groups = [
            'site_name' => 'general',
            'site_title' => 'general',
            'site_description' => 'general',
            'site_keywords' => 'seo',
            'site_timezone' => 'system',
            'site_date_format' => 'system',
            'site_phone' => 'contact',
            'site_email' => 'contact',
            'site_address' => 'contact',
            'site_facebook' => 'social',
            'site_twitter' => 'social',
            'site_instagram' => 'social',
            'site_linkedin' => 'social',
            'site_youtube' => 'social',
            'site_logo' => 'appearance',
            'site_favicon' => 'appearance',
            'site_primary_color' => 'appearance',
            'site_secondary_color' => 'appearance',
            'mail_protocol' => 'email',
            'mail_host' => 'email',
            'mail_port' => 'email',
            'mail_username' => 'email',
            'mail_password' => 'email',
            'mail_from_email' => 'email',
            'mail_from_name' => 'email',
            'mail_encryption' => 'email',
        ];

        return $groups[$key] ?? 'general';
    }
}