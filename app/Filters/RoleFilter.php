<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Role filter - checks if user has required role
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
        $requiredRoles = $arguments;
        
        // Check if user has any of the required roles
        $hasRole = false;
        foreach ($requiredRoles as $role) {
            if ($userModel->hasRole($userId, $role)) {
                $hasRole = true;
                break;
            }
        }
        
        if (!$hasRole) {
            return redirect()->to('/admin/dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}