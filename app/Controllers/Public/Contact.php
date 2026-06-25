<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contact extends BaseController
{
    protected $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Contact Us - Heritage Trust',
            'meta_description' => 'Get in touch with Heritage Trust for partnerships, inquiries, and support.',
        ];

        return $this->renderPublicView('public/contact/index', $data);
    }

    public function send()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'subject' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $contactData = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'subject' => $this->request->getPost('subject'),
                'message' => $this->request->getPost('message'),
                'status' => 'unread',
            ];

            $this->contactModel->insert($contactData);

            // Send auto-reply
            $this->sendAutoReply($contactData);

            return redirect()->to('/contact')
                ->with('success', 'Your message has been sent. We will get back to you soon.');

        } catch (\Exception $e) {
            log_message('error', 'Contact form submission failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to send message. Please try again.');
        }
    }

    private function sendAutoReply($data)
    {
        try {
            $emailService = \Config\Services::email();
            
            $emailService->setTo($data['email']);
            $emailService->setSubject('Thank you for contacting Heritage Trust');
            
            $message = view('public/emails/contact_auto_reply', [
                'name' => $data['name'],
                'subject' => $data['subject'],
            ]);
            
            $emailService->setMessage($message);
            $emailService->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Auto-reply email failed: ' . $e->getMessage());
        }
    }
}