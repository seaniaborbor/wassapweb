<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TeamMemberModel;

class Team extends BaseController
{
    protected $teamModel;
    protected $session;

    public function __construct()
    {
        $this->teamModel = new TeamMemberModel();
        $this->session = session();
    }

    /**
     * List all team members
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Team',
            'meta_description' => 'Manage team members',
            'members' => $this->teamModel->orderBy('order', 'ASC')->findAll(),
            'total_members' => $this->teamModel->countAll(),
            'active_members' => $this->teamModel->countActive(),
        ];

        return $this->renderAdminView('admin/team/index', $data);
    }

    /**
     * Create new team member form
     */
    public function create()
    {
        $data = [
            'title' => 'Add Team Member',
            'meta_description' => 'Add a new team member',
        ];

        return $this->renderAdminView('admin/team/create', $data);
    }

    /**
     * Store new team member
     */
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'position' => 'required|min_length[2]|max_length[255]',
            'bio' => 'permit_empty|max_length[1000]',
            'email' => 'permit_empty|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'facebook' => 'permit_empty|valid_url|max_length[255]',
            'twitter' => 'permit_empty|valid_url|max_length[255]',
            'linkedin' => 'permit_empty|valid_url|max_length[255]',
            'instagram' => 'permit_empty|valid_url|max_length[255]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare member data
            $memberData = [
                'name' => $this->request->getPost('name'),
                'position' => $this->request->getPost('position'),
                'bio' => $this->request->getPost('bio'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'facebook' => $this->request->getPost('facebook'),
                'twitter' => $this->request->getPost('twitter'),
                'linkedin' => $this->request->getPost('linkedin'),
                'instagram' => $this->request->getPost('instagram'),
                'order' => $this->teamModel->getNextOrder(),
                'status' => $this->request->getPost('status'),
            ];

            // Handle photo upload
            $photo = $this->handlePhotoUpload();
            if ($photo) {
                $memberData['photo'] = $photo;
            }

            if (!$this->teamModel->insert($memberData)) {
                throw new \Exception('Failed to create team member.');
            }

            return redirect()->to('/admin/team')
                ->with('success', 'Team member added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Team creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add team member. Please try again.');
        }
    }

    /**
     * Edit team member form
     */
    public function edit($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member) {
            return redirect()->to('/admin/team')
                ->with('error', 'Team member not found.');
        }

        $data = [
            'title' => 'Edit Team Member',
            'meta_description' => 'Edit team member details',
            'member' => $member,
        ];

        return $this->renderAdminView('admin/team/edit', $data);
    }

    /**
     * Update team member
     */
    public function update($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member) {
            return redirect()->to('/admin/team')
                ->with('error', 'Team member not found.');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'position' => 'required|min_length[2]|max_length[255]',
            'bio' => 'permit_empty|max_length[1000]',
            'email' => 'permit_empty|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'facebook' => 'permit_empty|valid_url|max_length[255]',
            'twitter' => 'permit_empty|valid_url|max_length[255]',
            'linkedin' => 'permit_empty|valid_url|max_length[255]',
            'instagram' => 'permit_empty|valid_url|max_length[255]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare member data
            $memberData = [
                'name' => $this->request->getPost('name'),
                'position' => $this->request->getPost('position'),
                'bio' => $this->request->getPost('bio'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'facebook' => $this->request->getPost('facebook'),
                'twitter' => $this->request->getPost('twitter'),
                'linkedin' => $this->request->getPost('linkedin'),
                'instagram' => $this->request->getPost('instagram'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle photo upload
            $photo = $this->handlePhotoUpload($member['photo']);
            if ($photo) {
                $memberData['photo'] = $photo;
            }

            if (!$this->teamModel->update($id, $memberData)) {
                throw new \Exception('Failed to update team member.');
            }

            return redirect()->to('/admin/team')
                ->with('success', 'Team member updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Team update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update team member. Please try again.');
        }
    }

    /**
     * Delete team member
     */
    public function delete($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Team member not found.',
            ]);
        }

        try {
            // Delete photo file
            if ($member['photo'] && file_exists(WRITEPATH . '../public/' . $member['photo'])) {
                unlink(WRITEPATH . '../public/' . $member['photo']);
            }

            // Delete member (soft delete)
            if (!$this->teamModel->delete($id)) {
                throw new \Exception('Failed to delete team member.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Team member deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Team deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete team member.',
            ]);
        }
    }

    /**
     * Handle photo upload
     */
    private function handlePhotoUpload($oldPhoto = null)
    {
        $file = $this->request->getFile('photo');
        
        if (!$file || !$file->isValid()) {
            return $oldPhoto;
        }

        // Validate file
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $oldPhoto;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $oldPhoto;
        }

        try {
            // Generate unique filename
            $newName = 'team_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/team/';

            // Create directory if not exists
            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            // Move file
            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            // Delete old photo if exists
            if ($oldPhoto && file_exists(WRITEPATH . '../public/' . $oldPhoto)) {
                unlink(WRITEPATH . '../public/' . $oldPhoto);
            }

            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Team photo upload failed: ' . $e->getMessage());
            return $oldPhoto;
        }
    }

    /**
     * Remove photo
     */
    public function removePhoto($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Team member not found.',
            ]);
        }

        try {
            // Delete photo file
            if ($member['photo'] && file_exists(WRITEPATH . '../public/' . $member['photo'])) {
                unlink(WRITEPATH . '../public/' . $member['photo']);
            }

            // Update member
            $this->teamModel->update($id, ['photo' => null]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Photo removed successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Photo removal failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove photo.',
            ]);
        }
    }

    /**
     * Update member order (AJAX)
     */
    public function updateOrder()
    {
        $orderData = $this->request->getPost('order');
        
        if (empty($orderData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No order data provided.',
            ]);
        }

        $result = $this->teamModel->reorder($orderData);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order updated successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update order.',
        ]);
    }

    /**
     * Toggle member status
     */
    public function toggleStatus($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Team member not found.',
            ]);
        }

        $newStatus = $member['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->teamModel->update($id, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update status.',
            ]);
        }
    }
}