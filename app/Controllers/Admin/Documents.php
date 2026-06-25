<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DocumentModel;

class Documents extends BaseController
{
    protected $documentModel;
    protected $session;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->session = session();
    }

    /**
     * List all documents
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->documentModel->orderBy('created_at', 'DESC');

        if ($category) {
            $builder->where('category', $category);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('description', $search)
                ->orLike('category', $search);
        }

        $data = [
            'title' => 'Manage Documents',
            'meta_description' => 'Manage organization documents',
            'documents' => $builder->paginate($perPage),
            'pager' => $this->documentModel->pager,
            'statistics' => $this->documentModel->getStatistics(),
            'categories' => $this->documentModel->getCategories(),
            'currentCategory' => $category,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/documents/index', $data);
    }

    /**
     * Create new document form
     */
    public function create()
    {
        $data = [
            'title' => 'Upload Document',
            'meta_description' => 'Upload a new document',
            'categories' => $this->documentModel->getCategories(),
        ];

        return $this->renderAdminView('admin/documents/create', $data);
    }

    /**
     * Store new document
     */
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'category' => 'permit_empty|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
            'file' => 'uploaded[file]|max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,gif,zip,rar]',
        ];

        $messages = [
            'file' => [
                'uploaded' => 'Please select a file to upload.',
                'max_size' => 'File size cannot exceed 10MB.',
                'ext_in' => 'File type not allowed. Please upload a valid document.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Handle file upload
            $file = $this->request->getFile('file');
            
            if (!$file || !$file->isValid()) {
                throw new \Exception('Invalid file upload. Error: ' . ($file ? $file->getErrorString() : 'No file'));
            }

            // Generate unique filename
            $originalName = $file->getClientName();
            $extension = $file->getExtension();
            $newName = 'doc_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
            $path = 'assets/uploads/documents/';

            // Create directory if not exists
            $fullPath = WRITEPATH . '../public/' . $path;
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0777, true);
            }

            // Move file
            if (!$file->move($fullPath, $newName)) {
                throw new \Exception('Failed to move uploaded file.');
            }

            // Get file size
            $fileSize = $file->getSize();
            $fileType = $file->getMimeType();

            // Prepare document data
            $documentData = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'file_name' => $originalName,
                'file_path' => '/' . $path . $newName,
                'file_size' => $this->formatFileSize($fileSize),
                'file_type' => $fileType,
                'category' => $this->request->getPost('category'),
                'status' => $this->request->getPost('status'),
                'downloads' => 0,
            ];

            if (!$this->documentModel->insert($documentData)) {
                // Delete the uploaded file if database insert fails
                if (file_exists($fullPath . $newName)) {
                    unlink($fullPath . $newName);
                }
                throw new \Exception('Failed to save document to database.');
            }

            return redirect()->to('/admin/documents')
                ->with('success', 'Document uploaded successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Document upload failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to upload document: ' . $e->getMessage());
        }
    }

    /**
     * Edit document form
     */
    public function edit($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return redirect()->to('/admin/documents')
                ->with('error', 'Document not found.');
        }

        $data = [
            'title' => 'Edit Document',
            'meta_description' => 'Edit document details',
            'document' => $document,
            'categories' => $this->documentModel->getCategories(),
        ];

        return $this->renderAdminView('admin/documents/edit', $data);
    }

    /**
     * Update document
     */
    public function update($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return redirect()->to('/admin/documents')
                ->with('error', 'Document not found.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'category' => 'permit_empty|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        // Add file validation if a new file is uploaded
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules['file'] = 'max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,gif,zip,rar]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $documentData = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'category' => $this->request->getPost('category'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle file upload if new file is provided
            $file = $this->request->getFile('file');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Delete old file
                if ($document['file_path'] && file_exists(WRITEPATH . '../public/' . $document['file_path'])) {
                    unlink(WRITEPATH . '../public/' . $document['file_path']);
                }

                // Upload new file
                $originalName = $file->getClientName();
                $extension = $file->getExtension();
                $newName = 'doc_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
                $path = 'assets/uploads/documents/';

                $fullPath = WRITEPATH . '../public/' . $path;
                if (!is_dir($fullPath)) {
                    mkdir($fullPath, 0777, true);
                }

                if (!$file->move($fullPath, $newName)) {
                    throw new \Exception('Failed to move uploaded file.');
                }

                $documentData['file_name'] = $originalName;
                $documentData['file_path'] = '/' . $path . $newName;
                $documentData['file_size'] = $this->formatFileSize($file->getSize());
                $documentData['file_type'] = $file->getMimeType();
            }

            if (!$this->documentModel->update($id, $documentData)) {
                throw new \Exception('Failed to update document.');
            }

            return redirect()->to('/admin/documents')
                ->with('success', 'Document updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Document update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update document. Please try again.');
        }
    }

    /**
     * Delete document
     */
    public function delete($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found.',
            ]);
        }

        try {
            // Delete file
            if ($document['file_path'] && file_exists(WRITEPATH . '../public/' . $document['file_path'])) {
                unlink(WRITEPATH . '../public/' . $document['file_path']);
            }

            // Delete document (soft delete)
            if (!$this->documentModel->delete($id)) {
                throw new \Exception('Failed to delete document.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete document.',
            ]);
        }
    }

    /**
     * Download document
     */
    public function download($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document || $document['status'] !== 'active') {
            return redirect()->to('/admin/documents')
                ->with('error', 'Document not available.');
        }

        $filePath = WRITEPATH . '../public/' . $document['file_path'];
        
        if (!file_exists($filePath)) {
            return redirect()->to('/admin/documents')
                ->with('error', 'File not found.');
        }

        // Increment download count
        $this->documentModel->incrementDownloads($id);

        return $this->response->download($filePath, null);
    }

    /**
     * Toggle document status
     */
    public function toggleStatus($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found.',
            ]);
        }

        $newStatus = $document['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->documentModel->update($id, ['status' => $newStatus]);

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
     * Export documents to CSV
     */
    public function export()
    {
        $csv = $this->documentModel->exportToCSV();
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No documents found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="documents_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Format file size
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * View document details
     */
    public function view($id)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return redirect()->to('/admin/documents')
                ->with('error', 'Document not found.');
        }

        $data = [
            'title' => 'View Document',
            'meta_description' => 'View document details',
            'document' => $document,
            'file_icon' => $this->documentModel->getFileIcon($document['file_name']),
            'file_color' => $this->documentModel->getFileColor($document['file_name']),
        ];

        return $this->renderAdminView('admin/documents/view', $data);
    }

    /**
     * Bulk delete documents
     */
    public function bulkDelete()
    {
        $ids = $this->request->getPost('ids');
        
        if (empty($ids)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No documents selected.',
            ]);
        }

        try {
            $deleted = 0;
            foreach ($ids as $id) {
                $document = $this->documentModel->find($id);
                if ($document) {
                    // Delete file
                    if ($document['file_path'] && file_exists(WRITEPATH . '../public/' . $document['file_path'])) {
                        unlink(WRITEPATH . '../public/' . $document['file_path']);
                    }
                    if ($this->documentModel->delete($id)) {
                        $deleted++;
                    }
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => "{$deleted} documents deleted successfully.",
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Bulk delete failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete documents.',
            ]);
        }
    }

    /**
     * Get document statistics for dashboard
     */
    public function getStats()
    {
        $stats = $this->documentModel->getStatistics();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
        ]);
    }
}