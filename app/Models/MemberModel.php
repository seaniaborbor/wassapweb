<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'full_name',
        'date_of_birth',
        'gender',
        'address',
        'nationality',
        'phone',
        'email',
        'photo',
        'position',
        'membership_status',
        'occupation',
        'educational_level',
        'marital_status',
        'emergency_contact',
        'notes',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'full_name' => 'required|min_length[2]|max_length[255]',
        'date_of_birth' => 'permit_empty|valid_date',
        'gender' => 'permit_empty|in_list[male,female,other]',
        'address' => 'permit_empty|max_length[500]',
        'nationality' => 'permit_empty|max_length[100]',
        'phone' => 'required|min_length[5]|max_length[20]',
        'position' => 'permit_empty|max_length[255]',
        'membership_status' => 'required|in_list[pending,active,suspended,expired]',
        'occupation' => 'permit_empty|max_length[255]',
        'educational_level' => 'permit_empty|max_length[255]',
        'marital_status' => 'permit_empty|in_list[single,married,divorced,widowed]',
        'emergency_contact' => 'permit_empty|max_length[500]',
        'notes' => 'permit_empty|max_length[1000]',
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already registered as a member.',
            'valid_email' => 'Please enter a valid email address.',
        ],
        'phone' => [
            'required' => 'Phone number is required.',
        ],
        'membership_status' => [
            'required' => 'Please select a membership status.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active members
     */
    public function getActiveMembers($limit = null, $offset = 0)
    {
        $builder = $this->where('membership_status', 'active')
            ->orderBy('full_name', 'ASC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get members by status
     */
    public function getMembersByStatus($status, $limit = null)
    {
        $builder = $this->where('membership_status', $status)
            ->orderBy('full_name', 'ASC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get member by email
     */
    public function getMemberByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Get member by phone
     */
    public function getMemberByPhone($phone)
    {
        return $this->where('phone', $phone)->first();
    }

    /**
     * Count members by status
     */
    public function countByStatus()
    {
        $builder = $this->db->table('members');
        $builder->select('membership_status, COUNT(*) as count')
            ->where('deleted_at', null)
            ->groupBy('membership_status');
        
        $results = $builder->get()->getResultArray();
        $counts = [];
        
        foreach ($results as $result) {
            $counts[$result['membership_status']] = $result['count'];
        }
        
        return $counts;
    }

    /**
     * Get membership statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('membership_status', 'active')->countAllResults();
        $pending = $this->where('membership_status', 'pending')->countAllResults();
        $suspended = $this->where('membership_status', 'suspended')->countAllResults();
        $expired = $this->where('membership_status', 'expired')->countAllResults();
        
        return [
            'total' => $total,
            'active' => $active,
            'pending' => $pending,
            'suspended' => $suspended,
            'expired' => $expired,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get recent members
     */
    public function getRecentMembers($limit = 5)
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Search members
     */
    public function searchMembers($keyword, $limit = 20)
    {
        return $this->like('full_name', $keyword)
            ->orLike('email', $keyword)
            ->orLike('phone', $keyword)
            ->orLike('position', $keyword)
            ->orderBy('full_name', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get member by ID with formatted data
     */
    public function getMemberDetails($id)
    {
        $member = $this->find($id);
        
        if ($member) {
            // Format date of birth
            if ($member['date_of_birth']) {
                $member['date_of_birth_formatted'] = date('F d, Y', strtotime($member['date_of_birth']));
                $member['age'] = $this->calculateAge($member['date_of_birth']);
            }
            
            // Format full address
            $member['full_address'] = $this->formatAddress($member);
            
            // Format emergency contact
            $member['emergency_contact_formatted'] = $this->formatEmergencyContact($member['emergency_contact']);
        }
        
        return $member;
    }

    /**
     * Calculate age from date of birth
     */
    private function calculateAge($dob)
    {
        $birthDate = new \DateTime($dob);
        $today = new \DateTime('today');
        $age = $birthDate->diff($today)->y;
        return $age;
    }

    /**
     * Format address
     */
    private function formatAddress($member)
    {
        $parts = [];
        
        if (!empty($member['address'])) {
            $parts[] = $member['address'];
        }
        
        if (!empty($member['nationality'])) {
            $parts[] = $member['nationality'];
        }
        
        return implode(', ', $parts);
    }

    /**
     * Format emergency contact
     */
    private function formatEmergencyContact($contact)
    {
        if (empty($contact)) {
            return null;
        }
        
        // Try to parse JSON if stored as JSON
        $data = json_decode($contact, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            return $data;
        }
        
        // If not JSON, return as is
        return $contact;
    }

    /**
     * Export members to CSV
     */
    public function exportToCSV($status = null)
    {
        $builder = $this->select('full_name, email, phone, position, membership_status, created_at');
        
        if ($status) {
            $builder->where('membership_status', $status);
        }
        
        $members = $builder->findAll();
        
        if (empty($members)) {
            return null;
        }
        
        $csv = "Full Name,Email,Phone,Position,Status,Registered Date\n";
        
        foreach ($members as $member) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s"' . "\n",
                str_replace('"', '""', $member['full_name']),
                $member['email'],
                $member['phone'],
                str_replace('"', '""', $member['position'] ?? ''),
                $member['membership_status'],
                date('Y-m-d', strtotime($member['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get members for API
     */
    public function getMembersForAPI($limit = 100, $offset = 0)
    {
        return $this->select('id, full_name, email, phone, position, membership_status, created_at')
            ->orderBy('full_name', 'ASC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Update membership status in bulk
     */
    public function bulkUpdateStatus($ids, $status)
    {
        if (empty($ids) || !in_array($status, ['pending', 'active', 'suspended', 'expired'])) {
            return false;
        }
        
        return $this->whereIn('id', $ids)
            ->set(['membership_status' => $status])
            ->update();
    }

    /**
     * Get members expiring soon
     */
    public function getMembersExpiringSoon($days = 30)
    {
        // This assumes you have an expiry date field
        // If not, we'll show recently expired
        $expiryDate = date('Y-m-d', strtotime("+{$days} days"));
        
        return $this->where('membership_status', 'active')
            ->where('created_at <=', $expiryDate)
            ->orderBy('created_at', 'ASC')
            ->limit(10)
            ->findAll();
    }
}