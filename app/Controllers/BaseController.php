<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 */
class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ['general', 'form', 'seo', 'theme', 'audit'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    protected $session;
    protected $validation;
    protected $settings;
    protected $theme_css;
    protected $theme_js;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = session();
        $this->validation = \Config\Services::validation();

        // Load site settings
        $this->loadSiteSettings();

        // Load theme
        $this->loadTheme();

        // Track page view (if not admin or auth)
        if (!strpos(current_url(), '/admin') && !strpos(current_url(), '/auth')) {
            $this->trackPageView();
        }
    }

    /**
     * Load site settings from database
     */
    protected function loadSiteSettings()
    {
        $settings = cache('site_settings');
        
        if (!$settings) {
            $settingsModel = model('App\Models\SettingsModel');
            $settingsData = $settingsModel->getAllSettings();
            
            $settings = [];
            foreach ($settingsData as $setting) {
                $settings[$setting['key']] = $setting['value'];
            }
            
            // Cache for 1 hour
            cache()->save('site_settings', $settings, 3600);
        }
        
        // Merge with default settings
        $defaultSettings = [
            'site_name' => 'Work and Study Student Assistance Program (WASSAP, Inc.)',
            'site_title' => 'WASSAP, Inc. — Empowering Liberia\'s Youth',
            'site_description' => 'WASSAP, Inc. empowers Liberia\'s youth through education, vocational training, and sustainable community programs.',
            'site_email' => 'wassap2012@gmail.com',
            'site_phone' => '+231-886 517 131 / +231-770 279 697',
            'site_address' => 'Tusa Field Road, Gardnersville Township, Opposite Power Temple Church, Montserrado County, Liberia',
            'site_logo' => '',
            'site_favicon' => '',
            'site_facebook' => '',
            'site_twitter' => '',
            'site_instagram' => '',
            'site_linkedin' => '',
            'site_youtube' => '',
            'timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'time_format' => 'H:i:s',
        ];
        
        $settings = array_merge($defaultSettings, $settings);
        
        // Set as global config
        $this->settings = $settings;
        
        // Set as view variable using setData()
        \Config\Services::renderer()->setData(['settings' => $settings]);

        // Configure email service with settings so all calls to Services::email()
        // will use the admin-provided SMTP / mail settings when available.
        try {
            $emailConfig = [
                'fromEmail' => $settings['mail_from_email'] ?? $settings['site_email'] ?? '',
                'fromName'  => $settings['mail_from_name'] ?? $settings['site_name'] ?? '',
                'protocol'  => $settings['mail_protocol'] ?? 'mail',
                'SMTPHost'  => $settings['mail_host'] ?? '',
                'SMTPUser'  => $settings['mail_username'] ?? '',
                'SMTPPass'  => $settings['mail_password'] ?? '',
                'SMTPPort'  => isset($settings['mail_port']) ? (int) $settings['mail_port'] : 25,
                'SMTPCrypto'=> $settings['mail_encryption'] ?? '',
                'mailType'  => 'html',
            ];

            // Initialize shared email instance with admin settings
            \Config\Services::email($emailConfig);
        } catch (\Exception $e) {
            log_message('error', 'Failed to configure email service from settings: ' . $e->getMessage());
        }
    }

    /**
     * Track page view - FIXED VERSION
     * All values are explicitly cast to strings to prevent numeric keys
     */
    protected function trackPageView()
    {
        if (ENVIRONMENT === 'testing') {
            return;
        }

        try {
            // Get session ID as string safely
            $sessionId = $this->session->get('session_id');
            if (empty($sessionId)) {
                $sessionId = session_id();
            }
            
            // Get user agent safely
            $userAgent = $this->request->getUserAgent();
            
            // Build data array with ALL values cast to strings
            // Using a new array with explicit string keys
            $data = [];
            $data['page_url'] = (string) current_url();
            $data['page_title'] = (string) $this->request->getUri()->getPath();
            $data['ip_address'] = (string) $this->request->getIPAddress();
            $data['user_agent'] = (string) $userAgent->getAgentString();
            
            // Handle referrer - could be null
            $referrer = $this->request->getServer('HTTP_REFERER');
            $data['referrer'] = (string) ($referrer ?? '');
            
            $data['session_id'] = (string) $sessionId;
            $data['device_type'] = (string) $this->getDeviceType();
            
            // Handle browser - could be null
            $browser = $userAgent->getBrowser();
            $data['browser'] = (string) ($browser ?? '');
            
            // Handle platform - could be null
            $platform = $userAgent->getPlatform();
            $data['platform'] = (string) ($platform ?? '');
            
            // Insert using direct database query builder to bypass any model issues
            $db = \Config\Database::connect();
            $builder = $db->table('analytics');
            $builder->insert($data);
            
        } catch (\Exception $e) {
            log_message('debug', 'Analytics tracking failed: ' . $e->getMessage());
        }
    }

    /**
     * Get device type
     */
    protected function getDeviceType()
    {
        $agent = $this->request->getUserAgent();
        $agentString = (string) $agent->getAgentString();
        
        // Check for tablet first (iPad, Android tablets, Kindle Fire, etc.)
        $tabletKeywords = ['iPad', 'Tablet', 'SM-T', 'KFAPWA', 'Nexus 7', 'Nexus 10', 'Xoom'];
        foreach ($tabletKeywords as $keyword) {
            if (stripos($agentString, $keyword) !== false) {
                return 'tablet';
            }
        }
        
        // Check if mobile
        if ($agent->isMobile()) {
            return 'mobile';
        }
        
        // Default to desktop
        return 'desktop';
    }

    /**
     * Render admin view with layout
     * Views use: <?= $this->extend('admin/layouts/main') ?>
     */
    protected function renderAdminView($view, $data = [])
    {
        $data['session'] = $this->session;
        $data['validation'] = $this->validation;
        $data['settings'] = $this->settings ?? [];
        $data['total_members'] = $data['total_members'] ?? 0;
        $data['unread_messages'] = $data['unread_messages'] ?? 0;
        
        // Just return the view - it will extend main.php on its own
        return view($view, $data);
    }

    /**
     * Render public view with layout
     * Views use: <?= $this->extend('public/layouts/main') ?>
     */
    protected function renderPublicView($view, $data = [])
    {
        $data['session'] = $this->session;
        $data['validation'] = $this->validation;
        $data['settings'] = $this->settings ?? [];
        $data['theme_css'] = $this->theme_css ?? '';
        $data['theme_js'] = $this->theme_js ?? '';
        
        // Just return the view - it will extend public/main.php on its own
        return view($view, $data);
    }

    /**
     * Load theme
     */
    protected function loadTheme()
    {
        // Check for preview theme
        $previewTheme = $this->session->get('preview_theme');
        
        if ($previewTheme) {
            $themeName = $previewTheme;
        } else {
            $themeModel = model('App\Models\ThemeModel');
            $activeTheme = $themeModel->getActiveTheme();
            $themeName = $activeTheme ? $activeTheme['theme_name'] : 'default';
        }
        
        // Set theme path
        $themePath = 'themes/' . $themeName . '/';
        
        // Load theme CSS and JS if helper functions exist
        if (function_exists('get_theme_css')) {
            $this->theme_css = (string) get_theme_css();
        } else {
            $this->theme_css = '';
        }
        
        if (function_exists('get_theme_js')) {
            $this->theme_js = (string) get_theme_js();
        } else {
            $this->theme_js = '';
        }
        
        // Set theme data as view variables
        \Config\Services::renderer()->setData([
            'theme_path' => (string) $themePath,
            'theme_name' => (string) $themeName,
            'theme_css' => $this->theme_css,
            'theme_js' => $this->theme_js,
        ]);
    }
}