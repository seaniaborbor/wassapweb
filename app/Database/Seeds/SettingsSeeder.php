<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Organization CMS', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_title', 'value' => 'Organization CMS - Complete Solution', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_description', 'value' => 'A complete organization website and content management system', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_tagline', 'value' => 'Built with CodeIgniter 4', 'group' => 'general', 'type' => 'text', 'is_public' => 1],
            
            // Contact
            ['key' => 'site_phone', 'value' => '+1234567890', 'group' => 'contact', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_email', 'value' => 'info@example.com', 'group' => 'contact', 'type' => 'email', 'is_public' => 1],
            ['key' => 'site_address', 'value' => '123 Main Street, City, Country', 'group' => 'contact', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_location', 'value' => '', 'group' => 'contact', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_map_url', 'value' => '', 'group' => 'contact', 'type' => 'url', 'is_public' => 1],
            
            // Social
            ['key' => 'site_facebook', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_twitter', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_instagram', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_linkedin', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_youtube', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_whatsapp', 'value' => '', 'group' => 'social', 'type' => 'url', 'is_public' => 1],
            
            // Appearance
            ['key' => 'site_logo', 'value' => '', 'group' => 'appearance', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_favicon', 'value' => '', 'group' => 'appearance', 'type' => 'url', 'is_public' => 1],
            ['key' => 'site_primary_color', 'value' => '#667eea', 'group' => 'appearance', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_secondary_color', 'value' => '#764ba2', 'group' => 'appearance', 'type' => 'text', 'is_public' => 1],
            ['key' => 'site_font_family', 'value' => 'Inter', 'group' => 'appearance', 'type' => 'text', 'is_public' => 1],
            
            // SEO
            ['key' => 'site_keywords', 'value' => 'organization, cms, website, management', 'group' => 'seo', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_author', 'value' => 'Organization', 'group' => 'seo', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_robots', 'value' => 'index, follow', 'group' => 'seo', 'type' => 'text', 'is_public' => 0],
            
            // Email
            ['key' => 'mail_protocol', 'value' => 'smtp', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_host', 'value' => 'smtp.example.com', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_port', 'value' => '587', 'group' => 'email', 'type' => 'number', 'is_public' => 0],
            ['key' => 'mail_username', 'value' => '', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_password', 'value' => '', 'group' => 'email', 'type' => 'password', 'is_public' => 0],
            ['key' => 'mail_from_email', 'value' => 'admin@example.com', 'group' => 'email', 'type' => 'email', 'is_public' => 0],
            ['key' => 'mail_from_name', 'value' => 'Organization CMS', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            ['key' => 'mail_encryption', 'value' => 'tls', 'group' => 'email', 'type' => 'text', 'is_public' => 0],
            
            // System
            ['key' => 'site_timezone', 'value' => 'UTC', 'group' => 'system', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_date_format', 'value' => 'Y-m-d', 'group' => 'system', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_time_format', 'value' => 'H:i:s', 'group' => 'system', 'type' => 'text', 'is_public' => 0],
            ['key' => 'site_maintenance_mode', 'value' => '0', 'group' => 'system', 'type' => 'boolean', 'is_public' => 0],
            ['key' => 'site_registration_enabled', 'value' => '1', 'group' => 'system', 'type' => 'boolean', 'is_public' => 0],
            ['key' => 'site_comment_moderation', 'value' => '1', 'group' => 'system', 'type' => 'boolean', 'is_public' => 0],
        ];

        foreach ($settings as $setting) {
            $exists = $this->db->table('settings')
                ->where('key', $setting['key'])
                ->get()
                ->getRow();

            if (!$exists) {
                $setting['created_at'] = date('Y-m-d H:i:s');
                $setting['updated_at'] = date('Y-m-d H:i:s');
                $this->db->table('settings')->insert($setting);
            }
        }

        echo "Settings seeded successfully!\n";
    }
}