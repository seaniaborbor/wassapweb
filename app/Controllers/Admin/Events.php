<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;

class Events extends BaseController
{
    protected $eventModel;
    protected $session;

    public function __construct()
    {
        $this->eventModel = new EventModel();
        $this->session = session();
    }

    /**
     * List all events
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->eventModel->orderBy('start_date', 'DESC');

        if ($status) {
            $builder->where('status', $status);
        }

        if ($search) {
            $builder->like('title', $search)
                ->orLike('venue', $search)
                ->orLike('description', $search);
        }

        $events = $builder->paginate($perPage);
        $pager = $this->eventModel->pager;

        $data = [
            'title' => 'Manage Events',
            'meta_description' => 'Manage organization events',
            'events' => $events,
            'pager' => $pager,
            'total_events' => $this->eventModel->countAll(),
            'statusCounts' => $this->eventModel->getEventCountByStatus(),
            'currentStatus' => $status,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/events/index', $data);
    }

    /**
     * Create new event form
     */
    public function create()
    {
        $data = [
            'title' => 'Add New Event',
            'meta_description' => 'Create a new event',
        ];

        return $this->renderAdminView('admin/events/create', $data);
    }

    /**
     * Store new event
     */
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'slug' => 'permit_empty|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'venue' => 'permit_empty|max_length[255]',
            'address' => 'permit_empty|max_length[500]',
            'start_date' => 'required|valid_date',
            'end_date' => 'permit_empty|valid_date',
            'status' => 'required|in_list[upcoming,ongoing,completed,cancelled]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Generate slug if not provided
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->eventModel->generateSlug($this->request->getPost('title'));
            }

            // Prepare event data
            $eventData = [
                'title' => $this->request->getPost('title'),
                'slug' => $slug,
                'description' => $this->request->getPost('description'),
                'venue' => $this->request->getPost('venue'),
                'address' => $this->request->getPost('address'),
                'start_date' => $this->request->getPost('start_date'),
                'end_date' => $this->request->getPost('end_date'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle featured image
            $featuredImage = $this->handleFeaturedImage();
            if ($featuredImage) {
                $eventData['featured_image'] = $featuredImage;
            }

            if (!$this->eventModel->insert($eventData)) {
                throw new \Exception('Failed to create event.');
            }

            return redirect()->to('/admin/events')
                ->with('success', 'Event created successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Event creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create event. Please try again.');
        }
    }

    /**
     * Edit event form
     */
    public function edit($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return redirect()->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $data = [
            'title' => 'Edit Event',
            'meta_description' => 'Edit event details',
            'event' => $event,
        ];

        return $this->renderAdminView('admin/events/edit', $data);
    }

    /**
     * Update event
     */
    public function update($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return redirect()->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'slug' => "permit_empty|min_length[3]|max_length[255]|is_unique[events.slug,id,{$id}]",
            'description' => 'required|min_length[10]',
            'venue' => 'permit_empty|max_length[255]',
            'address' => 'permit_empty|max_length[500]',
            'start_date' => 'required|valid_date',
            'end_date' => 'permit_empty|valid_date',
            'status' => 'required|in_list[upcoming,ongoing,completed,cancelled]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Generate slug if not provided
            $slug = $this->request->getPost('slug');
            if (empty($slug)) {
                $slug = $this->eventModel->generateSlug($this->request->getPost('title'));
            }

            // Prepare event data
            $eventData = [
                'title' => $this->request->getPost('title'),
                'slug' => $slug,
                'description' => $this->request->getPost('description'),
                'venue' => $this->request->getPost('venue'),
                'address' => $this->request->getPost('address'),
                'start_date' => $this->request->getPost('start_date'),
                'end_date' => $this->request->getPost('end_date'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle featured image
            $featuredImage = $this->handleFeaturedImage($event['featured_image']);
            if ($featuredImage) {
                $eventData['featured_image'] = $featuredImage;
            }

            if (!$this->eventModel->update($id, $eventData)) {
                throw new \Exception('Failed to update event.');
            }

            return redirect()->to('/admin/events')
                ->with('success', 'Event updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Event update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update event. Please try again.');
        }
    }

    /**
     * Delete event
     */
    public function delete($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Event not found.',
            ]);
        }

        try {
            // Delete featured image
            if ($event['featured_image'] && file_exists(WRITEPATH . '../public/' . $event['featured_image'])) {
                unlink(WRITEPATH . '../public/' . $event['featured_image']);
            }

            if (!$this->eventModel->delete($id)) {
                throw new \Exception('Failed to delete event.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Event deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Event deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete event.',
            ]);
        }
    }

    /**
     * View event details
     */
    public function view($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return redirect()->to('/admin/events')
                ->with('error', 'Event not found.');
        }

        $data = [
            'title' => 'Event Details',
            'meta_description' => 'View event details',
            'event' => $event,
        ];

        return $this->renderAdminView('admin/events/view', $data);
    }

    /**
     * Toggle event status
     */
    public function toggleStatus($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Event not found.',
            ]);
        }

        $statusMap = [
            'upcoming' => 'ongoing',
            'ongoing' => 'completed',
            'completed' => 'upcoming',
            'cancelled' => 'upcoming',
        ];

        $newStatus = $statusMap[$event['status']] ?? 'upcoming';
        
        try {
            $this->eventModel->update($id, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update status.',
            ]);
        }
    }

    /**
     * Export events to CSV
     */
    public function export()
    {
        $status = $this->request->getGet('status');
        $csv = $this->eventModel->exportToCSV($status);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No events found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="events_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Handle featured image upload
     */
    private function handleFeaturedImage($oldImage = null)
    {
        $file = $this->request->getFile('featured_image');
        
        if (!$file || !$file->isValid()) {
            return $oldImage;
        }

        // Validate file
        $maxSize = 5 * 1024 * 1024; // 5MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $oldImage;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $oldImage;
        }

        try {
            // Generate unique filename
            $newName = 'event_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/events/';

            // Create directory if not exists
            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            // Move file
            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            // Delete old image if exists
            if ($oldImage && file_exists(WRITEPATH . '../public/' . $oldImage)) {
                unlink(WRITEPATH . '../public/' . $oldImage);
            }

            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Event image upload failed: ' . $e->getMessage());
            return $oldImage;
        }
    }

    /**
     * Remove featured image
     */
    public function removeImage($id)
    {
        $event = $this->eventModel->find($id);
        
        if (!$event) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Event not found.',
            ]);
        }

        try {
            // Delete image file
            if ($event['featured_image'] && file_exists(WRITEPATH . '../public/' . $event['featured_image'])) {
                unlink(WRITEPATH . '../public/' . $event['featured_image']);
            }

            // Update event
            $this->eventModel->update($id, ['featured_image' => null]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image removed successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Image removal failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove image.',
            ]);
        }
    }
}