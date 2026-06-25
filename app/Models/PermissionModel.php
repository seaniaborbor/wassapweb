<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'module',
        'description',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|max_length[100]|is_unique[permissions.name,id,{id}]',
        'module' => 'required|max_length[50]',
        'description' => 'permit_empty|max_length[255]',
    ];
    
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'This permission already exists.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get permissions grouped by module
     */
    public function getPermissionsGrouped()
    {
        $permissions = $this->orderBy('module', 'ASC')->findAll();
        $grouped = [];
        
        foreach ($permissions as $permission) {
            $module = $permission['module'];
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            $grouped[$module][] = $permission;
        }
        
        return $grouped;
    }

    /**
     * Get permissions by module
     */
    public function getPermissionsByModule($module)
    {
        return $this->where('module', $module)->findAll();
    }

    /**
     * Get all modules with permissions
     */
    public function getModules()
    {
        return $this->select('module')
            ->distinct()
            ->orderBy('module', 'ASC')
            ->findAll();
    }
}