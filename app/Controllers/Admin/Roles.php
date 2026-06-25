<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class Roles extends BaseController
{
    protected $roleModel;
    protected $permissionModel;
    protected $rolePermissionModel;
    protected $session;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->permissionModel = new PermissionModel();
        $this->rolePermissionModel = new RolePermissionModel();
        $this->session = session();
    }

    /**
     * List all roles
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Roles',
            'meta_description' => 'Manage user roles and permissions',
            'roles' => $this->roleModel->getRolesWithCounts(),
            'total_roles' => $this->roleModel->countAll(),
        ];

        return $this->renderAdminView('admin/roles/index', $data);
    }

    /**
     * Create new role form
     */
    public function create()
    {
        $data = [
            'title' => 'Create New Role',
            'meta_description' => 'Create a new user role',
            'permissions' => $this->permissionModel->getPermissionsGrouped(),
        ];

        return $this->renderAdminView('admin/roles/create', $data);
    }

    /**
     * Store new role
     */
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[roles.name]',
            'description' => 'permit_empty|max_length[255]',
            'permissions' => 'permit_empty|array',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Start transaction
        $this->roleModel->db->transStart();

        try {
            // Create role
            $roleData = [
                'name' => $this->request->getPost('name'),
                'description' => $this->request->getPost('description'),
                'is_system' => false,
            ];

            $roleId = $this->roleModel->insert($roleData);

            if (!$roleId) {
                throw new \Exception('Failed to create role.');
            }

            // Assign permissions
            $permissions = $this->request->getPost('permissions') ?? [];
            if (!empty($permissions)) {
                $this->rolePermissionModel->syncPermissions($roleId, $permissions);
            }

            // Complete transaction
            $this->roleModel->db->transComplete();

            if ($this->roleModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/roles')
                ->with('success', 'Role created successfully.');

        } catch (\Exception $e) {
            $this->roleModel->db->transRollback();
            log_message('error', 'Role creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create role. Please try again.');
        }
    }

    /**
     * Edit role form
     */
    public function edit($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            return redirect()->to('/admin/roles')
                ->with('error', 'Role not found.');
        }

        $data = [
            'title' => 'Edit Role',
            'meta_description' => 'Edit user role',
            'role' => $role,
            'permissions' => $this->permissionModel->getPermissionsGrouped(),
            'assignedPermissions' => $this->rolePermissionModel->getRolePermissionIds($id),
        ];

        return $this->renderAdminView('admin/roles/edit', $data);
    }

    /**
     * Update role
     */
    public function update($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            return redirect()->to('/admin/roles')
                ->with('error', 'Role not found.');
        }

        // Don't allow editing system roles name
        if ($role['is_system']) {
            return redirect()->back()
                ->with('error', 'System roles cannot be modified.');
        }

        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[roles.name,id,{$id}]",
            'description' => 'permit_empty|max_length[255]',
            'permissions' => 'permit_empty|array',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Start transaction
        $this->roleModel->db->transStart();

        try {
            // Update role
            $roleData = [
                'name' => $this->request->getPost('name'),
                'description' => $this->request->getPost('description'),
            ];

            if (!$this->roleModel->update($id, $roleData)) {
                throw new \Exception('Failed to update role.');
            }

            // Sync permissions
            $permissions = $this->request->getPost('permissions') ?? [];
            $this->rolePermissionModel->syncPermissions($id, $permissions);

            // Complete transaction
            $this->roleModel->db->transComplete();

            if ($this->roleModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/roles')
                ->with('success', 'Role updated successfully.');

        } catch (\Exception $e) {
            $this->roleModel->db->transRollback();
            log_message('error', 'Role update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update role. Please try again.');
        }
    }

    /**
     * Delete role
     */
    public function delete($id)
    {
        $role = $this->roleModel->find($id);
        
        if (!$role) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Role not found.',
            ]);
        }

        // Don't allow deleting system roles
        if ($role['is_system']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'System roles cannot be deleted.',
            ]);
        }

        // Check if role has users assigned
        $userRoleModel = model('App\Models\UserRoleModel');
        $users = $userRoleModel->getRoleUsers($id);
        
        if (!empty($users)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete role. Users are assigned to this role.',
            ]);
        }

        try {
            // Delete role (soft delete)
            if (!$this->roleModel->delete($id)) {
                throw new \Exception('Failed to delete role.');
            }

            // Remove role permissions
            $this->rolePermissionModel->where('role_id', $id)->delete();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Role deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Role deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete role.',
            ]);
        }
    }

    /**
     * Get role permissions (AJAX)
     */
    public function getPermissions($id)
    {
        $permissions = $this->rolePermissionModel->getRolePermissions($id);
        
        return $this->response->setJSON([
            'success' => true,
            'permissions' => $permissions,
        ]);
    }
}