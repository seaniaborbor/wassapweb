<?php

namespace App\Models;

use CodeIgniter\Model;

class TeamMemberModel extends Model
{
    protected $table = 'team_members';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'position',
        'bio',
        'photo',
        'email',
        'phone',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'order',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'position' => 'required|min_length[2]|max_length[255]',
        'bio' => 'permit_empty|max_length[1000]',
        'email' => 'permit_empty|valid_email|max_length[255]',
        'phone' => 'permit_empty|max_length[20]',
        'facebook' => 'permit_empty|valid_url|max_length[255]',
        'twitter' => 'permit_empty|valid_url|max_length[255]',
        'linkedin' => 'permit_empty|valid_url|max_length[255]',
        'instagram' => 'permit_empty|valid_url|max_length[255]',
        'order' => 'permit_empty|integer',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'email' => [
            'valid_email' => 'Please enter a valid email address.',
        ],
        'facebook' => [
            'valid_url' => 'Please enter a valid Facebook URL.',
        ],
        'twitter' => [
            'valid_url' => 'Please enter a valid Twitter URL.',
        ],
        'linkedin' => [
            'valid_url' => 'Please enter a valid LinkedIn URL.',
        ],
        'instagram' => [
            'valid_url' => 'Please enter a valid Instagram URL.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active team members ordered by position
     */
    public function getActiveMembers()
    {
        return $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get team members by position
     */
    public function getMembersByPosition($position)
    {
        return $this->where('status', 'active')
            ->like('position', $position)
            ->orderBy('order', 'ASC')
            ->findAll();
    }

    /**
     * Get featured team members (limited)
     */
    public function getFeaturedMembers($limit = 6)
    {
        return $this->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get next order number
     */
    public function getNextOrder()
    {
        $result = $this->selectMax('order')->first();
        return ($result['order'] ?? 0) + 1;
    }

    /**
     * Reorder team members
     */
    public function reorder($orderData)
    {
        $this->db->transStart();

        try {
            foreach ($orderData as $id => $order) {
                $this->update($id, ['order' => $order]);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Failed to reorder team members.');
            }

            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Team reorder failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get member by email
     */
    public function getMemberByEmail($email)
    {
        return $this->where('email', $email)->where('status', 'active')->first();
    }

    /**
     * Count active members
     */
    public function countActive()
    {
        return $this->where('status', 'active')->countAllResults();
    }
}