<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
    }

    /**
     * Show profile page
     */
    public function index()
    {
        $userId = $this->session->get('userId');
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return redirect()->to('/admin/dashboard')
                ->with('error', 'User not found.');
        }

        $data = [
            'title' => 'My Profile',
            'meta_description' => 'Manage your profile settings',
            'user' => $user,
        ];

        return $this->renderAdminView('admin/profile/index', $data);
    }

    /**
     * Update profile
     */
    public function update()
    {
        $userId = $this->session->get('userId');
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return redirect()->to('/admin/dashboard')
                ->with('error', 'User not found.');
        }

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'required|min_length[2]|max_length[100]',
            'email' => "required|valid_email|max_length[255]|is_unique[users.email,id,{$userId}]",
            'phone' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $userData = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            // Handle profile image upload
            $profileImage = $this->handleProfileImage($user['profile_image']);
            if ($profileImage) {
                $userData['profile_image'] = $profileImage;
            }

            // Use DB directly to bypass model validation rules
            $db = \Config\Database::connect();
            $db->table('users')->update($userData, ['id' => $userId]);
            if (!$db->affectedRows()) {
                throw new \Exception('Failed to update profile.');
            }

            // Update session data
            $this->session->set([
                'userEmail' => $userData['email'],
                'userName' => $userData['first_name'] . ' ' . $userData['last_name'],
                'userFirstName' => $userData['first_name'],
                'userLastName' => $userData['last_name'],
                'userProfileImage' => $profileImage ?? $user['profile_image'],
            ]);

            return redirect()->to('/admin/profile')
                ->with('success', 'Profile updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Profile update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update profile. Please try again.');
        }
    }

    /**
     * Update password
     */
    public function updatePassword()
    {
        $userId = $this->session->get('userId');
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return redirect()->to('/admin/dashboard')
                ->with('error', 'User not found.');
        }

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Verify current password
        if (!password_verify($this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Current password is incorrect.');
        }

        try {
            $this->userModel->update($userId, [
                'password' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT),
            ]);

            return redirect()->to('/admin/profile')
                ->with('success', 'Password updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Password update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update password. Please try again.');
        }
    }

    /**
     * Handle profile image upload
     */
    private function handleProfileImage($oldImage = null)
    {
        $file = $this->request->getFile('profile_image');
        
        if (!$file || !$file->isValid()) {
            return $oldImage;
        }

        // Validate file
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $oldImage;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $oldImage;
        }

        try {
            // Generate unique filename
            $newName = 'profile_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/profiles/';

            // Create directory if not exists
            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            // Move file
            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            // Delete old image if exists
            if ($oldImage && file_exists(WRITEPATH . '../public/' . $oldImage)) {
                unlink(WRITEPATH . '../public/' . $oldImage);
            }

            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Profile image upload failed: ' . $e->getMessage());
            return $oldImage;
        }
    }

    /**
     * Remove profile image
     */
    public function removeImage()
    {
        $userId = $this->session->get('userId');
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

        try {
            // Delete image file
            if ($user['profile_image'] && file_exists(WRITEPATH . '../public/' . $user['profile_image'])) {
                unlink(WRITEPATH . '../public/' . $user['profile_image']);
            }

            // Update user
            $this->userModel->update($userId, ['profile_image' => null]);

            // Update session
            $this->session->set('userProfileImage', null);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profile image removed successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Image removal failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove image.',
            ]);
        }
    }
}