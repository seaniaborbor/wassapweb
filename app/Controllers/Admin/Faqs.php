<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FaqModel;

class Faqs extends BaseController
{
    protected $faqModel;
    protected $session;

    public function __construct()
    {
        $this->faqModel = new FaqModel();
        $this->session = session();
    }

    /**
     * List all FAQs
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->faqModel->orderBy('order', 'ASC');

        if ($category) {
            $builder->where('category', $category);
        }

        if ($search) {
            $builder->like('question', $search)
                ->orLike('answer', $search)
                ->orLike('category', $search);
        }

        $data = [
            'title' => 'Manage FAQs',
            'meta_description' => 'Manage frequently asked questions',
            'faqs' => $builder->paginate($perPage),
            'pager' => $this->faqModel->pager,
            'statistics' => $this->faqModel->getStatistics(),
            'categories' => $this->faqModel->getCategories(),
            'currentCategory' => $category,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/faqs/index', $data);
    }

    /**
     * Create new FAQ form
     */
    public function create()
    {
        $data = [
            'title' => 'Add New FAQ',
            'meta_description' => 'Add a new frequently asked question',
            'categories' => $this->faqModel->getCategories(),
        ];

        return $this->renderAdminView('admin/faqs/create', $data);
    }

    /**
     * Store new FAQ
     */
    public function store()
    {
        $rules = [
            'question' => 'required|min_length[5]|max_length[255]',
            'answer' => 'required|min_length[10]',
            'category' => 'permit_empty|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $faqData = [
                'question' => $this->request->getPost('question'),
                'answer' => $this->request->getPost('answer'),
                'category' => $this->request->getPost('category'),
                'order' => $this->faqModel->getNextOrder(),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->faqModel->insert($faqData)) {
                throw new \Exception('Failed to create FAQ.');
            }

            return redirect()->to('/admin/faqs')
                ->with('success', 'FAQ added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'FAQ creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add FAQ. Please try again.');
        }
    }

    /**
     * Edit FAQ form
     */
    public function edit($id)
    {
        $faq = $this->faqModel->find($id);
        
        if (!$faq) {
            return redirect()->to('/admin/faqs')
                ->with('error', 'FAQ not found.');
        }

        $data = [
            'title' => 'Edit FAQ',
            'meta_description' => 'Edit frequently asked question',
            'faq' => $faq,
            'categories' => $this->faqModel->getCategories(),
        ];

        return $this->renderAdminView('admin/faqs/edit', $data);
    }

    /**
     * Update FAQ
     */
    public function update($id)
    {
        $faq = $this->faqModel->find($id);
        
        if (!$faq) {
            return redirect()->to('/admin/faqs')
                ->with('error', 'FAQ not found.');
        }

        $rules = [
            'question' => 'required|min_length[5]|max_length[255]',
            'answer' => 'required|min_length[10]',
            'category' => 'permit_empty|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $faqData = [
                'question' => $this->request->getPost('question'),
                'answer' => $this->request->getPost('answer'),
                'category' => $this->request->getPost('category'),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->faqModel->update($id, $faqData)) {
                throw new \Exception('Failed to update FAQ.');
            }

            return redirect()->to('/admin/faqs')
                ->with('success', 'FAQ updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'FAQ update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update FAQ. Please try again.');
        }
    }

    /**
     * Delete FAQ
     */
    public function delete($id)
    {
        $faq = $this->faqModel->find($id);
        
        if (!$faq) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'FAQ not found.',
            ]);
        }

        try {
            if (!$this->faqModel->delete($id)) {
                throw new \Exception('Failed to delete FAQ.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'FAQ deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'FAQ deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete FAQ.',
            ]);
        }
    }

    /**
     * Toggle FAQ status
     */
    public function toggleStatus($id)
    {
        $faq = $this->faqModel->find($id);
        
        if (!$faq) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'FAQ not found.',
            ]);
        }

        $newStatus = $faq['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->faqModel->update($id, ['status' => $newStatus]);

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
     * Update order (AJAX)
     */
    public function updateOrder()
    {
        $orderData = $this->request->getPost('order');
        
        if (empty($orderData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No order data provided.',
            ]);
        }

        $result = $this->faqModel->reorder($orderData);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order updated successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update order.',
        ]);
    }

    /**
     * Export FAQs to CSV
     */
    public function export()
    {
        $category = $this->request->getGet('category');
        $csv = $this->faqModel->exportToCSV($category);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No FAQs found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="faqs_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Get FAQ statistics for dashboard
     */
    public function getStats()
    {
        $stats = $this->faqModel->getStatistics();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Bulk delete FAQs
     */
    public function bulkDelete()
    {
        $ids = $this->request->getPost('ids');
        
        if (empty($ids)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No FAQs selected.',
            ]);
        }

        try {
            $deleted = 0;
            foreach ($ids as $id) {
                if ($this->faqModel->delete($id)) {
                    $deleted++;
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => "{$deleted} FAQs deleted successfully.",
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Bulk delete failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete FAQs.',
            ]);
        }
    }

    /**
     * Preview FAQ on frontend
     */
    public function preview()
    {
        $faqs = $this->faqModel->getActiveFaqs();
        
        $data = [
            'title' => 'FAQ Preview',
            'faqs' => $faqs,
            'categories' => $this->faqModel->getCategories(),
        ];

        return view('admin/faqs/preview', $data);
    }
}