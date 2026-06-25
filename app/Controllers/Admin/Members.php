<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MemberModel;

class Members extends BaseController
{
    protected $memberModel;
    protected $session;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
        $this->session = session();
    }

    /**
     * List all members
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->memberModel->orderBy('full_name', 'ASC');

        if ($status) {
            $builder->where('membership_status', $status);
        }

        if ($search) {
            $builder->like('full_name', $search)
                ->orLike('email', $search)
                ->orLike('phone', $search);
        }

        $data = [
            'title' => 'Manage Members',
            'meta_description' => 'Manage organization members',
            'members' => $builder->paginate($perPage),
            'pager' => $this->memberModel->pager,
            'total_members' => $this->memberModel->countAll(),
            'statusCounts' => $this->memberModel->countByStatus(),
            'statistics' => $this->memberModel->getStatistics(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/members/index', $data);
    }

    /**
     * Create new member form
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Member',
            'meta_description' => 'Register a new member',
        ];

        return $this->renderAdminView('admin/members/create', $data);
    }

    /**
     * Store new member
     */
    public function store()
    {
        $rules = [
            'full_name' => 'required|min_length[2]|max_length[255]',
            'date_of_birth' => 'permit_empty|valid_date',
            'gender' => 'permit_empty|in_list[male,female,other]',
            'address' => 'permit_empty|max_length[500]',
            'nationality' => 'permit_empty|max_length[100]',
            'phone' => 'required|min_length[5]|max_length[20]',
            'email' => 'required|valid_email|max_length[255]|is_unique[members.email]',
            'position' => 'permit_empty|max_length[255]',
            'membership_status' => 'required|in_list[pending,active,suspended,expired]',
            'occupation' => 'permit_empty|max_length[255]',
            'educational_level' => 'permit_empty|max_length[255]',
            'marital_status' => 'permit_empty|in_list[single,married,divorced,widowed]',
            'emergency_contact' => 'permit_empty|max_length[500]',
            'notes' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare member data
            $memberData = [
                'full_name' => $this->request->getPost('full_name'),
                'date_of_birth' => $this->request->getPost('date_of_birth'),
                'gender' => $this->request->getPost('gender'),
                'address' => $this->request->getPost('address'),
                'nationality' => $this->request->getPost('nationality'),
                'phone' => $this->request->getPost('phone'),
                'email' => $this->request->getPost('email'),
                'position' => $this->request->getPost('position'),
                'membership_status' => $this->request->getPost('membership_status'),
                'occupation' => $this->request->getPost('occupation'),
                'educational_level' => $this->request->getPost('educational_level'),
                'marital_status' => $this->request->getPost('marital_status'),
                'emergency_contact' => $this->request->getPost('emergency_contact'),
                'notes' => $this->request->getPost('notes'),
            ];

            // Handle photo upload
            $photo = $this->handlePhotoUpload();
            if ($photo) {
                $memberData['photo'] = $photo;
            }

            if (!$this->memberModel->insert($memberData)) {
                throw new \Exception('Failed to register member.');
            }

            return redirect()->to('/admin/members')
                ->with('success', 'Member registered successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Member creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to register member. Please try again.');
        }
    }

    /**
     * Edit member form
     */
    public function edit($id)
    {
        $member = $this->memberModel->getMemberDetails($id);
        
        if (!$member) {
            return redirect()->to('/admin/members')
                ->with('error', 'Member not found.');
        }

        $data = [
            'title' => 'Edit Member',
            'meta_description' => 'Edit member details',
            'member' => $member,
        ];

        return $this->renderAdminView('admin/members/edit', $data);
    }

    /**
     * Update member
     */
    public function update($id)
    {
        $member = $this->memberModel->find($id);
        
        if (!$member) {
            return redirect()->to('/admin/members')
                ->with('error', 'Member not found.');
        }

        $rules = [
            'full_name' => 'required|min_length[2]|max_length[255]',
            'date_of_birth' => 'permit_empty|valid_date',
            'gender' => 'permit_empty|in_list[male,female,other]',
            'address' => 'permit_empty|max_length[500]',
            'nationality' => 'permit_empty|max_length[100]',
            'phone' => 'required|min_length[5]|max_length[20]',
            'position' => 'permit_empty|max_length[255]',
            'membership_status' => 'required|in_list[pending,active,suspended,expired]',
            'occupation' => 'permit_empty|max_length[255]',
            'educational_level' => 'permit_empty|max_length[255]',
            'marital_status' => 'permit_empty|in_list[single,married,divorced,widowed]',
            'emergency_contact' => 'permit_empty|max_length[500]',
            'notes' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare member data
            $memberData = [
                'full_name' => $this->request->getPost('full_name'),
                'date_of_birth' => $this->request->getPost('date_of_birth'),
                'gender' => $this->request->getPost('gender'),
                'address' => $this->request->getPost('address'),
                'nationality' => $this->request->getPost('nationality'),
                'phone' => $this->request->getPost('phone'),
                'email' => $this->request->getPost('email'),
                'position' => $this->request->getPost('position'),
                'membership_status' => $this->request->getPost('membership_status'),
                'occupation' => $this->request->getPost('occupation'),
                'educational_level' => $this->request->getPost('educational_level'),
                'marital_status' => $this->request->getPost('marital_status'),
                'emergency_contact' => $this->request->getPost('emergency_contact'),
                'notes' => $this->request->getPost('notes'),
            ];

            // Handle photo upload
            $photo = $this->handlePhotoUpload($member['photo']);
            if ($photo) {
                $memberData['photo'] = $photo;
            }

            if (!$this->memberModel->update($id, $memberData)) {
                throw new \Exception('Failed to update member.');
            }

            return redirect()->to('/admin/members')
                ->with('success', 'Member updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Member update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update member. Please try again.');
        }
    }

    /**
     * Delete member
     */
    public function delete($id)
    {
        $member = $this->memberModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Member not found.',
            ]);
        }

        try {
            // Delete photo file
            if ($member['photo'] && file_exists(WRITEPATH . '../public/' . $member['photo'])) {
                unlink(WRITEPATH . '../public/' . $member['photo']);
            }

            // Delete member (soft delete)
            if (!$this->memberModel->delete($id)) {
                throw new \Exception('Failed to delete member.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Member deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Member deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete member.',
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
            $newName = 'member_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/members/';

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
            log_message('error', 'Member photo upload failed: ' . $e->getMessage());
            return $oldPhoto;
        }
    }

    /**
     * Remove photo
     */
    public function removePhoto($id)
    {
        $member = $this->memberModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Member not found.',
            ]);
        }

        try {
            // Delete photo file
            if ($member['photo'] && file_exists(WRITEPATH . '../public/' . $member['photo'])) {
                unlink(WRITEPATH . '../public/' . $member['photo']);
            }

            // Update member
            $this->memberModel->update($id, ['photo' => null]);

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
     * Toggle membership status
     */
    public function toggleStatus($id)
    {
        $member = $this->memberModel->find($id);
        
        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Member not found.',
            ]);
        }

        $statusMap = [
            'pending' => 'active',
            'active' => 'suspended',
            'suspended' => 'active',
            'expired' => 'active',
        ];

        $newStatus = $statusMap[$member['membership_status']] ?? 'active';
        
        try {
            $this->memberModel->update($id, ['membership_status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Membership status updated successfully.',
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

    /**
     * Bulk status update
     */
    public function bulkStatusUpdate()
    {
        $ids = $this->request->getPost('ids');
        $status = $this->request->getPost('status');

        if (empty($ids) || !in_array($status, ['pending', 'active', 'suspended', 'expired'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request.',
            ]);
        }

        try {
            $result = $this->memberModel->bulkUpdateStatus($ids, $status);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Members updated successfully.',
                ]);
            } else {
                throw new \Exception('Failed to update members.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Bulk status update failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update members.',
            ]);
        }
    }

    /**
     * Export members to CSV
     */
    public function export()
    {
        $status = $this->request->getGet('status');
        $csv = $this->memberModel->exportToCSV($status);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No members found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="members_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * View member details
     */
    public function view($id)
    {
        $member = $this->memberModel->getMemberDetails($id);
        
        if (!$member) {
            return redirect()->to('/admin/members')
                ->with('error', 'Member not found.');
        }

        $data = [
            'title' => 'View Member',
            'meta_description' => 'View member details',
            'member' => $member,
        ];

        return $this->renderAdminView('admin/members/view', $data);
    }

    /**
     * Send email to member
     */
    public function sendEmail($id)
    {
        $member = $this->memberModel->find($id);
        
        if (!$member) {
            return redirect()->to('/admin/members')
                ->with('error', 'Member not found.');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'subject' => 'required|min_length[3]|max_length[255]',
                'message' => 'required|min_length[10]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            try {
                $emailService = \Config\Services::email();
                
                $emailService->setTo($member['email']);
                $emailService->setSubject($this->request->getPost('subject'));
                
                $message = view('admin/members/email_template', [
                    'member' => $member,
                    'subject' => $this->request->getPost('subject'),
                    'message' => $this->request->getPost('message'),
                ]);
                
                $emailService->setMessage($message);
                $emailService->send();

                return redirect()->to('/admin/members')
                    ->with('success', 'Email sent successfully.');

            } catch (\Exception $e) {
                log_message('error', 'Email send failed: ' . $e->getMessage());
                
                return redirect()->back()
                    ->with('error', 'Failed to send email.');
            }
        }

        $data = [
            'title' => 'Send Email to Member',
            'meta_description' => 'Send email to member',
            'member' => $member,
        ];

        return $this->renderAdminView('admin/members/send_email', $data);
    }
}