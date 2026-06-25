<?php

namespace App\Models;

use CodeIgniter\Model;

class DonationModel extends Model
{
    protected $table = 'donations';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'donor_name',
        'email',
        'phone',
        'amount',
        'payment_method',
        'transaction_id',
        'verification_status',
        'notes',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'donor_name' => 'required|min_length[2]|max_length[255]',
        'email' => 'required|valid_email|max_length[255]',
        'phone' => 'permit_empty|max_length[20]',
        'amount' => 'required|numeric|greater_than[0]',
        'payment_method' => 'required|in_list[bank_transfer,paypal,stripe,mpesa,cash]',
        'transaction_id' => 'permit_empty|max_length[255]',
        'verification_status' => 'required|in_list[pending,verified,rejected]',
        'notes' => 'permit_empty|max_length[1000]',
    ];
    
    protected $validationMessages = [
        'donor_name' => [
            'required' => 'Donor name is required.',
        ],
        'email' => [
            'valid_email' => 'Please enter a valid email address.',
        ],
        'amount' => [
            'required' => 'Donation amount is required.',
            'numeric' => 'Amount must be a number.',
            'greater_than' => 'Amount must be greater than 0.',
        ],
        'payment_method' => [
            'required' => 'Please select a payment method.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get verified donations
     */
    public function getVerifiedDonations($limit = null, $offset = 0)
    {
        $builder = $this->where('verification_status', 'verified')
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get donations by status
     */
    public function getDonationsByStatus($status, $limit = null)
    {
        $builder = $this->where('verification_status', $status)
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get total donations by status
     */
    public function getTotalByStatus()
    {
        $builder = $this->db->table('donations');
        $builder->select('verification_status, COUNT(*) as count, SUM(amount) as total')
            ->where('deleted_at', null)
            ->groupBy('verification_status');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get donation statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $totalAmount = $this->selectSum('amount')->first()['amount'] ?? 0;
        
        $verified = $this->where('verification_status', 'verified')->countAllResults();
        $verifiedAmount = $this->where('verification_status', 'verified')
            ->selectSum('amount')
            ->first()['amount'] ?? 0;
        
        $pending = $this->where('verification_status', 'pending')->countAllResults();
        $pendingAmount = $this->where('verification_status', 'pending')
            ->selectSum('amount')
            ->first()['amount'] ?? 0;
        
        $rejected = $this->where('verification_status', 'rejected')->countAllResults();
        $rejectedAmount = $this->where('verification_status', 'rejected')
            ->selectSum('amount')
            ->first()['amount'] ?? 0;
        
        // Get monthly donations for chart
        $monthlyData = $this->getMonthlyDonations();
        
        // Get donations by payment method
        $paymentMethods = $this->getDonationsByPaymentMethod();
        
        return [
            'total_donations' => $total,
            'total_amount' => $totalAmount,
            'verified' => $verified,
            'verified_amount' => $verifiedAmount,
            'pending' => $pending,
            'pending_amount' => $pendingAmount,
            'rejected' => $rejected,
            'rejected_amount' => $rejectedAmount,
            'monthly_data' => $monthlyData,
            'payment_methods' => $paymentMethods,
            'average_donation' => $total > 0 ? round($totalAmount / $total, 2) : 0,
        ];
    }

    /**
     * Get monthly donations
     */
    public function getMonthlyDonations($months = 12)
    {
        $builder = $this->db->table('donations');
        $builder->select("DATE_FORMAT(created_at, '%Y-%m') as month, 
                         COUNT(*) as count, 
                         SUM(amount) as total")
            ->where('verification_status', 'verified')
            ->where('deleted_at', null)
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->limit($months);
        
        $results = $builder->get()->getResultArray();
        
        // Reverse to show chronological order
        return array_reverse($results);
    }

    /**
     * Get donations by payment method
     */
    public function getDonationsByPaymentMethod()
    {
        $builder = $this->db->table('donations');
        $builder->select('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->where('verification_status', 'verified')
            ->where('deleted_at', null)
            ->groupBy('payment_method');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get recent donations
     */
    public function getRecentDonations($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get donations by donor email
     */
    public function getDonationsByDonor($email)
    {
        return $this->where('email', $email)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get total donated by donor
     */
    public function getTotalByDonor($email)
    {
        $result = $this->where('email', $email)
            ->where('verification_status', 'verified')
            ->selectSum('amount')
            ->first();
        
        return $result['amount'] ?? 0;
    }

    /**
     * Verify donation
     */
    public function verifyDonation($id, $transactionId = null)
    {
        $data = ['verification_status' => 'verified'];
        
        if ($transactionId) {
            $data['transaction_id'] = $transactionId;
        }
        
        return $this->update($id, $data);
    }

    /**
     * Reject donation
     */
    public function rejectDonation($id, $reason = null)
    {
        $data = ['verification_status' => 'rejected'];
        
        if ($reason) {
            $data['notes'] = $reason;
        }
        
        return $this->update($id, $data);
    }

    /**
     * Search donations
     */
    public function searchDonations($keyword, $limit = 20)
    {
        return $this->like('donor_name', $keyword)
            ->orLike('email', $keyword)
            ->orLike('transaction_id', $keyword)
            ->orLike('phone', $keyword)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Export donations to CSV
     */
    public function exportToCSV($status = null)
    {
        $builder = $this->select('donor_name, email, phone, amount, payment_method, transaction_id, verification_status, created_at');
        
        if ($status) {
            $builder->where('verification_status', $status);
        }
        
        $donations = $builder->orderBy('created_at', 'DESC')->findAll();
        
        if (empty($donations)) {
            return null;
        }
        
        $csv = "Donor Name,Email,Phone,Amount,Payment Method,Transaction ID,Status,Date\n";
        
        foreach ($donations as $donation) {
            $csv .= sprintf(
                '"%s","%s","%s",%.2f,"%s","%s","%s","%s"' . "\n",
                str_replace('"', '""', $donation['donor_name']),
                $donation['email'],
                $donation['phone'] ?? '',
                $donation['amount'],
                str_replace('_', ' ', ucfirst($donation['payment_method'])),
                $donation['transaction_id'] ?? '',
                ucfirst($donation['verification_status']),
                date('Y-m-d H:i', strtotime($donation['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get donations for API
     */
    public function getDonationsForAPI($limit = 100, $offset = 0, $status = null)
    {
        $builder = $this->select('id, donor_name, email, amount, payment_method, verification_status, created_at')
            ->orderBy('created_at', 'DESC');
        
        if ($status) {
            $builder->where('verification_status', $status);
        }
        
        return $builder->limit($limit, $offset)->findAll();
    }

    /**
     * Get top donors
     */
    public function getTopDonors($limit = 10)
    {
        $builder = $this->db->table('donations');
        $builder->select('email, donor_name, COUNT(*) as donation_count, SUM(amount) as total_amount')
            ->where('verification_status', 'verified')
            ->where('deleted_at', null)
            ->groupBy('email')
            ->orderBy('total_amount', 'DESC')
            ->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get daily donation totals for the last 7 days
     */
    public function getLast7DaysDonations()
    {
        $builder = $this->db->table('donations');
        $builder->select("DATE(created_at) as date, 
                         COUNT(*) as count, 
                         SUM(amount) as total")
            ->where('verification_status', 'verified')
            ->where('created_at >=', date('Y-m-d', strtotime('-7 days')))
            ->where('deleted_at', null)
            ->groupBy('date')
            ->orderBy('date', 'ASC');
        
        $results = $builder->get()->getResultArray();
        
        // Fill in missing dates
        $dates = [];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dates[] = $date;
            
            $found = false;
            foreach ($results as $result) {
                if ($result['date'] === $date) {
                    $data[] = [
                        'date' => $date,
                        'count' => (int)$result['count'],
                        'total' => (float)$result['total'],
                    ];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $data[] = [
                    'date' => $date,
                    'count' => 0,
                    'total' => 0,
                ];
            }
        }
        
        return $data;
    }
}