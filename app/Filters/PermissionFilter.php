<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class PermissionFilter implements FilterInterface
{
    /**
     * Permission filter - checks if user has required permission
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login to access this page.');
        }
        
        // If no arguments, allow access
        if (empty($arguments)) {
            return;
        }
        
        $userModel = model('App\Models\UserModel');
        $userId = $session->get('userId');
        $requiredPermissions = $arguments;
        
        // Check if user has any of the required permissions
        $hasPermission = false;
        foreach ($requiredPermissions as $permission) {
            if ($userModel->hasPermission($userId, $permission)) {
                $hasPermission = true;
                break;
            }
        }
        
        if (!$hasPermission) {
            return redirect()->to('/admin/dashboard')
                ->with('error', 'You do not have permission to perform this action.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}