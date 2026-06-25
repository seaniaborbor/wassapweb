<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    protected $galleryModel;

    public function __construct()
    {
        $this->galleryModel = new GalleryModel();
    }

    public function index()
    {
        $perPage = 12;
        $page = $this->request->getGet('page') ?? 1;
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->galleryModel->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->orderBy('created_at', 'DESC');

        if ($category) {
            $builder->where('category', $category);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('description', $search)
                ->orLike('category', $search);
        }

        $items = $builder->paginate($perPage);
        $pager = $this->galleryModel->pager;

        // Get featured items for the hero section
        $featuredItems = $this->galleryModel->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit(3)
            ->findAll();

        // Get all categories
        $categories = $this->galleryModel->getCategories();

        $data = [
            'title' => 'Gallery - Heritage Trust',
            'meta_description' => 'Browse our gallery of humanitarian work, community impact, and moments that matter.',
            'items' => $items,
            'pager' => $pager,
            'featuredItems' => $featuredItems,
            'categories' => $categories,
            'currentCategory' => $category,
            'search' => $search,
            'totalItems' => $this->galleryModel->where('status', 'active')->countAllResults(),
        ];

        return $this->renderPublicView('public/gallery/index', $data);
    }
}