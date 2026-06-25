<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Libraries\EmailService;

class ForgotPassword extends BaseController
{
    protected $userModel;
    protected $session;
    protected $emailService;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        $this->emailService = new EmailService();
    }

    /**
     * Show forgot password form
     */
    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'title' => 'Forgot Password - Heritage Trust',
            'meta_description' => 'Reset your password',
        ];

        return view('auth/forgot_password', $data);
    }

    /**
     * Process forgot password request
     */
    public function sendResetLink()
    {
        $rules = [
            'email' => 'required|valid_email|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');

        // Find user
        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return redirect()->back()
                ->with('success', 'If your email exists, you will receive a password reset link.');
        }

        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save token to database
        $this->userModel->update($user['id'], [
            'reset_token' => $token,
            'reset_token_expiry' => $expiry,
        ]);

        // Send reset email
        try {
            $result = $this->emailService->sendPasswordReset($user['email'], $user['first_name'], $token);

            if (!$result) {
                log_message('error', 'Password reset email failed to send to: ' . $user['email']);
            }

        } catch (\Exception $e) {
            log_message('error', 'Failed to send password reset email: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to send reset link. Please try again later.');
        }

        return redirect()->back()
            ->with('success', 'Password reset link has been sent to your email.');
    }

    /**
     * Show reset password form
     */
    public function reset($token)
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }

        // Verify token
        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_token_expiry >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Invalid or expired reset token.');
        }

        $data = [
            'title' => 'Reset Password - Heritage Trust',
            'meta_description' => 'Reset your password',
            'token' => $token,
            'email' => $user['email'],
        ];

        return view('auth/reset_password', $data);
    }

    /**
     * Process password reset
     */
    public function updatePassword()
    {
        $rules = [
            'token' => 'required',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $token = $this->request->getPost('token');
        $email = $this->request->getPost('email');

        // Verify token
        $user = $this->userModel
            ->where('email', $email)
            ->where('reset_token', $token)
            ->where('reset_token_expiry >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Invalid or expired reset token.');
        }

        // Update password
        $this->userModel->update($user['id'], [
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_token_expiry' => null,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }
}