<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'description',
        'is_system',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]|is_unique[roles.name,id,{id}]',
        'description' => 'permit_empty|max_length[255]',
        'is_system' => 'required|in_list[0,1]',
    ];
    
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'This role name already exists.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get roles with permission count
     */
    public function getRolesWithCounts()
    {
        $builder = $this->db->table('roles');
        $builder->select('roles.*, COUNT(DISTINCT user_roles.user_id) as user_count, COUNT(role_permissions.permission_id) as permission_count');
        $builder->join('user_roles', 'user_roles.role_id = roles.id', 'left');
        $builder->join('role_permissions', 'role_permissions.role_id = roles.id', 'left');
        $builder->where('roles.deleted_at', null);
        $builder->groupBy('roles.id');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get role permissions
     */
    public function getRolePermissions($roleId)
    {
        $builder = $this->db->table('role_permissions');
        $builder->select('permissions.id, permissions.name, permissions.module');
        $builder->join('permissions', 'permissions.id = role_permissions.permission_id');
        $builder->where('role_permissions.role_id', $roleId);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get system roles
     */
    public function getSystemRoles()
    {
        return $this->where('is_system', true)->findAll();
    }

    /**
     * Get non-system roles
     */
    public function getCustomRoles()
    {
        return $this->where('is_system', false)->findAll();
    }
}