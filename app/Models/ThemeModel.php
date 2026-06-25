<?php

namespace App\Models;

use CodeIgniter\Model;

class ThemeModel extends Model
{
    protected $table = 'theme_settings';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'theme_name',
        'theme_version',
        'is_active',
        'settings',
        'css_overrides',
        'js_overrides',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'theme_name' => 'required|max_length[100]|is_unique[theme_settings.theme_name,id,{id}]',
        'theme_version' => 'required|max_length[20]',
        'is_active' => 'required|in_list[0,1]',
    ];
    
    protected $validationMessages = [
        'theme_name' => [
            'is_unique' => 'This theme name already exists.',
            'required' => 'Theme name is required.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active theme
     */
    public function getActiveTheme()
    {
        return $this->where('is_active', 1)->first();
    }

    /**
     * Get theme settings
     */
    public function getThemeSettings($themeName = null)
    {
        if ($themeName) {
            $theme = $this->where('theme_name', $themeName)->first();
        } else {
            $theme = $this->getActiveTheme();
        }
        
        if (!$theme) {
            return $this->getDefaultSettings();
        }
        
        return json_decode($theme['settings'], true) ?? $this->getDefaultSettings();
    }

    /**
     * Get default theme settings
     */
    public function getDefaultSettings()
    {
        return [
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
    }

    /**
     * Update theme settings
     */
    public function updateSettings($themeName, $settings)
    {
        $theme = $this->where('theme_name', $themeName)->first();
        
        if (!$theme) {
            return false;
        }
        
        return $this->update($theme['id'], [
            'settings' => json_encode($settings),
        ]);
    }

    /**
     * Activate theme
     */
    public function activateTheme($themeName)
    {
        // Deactivate all themes
        $this->set('is_active', 0)->update();
        
        // Activate selected theme
        return $this->where('theme_name', $themeName)
            ->set('is_active', 1)
            ->update();
    }

    /**
     * Install new theme
     */
    public function installTheme($themeName, $themeVersion = '1.0.0')
    {
        // Check if theme already exists
        if ($this->where('theme_name', $themeName)->countAllResults() > 0) {
            return false;
        }
        
        return $this->insert([
            'theme_name' => $themeName,
            'theme_version' => $themeVersion,
            'is_active' => 0,
            'settings' => json_encode($this->getDefaultSettings()),
            'css_overrides' => '',
            'js_overrides' => '',
        ]);
    }

    /**
     * Uninstall theme
     */
    public function uninstallTheme($themeName)
    {
        $theme = $this->where('theme_name', $themeName)->first();
        
        if (!$theme || $theme['is_active']) {
            return false; // Cannot uninstall active theme
        }
        
        return $this->delete($theme['id']);
    }

    /**
     * Get all installed themes
     */
    public function getAllThemes()
    {
        return $this->orderBy('is_active', 'DESC')
            ->orderBy('theme_name', 'ASC')
            ->findAll();
    }

    /**
     * Get available themes from filesystem
     */
    public function getAvailableThemes()
    {
        $themes = [];
        $themePath = ROOTPATH . 'app/Views/themes/';
        
        if (is_dir($themePath)) {
            $dirs = scandir($themePath);
            foreach ($dirs as $dir) {
                if ($dir !== '.' && $dir !== '..' && is_dir($themePath . $dir)) {
                    $themes[] = [
                        'name' => $dir,
                        'path' => $themePath . $dir,
                        'installed' => $this->where('theme_name', $dir)->countAllResults() > 0,
                    ];
                }
            }
        }
        
        return $themes;
    }

    /**
     * Generate theme CSS
     */
    public function generateThemeCss($themeName = null)
    {
        $settings = $this->getThemeSettings($themeName);
        $css = '';
        
        // Colors
        if (isset($settings['colors'])) {
            foreach ($settings['colors'] as $key => $value) {
                $css .= ":root {\n";
                $css .= "  --theme-{$key}: {$value};\n";
                $css .= "}\n";
            }
        }
        
        // Typography
        if (isset($settings['typography'])) {
            $css .= "\n/* Typography */\n";
            foreach ($settings['typography'] as $key => $value) {
                $css .= ":root {\n";
                $css .= "  --theme-{$key}: {$value};\n";
                $css .= "}\n";
            }
            $css .= "\nbody {\n";
            $css .= "  font-family: var(--theme-font_family);\n";
            $css .= "  font-size: var(--theme-font_size);\n";
            $css .= "}\n";
            $css .= "h1, h2, h3, h4, h5, h6 {\n";
            $css .= "  font-family: var(--theme-heading_font);\n";
            $css .= "}\n";
        }
        
        // Layout
        if (isset($settings['layout'])) {
            $css .= "\n/* Layout */\n";
            $css .= ".container {\n";
            $css .= "  max-width: {$settings['layout']['container_width']};\n";
            $css .= "}\n";
            
            if ($settings['layout']['header_style'] === 'fixed') {
                $css .= "header {\n";
                $css .= "  position: fixed;\n";
                $css .= "  top: 0;\n";
                $css .= "  left: 0;\n";
                $css .= "  right: 0;\n";
                $css .= "  z-index: 1000;\n";
                $css .= "}\n";
                $css .= "main {\n";
                $css .= "  padding-top: 80px;\n";
                $css .= "}\n";
            }
        }
        
        // Buttons
        if (isset($settings['buttons'])) {
            $css .= "\n/* Buttons */\n";
            $css .= ".btn {\n";
            $css .= "  border-radius: {$settings['buttons']['border_radius']};\n";
            $css .= "  padding: {$settings['buttons']['padding']};\n";
            $css .= "}\n";
        }
        
        // Spacing
        if (isset($settings['spacing'])) {
            $css .= "\n/* Spacing */\n";
            $css .= ".section {\n";
            $css .= "  padding: {$settings['spacing']['section_padding']};\n";
            $css .= "}\n";
        }
        
        // Custom CSS
        if (isset($settings['custom_css']) && !empty($settings['custom_css'])) {
            $css .= "\n/* Custom CSS */\n";
            $css .= $settings['custom_css'];
        }
        
        return $css;
    }

    /**
     * Generate theme JS
     */
    public function generateThemeJs($themeName = null)
    {
        $settings = $this->getThemeSettings($themeName);
        $js = '';
        
        // Custom JS
        if (isset($settings['custom_js']) && !empty($settings['custom_js'])) {
            $js .= $settings['custom_js'];
        }
        
        return $js;
    }

    /**
     * Save theme CSS to file
     */
    public function saveThemeCss($themeName = null)
    {
        $css = $this->generateThemeCss($themeName);
        $filename = ROOTPATH . 'public/assets/css/theme-custom.css';
        
        file_put_contents($filename, $css);
        
        return $filename;
    }

    /**
     * Save theme JS to file
     */
    public function saveThemeJs($themeName = null)
    {
        $js = $this->generateThemeJs($themeName);
        $filename = ROOTPATH . 'public/assets/js/theme-custom.js';
        
        file_put_contents($filename, $js);
        
        return $filename;
    }
}