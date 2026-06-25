<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ThemeModel;

class Theme extends BaseController
{
    protected $themeModel;
    protected $session;

    public function __construct()
    {
        $this->themeModel = new ThemeModel();
        $this->session = session();
    }

    /**
     * Theme management dashboard
     */
    public function index()
    {
        $data = [
            'title' => 'Theme Customization',
            'meta_description' => 'Manage and customize website themes',
            'themes' => $this->themeModel->getAllThemes(),
            'activeTheme' => $this->themeModel->getActiveTheme(),
            'availableThemes' => $this->themeModel->getAvailableThemes(),
            'settings' => $this->themeModel->getThemeSettings(),
        ];

        return $this->renderAdminView('admin/theme/index', $data);
    }

    /**
     * Theme settings form
     */
    public function settings()
    {
        $theme = $this->themeModel->getActiveTheme();
        
        if (!$theme) {
            return redirect()->to('/admin/theme')
                ->with('error', 'No active theme found.');
        }

        $data = [
            'title' => 'Theme Settings',
            'meta_description' => 'Customize theme settings',
            'theme' => $theme,
            'settings' => $this->themeModel->getThemeSettings(),
        ];

        return $this->renderAdminView('admin/theme/settings', $data);
    }

    /**
     * Update theme settings
     */
    public function update()
    {
        $postData = $this->request->getPost();
        
        if (empty($postData)) {
            return redirect()->back()
                ->with('error', 'No data to update.');
        }

        try {
            $settings = [];
            
            // Process colors
            $colors = [];
            $colorFields = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
            foreach ($colorFields as $color) {
                if (isset($postData['color_' . $color])) {
                    $colors[$color] = $postData['color_' . $color];
                }
            }
            if (!empty($colors)) {
                $settings['colors'] = $colors;
            }
            
            // Process typography
            $typography = [];
            $typographyFields = ['font_family', 'font_size', 'heading_font'];
            foreach ($typographyFields as $field) {
                if (isset($postData[$field])) {
                    $typography[$field] = $postData[$field];
                }
            }
            if (!empty($typography)) {
                $settings['typography'] = $typography;
            }
            
            // Process layout
            $layout = [];
            $layoutFields = ['container_width', 'sidebar_position', 'header_style', 'footer_style'];
            foreach ($layoutFields as $field) {
                if (isset($postData[$field])) {
                    $layout[$field] = $postData[$field];
                }
            }
            if (!empty($layout)) {
                $settings['layout'] = $layout;
            }
            
            // Process buttons
            $buttons = [];
            $buttonFields = ['border_radius', 'padding'];
            foreach ($buttonFields as $field) {
                if (isset($postData['button_' . $field])) {
                    $buttons[$field] = $postData['button_' . $field];
                }
            }
            if (!empty($buttons)) {
                $settings['buttons'] = $buttons;
            }
            
            // Process spacing
            $spacing = [];
            $spacingFields = ['section_padding', 'element_spacing'];
            foreach ($spacingFields as $field) {
                if (isset($postData['spacing_' . $field])) {
                    $spacing[$field] = $postData['spacing_' . $field];
                }
            }
            if (!empty($spacing)) {
                $settings['spacing'] = $spacing;
            }
            
            // Custom CSS and JS
            if (isset($postData['custom_css'])) {
                $settings['custom_css'] = $postData['custom_css'];
            }
            if (isset($postData['custom_js'])) {
                $settings['custom_js'] = $postData['custom_js'];
            }
            
            // Update settings
            $activeTheme = $this->themeModel->getActiveTheme();
            if ($activeTheme) {
                $this->themeModel->updateSettings($activeTheme['theme_name'], $settings);
                
                // Generate and save CSS and JS
                $this->themeModel->saveThemeCss($activeTheme['theme_name']);
                $this->themeModel->saveThemeJs($activeTheme['theme_name']);
            }

            return redirect()->to('/admin/theme/settings')
                ->with('success', 'Theme settings updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Theme update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update theme settings. Please try again.');
        }
    }

    /**
     * Activate theme
     */
    public function activate($themeName)
    {
        try {
            // Check if theme exists in database
            $theme = $this->themeModel->where('theme_name', $themeName)->first();
            
            if (!$theme) {
                // Install theme first
                $this->themeModel->installTheme($themeName);
            }
            
            // Activate theme
            $this->themeModel->activateTheme($themeName);
            
            // Generate and save CSS and JS
            $this->themeModel->saveThemeCss($themeName);
            $this->themeModel->saveThemeJs($themeName);

            return redirect()->to('/admin/theme')
                ->with('success', "Theme '{$themeName}' activated successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Theme activation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to activate theme. Please try again.');
        }
    }

    /**
     * Install theme
     */
    public function install($themeName)
    {
        try {
            // Check if theme exists in filesystem
            $themePath = ROOTPATH . 'app/Views/themes/' . $themeName;
            if (!is_dir($themePath)) {
                return redirect()->back()
                    ->with('error', "Theme '{$themeName}' not found in filesystem.");
            }
            
            // Install theme
            $this->themeModel->installTheme($themeName);

            return redirect()->to('/admin/theme')
                ->with('success', "Theme '{$themeName}' installed successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Theme installation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to install theme. Please try again.');
        }
    }

    /**
     * Uninstall theme
     */
    public function uninstall($themeName)
    {
        try {
            $theme = $this->themeModel->where('theme_name', $themeName)->first();
            
            if (!$theme) {
                return redirect()->back()
                    ->with('error', "Theme '{$themeName}' not found.");
            }
            
            if ($theme['is_active']) {
                return redirect()->back()
                    ->with('error', "Cannot uninstall active theme. Please activate another theme first.");
            }
            
            $this->themeModel->uninstallTheme($themeName);

            return redirect()->to('/admin/theme')
                ->with('success', "Theme '{$themeName}' uninstalled successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Theme uninstallation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to uninstall theme. Please try again.');
        }
    }

    /**
     * Preview theme
     */
    public function preview($themeName)
    {
        // Store preview theme in session
        $this->session->set('preview_theme', $themeName);
        
        return redirect()->to('/');
    }

    /**
     * Reset theme settings to default
     */
    public function reset()
    {
        if (!$this->request->getPost('confirm')) {
            return redirect()->back()
                ->with('error', 'Please confirm the reset action.');
        }

        try {
            $activeTheme = $this->themeModel->getActiveTheme();
            
            if ($activeTheme) {
                $defaultSettings = $this->themeModel->getDefaultSettings();
                $this->themeModel->updateSettings($activeTheme['theme_name'], $defaultSettings);
                
                // Generate and save CSS and JS
                $this->themeModel->saveThemeCss($activeTheme['theme_name']);
                $this->themeModel->saveThemeJs($activeTheme['theme_name']);
            }

            return redirect()->to('/admin/theme/settings')
                ->with('success', 'Theme settings reset to default successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Theme reset failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to reset theme settings. Please try again.');
        }
    }
}