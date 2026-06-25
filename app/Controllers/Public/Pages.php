<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;

class Pages extends BaseController
{
    public function privacy()
    {
        $data = [
            'title' => 'Privacy Policy - Heritage Trust',
            'meta_description' => 'Read our privacy policy to understand how we collect, use, and protect your personal information.',
            'lastUpdated' => 'January 1, 2026',
        ];

        return $this->renderPublicView('public/pages/privacy', $data);
    }

    public function terms()
    {
        $data = [
            'title' => 'Terms & Conditions - Heritage Trust',
            'meta_description' => 'Read our terms and conditions for using the Heritage Trust website and services.',
            'lastUpdated' => 'January 1, 2026',
        ];

        return $this->renderPublicView('public/pages/terms', $data);
    }
}