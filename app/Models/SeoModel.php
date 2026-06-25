<?php

namespace App\Models;

use CodeIgniter\Model;

class SeoModel extends Model
{
    protected $table = 'seo_metadata';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'page_url',
        'page_type',
        'title',
        'description',
        'keywords',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'canonical_url',
        'robots',
        'schema_markup',
        'is_active',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'page_url' => 'required|max_length[255]|is_unique[seo_metadata.page_url,id,{id}]',
        'page_type' => 'required|in_list[home,page,post,category,tag,event,product,other]',
        'title' => 'permit_empty|max_length[255]',
        'description' => 'permit_empty|max_length[500]',
        'keywords' => 'permit_empty|max_length[500]',
        'og_title' => 'permit_empty|max_length[255]',
        'og_description' => 'permit_empty|max_length[500]',
        'og_image' => 'permit_empty|max_length[255]',
        'og_type' => 'permit_empty|max_length[50]',
        'twitter_card' => 'permit_empty|max_length[50]',
        'twitter_title' => 'permit_empty|max_length[255]',
        'twitter_description' => 'permit_empty|max_length[500]',
        'twitter_image' => 'permit_empty|max_length[255]',
        'canonical_url' => 'permit_empty|max_length[255]',
        'robots' => 'permit_empty|max_length[255]',
        'is_active' => 'required|in_list[0,1]',
    ];
    
    protected $validationMessages = [
        'page_url' => [
            'is_unique' => 'SEO metadata for this URL already exists.',
            'required' => 'Page URL is required.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get SEO data by URL
     */
    public function getSeoByUrl($url)
    {
        return $this->where('page_url', $url)
            ->where('is_active', 1)
            ->first();
    }

    /**
     * Get SEO data by page type
     */
    public function getSeoByType($type)
    {
        return $this->where('page_type', $type)
            ->where('is_active', 1)
            ->findAll();
    }

    /**
     * Generate SEO from settings
     */
    public function generateSeo($pageUrl, $pageType, $pageData = [])
    {
        $seo = $this->getSeoByUrl($pageUrl);
        
        if ($seo) {
            return $seo;
        }

        // Generate default SEO based on page type
        $settings = model('App\Models\SettingsModel');
        $siteName = $settings->getSetting('site_name', 'Organization CMS');
        $siteDescription = $settings->getSetting('site_description', '');
        $siteKeywords = $settings->getSetting('site_keywords', '');
        
        $title = $siteName;
        $description = $siteDescription;
        $keywords = $siteKeywords;
        
        switch ($pageType) {
            case 'home':
                $title = $settings->getSetting('site_title', $siteName);
                break;
                
            case 'post':
                if (isset($pageData['title'])) {
                    $title = $pageData['title'] . ' - ' . $siteName;
                    $description = $pageData['excerpt'] ?? substr(strip_tags($pageData['content'] ?? ''), 0, 150);
                }
                break;
                
            case 'page':
                if (isset($pageData['title'])) {
                    $title = $pageData['title'] . ' - ' . $siteName;
                }
                break;
                
            case 'category':
                if (isset($pageData['name'])) {
                    $title = $pageData['name'] . ' - ' . $siteName;
                    $description = $pageData['description'] ?? '';
                }
                break;
        }
        
        // Create SEO metadata
        $seoData = [
            'page_url' => $pageUrl,
            'page_type' => $pageType,
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'og_title' => $title,
            'og_description' => $description,
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $description,
            'robots' => 'index, follow',
            'is_active' => 1,
        ];
        
        $this->insert($seoData);
        return $this->getSeoByUrl($pageUrl);
    }

    /**
     * Get all pages with SEO
     */
    public function getAllPagesWithSeo()
    {
        return $this->orderBy('page_type', 'ASC')
            ->orderBy('page_url', 'ASC')
            ->findAll();
    }

    /**
     * Export SEO data to CSV
     */
    public function exportToCSV()
    {
        $seo = $this->findAll();
        
        if (empty($seo)) {
            return null;
        }
        
        $csv = "Page URL,Page Type,Title,Description,Keywords,OG Title,OG Description,OG Image,Canonical URL,Robots,Status\n";
        
        foreach ($seo as $item) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $item['page_url'],
                ucfirst($item['page_type']),
                str_replace('"', '""', $item['title'] ?? ''),
                str_replace('"', '""', $item['description'] ?? ''),
                str_replace('"', '""', $item['keywords'] ?? ''),
                str_replace('"', '""', $item['og_title'] ?? ''),
                str_replace('"', '""', $item['og_description'] ?? ''),
                $item['og_image'] ?? '',
                $item['canonical_url'] ?? '',
                $item['robots'] ?? 'index, follow',
                $item['is_active'] ? 'Active' : 'Inactive'
            );
        }
        
        return $csv;
    }

    /**
     * Generate sitemap
     */
    public function generateSitemap()
    {
        $pages = $this->where('is_active', 1)->findAll();
        
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($pages as $page) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . base_url($page['page_url']) . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . date('Y-m-d') . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemap .= '    <priority>0.8</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }
        
        $sitemap .= '</urlset>';
        
        // Save sitemap
        file_put_contents(WRITEPATH . '../public/sitemap.xml', $sitemap);
        
        return $sitemap;
    }

    /**
     * Generate robots.txt
     */
    public function generateRobots()
    {
        $settings = model('App\Models\SettingsModel');
        $robots = $settings->getSetting('site_robots', "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: " . base_url('sitemap.xml'));
        
        file_put_contents(WRITEPATH . '../public/robots.txt', $robots);
        
        return $robots;
    }

    /**
     * Get SEO statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('is_active', 1)->countAllResults();
        $inactive = $this->where('is_active', 0)->countAllResults();
        
        $types = [];
        $typeStats = $this->select('page_type, COUNT(*) as count')
            ->groupBy('page_type')
            ->findAll();
        
        foreach ($typeStats as $stat) {
            $types[$stat['page_type']] = $stat['count'];
        }
        
        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'types' => $types,
        ];
    }

    /**
     * Get meta tags for page
     */
    public function getMetaTags($url)
    {
        $seo = $this->getSeoByUrl($url);
        $settings = model('App\Models\SettingsModel');
        
        if (!$seo) {
            // Generate default SEO
            $seo = $this->generateSeo($url, 'page');
        }
        
        // Ensure all fields have values
        $defaults = [
            'title' => $settings->getSetting('site_title', 'Organization CMS'),
            'description' => $settings->getSetting('site_description', ''),
            'keywords' => $settings->getSetting('site_keywords', ''),
            'og_title' => $settings->getSetting('site_title', 'Organization CMS'),
            'og_description' => $settings->getSetting('site_description', ''),
            'og_image' => $settings->getSetting('site_logo', ''),
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $settings->getSetting('site_title', 'Organization CMS'),
            'twitter_description' => $settings->getSetting('site_description', ''),
            'twitter_image' => $settings->getSetting('site_logo', ''),
            'canonical_url' => current_url(),
            'robots' => 'index, follow',
        ];
        
        foreach ($defaults as $key => $value) {
            if (empty($seo[$key])) {
                $seo[$key] = $value;
            }
        }
        
        return $seo;
    }

    /**
     * Get structured data (JSON-LD)
     */
    public function getStructuredData($pageUrl, $pageData = [])
    {
        $seo = $this->getSeoByUrl($pageUrl);
        $settings = model('App\Models\SettingsModel');
        
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $seo['title'] ?? $settings->getSetting('site_title'),
            'description' => $seo['description'] ?? $settings->getSetting('site_description'),
            'url' => base_url($pageUrl),
        ];
        
        // Add organization data
        $orgData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $settings->getSetting('site_name', 'Organization CMS'),
            'url' => base_url(),
            'logo' => $settings->getSetting('site_logo') ? base_url($settings->getSetting('site_logo')) : '',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $settings->getSetting('site_phone', ''),
                'email' => $settings->getSetting('site_email', ''),
                'contactType' => 'Customer Service',
            ],
            'sameAs' => [
                $settings->getSetting('site_facebook', ''),
                $settings->getSetting('site_twitter', ''),
                $settings->getSetting('site_instagram', ''),
                $settings->getSetting('site_linkedin', ''),
            ],
        ];
        
        return [
            'page' => $data,
            'organization' => $orgData,
        ];
    }
}