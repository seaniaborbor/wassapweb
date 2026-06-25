<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'title',
        'slug',
        'description',
        'venue',
        'address',
        'start_date',
        'end_date',
        'featured_image',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
        'slug' => 'required|min_length[3]|max_length[255]|is_unique[events.slug,id,{id}]',
        'description' => 'required|min_length[10]',
        'venue' => 'permit_empty|max_length[255]',
        'address' => 'permit_empty|max_length[500]',
        'start_date' => 'required|valid_date',
        'end_date' => 'permit_empty|valid_date',
        'status' => 'required|in_list[upcoming,ongoing,completed,cancelled]',
    ];
    
    protected $validationMessages = [
        'slug' => [
            'is_unique' => 'This slug already exists. Please use a different one.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active events
     */
    public function getActiveEvents($limit = null)
    {
        $builder = $this->where('status !=', 'cancelled')
            ->where('status !=', 'completed')
            ->orderBy('start_date', 'ASC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get upcoming events
     */
    public function getUpcomingEvents($limit = null)
    {
        $builder = $this->where('status', 'upcoming')
            ->orderBy('start_date', 'ASC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get event by slug
     */
    public function getEventBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Get event count by status
     */
    public function getEventCountByStatus()
    {
        $builder = $this->db->table('events');
        $builder->select('status, COUNT(*) as count')
            ->where('deleted_at', null)
            ->groupBy('status');
        
        $results = $builder->get()->getResultArray();
        $counts = [];
        
        foreach ($results as $result) {
            $counts[$result['status']] = $result['count'];
        }
        
        return $counts;
    }

    /**
     * Generate slug
     */
    public function generateSlug($title)
    {
        $slug = url_title($title, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while ($this->where('slug', $slug)->countAllResults() > 0) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Export events to CSV
     */
    public function exportToCSV($status = null)
    {
        $builder = $this->select('title, description, venue, address, start_date, end_date, status, created_at');
        
        if ($status) {
            $builder->where('status', $status);
        }
        
        $events = $builder->orderBy('start_date', 'DESC')->findAll();
        
        if (empty($events)) {
            return null;
        }
        
        $csv = "Title,Description,Venue,Address,Start Date,End Date,Status,Date\n";
        
        foreach ($events as $event) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                str_replace('"', '""', $event['title']),
                str_replace('"', '""', $event['description']),
                $event['venue'] ?? '',
                $event['address'] ?? '',
                date('Y-m-d H:i', strtotime($event['start_date'])),
                $event['end_date'] ? date('Y-m-d H:i', strtotime($event['end_date'])) : '',
                ucfirst($event['status']),
                date('Y-m-d', strtotime($event['created_at']))
            );
        }
        
        return $csv;
    }
}