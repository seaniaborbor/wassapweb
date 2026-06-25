<?php

namespace App\Libraries;

use Config\Services;

class EmailService
{
    protected $email;

    public function __construct()
    {
        $this->email = Services::email();
    }

    /**
     * Send password reset email
     */
    public function sendPasswordReset($email, $name, $token)
    {
        try {
            $this->email->setTo($email);
            $this->email->setSubject('Password Reset Request - Heritage Trust');
            
            $message = view('auth/emails/password_reset', [
                'name' => $name,
                'email' => $email,
                'token' => $token,
            ]);
            
            $this->email->setMessage($message);
            
            return $this->email->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Password reset email failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send welcome email
     */
    public function sendWelcome($email, $name)
    {
        try {
            $this->email->setTo($email);
            $this->email->setSubject('Welcome to Heritage Trust');
            
            $message = view('auth/emails/welcome', [
                'name' => $name,
                'email' => $email,
            ]);
            
            $this->email->setMessage($message);
            
            return $this->email->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Welcome email failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send generic email
     */
    public function send($to, $subject, $message, $from = null, $fromName = null)
    {
        try {
            $this->email->setTo($to);
            $this->email->setSubject($subject);
            $this->email->setMessage($message);
            
            if ($from) {
                $this->email->setFrom($from, $fromName ?? 'Heritage Trust');
            }
            
            return $this->email->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Email send failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get debug info
     */
    public function getDebug()
    {
        return $this->email->printDebugger(['headers']);
    }
}