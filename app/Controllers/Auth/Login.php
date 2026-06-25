<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    protected $userModel;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        $this->validation = \Config\Services::validation();
    }

    /**
     * Show login form
     */
    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'title' => 'Login - Organization CMS',
            'meta_description' => 'Login to your account',
        ];

        return view('auth/login', $data);
    }

    /**
     * Process login
     */
    public function authenticate()
    {
        // Set validation rules
        $rules = [
            'email' => 'required|valid_email|max_length[255]',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember') ? true : false;

        // Find user by email
        $user = $this->userModel
            ->where('email', $email)
            ->where('status !=', 'suspended')
            ->first();

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            // Log failed attempt
            log_message('warning', 'Failed login attempt for email: ' . $email);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Your account is ' . $user['status'] . '. Please contact administrator.');
        }

        // Set session data
        $sessionData = [
            'userId' => $user['id'],
            'userEmail' => $user['email'],
            'userName' => $user['first_name'] . ' ' . $user['last_name'],
            'userFirstName' => $user['first_name'],
            'userLastName' => $user['last_name'],
            'userProfileImage' => $user['profile_image'],
            'userRoles' => $this->getUserRoles($user['id']),
            'isLoggedIn' => true,
        ];

        $this->session->set($sessionData);

        // Update last login
        $this->userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        // Handle remember me
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->update($user['id'], [
                'remember_token' => $token
            ]);
            
            // Set cookie
            $cookie = [
                'name' => 'remember_token',
                'value' => $token,
                'expire' => 2592000, // 30 days
                'secure' => true,
                'httponly' => true,
            ];
            $this->response->setCookie($cookie);
        }

        // Redirect to dashboard
        return redirect()->to('/admin/dashboard')
            ->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    /**
     * Get user roles
     */
    private function getUserRoles($userId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_roles');
        
        $roles = $builder->select('roles.name')
            ->join('roles', 'roles.id = user_roles.role_id')
            ->where('user_roles.user_id', $userId)
            ->get()
            ->getResultArray();
        
        return array_column($roles, 'name');
    }

    /**
     * Logout
     */
    public function logout()
    {
        // Clear remember token
        if ($this->session->get('userId')) {
            $this->userModel->update($this->session->get('userId'), [
                'remember_token' => null
            ]);
        }

        // Delete remember cookie
        $this->response->deleteCookie('remember_token');

        // Destroy session
        $this->session->destroy();

        return redirect()->to('/login')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Check authentication status via AJAX
     */
    public function check()
    {
        if ($this->session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'authenticated' => true,
                'user' => [
                    'name' => $this->session->get('userName'),
                    'email' => $this->session->get('userEmail'),
                ]
            ]);
        }

        return $this->response->setJSON([
            'authenticated' => false
        ]);
    }
}