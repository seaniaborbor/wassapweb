<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\TeamMemberModel;

class Team extends BaseController
{
    protected $teamModel;

    public function __construct()
    {
        $this->teamModel = new TeamMemberModel();
    }

    public function index()
    {
        // Get all active team members grouped by category
        $allMembers = $this->teamModel->where('status', 'active')
            ->orderBy('order', 'ASC')
            ->findAll();

        // Group members by position category
        $leadership = [];
        $board = [];
        $staff = [];
        $advisors = [];

        foreach ($allMembers as $member) {
            $position = strtolower($member['position']);
            
            if (strpos($position, 'director') !== false || 
                strpos($position, 'president') !== false || 
                strpos($position, 'ceo') !== false || 
                strpos($position, 'chair') !== false ||
                strpos($position, 'founder') !== false) {
                $leadership[] = $member;
            } elseif (strpos($position, 'board') !== false) {
                $board[] = $member;
            } elseif (strpos($position, 'advisor') !== false || strpos($position, 'consultant') !== false) {
                $advisors[] = $member;
            } else {
                $staff[] = $member;
            }
        }

        // Get statistics
        $totalMembers = $this->teamModel->where('status', 'active')->countAllResults();
        $leadershipCount = count($leadership);
        $boardCount = count($board);
        $staffCount = count($staff);

        $data = [
            'title' => 'Our Team - Heritage Trust',
            'meta_description' => 'Meet the dedicated team behind Heritage Trust\'s humanitarian mission.',
            'leadership' => $leadership,
            'board' => $board,
            'staff' => $staff,
            'advisors' => $advisors,
            'totalMembers' => $totalMembers,
            'leadershipCount' => $leadershipCount,
            'boardCount' => $boardCount,
            'staffCount' => $staffCount,
        ];

        return $this->renderPublicView('public/team/index', $data);
    }

    public function view($id)
    {
        $member = $this->teamModel->find($id);
        
        if (!$member || $member['status'] !== 'active') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $member['name'] . ' - Heritage Trust Team',
            'meta_description' => 'Learn more about ' . $member['name'] . ', ' . $member['position'] . ' at Heritage Trust.',
            'member' => $member,
        ];

        return $this->renderPublicView('public/team/view', $data);
    }
}