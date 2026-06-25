<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    /**
     * CSRF Protection Method
     *
     * Protection Method for Cross Site Request Forgery protection.
     *
     * @var string 'cookie' or 'session'
     */
    public string $csrfProtection = 'session';

    /**
     * CSRF Token Randomization
     *
     * Randomize the CSRF token for added security.
     */
    public bool $tokenRandomize = true;

    /**
     * CSRF Token Name
     *
     * Token name for Cross Site Request Forgery protection.
     */
    public string $tokenName = 'csrf_token';

    /**
     * CSRF Header Name
     *
     * Header name for Cross Site Request Forgery protection.
     */
    public string $headerName = 'X-CSRF-TOKEN';

    /**
     * CSRF Cookie Name
     *
     * Cookie name for Cross Site Request Forgery protection.
     */
    public string $cookieName = 'csrf_cookie';

    /**
     * CSRF Expires
     *
     * Expiration time for Cross Site Request Forgery protection cookie.
     *
     * Expiration time is in seconds.
     */
    public int $expires = 7200;

    /**
     * CSRF Regenerate
     *
     * Regenerate CSRF Token on every request.
     */
    public bool $regenerate = true;

    /**
     * CSRF Redirect
     *
     * Redirect to previous page with error on failure.
     */
    public bool $redirect = true;

    /**
     * CSRF SameSite
     *
     * SameSite cookie for CSRF protection.
     *
     * @var string 'Lax' | 'Strict' | 'None'
     */
    public string $samesite = 'Lax';
}