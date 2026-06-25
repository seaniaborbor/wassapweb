<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NewsletterModel;

class Newsletters extends BaseController
{
    protected $newsletterModel;
    protected $session;

    public function __construct()
    {
        $this->newsletterModel = new NewsletterModel();
        $this->session = session();
    }

    /**
     * List all subscribers
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->newsletterModel->orderBy('created_at', 'DESC');

        if ($status) {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->like('email', $search)
                ->orLike('name', $search);
        }

        $data = [
            'title' => 'Newsletter Subscribers',
            'meta_description' => 'Manage newsletter subscribers',
            'subscribers' => $builder->paginate($perPage),
            'pager' => $this->newsletterModel->pager,
            'statistics' => $this->newsletterModel->getStatistics(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/newsletters/index', $data);
    }

    /**
     * Add new subscriber form
     */
    public function create()
    {
        $data = [
            'title' => 'Add Subscriber',
            'meta_description' => 'Add a new newsletter subscriber',
        ];

        return $this->renderAdminView('admin/newsletters/create', $data);
    }

    /**
     * Store new subscriber
     */
    public function store()
    {
        $rules = [
            'email' => 'required|valid_email|max_length[255]|is_unique[newsletters.email]',
            'name' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[active,unsubscribed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $subscriberData = [
                'email' => $this->request->getPost('email'),
                'name' => $this->request->getPost('name'),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->newsletterModel->insert($subscriberData)) {
                throw new \Exception('Failed to add subscriber.');
            }

            return redirect()->to('/admin/newsletters')
                ->with('success', 'Subscriber added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Newsletter creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add subscriber. Please try again.');
        }
    }

    /**
     * Edit subscriber form
     */
    public function edit($id)
    {
        $subscriber = $this->newsletterModel->find($id);
        
        if (!$subscriber) {
            return redirect()->to('/admin/newsletters')
                ->with('error', 'Subscriber not found.');
        }

        $data = [
            'title' => 'Edit Subscriber',
            'meta_description' => 'Edit subscriber details',
            'subscriber' => $subscriber,
        ];

        return $this->renderAdminView('admin/newsletters/edit', $data);
    }

    /**
     * Update subscriber
     */
    public function update($id)
    {
        $subscriber = $this->newsletterModel->find($id);
        
        if (!$subscriber) {
            return redirect()->to('/admin/newsletters')
                ->with('error', 'Subscriber not found.');
        }

        $rules = [
            'email' => "required|valid_email|max_length[255]|is_unique[newsletters.email,id,{$id}]",
            'name' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[active,unsubscribed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $subscriberData = [
                'email' => $this->request->getPost('email'),
                'name' => $this->request->getPost('name'),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->newsletterModel->update($id, $subscriberData)) {
                throw new \Exception('Failed to update subscriber.');
            }

            return redirect()->to('/admin/newsletters')
                ->with('success', 'Subscriber updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Newsletter update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update subscriber. Please try again.');
        }
    }

    /**
     * Delete subscriber
     */
    public function delete($id)
    {
        $subscriber = $this->newsletterModel->find($id);
        
        if (!$subscriber) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subscriber not found.',
            ]);
        }

        try {
            if (!$this->newsletterModel->delete($id)) {
                throw new \Exception('Failed to delete subscriber.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Subscriber deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Newsletter deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete subscriber.',
            ]);
        }
    }

    /**
     * Toggle subscriber status
     */
    public function toggleStatus($id)
    {
        $subscriber = $this->newsletterModel->find($id);
        
        if (!$subscriber) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subscriber not found.',
            ]);
        }

        $newStatus = $subscriber['status'] === 'active' ? 'unsubscribed' : 'active';
        
        try {
            $this->newsletterModel->update($id, ['status' => $newStatus]);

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
     * Export subscribers to CSV
     */
    public function export()
    {
        $status = $this->request->getGet('status');
        $csv = $this->newsletterModel->exportToCSV($status);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No subscribers found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="subscribers_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Bulk import form
     */
    public function import()
    {
        $data = [
            'title' => 'Import Subscribers',
            'meta_description' => 'Import newsletter subscribers from CSV',
        ];

        return $this->renderAdminView('admin/newsletters/import', $data);
    }

    /**
     * Process bulk import
     */
    public function processImport()
    {
        $file = $this->request->getFile('csv_file');
        
        if (!$file || !$file->isValid()) {
            return redirect()->back()
                ->with('error', 'Please upload a valid CSV file.');
        }

        // Validate file type
        if ($file->getExtension() !== 'csv') {
            return redirect()->back()
                ->with('error', 'Please upload a CSV file.');
        }

        try {
            // Read CSV file
            $handle = fopen($file->getTempName(), 'r');
            $headers = fgetcsv($handle);
            
            // Validate headers
            $expectedHeaders = ['email', 'name'];
            if (!in_array('email', array_map('strtolower', $headers))) {
                fclose($handle);
                return redirect()->back()
                    ->with('error', 'CSV must contain an "email" column.');
            }
            
            $subscribers = [];
            while (($row = fgetcsv($handle)) !== false) {
                $data = array_combine($headers, $row);
                $subscribers[] = [
                    'email' => trim($data['email'] ?? ''),
                    'name' => trim($data['name'] ?? ''),
                ];
            }
            fclose($handle);
            
            if (empty($subscribers)) {
                return redirect()->back()
                    ->with('error', 'No subscribers found in CSV file.');
            }
            
            // Import subscribers
            $result = $this->newsletterModel->bulkImport($subscribers);
            
            $message = "{$result['imported']} subscribers imported successfully.";
            if ($result['failed'] > 0) {
                $message .= " {$result['failed']} failed.";
            }
            
            return redirect()->to('/admin/newsletters')
                ->with('success', $message);

        } catch (\Exception $e) {
            log_message('error', 'Import failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to import subscribers. Please check your CSV file format.');
        }
    }

    /**
     * Send newsletter form
     */
    public function send()
    {
        $data = [
            'title' => 'Send Newsletter',
            'meta_description' => 'Send newsletter to subscribers',
            'subscriberCount' => $this->newsletterModel->getSubscriberCount(),
        ];

        return $this->renderAdminView('admin/newsletters/send', $data);
    }

    /**
     * Process newsletter sending
     */
    public function sendBulk()
    {
        $rules = [
            'subject' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $subject = $this->request->getPost('subject');
        $content = $this->request->getPost('content');
        $testMode = $this->request->getPost('test_mode') ? true : false;
        $testEmail = $this->request->getPost('test_email');

        try {
            // Get subscribers
            if ($testMode && $testEmail) {
                $subscribers = [['email' => $testEmail, 'name' => 'Test User']];
            } else {
                $subscribers = $this->newsletterModel->getSubscribersForBlast();
                
                if (empty($subscribers)) {
                    return redirect()->back()
                        ->with('error', 'No active subscribers found.');
                }
            }

            $sent = 0;
            $failed = 0;
            $errors = [];

            // Send emails
            foreach ($subscribers as $subscriber) {
                try {
                    $emailService = \Config\Services::email();
                    
                    $emailService->setTo($subscriber['email']);
                    $emailService->setSubject($subject);
                    
                    // Prepare email content
                    $message = view('admin/newsletters/email_template', [
                        'subscriber' => $subscriber,
                        'subject' => $subject,
                        'content' => $content,
                        'unsubscribe_link' => base_url('newsletter/unsubscribe/' . urlencode($subscriber['email'])),
                    ]);
                    
                    $emailService->setMessage($message);
                    $emailService->send();
                    $sent++;
                    
                } catch (\Exception $e) {
                    $failed++;
                    $errors[] = "Failed to send to {$subscriber['email']}: " . $e->getMessage();
                    log_message('error', 'Newsletter send failed: ' . $e->getMessage());
                }
            }

            $message = "Newsletter sent to {$sent} subscribers.";
            if ($failed > 0) {
                $message .= " {$failed} failed.";
            }

            if ($testMode) {
                return redirect()->back()
                    ->with('success', "Test email sent to {$testEmail}.");
            }

            return redirect()->to('/admin/newsletters')
                ->with('success', $message);

        } catch (\Exception $e) {
            log_message('error', 'Newsletter send failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to send newsletter. Please try again.');
        }
    }

    /**
     * Preview newsletter
     */
    public function preview()
    {
        $subject = $this->request->getGet('subject') ?? 'Newsletter Preview';
        $content = $this->request->getGet('content') ?? 'This is a preview of your newsletter content.';

        $data = [
            'subject' => $subject,
            'content' => $content,
            'subscriber' => [
                'name' => 'Sample User',
                'email' => 'sample@example.com',
            ],
            'unsubscribe_link' => base_url('newsletter/unsubscribe/sample@example.com'),
            'is_preview' => true,
        ];

        return view('admin/newsletters/email_template', $data);
    }
}