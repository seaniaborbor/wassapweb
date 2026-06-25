<?php

namespace App\Models;

use CodeIgniter\Model;

class UserRoleModel extends Model
{
    protected $table = 'user_roles';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'user_id',
        'role_id',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    protected $validationRules = [
        'user_id' => 'required|is_not_unique[users.id]',
        'role_id' => 'required|is_not_unique[roles.id]',
    ];
    
    protected $skipValidation = false;

    /**
     * Get user roles
     */
    public function getUserRoles($userId)
    {
        return $this->select('roles.*')
            ->join('roles', 'roles.id = user_roles.role_id')
            ->where('user_roles.user_id', $userId)
            ->findAll();
    }

    /**
     * Get role users
     */
    public function getRoleUsers($roleId)
    {
        return $this->select('users.*')
            ->join('users', 'users.id = user_roles.user_id')
            ->where('user_roles.role_id', $roleId)
            ->findAll();
    }

    /**
     * Remove all user roles
     */
    public function removeUserRoles($userId)
    {
        return $this->where('user_id', $userId)->delete();
    }

    /**
     * Assign role to user
     */
    public function assignRole($userId, $roleId)
    {
        if ($this->where('user_id', $userId)->where('role_id', $roleId)->countAllResults() > 0) {
            return false;
        }
        
        return $this->insert([
            'user_id' => $userId,
            'role_id' => $roleId,
        ]);
    }

    /**
     * Remove role from user
     */
    public function removeRole($userId, $roleId)
    {
        return $this->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();
    }
}