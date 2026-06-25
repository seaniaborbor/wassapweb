<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonationModel;

class Donations extends BaseController
{
    protected $donationModel;
    protected $session;

    public function __construct()
    {
        $this->donationModel = new DonationModel();
        $this->session = session();
    }

    /**
     * List all donations
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->donationModel->orderBy('created_at', 'DESC');

        if ($status) {
            $builder->where('verification_status', $status);
        }

        if ($search) {
            $builder->like('donor_name', $search)
                ->orLike('email', $search)
                ->orLike('transaction_id', $search);
        }

        $data = [
            'title' => 'Manage Donations',
            'meta_description' => 'Manage organization donations',
            'donations' => $builder->paginate($perPage),
            'pager' => $this->donationModel->pager,
            'statistics' => $this->donationModel->getStatistics(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/donations/index', $data);
    }

    /**
     * Create new donation form
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Donation',
            'meta_description' => 'Record a new donation',
        ];

        return $this->renderAdminView('admin/donations/create', $data);
    }

    /**
     * Store new donation
     */
    public function store()
    {
        $rules = [
            'donor_name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'amount' => 'required|numeric|greater_than[0]',
            'payment_method' => 'required|in_list[bank_transfer,paypal,stripe,mpesa,cash]',
            'transaction_id' => 'permit_empty|max_length[255]',
            'verification_status' => 'required|in_list[pending,verified,rejected]',
            'notes' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $donationData = [
                'donor_name' => $this->request->getPost('donor_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'amount' => $this->request->getPost('amount'),
                'payment_method' => $this->request->getPost('payment_method'),
                'transaction_id' => $this->request->getPost('transaction_id'),
                'verification_status' => $this->request->getPost('verification_status'),
                'notes' => $this->request->getPost('notes'),
            ];

            if (!$this->donationModel->insert($donationData)) {
                throw new \Exception('Failed to record donation.');
            }

            // Send confirmation email if verified
            if ($donationData['verification_status'] === 'verified') {
                $this->sendDonationConfirmation($donationData);
            }

            return redirect()->to('/admin/donations')
                ->with('success', 'Donation recorded successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Donation creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to record donation. Please try again.');
        }
    }

    /**
     * Edit donation form
     */
    public function edit($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return redirect()->to('/admin/donations')
                ->with('error', 'Donation not found.');
        }

        $data = [
            'title' => 'Edit Donation',
            'meta_description' => 'Edit donation details',
            'donation' => $donation,
        ];

        return $this->renderAdminView('admin/donations/edit', $data);
    }

    /**
     * Update donation
     */
    public function update($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return redirect()->to('/admin/donations')
                ->with('error', 'Donation not found.');
        }

        $rules = [
            'donor_name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'amount' => 'required|numeric|greater_than[0]',
            'payment_method' => 'required|in_list[bank_transfer,paypal,stripe,mpesa,cash]',
            'transaction_id' => 'permit_empty|max_length[255]',
            'verification_status' => 'required|in_list[pending,verified,rejected]',
            'notes' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $donationData = [
                'donor_name' => $this->request->getPost('donor_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'amount' => $this->request->getPost('amount'),
                'payment_method' => $this->request->getPost('payment_method'),
                'transaction_id' => $this->request->getPost('transaction_id'),
                'verification_status' => $this->request->getPost('verification_status'),
                'notes' => $this->request->getPost('notes'),
            ];

            if (!$this->donationModel->update($id, $donationData)) {
                throw new \Exception('Failed to update donation.');
            }

            // Send confirmation email if status changed to verified
            if ($donationData['verification_status'] === 'verified' && $donation['verification_status'] !== 'verified') {
                $this->sendDonationConfirmation($donationData);
            }

            return redirect()->to('/admin/donations')
                ->with('success', 'Donation updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Donation update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update donation. Please try again.');
        }
    }

    /**
     * Delete donation
     */
    public function delete($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Donation not found.',
            ]);
        }

        try {
            if (!$this->donationModel->delete($id)) {
                throw new \Exception('Failed to delete donation.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Donation deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Donation deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete donation.',
            ]);
        }
    }

    /**
     * Verify donation
     */
    public function verify($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Donation not found.',
            ]);
        }

        try {
            $transactionId = $this->request->getPost('transaction_id');
            $result = $this->donationModel->verifyDonation($id, $transactionId);

            if (!$result) {
                throw new \Exception('Failed to verify donation.');
            }

            // Send confirmation email
            $donation['verification_status'] = 'verified';
            if ($transactionId) {
                $donation['transaction_id'] = $transactionId;
            }
            $this->sendDonationConfirmation($donation);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Donation verified successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Donation verification failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to verify donation.',
            ]);
        }
    }

    /**
     * Reject donation
     */
    public function reject($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Donation not found.',
            ]);
        }

        try {
            $reason = $this->request->getPost('reason');
            $result = $this->donationModel->rejectDonation($id, $reason);

            if (!$result) {
                throw new \Exception('Failed to reject donation.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Donation rejected successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Donation rejection failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to reject donation.',
            ]);
        }
    }

    /**
     * Send donation confirmation email
     */
    private function sendDonationConfirmation($donation)
    {
        try {
            $emailService = \Config\Services::email();
            
            $emailService->setTo($donation['email']);
            $emailService->setSubject('Donation Confirmation');
            
            $message = view('admin/donations/email_confirmation', [
                'donation' => $donation,
                'donor_name' => $donation['donor_name'],
                'amount' => number_format($donation['amount'], 2),
                'payment_method' => str_replace('_', ' ', ucfirst($donation['payment_method'])),
                'transaction_id' => $donation['transaction_id'] ?? 'N/A',
                'date' => date('F d, Y H:i:s'),
            ]);
            
            $emailService->setMessage($message);
            $emailService->send();
            
            log_message('info', 'Donation confirmation email sent to: ' . $donation['email']);
            
        } catch (\Exception $e) {
            log_message('error', 'Failed to send donation confirmation email: ' . $e->getMessage());
        }
    }

    /**
     * Export donations to CSV
     */
    public function export()
    {
        $status = $this->request->getGet('status');
        $csv = $this->donationModel->exportToCSV($status);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No donations found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="donations_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * View donation details
     */
    public function view($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return redirect()->to('/admin/donations')
                ->with('error', 'Donation not found.');
        }

        $data = [
            'title' => 'View Donation',
            'meta_description' => 'View donation details',
            'donation' => $donation,
        ];

        return $this->renderAdminView('admin/donations/view', $data);
    }

    /**
     * Get donation statistics for dashboard
     */
    public function getStats()
    {
        $stats = $this->donationModel->getStatistics();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Send donation receipt
     */
    public function sendReceipt($id)
    {
        $donation = $this->donationModel->find($id);
        
        if (!$donation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Donation not found.',
            ]);
        }

        if ($donation['verification_status'] !== 'verified') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only verified donations can send receipts.',
            ]);
        }

        try {
            $this->sendDonationConfirmation($donation);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Receipt sent successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Failed to send receipt: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to send receipt.',
            ]);
        }
    }
}