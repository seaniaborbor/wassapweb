<?php

namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table = 'role_permissions';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'role_id',
        'permission_id',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    protected $validationRules = [
        'role_id' => 'required|is_not_unique[roles.id]',
        'permission_id' => 'required|is_not_unique[permissions.id]',
    ];
    
    protected $skipValidation = false;

    /**
     * Get role permissions
     */
    public function getRolePermissions($roleId)
    {
        return $this->select('permissions.*')
            ->join('permissions', 'permissions.id = role_permissions.permission_id')
            ->where('role_permissions.role_id', $roleId)
            ->findAll();
    }

    /**
     * Get role permission IDs
     */
    public function getRolePermissionIds($roleId)
    {
        $permissions = $this->where('role_id', $roleId)->findAll();
        return array_column($permissions, 'permission_id');
    }

    /**
     * Assign permission to role
     */
    public function assignPermission($roleId, $permissionId)
    {
        if ($this->where('role_id', $roleId)->where('permission_id', $permissionId)->countAllResults() > 0) {
            return false;
        }
        
        return $this->insert([
            'role_id' => $roleId,
            'permission_id' => $permissionId,
        ]);
    }

    /**
     * Remove permission from role
     */
    public function removePermission($roleId, $permissionId)
    {
        return $this->where('role_id', $roleId)
            ->where('permission_id', $permissionId)
            ->delete();
    }

    /**
     * Sync permissions for a role
     */
    public function syncPermissions($roleId, $permissionIds)
    {
        // Remove all existing permissions
        $this->where('role_id', $roleId)->delete();
        
        // Add new permissions
        if (!empty($permissionIds)) {
            $data = [];
            foreach ($permissionIds as $permissionId) {
                $data[] = [
                    'role_id' => $roleId,
                    'permission_id' => $permissionId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
            return $this->insertBatch($data);
        }
        
        return true;
    }
}