<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Settings extends BaseController
{
    protected $settingsModel;
    protected $session;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        $this->session = session();
    }

    /**
     * Display settings page
     */
    public function index()
    {
        $data = [
            'title' => 'Website Settings',
            'meta_description' => 'Manage website settings and configuration',
            'settings' => $this->getSettingsGrouped(),
            'activeTab' => $this->request->getGet('tab') ?? 'general',
        ];

        return $this->renderAdminView('admin/settings/index', $data);
    }

    /**
     * Get settings grouped by category
     */
    private function getSettingsGrouped()
    {
        $allSettings = $this->settingsModel->findAll();
        $grouped = [
            'general' => [],
            'contact' => [],
            'social' => [],
            'seo' => [],
            'email' => [],
            'appearance' => [],
            'system' => [],
        ];

        foreach ($allSettings as $setting) {
            $group = $setting['group'] ?? 'general';
            if (!isset($grouped[$group])) {
                $grouped[$group] = [];
            }
            $grouped[$group][] = $setting;
        }

        // Ensure all groups have at least empty array
        foreach (array_keys($grouped) as $group) {
            if (empty($grouped[$group])) {
                $grouped[$group] = [];
            }
        }

        return $grouped;
    }

    /**
     * Update settings
     */
    public function update()
    {
        $postData = $this->request->getPost();

        if (empty($postData)) {
            return redirect()->back()
                ->with('error', 'No data to update.');
        }

        // Remove CSRF token from data
        unset($postData['csrf_token']);

        // Start transaction
        $this->settingsModel->db->transStart();

        try {
            foreach ($postData as $key => $value) {
                // Handle different input types
                if (is_array($value)) {
                    $value = json_encode($value);
                }

                // Check if setting exists
                $existing = $this->settingsModel->where('key', $key)->first();

                if ($existing) {
                    // Update existing setting
                    $this->settingsModel->update($existing['id'], [
                        'value' => $value,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                } else {
                    // Create new setting
                    $this->settingsModel->insert([
                        'key' => $key,
                        'value' => $value,
                        'group' => $this->getSettingGroup($key),
                        'type' => $this->getSettingType($value),
                        'is_public' => $this->isPublicSetting($key),
                    ]);
                }
            }

            // Complete transaction
            $this->settingsModel->db->transComplete();

            if ($this->settingsModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            // Clear settings cache
            cache()->delete('site_settings');

            return redirect()->back()
                ->with('success', 'Settings updated successfully.');

        } catch (\Exception $e) {
            $this->settingsModel->db->transRollback();
            log_message('error', 'Settings update failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to update settings. Please try again.');
        }
    }

    /**
     * Get setting group based on key
     */
    private function getSettingGroup($key)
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

    /**
     * Get setting type
     */
    private function getSettingType($value)
    {
        if (is_numeric($value)) {
            return 'number';
        } elseif (filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== null) {
            return 'boolean';
        } elseif (strpos($value, '{') === 0 || strpos($value, '[') === 0) {
            return 'json';
        } elseif (strpos($value, 'http') === 0) {
            return 'url';
        } elseif (strpos($value, '@') !== false) {
            return 'email';
        } else {
            return 'text';
        }
    }

    /**
     * Check if setting is public (visible on frontend)
     */
    private function isPublicSetting($key)
    {
        $publicKeys = [
            'site_name',
            'site_title',
            'site_description',
            'site_phone',
            'site_email',
            'site_address',
            'site_facebook',
            'site_twitter',
            'site_instagram',
            'site_linkedin',
            'site_youtube',
            'site_logo',
            'site_favicon',
        ];

        return in_array($key, $publicKeys);
    }

    /**
     * Reset settings to default
     */
    public function reset()
    {
        // Only allow if confirmed
        if (!$this->request->getPost('confirm')) {
            return redirect()->back()
                ->with('error', 'Please confirm the reset action.');
        }

        // Start transaction
        $this->settingsModel->db->transStart();

        try {
            // Delete all existing settings
            $this->settingsModel->truncate();

            // Insert default settings
            $defaultSettings = $this->getDefaultSettings();
            $this->settingsModel->insertBatch($defaultSettings);

            // Complete transaction
            $this->settingsModel->db->transComplete();

            if ($this->settingsModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            // Clear settings cache
            cache()->delete('site_settings');

            return redirect()->back()
                ->with('success', 'Settings reset to defaults successfully.');

        } catch (\Exception $e) {
            $this->settingsModel->db->transRollback();
            log_message('error', 'Settings reset failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to reset settings. Please try again.');
        }
    }

    /**
     * Get default settings
     */
    private function getDefaultSettings()
    {
        return [
            // General Settings
            ['key' => 'site_name', 'value' => 'Organization CMS', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_title', 'value' => 'Organization CMS - Complete Solution', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_description', 'value' => 'A complete organization website and content management system', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_timezone', 'value' => 'UTC', 'group' => 'system', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_date_format', 'value' => 'Y-m-d', 'group' => 'system', 'type' => 'text', 'is_public' => 0],
            
            // Contact Settings
            ['key' => 'site_phone', 'value' => '+1234567890', 'group' => 'contact', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_email', 'value' => 'info@example.com', 'group' => 'contact', 'type' => 'email', 'is_public' => 1],
            ['key' => 'site_address', 'value' => '123 Main Street, City, Country', 'group' => 'contact', 'type' => 'text', 'is_public' => 1],
            
            // Social Settings
            ['key' => 'site_facebook', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_twitter', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_instagram', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_linkedin', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_youtube', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            
            // SEO Settings
            ['key' => 'site_keywords', 'value' => 'organization, cms, website, management', 'group' => 'seo', 'type' => 'text', 'is_public' => 0],
            
            // Appearance Settings
            ['key' => 'site_logo', 'value' => '', 'group' => 'appearance', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_favicon', 'value' => '', 'group' => 'appearance', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_primary_color', 'value' => '#667eea', 'group' => 'appearance', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_secondary_color', 'value' => '#764ba2', 'group' => 'appearance', 'type' => 'text', 'is_public' => 1],
            
            // Email Settings
            ['key' => 'mail_protocol', 'value' => 'smtp', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_host', 'value' => 'smtp.example.com', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_port', 'value' => '587', 'group' => 'email', 'type' => 'number', 'is_public' => 0],
            ['key' => 'mail_username', 'value' => '', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_password', 'value' => '', 'group' => 'email', 'type' => 'password', 'is_public' => 0],
            ['key' => 'mail_from_email', 'value' => 'admin@example.com', 'group' => 'email', 'type' => 'email', 'is_public' => 0],
            ['key' => 'mail_from_name', 'value' => 'Organization CMS', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_encryption', 'value' => 'tls', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
        ];
    }

    /**
     * Upload logo or favicon
     */
    public function upload()
    {
        $type = $this->request->getPost('type') ?? 'logo';
        $file = $this->request->getFile('file');

        if (!$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file upload.',
            ]);
        }

        // Validate file
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File size exceeds 2MB limit.',
            ]);
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File type not allowed. Please upload JPG, PNG, GIF, or WEBP.',
            ]);
        }

        try {
            // Generate unique filename
            $newName = $type . '_' . time() . '.' . $file->getExtension();
            $path = 'assets/uploads/settings/';

            // Move file
            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            // Update setting
            $this->settingsModel->setSetting($type, '/' . $path . $newName, 'appearance', 'url', true);

            // Clear cache
            cache()->delete('site_settings');

            return $this->response->setJSON([
                'success' => true,
                'message' => ucfirst($type) . ' uploaded successfully.',
                'path' => '/' . $path . $newName,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'File upload failed: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to upload file. Please try again.',
            ]);
        }
    }

    /**
     * Test email configuration
     */
    public function testEmail()
    {
        try {
            $email = \Config\Services::email();
            
            $email->setTo($this->session->get('userEmail'));
            $email->setSubject('Email Configuration Test');
            $email->setMessage('This is a test email from your CMS. If you received this, your email settings are configured correctly.');
            
            if ($email->send()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Test email sent successfully to ' . $this->session->get('userEmail'),
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to send test email. Error: ' . $email->printDebugger(['headers']),
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Email test failed: ' . $e->getMessage(),
            ]);
        }
    }
}