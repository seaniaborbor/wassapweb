<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run()
    {
        $defaultSettings = [
            'colors' => [
                'primary' => '#667eea',
                'secondary' => '#764ba2',
                'success' => '#28a745',
                'danger' => '#dc3545',
                'warning' => '#ffc107',
                'info' => '#17a2b8',
                'light' => '#f8f9fa',
                'dark' => '#343a40',
            ],
            'typography' => [
                'font_family' => 'Inter',
                'font_size' => '16px',
                'heading_font' => 'Inter',
            ],
            'layout' => [
                'container_width' => '1200px',
                'sidebar_position' => 'right',
                'header_style' => 'fixed',
                'footer_style' => 'default',
            ],
            'buttons' => [
                'border_radius' => '50px',
                'padding' => '12px 30px',
            ],
            'spacing' => [
                'section_padding' => '80px 0',
                'element_spacing' => '20px',
            ],
            'custom_css' => '',
            'custom_js' => '',
        ];

        $themes = [
            [
                'theme_name' => 'default',
                'theme_version' => '1.0.0',
                'is_active' => 1,
                'settings' => json_encode($defaultSettings),
            ],
            [
                'theme_name' => 'modern',
                'theme_version' => '1.0.0',
                'is_active' => 0,
                'settings' => json_encode($defaultSettings),
            ],
            [
                'theme_name' => 'corporate',
                'theme_version' => '1.0.0',
                'is_active' => 0,
                'settings' => json_encode($defaultSettings),
            ],
        ];

        foreach ($themes as $theme) {
            $exists = $this->db->table('theme_settings')
                ->where('theme_name', $theme['theme_name'])
                ->get()
                ->getRow();

            if (!$exists) {
                $theme['created_at'] = date('Y-m-d H:i:s');
                $theme['updated_at'] = date('Y-m-d H:i:s');
                $this->db->table('theme_settings')->insert($theme);
            }
        }

        // Generate theme CSS and JS files
        $this->generateThemeFiles();

        echo "Theme seeded successfully!\n";
    }

    private function generateThemeFiles()
    {
        $themeModel = model('App\Models\ThemeModel');
        $activeTheme = $themeModel->getActiveTheme();
        
        if ($activeTheme) {
            $themeModel->saveThemeCss($activeTheme['theme_name']);
            $themeModel->saveThemeJs($activeTheme['theme_name']);
        }
    }
}