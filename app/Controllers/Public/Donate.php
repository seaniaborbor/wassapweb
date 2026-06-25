<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\DonationModel;

class Donate extends BaseController
{
    protected $donationModel;

    public function __construct()
    {
        $this->donationModel = new DonationModel();
    }

    public function index()
    {
        // Get donation statistics
        $donationStats = $this->donationModel->getStatistics();
        
        // Get recent donations (for transparency)
        $recentDonations = $this->donationModel->where('verification_status', 'verified')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Impact examples
        $impactExamples = $this->getImpactExamples();

        $data = [
            'title' => 'Donate - Heritage Trust',
            'meta_description' => 'Support our humanitarian mission through donations. Every contribution makes a difference.',
            'totalDonations' => $donationStats['verified'] ?? 0,
            'totalAmount' => $donationStats['verified_amount'] ?? 0,
            'recentDonations' => $recentDonations,
            'impactExamples' => $impactExamples,
        ];

        return $this->renderPublicView('public/donate/index', $data);
    }

    public function submit()
    {
        $rules = [
            'donor_name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'amount' => 'required|numeric|greater_than[0]',
            'currency' => 'permit_empty|in_list[USD,EUR,GBP,KES,NGN,ZAR]',
            'payment_method' => 'required|in_list[bank_transfer,paypal,stripe,mpesa,cash]',
            'purpose' => 'permit_empty|max_length[255]',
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
                'verification_status' => 'pending',
                'notes' => $this->request->getPost('notes') ?? '',
            ];

            // Add purpose/transaction note if provided
            if ($this->request->getPost('purpose')) {
                $donationData['notes'] = 'Purpose: ' . $this->request->getPost('purpose') . "\n" . $donationData['notes'];
            }

            $this->donationModel->insert($donationData);

            // Send confirmation email
            $this->sendConfirmationEmail($donationData);

            return redirect()->to('/donate')
                ->with('success', 'Thank you for your donation! Your contribution will be verified shortly and you will receive a confirmation email.');

        } catch (\Exception $e) {
            log_message('error', 'Donation submission failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to process donation. Please try again.');
        }
    }

    private function sendConfirmationEmail($data)
    {
        try {
            $emailService = \Config\Services::email();
            
            $emailService->setTo($data['email']);
            $emailService->setSubject('Donation Received - Heritage Trust');
            
            $message = view('public/emails/donation_confirmation', [
                'name' => $data['donor_name'],
                'amount' => number_format($data['amount'], 2),
                'payment_method' => str_replace('_', ' ', ucfirst($data['payment_method'])),
                'date' => date('F d, Y H:i:s'),
            ]);
            
            $emailService->setMessage($message);
            $emailService->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Donation confirmation email failed: ' . $e->getMessage());
        }
    }

    private function getImpactExamples()
    {
        return [
            [
                'amount' => 10,
                'description' => 'provides school supplies for one child',
                'icon' => 'bi-book',
            ],
            [
                'amount' => 25,
                'description' => 'feeds a family of four for a week',
                'icon' => 'bi-basket',
            ],
            [
                'amount' => 50,
                'description' => 'supports a community health workshop',
                'icon' => 'bi-heart-pulse',
            ],
            [
                'amount' => 100,
                'description' => 'provides clean water for a village',
                'icon' => 'bi-droplet',
            ],
            [
                'amount' => 250,
                'description' => 'funds a teacher training program',
                'icon' => 'bi-person-workspace',
            ],
            [
                'amount' => 500,
                'description' => 'supports a small community project',
                'icon' => 'bi-people',
            ],
        ];
    }
}