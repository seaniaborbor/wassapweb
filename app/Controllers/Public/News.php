<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use App\Models\TagModel;

class News extends BaseController
{
    protected $postModel;
    protected $categoryModel;
    protected $tagModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->categoryModel = new CategoryModel();
        $this->tagModel = new TagModel();
    }

    public function index()
    {
        $perPage = 9;
        $page = $this->request->getGet('page') ?? 1;
        $category = $this->request->getGet('category');
        $tag = $this->request->getGet('tag');
        $search = $this->request->getGet('search');
        $month = $this->request->getGet('month');

        // Build query
        $builder = $this->postModel->where('status', 'published')
            ->orderBy('published_at', 'DESC');

        if ($category) {
            $builder->where('category_id', $category);
        }

        if ($tag) {
            $builder->join('post_tags', 'post_tags.post_id = posts.id')
                ->where('post_tags.tag_id', $tag);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('content', $search)
                ->orLike('excerpt', $search);
        }

        if ($month) {
            $parts = explode('-', $month);
            if (count($parts) == 2) {
                $builder->where('YEAR(published_at)', $parts[0])
                    ->where('MONTH(published_at)', $parts[1]);
            }
        }

        $posts = $builder->paginate($perPage);
        $pager = $this->postModel->pager;

        // Get categories with post counts
        $categories = $this->categoryModel->getActiveCategories();
        $categoryCounts = [];
        foreach ($categories as $cat) {
            $categoryCounts[$cat['id']] = $this->postModel->where('category_id', $cat['id'])
                ->where('status', 'published')
                ->countAllResults();
        }

        // Get popular posts (most viewed)
        $popularPosts = $this->postModel->where('status', 'published')
            ->orderBy('views', 'DESC')
            ->limit(5)
            ->findAll();

        // Get archive months
        $archiveMonths = $this->postModel->getArchiveMonths();

        // Get current category name
        $currentCategoryName = null;
        if ($category) {
            $cat = $this->categoryModel->find($category);
            $currentCategoryName = $cat ? $cat['name'] : null;
        }

        $data = [
            'title' => 'News - Heritage Trust',
            'meta_description' => 'Latest news, updates, and stories from Heritage Trust\'s humanitarian work around the world.',
            'posts' => $posts,
            'pager' => $pager,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'popularPosts' => $popularPosts,
            'archiveMonths' => $archiveMonths,
            'currentCategory' => $category,
            'currentCategoryName' => $currentCategoryName,
            'currentTag' => $tag,
            'search' => $search,
            'currentMonth' => $month,
            'totalPosts' => $this->postModel->where('status', 'published')->countAllResults(),
        ];

        return $this->renderPublicView('public/news/index', $data);
    }

    public function show($slug)
    {
        $post = $this->postModel->getPostBySlug($slug);
        
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Increment views
        $this->postModel->incrementViews($post['id']);

        // Get related posts
        $relatedPosts = $this->postModel->getRelatedPosts($post['id'], $post['category_id'], 3);

        // Get tags for this post
        $tags = $this->tagModel->getTagsForPost($post['id']);

        // Get previous and next posts
        $prevPost = $this->postModel->where('status', 'published')
            ->where('id <', $post['id'])
            ->orderBy('id', 'DESC')
            ->first();
        
        $nextPost = $this->postModel->where('status', 'published')
            ->where('id >', $post['id'])
            ->orderBy('id', 'ASC')
            ->first();

        $data = [
            'title' => $post['title'] . ' - Heritage Trust',
            'meta_description' => $post['meta_description'] ?? substr(strip_tags($post['content']), 0, 150),
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'tags' => $tags,
            'prevPost' => $prevPost,
            'nextPost' => $nextPost,
            'og_image' => $post['featured_image'] ?? null,
        ];

        return $this->renderPublicView('public/news/show', $data);
    }
}