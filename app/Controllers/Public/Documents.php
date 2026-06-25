<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\DocumentModel;

class Documents extends BaseController
{
    protected $documentModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
    }

    public function index()
    {
        $perPage = 12;
        $page = $this->request->getGet('page') ?? 1;
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->documentModel->where('status', 'active')
            ->orderBy('created_at', 'DESC');

        if ($category) {
            $builder->where('category', $category);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('description', $search)
                ->orLike('category', $search);
        }

        $documents = $builder->paginate($perPage);
        $pager = $this->documentModel->pager;

        // Get all categories
        $categories = $this->documentModel->getCategories();

        // Get featured documents (most downloaded)
        $featuredDocuments = $this->documentModel->where('status', 'active')
            ->orderBy('downloads', 'DESC')
            ->limit(3)
            ->findAll();

        // Get total documents count
        $totalDocuments = $this->documentModel->where('status', 'active')->countAllResults();

        $data = [
            'title' => 'Documents - Heritage Trust',
            'meta_description' => 'Access our publications, reports, policies, and resources.',
            'documents' => $documents,
            'pager' => $pager,
            'categories' => $categories,
            'featuredDocuments' => $featuredDocuments,
            'currentCategory' => $category,
            'search' => $search,
            'totalDocuments' => $totalDocuments,
        ];

        return $this->renderPublicView('public/documents/index', $data);
    }

    public function download($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document || $document['status'] !== 'active') {
            return redirect()->to('/documents')
                ->with('error', 'Document not available.');
        }

        $filePath = WRITEPATH . '../public/' . $document['file_path'];
        
        if (!file_exists($filePath)) {
            return redirect()->to('/documents')
                ->with('error', 'File not found.');
        }

        // Increment download count
        $this->documentModel->incrementDownloads($id);

        return $this->response->download($filePath, null);
    }
}