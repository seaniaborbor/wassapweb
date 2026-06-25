<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'profile_image',
        'status',
        'last_login',
        'email_verified_at',
        'remember_token',
        'reset_token',
        'reset_token_expiry',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'first_name' => 'required|min_length[2]|max_length[100]',
        'last_name' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|max_length[255]|is_unique[users.email,id,{id}]',
        'phone' => 'permit_empty|max_length[20]',
        'status' => 'required|in_list[active,inactive,suspended]',
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already registered.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Hash password before insert
     */
    protected function beforeInsert(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Hash password before update
     */
    protected function beforeUpdate(array $data)
    {
        // Check if password is being updated
        if (isset($data['data']['password'])) {
            if (!empty($data['data']['password'])) {
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
            } else {
                // Remove password from update if empty
                unset($data['data']['password']);
            }
        }
        return $data;
    }

    /**
     * Get full name
     */
    public function getFullName($id)
    {
        $user = $this->find($id);
        return $user ? $user['first_name'] . ' ' . $user['last_name'] : null;
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Get users with roles
     */
    public function getUsersWithRoles($limit = null, $offset = 0)
    {
        $builder = $this->db->table('users');
        $builder->select('users.*, GROUP_CONCAT(roles.name) as roles');
        $builder->join('user_roles', 'user_roles.user_id = users.id', 'left');
        $builder->join('roles', 'roles.id = user_roles.role_id', 'left');
        $builder->where('users.deleted_at', null);
        $builder->groupBy('users.id');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Count users
     */
    public function countUsers()
    {
        return $this->where('deleted_at', null)->countAllResults();
    }

    /**
     * Update login time
     */
    public function updateLastLogin($userId)
    {
        return $this->set('last_login', date('Y-m-d H:i:s'))
            ->where('id', $userId)
            ->update();
    }

    /**
     * Verify email
     */
    public function verifyEmail($userId)
    {
        return $this->set('email_verified_at', date('Y-m-d H:i:s'))
            ->where('id', $userId)
            ->update();
    }

    /**
     * Check if user has role
     */
    public function hasRole($userId, $roleName)
    {
        $builder = $this->db->table('user_roles');
        $builder->select('user_roles.id');
        $builder->join('roles', 'roles.id = user_roles.role_id');
        $builder->where('user_roles.user_id', $userId);
        $builder->where('roles.name', $roleName);
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Check if user has permission
     */
    public function hasPermission($userId, $permissionName)
    {
        $builder = $this->db->table('user_roles');
        $builder->select('user_roles.id');
        $builder->join('role_permissions', 'role_permissions.role_id = user_roles.role_id');
        $builder->join('permissions', 'permissions.id = role_permissions.permission_id');
        $builder->where('user_roles.user_id', $userId);
        $builder->where('permissions.name', $permissionName);
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Get user permissions
     */
    public function getUserPermissions($userId)
    {
        $builder = $this->db->table('user_roles');
        $builder->select('permissions.name');
        $builder->join('role_permissions', 'role_permissions.role_id = user_roles.role_id');
        $builder->join('permissions', 'permissions.id = role_permissions.permission_id');
        $builder->where('user_roles.user_id', $userId);
        $builder->groupBy('permissions.name');
        
        $result = $builder->get()->getResultArray();
        return array_column($result, 'name');
    }

    /**
     * Update user with proper array
     */
    public function updateUser($id, array $data)
    {
        // If password is empty, remove it from update
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        }
        
        // Hash password if present
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->update($id, $data);
    }
}