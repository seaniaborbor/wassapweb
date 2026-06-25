<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\EventModel;
use App\Models\GalleryModel;
use App\Models\TeamMemberModel;
use App\Models\CarouselModel;
use App\Models\DonationModel;
use App\Models\MemberModel;

class Home extends BaseController
{
    protected $postModel;
    protected $eventModel;
    protected $galleryModel;
    protected $teamModel;
    protected $carouselModel;
    protected $donationModel;
    protected $memberModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->eventModel = new EventModel();
        $this->galleryModel = new GalleryModel();
        $this->teamModel = new TeamMemberModel();
        $this->carouselModel = new CarouselModel();
        $this->donationModel = new DonationModel();
        $this->memberModel = new MemberModel();
    }

    public function index()
    {
        // Get carousel slides with all fields (title, subtitle, description, button_text, button_link)
        $slides = $this->carouselModel->getActiveSlides();

        // Get impact statistics
        $stats = $this->getImpactStatistics();

        // Get latest news (3 items)
        $latestNews = $this->postModel->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit(3)
            ->findAll();

        // Get upcoming events (3 items)
        $upcomingEvents = $this->eventModel->where('status', 'upcoming')
            ->orderBy('start_date', 'ASC')
            ->limit(3)
            ->findAll();

        // Get gallery highlights (6 items)
        $galleryItems = $this->galleryModel->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit(6)
            ->findAll();

        // Get featured team members (5 items for carousel)
        $teamMembers = $this->teamModel->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->limit(5)
            ->findAll();

        // Get testimonials (3 items)
        $testimonials = $this->getTestimonials();

        // Get partners
        $partners = $this->getPartners();

        $data = [
            'title' => 'Heritage Trust - Empowering Communities',
            'meta_description' => 'Heritage Trust is a humanitarian organization dedicated to empowering communities through sustainable development and humanitarian action.',
            'slides' => $slides,
            'stats' => $stats,
            'latestNews' => $latestNews,
            'upcomingEvents' => $upcomingEvents,
            'galleryItems' => $galleryItems,
            'teamMembers' => $teamMembers,
            'testimonials' => $testimonials,
            'partners' => $partners,
        ];

        return $this->renderPublicView('public/home/index', $data);
    }

    private function getImpactStatistics()
    {
        $totalMembers = $this->memberModel->countAll();
        $activeMembers = $this->memberModel->where('membership_status', 'active')->countAllResults();
        
        $donationStats = $this->donationModel->getStatistics();
        $totalDonations = $donationStats['verified'] ?? 0;
        $totalAmount = $donationStats['verified_amount'] ?? 0;
        
        $totalPosts = $this->postModel->where('status', 'published')->countAllResults();
        $totalEvents = $this->eventModel->where('status', 'upcoming')->countAllResults();
        $totalTeam = $this->teamModel->where('status', 'active')->countAllResults();

        return [
            'total_members' => number_format($totalMembers),
            'active_members' => number_format($activeMembers),
            'total_donations' => number_format($totalDonations),
            'total_amount' => number_format($totalAmount, 2),
            'total_posts' => number_format($totalPosts),
            'total_events' => number_format($totalEvents),
            'total_team' => number_format($totalTeam),
        ];
    }

    private function getTestimonials()
    {
        return [
            [
                'name' => 'Dr. Sarah Johnson',
                'position' => 'Executive Director, Global Health Initiative',
                'quote' => 'Partnership through this platform helped us reach more communities than we ever imagined.',
                'image' => '',
            ],
            [
                'name' => 'James Ochieng',
                'position' => 'Country Director, Development Partners International',
                'quote' => 'The transparency and accountability of this platform is exceptional.',
                'image' => '',
            ],
            [
                'name' => 'Maria Santos',
                'position' => 'Philanthropy Advisor, Foundation for Social Change',
                'quote' => 'A trusted platform for connecting donors with impactful projects.',
                'image' => '',
            ],
        ];
    }

    private function getPartners()
    {
        return [
            ['name' => 'UN Foundation', 'logo' => ''],
            ['name' => 'Red Cross', 'logo' => ''],
            ['name' => 'World Health Organization', 'logo' => ''],
            ['name' => 'Save the Children', 'logo' => ''],
            ['name' => 'Oxfam International', 'logo' => ''],
            ['name' => 'Amnesty International', 'logo' => ''],
        ];
    }
}