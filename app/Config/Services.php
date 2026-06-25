<?php

namespace Config;

use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    // ... existing services ...

    /**
     * Settings service
     */
    public static function settings($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('settings');
        }

        return new \App\Libraries\Settings();
    }
}