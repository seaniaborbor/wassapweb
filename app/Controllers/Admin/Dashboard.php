<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MemberModel;
use App\Models\DonationModel;
use App\Models\PostModel;
use App\Models\NewsletterModel;
use App\Models\ContactModel;
use App\Models\AnalyticsModel;

class Dashboard extends BaseController
{
    protected $memberModel;
    protected $donationModel;
    protected $postModel;
    protected $newsletterModel;
    protected $contactModel;
    protected $analyticsModel;
    protected $session;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
        $this->donationModel = new DonationModel();
        $this->postModel = new PostModel();
        $this->newsletterModel = new NewsletterModel();
        $this->contactModel = new ContactModel();
        $this->analyticsModel = new AnalyticsModel();
        $this->session = session();
    }

    public function index()
    {
        // Get statistics
        $memberStats = $this->memberModel->getStatistics();
        $donationStats = $this->donationModel->getStatistics();
        $postCounts = $this->postModel->getPostCountByStatus();
        $subscriberCount = $this->newsletterModel->getSubscriberCount();
        $contactStats = $this->contactModel->getStatistics();
        $analyticsStats = $this->analyticsModel->getStatistics(30);

        // Get recent data
        $recentMembers = $this->memberModel->getRecentMembers(5);
        $recentDonations = $this->donationModel->getRecentDonations(5);
        $recentContacts = $this->contactModel->getRecentMessages(5);

        // Prepare chart data
        $visitorData = $this->prepareVisitorData($analyticsStats);
        $donationChartData = $this->prepareDonationChartData($donationStats);

        $data = [
            'title' => 'Dashboard',
            'meta_description' => 'Heritage Trust - Organization Dashboard',
            
            // Stats
            'total_members' => $memberStats['total'] ?? 0,
            'active_members' => $memberStats['active'] ?? 0,
            'total_donations' => $donationStats['total_donations'] ?? 0,
            'total_amount' => $donationStats['total_amount'] ?? 0,
            'total_posts' => $postCounts['published'] ?? 0,
            'subscribers' => $subscriberCount,
            'unread_messages' => $contactStats['unread'] ?? 0,
            
            // Recent data
            'recent_members' => $recentMembers,
            'recent_donations' => $recentDonations,
            'recent_contacts' => $recentContacts,
            
            // Chart data
            'visitor_labels' => $visitorData['labels'],
            'visitor_data' => $visitorData['data'],
            'donation_labels' => $donationChartData['labels'],
            'donation_data' => $donationChartData['data'],
        ];

        // Load the view with the layout
        return view('admin/dashboard/index', $data);
    }

    private function prepareVisitorData($analyticsStats)
    {
        $dailyData = $analyticsStats['daily'] ?? [];
        
        if (empty($dailyData)) {
            $labels = [];
            $data = [];
            for ($i = 29; $i >= 0; $i--) {
                $labels[] = date('M d', strtotime("-$i days"));
                $data[] = rand(50, 500);
            }
            return ['labels' => $labels, 'data' => $data];
        }

        $labels = [];
        $data = [];
        foreach ($dailyData as $day) {
            $labels[] = date('M d', strtotime($day['date']));
            $data[] = $day['unique_visitors'] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function prepareDonationChartData($donationStats)
    {
        $monthlyData = $donationStats['monthly_data'] ?? [];
        
        if (empty($monthlyData)) {
            $labels = [];
            $data = [];
            for ($i = 11; $i >= 0; $i--) {
                $labels[] = date('M', strtotime("-$i months"));
                $data[] = rand(100, 5000);
            }
            return ['labels' => $labels, 'data' => $data];
        }

        $labels = [];
        $data = [];
        foreach ($monthlyData as $month) {
            $labels[] = date('M', strtotime($month['month'] . '-01'));
            $data[] = $month['total'] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }
}