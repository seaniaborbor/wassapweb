<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\EventModel;

class Events extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
    }

    public function index()
    {
        $perPage = 6;
        $page = $this->request->getGet('page') ?? 1;
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status') ?? 'upcoming';

        // Build query
        $builder = $this->eventModel->orderBy('start_date', 'ASC');

        if ($status === 'upcoming') {
            $builder->where('status', 'upcoming')
                ->where('start_date >=', date('Y-m-d H:i:s'));
        } elseif ($status === 'ongoing') {
            $builder->where('status', 'ongoing');
        } elseif ($status === 'past') {
            $builder->where('status', 'completed')
                ->orWhere('start_date <', date('Y-m-d H:i:s'));
        } elseif ($status === 'all') {
            $builder->where('status !=', 'cancelled');
        } else {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('description', $search)
                ->orLike('venue', $search);
        }

        $events = $builder->paginate($perPage);
        $pager = $this->eventModel->pager;

        // Get featured event (first upcoming event)
        $featuredEvent = $this->eventModel->where('status', 'upcoming')
            ->where('start_date >=', date('Y-m-d H:i:s'))
            ->orderBy('start_date', 'ASC')
            ->first();

        // Get event count by status
        $upcomingCount = $this->eventModel->where('status', 'upcoming')
            ->where('start_date >=', date('Y-m-d H:i:s'))
            ->countAllResults();
        
        $ongoingCount = $this->eventModel->where('status', 'ongoing')->countAllResults();
        
        $completedCount = $this->eventModel->where('status', 'completed')->countAllResults();
        
        $cancelledCount = $this->eventModel->where('status', 'cancelled')->countAllResults();

        $data = [
            'title' => 'Events - Heritage Trust',
            'meta_description' => 'Upcoming events, conferences, and activities from Heritage Trust.',
            'events' => $events,
            'pager' => $pager,
            'featuredEvent' => $featuredEvent,
            'upcomingCount' => $upcomingCount,
            'ongoingCount' => $ongoingCount,
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderPublicView('public/events/index', $data);
    }

    public function show($slug)
    {
        $event = $this->eventModel->getEventBySlug($slug);
        
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get upcoming events for sidebar
        $upcomingEvents = $this->eventModel->where('status', 'upcoming')
            ->where('start_date >=', date('Y-m-d H:i:s'))
            ->orderBy('start_date', 'ASC')
            ->limit(5)
            ->findAll();

        $data = [
            'title' => $event['title'] . ' - Heritage Trust',
            'meta_description' => $event['description'] ?? '',
            'event' => $event,
            'upcomingEvents' => $upcomingEvents,
            'og_image' => $event['featured_image'] ?? null,
        ];

        return $this->renderPublicView('public/events/show', $data);
    }
}