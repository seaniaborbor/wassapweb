<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SeoModel;

class Seo extends BaseController
{
    protected $seoModel;
    protected $session;

    public function __construct()
    {
        $this->seoModel = new SeoModel();
        $this->session = session();
    }

    /**
     * List all SEO metadata
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $type = $this->request->getGet('type');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->seoModel->orderBy('page_type', 'ASC')
            ->orderBy('page_url', 'ASC');

        if ($type) {
            $builder->where('page_type', $type);
        }

        if ($search) {
            $builder->like('page_url', $search)
                ->orLike('title', $search)
                ->orLike('description', $search);
        }

        $data = [
            'title' => 'SEO Management',
            'meta_description' => 'Manage SEO metadata for all pages',
            'seoData' => $builder->paginate($perPage),
            'pager' => $this->seoModel->pager,
            'statistics' => $this->seoModel->getStatistics(),
            'currentType' => $type,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/seo/index', $data);
    }

    /**
     * Create new SEO metadata form
     */
    public function create()
    {
        $data = [
            'title' => 'Add SEO Metadata',
            'meta_description' => 'Add SEO metadata for a new page',
            'page_types' => [
                'home' => 'Home Page',
                'page' => 'Page',
                'post' => 'Blog Post',
                'category' => 'Category',
                'tag' => 'Tag',
                'event' => 'Event',
                'product' => 'Product',
                'other' => 'Other',
            ],
        ];

        return $this->renderAdminView('admin/seo/create', $data);
    }

    /**
     * Store new SEO metadata
     */
    public function store()
    {
        $rules = [
            'page_url' => 'required|max_length[255]|is_unique[seo_metadata.page_url]',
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

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $seoData = [
                'page_url' => $this->request->getPost('page_url'),
                'page_type' => $this->request->getPost('page_type'),
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'keywords' => $this->request->getPost('keywords'),
                'og_title' => $this->request->getPost('og_title') ?: $this->request->getPost('title'),
                'og_description' => $this->request->getPost('og_description') ?: $this->request->getPost('description'),
                'og_image' => $this->request->getPost('og_image'),
                'og_type' => $this->request->getPost('og_type') ?: 'website',
                'twitter_card' => $this->request->getPost('twitter_card') ?: 'summary_large_image',
                'twitter_title' => $this->request->getPost('twitter_title') ?: $this->request->getPost('title'),
                'twitter_description' => $this->request->getPost('twitter_description') ?: $this->request->getPost('description'),
                'twitter_image' => $this->request->getPost('twitter_image'),
                'canonical_url' => $this->request->getPost('canonical_url'),
                'robots' => $this->request->getPost('robots') ?: 'index, follow',
                'is_active' => $this->request->getPost('is_active'),
            ];

            if (!$this->seoModel->insert($seoData)) {
                throw new \Exception('Failed to add SEO metadata.');
            }

            // Generate sitemap
            $this->seoModel->generateSitemap();

            return redirect()->to('/admin/seo')
                ->with('success', 'SEO metadata added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'SEO creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add SEO metadata. Please try again.');
        }
    }

    /**
     * Edit SEO metadata form
     */
    public function edit($id)
    {
        $seo = $this->seoModel->find($id);
        
        if (!$seo) {
            return redirect()->to('/admin/seo')
                ->with('error', 'SEO metadata not found.');
        }

        $data = [
            'title' => 'Edit SEO Metadata',
            'meta_description' => 'Edit SEO metadata',
            'seo' => $seo,
            'page_types' => [
                'home' => 'Home Page',
                'page' => 'Page',
                'post' => 'Blog Post',
                'category' => 'Category',
                'tag' => 'Tag',
                'event' => 'Event',
                'product' => 'Product',
                'other' => 'Other',
            ],
        ];

        return $this->renderAdminView('admin/seo/edit', $data);
    }

    /**
     * Update SEO metadata
     */
    public function update($id)
    {
        $seo = $this->seoModel->find($id);
        
        if (!$seo) {
            return redirect()->to('/admin/seo')
                ->with('error', 'SEO metadata not found.');
        }

        $rules = [
            'page_url' => "required|max_length[255]|is_unique[seo_metadata.page_url,id,{$id}]",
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

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $seoData = [
                'page_url' => $this->request->getPost('page_url'),
                'page_type' => $this->request->getPost('page_type'),
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'keywords' => $this->request->getPost('keywords'),
                'og_title' => $this->request->getPost('og_title'),
                'og_description' => $this->request->getPost('og_description'),
                'og_image' => $this->request->getPost('og_image'),
                'og_type' => $this->request->getPost('og_type'),
                'twitter_card' => $this->request->getPost('twitter_card'),
                'twitter_title' => $this->request->getPost('twitter_title'),
                'twitter_description' => $this->request->getPost('twitter_description'),
                'twitter_image' => $this->request->getPost('twitter_image'),
                'canonical_url' => $this->request->getPost('canonical_url'),
                'robots' => $this->request->getPost('robots'),
                'is_active' => $this->request->getPost('is_active'),
            ];

            if (!$this->seoModel->update($id, $seoData)) {
                throw new \Exception('Failed to update SEO metadata.');
            }

            // Generate sitemap
            $this->seoModel->generateSitemap();

            return redirect()->to('/admin/seo')
                ->with('success', 'SEO metadata updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'SEO update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update SEO metadata. Please try again.');
        }
    }

    /**
     * Delete SEO metadata
     */
    public function delete($id)
    {
        $seo = $this->seoModel->find($id);
        
        if (!$seo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'SEO metadata not found.',
            ]);
        }

        try {
            if (!$this->seoModel->delete($id)) {
                throw new \Exception('Failed to delete SEO metadata.');
            }

            // Generate sitemap
            $this->seoModel->generateSitemap();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'SEO metadata deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'SEO deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete SEO metadata.',
            ]);
        }
    }

    /**
     * Toggle SEO status
     */
    public function toggleStatus($id)
    {
        $seo = $this->seoModel->find($id);
        
        if (!$seo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'SEO metadata not found.',
            ]);
        }

        $newStatus = $seo['is_active'] ? 0 : 1;
        
        try {
            $this->seoModel->update($id, ['is_active' => $newStatus]);

            // Generate sitemap
            $this->seoModel->generateSitemap();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update status.',
            ]);
        }
    }

    /**
     * Generate sitemap
     */
    public function generateSitemap()
    {
        try {
            $sitemap = $this->seoModel->generateSitemap();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Sitemap generated successfully.',
                'url' => base_url('sitemap.xml'),
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Sitemap generation failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to generate sitemap.',
            ]);
        }
    }

    /**
     * Generate robots.txt
     */
    public function generateRobots()
    {
        try {
            $robots = $this->seoModel->generateRobots();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'robots.txt generated successfully.',
                'url' => base_url('robots.txt'),
            ]);

        } catch (\Exception $e) {
            log_message('error', 'robots.txt generation failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to generate robots.txt.',
            ]);
        }
    }

    /**
     * Export SEO data to CSV
     */
    public function export()
    {
        $csv = $this->seoModel->exportToCSV();
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No SEO data found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="seo_data_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * SEO analysis
     */
    public function analysis()
    {
        $seoData = $this->seoModel->findAll();
        $analysis = [];
        
        foreach ($seoData as $seo) {
            $issues = [];
            
            // Check title length
            if (!empty($seo['title'])) {
                $titleLength = strlen($seo['title']);
                if ($titleLength < 30) {
                    $issues[] = 'Title is too short (less than 30 characters)';
                } elseif ($titleLength > 60) {
                    $issues[] = 'Title is too long (more than 60 characters)';
                }
            }
            
            // Check description length
            if (!empty($seo['description'])) {
                $descLength = strlen($seo['description']);
                if ($descLength < 70) {
                    $issues[] = 'Description is too short (less than 70 characters)';
                } elseif ($descLength > 160) {
                    $issues[] = 'Description is too long (more than 160 characters)';
                }
            }
            
            // Check for missing fields
            if (empty($seo['title'])) {
                $issues[] = 'Missing title';
            }
            if (empty($seo['description'])) {
                $issues[] = 'Missing description';
            }
            
            $analysis[] = [
                'url' => $seo['page_url'],
                'type' => $seo['page_type'],
                'issues' => $issues,
                'score' => count($issues) === 0 ? 100 : max(0, 100 - (count($issues) * 10)),
            ];
        }
        
        $data = [
            'title' => 'SEO Analysis',
            'meta_description' => 'SEO analysis report',
            'analysis' => $analysis,
        ];

        return $this->renderAdminView('admin/seo/analysis', $data);
    }
}