<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Check if user is logged in
        if (!$session->get('isLoggedIn')) {
            // Check remember token
            $cookie = \Config\Services::request()->getCookie('remember_token');
            if ($cookie) {
                $userModel = model('App\Models\UserModel');
                $user = $userModel->where('remember_token', $cookie)->first();
                
                if ($user) {
                    // Re-login user
                    $session->set([
                        'userId' => $user['id'],
                        'userEmail' => $user['email'],
                        'userName' => $user['first_name'] . ' ' . $user['last_name'],
                        'userFirstName' => $user['first_name'],
                        'userLastName' => $user['last_name'],
                        'userProfileImage' => $user['profile_image'],
                        'isLoggedIn' => true,
                    ]);
                    
                    return;
                }
            }
            
            // Store the requested URL to redirect after login
            $session->set('redirect_after_login', current_url());
            
            return redirect()->to('/login')->with('error', 'Please login to access this page.');
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}