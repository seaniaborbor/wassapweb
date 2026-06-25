<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\UserRoleModel;

class Users extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $userRoleModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->userRoleModel = new UserRoleModel();
        $this->session = session();
    }

    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        // Get users with pagination using the model's paginate method
        $users = $this->userModel->paginate($perPage);
        $pager = $this->userModel->pager;
        $totalUsers = $this->userModel->countAll();

        $data = [
            'title' => 'Manage Users',
            'meta_description' => 'Manage system users',
            'users' => $users,
            'total_users' => $totalUsers,
            'perPage' => $perPage,
            'currentPage' => $page,
            'lastPage' => ceil($totalUsers / $perPage),
            'pager' => $pager,
            'roles' => $this->roleModel->findAll(),
        ];

        return $this->renderAdminView('admin/users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New User',
            'meta_description' => 'Create a new system user',
            'roles' => $this->roleModel->findAll(),
        ];

        return $this->renderAdminView('admin/users/create', $data);
    }

    public function store()
    {
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'phone' => 'permit_empty|max_length[20]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'status' => 'required|in_list[active,inactive,suspended]',
            'role_ids' => 'required|array',
        ];

        $messages = [
            'role_ids' => [
                'required' => 'Please select at least one role.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->db->transStart();

        try {
            $userData = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'password' => $this->request->getPost('password'),
                'status' => $this->request->getPost('status'),
                'email_verified_at' => date('Y-m-d H:i:s'),
            ];

            $userId = $this->userModel->insert($userData);

            if (!$userId) {
                throw new \Exception('Failed to create user.');
            }

            $roleIds = $this->request->getPost('role_ids');
            foreach ($roleIds as $roleId) {
                $this->userRoleModel->assignRole($userId, $roleId);
            }

            $this->userModel->db->transComplete();

            if ($this->userModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/users')
                ->with('success', 'User created successfully.');

        } catch (\Exception $e) {
            $this->userModel->db->transRollback();
            log_message('error', 'User creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create user. Please try again.');
        }
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        $data = [
            'title' => 'Edit User',
            'meta_description' => 'Edit system user',
            'user' => $user,
            'roles' => $this->roleModel->findAll(),
            'userRoles' => $this->userRoleModel->getUserRoles($id),
            'userRoleIds' => array_column($this->userRoleModel->getUserRoles($id), 'id'),
        ];

        return $this->renderAdminView('admin/users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/admin/users')
                ->with('error', 'User not found.');
        }

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'required|min_length[2]|max_length[100]',
            'email' => "required|valid_email|max_length[255]|is_unique[users.email,id,{$id}]",
            'phone' => 'permit_empty|max_length[20]',
            'status' => 'required|in_list[active,inactive,suspended]',
            'role_ids' => 'required|array',
        ];

        $messages = [
            'role_ids' => [
                'required' => 'Please select at least one role.',
            ],
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->db->transStart();

        try {
            $userData = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'status' => $this->request->getPost('status'),
            ];

            if ($this->request->getPost('password')) {
                $userData['password'] = $this->request->getPost('password');
            }

            if (!$this->userModel->update($id, $userData)) {
                throw new \Exception('Failed to update user.');
            }

            $this->userRoleModel->removeUserRoles($id);
            
            $roleIds = $this->request->getPost('role_ids');
            foreach ($roleIds as $roleId) {
                $this->userRoleModel->assignRole($id, $roleId);
            }

            $this->userModel->db->transComplete();

            if ($this->userModel->db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            return redirect()->to('/admin/users')
                ->with('success', 'User updated successfully.');

        } catch (\Exception $e) {
            $this->userModel->db->transRollback();
            log_message('error', 'User update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update user. Please try again.');
        }
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

        if ($id == $this->session->get('userId')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ]);
        }

        try {
            if (!$this->userModel->delete($id)) {
                throw new \Exception('Failed to delete user.');
            }

            $this->userRoleModel->removeUserRoles($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'User deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete user.',
            ]);
        }
    }

    public function toggleStatus($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

        if ($id == $this->session->get('userId')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You cannot change your own status.',
            ]);
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->userModel->update($id, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'User status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update user status.',
            ]);
        }
    }
}