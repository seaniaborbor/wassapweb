<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\MemberModel;

class Membership extends BaseController
{
    protected $memberModel;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
    }

    public function index()
    {
        // Get membership statistics
        $totalMembers = $this->memberModel->countAll();
        $activeMembers = $this->memberModel->where('membership_status', 'active')->countAllResults();

        // Membership benefits
        $benefits = $this->getMembershipBenefits();

        // Membership categories
        $categories = $this->getMembershipCategories();

        $data = [
            'title' => 'Membership - Heritage Trust',
            'meta_description' => 'Join Heritage Trust as a member and contribute to humanitarian development worldwide.',
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,
            'benefits' => $benefits,
            'categories' => $categories,
        ];

        return $this->renderPublicView('public/membership/index', $data);
    }

    public function register()
    {
        $rules = [
            'full_name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]|is_unique[members.email]',
            'phone' => 'required|min_length[5]|max_length[20]',
            'date_of_birth' => 'permit_empty|valid_date',
            'gender' => 'permit_empty|in_list[male,female,other]',
            'address' => 'permit_empty|max_length[500]',
            'nationality' => 'permit_empty|max_length[100]',
            'position' => 'permit_empty|max_length[255]',
            'occupation' => 'permit_empty|max_length[255]',
            'educational_level' => 'permit_empty|max_length[255]',
            'marital_status' => 'permit_empty|in_list[single,married,divorced,widowed]',
            'emergency_contact' => 'permit_empty|max_length[500]',
            'terms' => 'required',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'This email is already registered as a member.',
            ],
            'terms' => [
                'required' => 'You must agree to the terms and conditions.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $memberData = [
                'full_name' => $this->request->getPost('full_name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'date_of_birth' => $this->request->getPost('date_of_birth'),
                'gender' => $this->request->getPost('gender'),
                'address' => $this->request->getPost('address'),
                'nationality' => $this->request->getPost('nationality'),
                'position' => $this->request->getPost('position'),
                'occupation' => $this->request->getPost('occupation'),
                'educational_level' => $this->request->getPost('educational_level'),
                'marital_status' => $this->request->getPost('marital_status'),
                'emergency_contact' => $this->request->getPost('emergency_contact'),
                'membership_status' => 'pending',
            ];

            // Handle photo upload
            $photo = $this->handlePhotoUpload();
            if ($photo) {
                $memberData['photo'] = $photo;
            }

            $this->memberModel->insert($memberData);

            // Send confirmation email
            $this->sendConfirmationEmail($memberData);

            return redirect()->to('/membership')
                ->with('success', 'Your membership application has been submitted successfully. We will review it shortly.');

        } catch (\Exception $e) {
            log_message('error', 'Membership registration failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit membership application. Please try again.');
        }
    }

    private function handlePhotoUpload()
    {
        $file = $this->request->getFile('photo');
        
        if (!$file || !$file->isValid()) {
            return null;
        }

        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return null;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return null;
        }

        try {
            $newName = 'member_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/members/';

            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            $file->move(WRITEPATH . '../public/' . $path, $newName, true);
            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Member photo upload failed: ' . $e->getMessage());
            return null;
        }
    }

    private function sendConfirmationEmail($data)
    {
        try {
            $emailService = \Config\Services::email();
            
            $emailService->setTo($data['email']);
            $emailService->setSubject('Membership Application Received - Heritage Trust');
            
            $message = view('public/emails/membership_confirmation', [
                'name' => $data['full_name'],
                'email' => $data['email'],
            ]);
            
            $emailService->setMessage($message);
            $emailService->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Membership confirmation email failed: ' . $e->getMessage());
        }
    }

    private function getMembershipBenefits()
    {
        return [
            [
                'icon' => 'bi-people',
                'title' => 'Community Connection',
                'description' => 'Connect with like-minded individuals and organizations committed to humanitarian development.',
            ],
            [
                'icon' => 'bi-newspaper',
                'title' => 'Exclusive Updates',
                'description' => 'Receive member-only newsletters, reports, and updates on our projects and impact.',
            ],
            [
                'icon' => 'bi-calendar-event',
                'title' => 'Event Access',
                'description' => 'Priority access to events, conferences, and networking opportunities.',
            ],
            [
                'icon' => 'bi-coin',
                'title' => 'Voting Rights',
                'description' => 'Participate in organizational decisions and help shape our strategic direction.',
            ],
            [
                'icon' => 'bi-graph-up',
                'title' => 'Impact Reports',
                'description' => 'Access detailed impact reports and see how your contribution makes a difference.',
            ],
            [
                'icon' => 'bi-person-badge',
                'title' => 'Recognition',
                'description' => 'Be recognized as a member of Heritage Trust in our annual reports and publications.',
            ],
        ];
    }

    private function getMembershipCategories()
    {
        return [
            [
                'name' => 'Student',
                'price' => 'Free',
                'features' => [
                    'Access to member resources',
                    'Newsletter subscription',
                    'Event invitations',
                ],
                'recommended' => false,
            ],
            [
                'name' => 'Individual',
                'price' => '$25/year',
                'features' => [
                    'All Student benefits',
                    'Voting rights',
                    'Exclusive reports',
                    'Networking events',
                ],
                'recommended' => true,
            ],
            [
                'name' => 'Professional',
                'price' => '$75/year',
                'features' => [
                    'All Individual benefits',
                    'Priority event access',
                    'Professional network',
                    'Spotlight opportunities',
                ],
                'recommended' => false,
            ],
            [
                'name' => 'Corporate',
                'price' => '$250/year',
                'features' => [
                    'All Professional benefits',
                    'Organizational listing',
                    'Partnership opportunities',
                    'Co-branding options',
                ],
                'recommended' => false,
            ],
        ];
    }
}