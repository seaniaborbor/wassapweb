<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\FaqModel;

class Faq extends BaseController
{
    protected $faqModel;

    public function __construct()
    {
        $this->faqModel = new FaqModel();
    }

    public function index()
    {
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->faqModel->where('status', 'active')
            ->orderBy('order', 'ASC');

        if ($category) {
            $builder->where('category', $category);
        }

        if ($search) {
            $builder->like('question', $search)
                ->orLike('answer', $search)
                ->orLike('category', $search);
        }

        $faqs = $builder->findAll();

        // Get all categories with counts
        $categories = $this->faqModel->getCategories();
        $categoryCounts = [];
        foreach ($categories as $cat) {
            $count = $this->faqModel->where('category', $cat['category'])
                ->where('status', 'active')
                ->countAllResults();
            $categoryCounts[$cat['category']] = $count;
        }

        // Get popular FAQs (most viewed - if you have a views field)
        // For now, get recent FAQs
        $popularFaqs = $this->faqModel->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();

        $data = [
            'title' => 'FAQ - Heritage Trust',
            'meta_description' => 'Frequently asked questions about Heritage Trust, membership, donations, and our work.',
            'faqs' => $faqs,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'popularFaqs' => $popularFaqs,
            'currentCategory' => $category,
            'search' => $search,
            'totalFaqs' => $this->faqModel->where('status', 'active')->countAllResults(),
        ];

        return $this->renderPublicView('public/faq/index', $data);
    }
}