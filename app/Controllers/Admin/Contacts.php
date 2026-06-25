<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contacts extends BaseController
{
    protected $contactModel;
    protected $session;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
        $this->session = session();
    }

    /**
     * List all contact messages
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->contactModel->orderBy('created_at', 'DESC');

        if ($status) {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->like('name', $search)
                ->orLike('email', $search)
                ->orLike('subject', $search)
                ->orLike('message', $search);
        }

        $data = [
            'title' => 'Contact Messages',
            'meta_description' => 'Manage contact messages',
            'messages' => $builder->paginate($perPage),
            'pager' => $this->contactModel->pager,
            'statistics' => $this->contactModel->getStatistics(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/contacts/index', $data);
    }

    /**
     * View message details
     */
    public function view($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return redirect()->to('/admin/contacts')
                ->with('error', 'Message not found.');
        }

        // Mark as read if unread
        if ($message['status'] === 'unread') {
            $this->contactModel->markAsRead($id);
            $message['status'] = 'read';
        }

        $data = [
            'title' => 'View Message',
            'meta_description' => 'View contact message details',
            'message' => $message,
        ];

        return $this->renderAdminView('admin/contacts/view', $data);
    }

    /**
     * Reply to message
     */
    public function reply($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return redirect()->to('/admin/contacts')
                ->with('error', 'Message not found.');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'reply_subject' => 'required|min_length[3]|max_length[255]',
                'reply_message' => 'required|min_length[10]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            try {
                $emailService = \Config\Services::email();
                
                $emailService->setTo($message['email']);
                $emailService->setSubject($this->request->getPost('reply_subject'));
                
                $replyMessage = view('admin/contacts/reply_email', [
                    'message' => $message,
                    'reply_subject' => $this->request->getPost('reply_subject'),
                    'reply_message' => $this->request->getPost('reply_message'),
                    'sender_name' => $this->session->get('userName'),
                ]);
                
                $emailService->setMessage($replyMessage);
                $emailService->send();

                // Mark as replied
                $this->contactModel->markAsReplied($id);

                return redirect()->to('/admin/contacts')
                    ->with('success', 'Reply sent successfully.');

            } catch (\Exception $e) {
                log_message('error', 'Reply failed: ' . $e->getMessage());
                
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to send reply. Please try again.');
            }
        }

        $data = [
            'title' => 'Reply to Message',
            'meta_description' => 'Reply to contact message',
            'message' => $message,
        ];

        return $this->renderAdminView('admin/contacts/reply', $data);
    }

    /**
     * Delete message
     */
    public function delete($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        try {
            if (!$this->contactModel->delete($id)) {
                throw new \Exception('Failed to delete message.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Message deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Contact deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete message.',
            ]);
        }
    }

    /**
     * Bulk delete messages
     */
    public function bulkDelete()
    {
        $ids = $this->request->getPost('ids');
        
        if (empty($ids)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No messages selected.',
            ]);
        }

        try {
            $deleted = 0;
            foreach ($ids as $id) {
                if ($this->contactModel->delete($id)) {
                    $deleted++;
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => "{$deleted} messages deleted successfully.",
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Bulk delete failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete messages.',
            ]);
        }
    }

    /**
     * Mark as read
     */
    public function markRead($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        try {
            $this->contactModel->markAsRead($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Message marked as read.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mark read failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark message as read.',
            ]);
        }
    }

    /**
     * Mark as unread
     */
    public function markUnread($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        try {
            $this->contactModel->update($id, ['status' => 'unread']);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Message marked as unread.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mark unread failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark message as unread.',
            ]);
        }
    }

    /**
     * Export messages to CSV
     */
    public function export()
    {
        $status = $this->request->getGet('status');
        $csv = $this->contactModel->exportToCSV($status);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No messages found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="contacts_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Send auto-reply
     */
    public function autoReply($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        try {
            $result = $this->contactModel->sendAutoReply($id);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Auto-reply sent successfully.',
                ]);
            } else {
                throw new \Exception('Auto-reply failed.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Auto-reply failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to send auto-reply.',
            ]);
        }
    }

    /**
     * Get message statistics for dashboard
     */
    public function getStats()
    {
        $stats = $this->contactModel->getStatistics();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Toggle message status
     */
    public function toggleStatus($id)
    {
        $message = $this->contactModel->find($id);
        
        if (!$message) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        $statusMap = [
            'unread' => 'read',
            'read' => 'unread',
            'replied' => 'read',
        ];

        $newStatus = $statusMap[$message['status']] ?? 'read';
        
        try {
            $this->contactModel->update($id, ['status' => $newStatus]);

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
}