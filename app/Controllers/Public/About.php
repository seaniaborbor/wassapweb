<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\TeamMemberModel;
use App\Models\PostModel;

class About extends BaseController
{
    protected $teamModel;
    protected $postModel;

    public function __construct()
    {
        $this->teamModel = new TeamMemberModel();
        $this->postModel = new PostModel();
    }

    public function index()
    {
        // Get leadership team members
        $leadership = $this->teamModel->where('status', 'active')
            ->like('position', 'Director')
            ->orLike('position', 'President')
            ->orLike('position', 'CEO')
            ->orLike('position', 'Chair')
            ->orderBy('order', 'ASC')
            ->limit(4)
            ->findAll();

        // Get board members
        $board = $this->teamModel->where('status', 'active')
            ->like('position', 'Board')
            ->orderBy('order', 'ASC')
            ->limit(6)
            ->findAll();

        // Get staff members
        $staff = $this->teamModel->where('status', 'active')
            ->notLike('position', 'Director')
            ->notLike('position', 'President')
            ->notLike('position', 'CEO')
            ->notLike('position', 'Chair')
            ->notLike('position', 'Board')
            ->orderBy('order', 'ASC')
            ->limit(8)
            ->findAll();

        // Timeline milestones
        $timeline = $this->getTimeline();

        // Core values
        $values = $this->getCoreValues();

        // Focus areas
        $focusAreas = $this->getFocusAreas();

        $data = [
            'title' => 'About Us - WASSAP',
            'meta_description' => 'Learn about WASSAP\'s mission to empower Liberian youth through education, vocational training, and sustainable development.',
            'leadership' => $leadership,
            'board' => $board,
            'staff' => $staff,
            'timeline' => $timeline,
            'values' => $values,
            'focusAreas' => $focusAreas,
        ];

        return $this->renderPublicView('public/about/index', $data);
    }

    private function getTimeline()
    {
        return [
            [
                'year' => '2015',
                'title' => 'Organization Established',
                'description' => 'WASSAP was established to play a meaningful role in assisting the government restore the dignity of the nation from a pariah state.',
            ],
            [
                'year' => '2016',
                'title' => 'First Programs Launched',
                'description' => 'Educational and vocational support programs began serving young people in Montserrado County.',
            ],
            [
                'year' => '2018',
                'title' => 'Regional Expansion',
                'description' => 'Expanded operations to multiple counties across Liberia, reaching more young people in need.',
            ],
            [
                'year' => '2020',
                'title' => 'Community Partnerships',
                'description' => 'Established strategic partnerships with community leaders, churches, and local organizations.',
            ],
            [
                'year' => '2024',
                'title' => 'Notary Registration',
                'description' => 'Officially registered as a notary public organization, solidifying our legal standing in Liberia.',
            ],
        ];
    }

    private function getCoreValues()
    {
        return [
            [
                'icon' => 'bi-heart',
                'title' => 'We Value People',
                'description' => 'We prioritize people\'s wellbeing before money, system, structure and material. We act in ways that respect the dignity, uniqueness, and intrinsic worth of every person.',
            ],
            [
                'icon' => 'bi-shield-check',
                'title' => 'We Are Stewards',
                'description' => 'We are faithful to the purpose for which resources are given and manage them in a transparent manner. We speak and act honestly in all our dealings.',
            ],
            [
                'icon' => 'bi-handshake',
                'title' => 'We Are Partners',
                'description' => 'We are partners with all young people in Liberia and with donors in a shared ministry. We accept the obligations to joint participation, shared goals and mutual accountability.',
            ],
            [
                'icon' => 'bi-lightning',
                'title' => 'We Are Responsive',
                'description' => 'We are responsive to life-threatening emergencies where our involvement is needed and appropriate. We are willing to take intelligent risks and act quickly.',
            ],
            [
                'icon' => 'bi-eye',
                'title' => 'Our Visibility',
                'description' => 'We will ensure that an office is opened in every county and district in Liberia where the organization is engaged in working with young people.',
            ],
            [
                'icon' => 'bi-award',
                'title' => 'Our Commitment',
                'description' => 'We covenant with each other, before God, to do our utmost to uphold these Core Values, to honor them in our decisions, and to express them in our relationships.',
            ],
        ];
    }

    private function getFocusAreas()
    {
        return [
            [
                'icon' => 'bi-book',
                'title' => 'Education',
                'description' => 'Providing access to quality education for children and youth in underserved communities across Liberia.',
                'color' => 'navy',
            ],
            [
                'icon' => 'bi-heart-pulse',
                'title' => 'Health',
                'description' => 'Improving health outcomes through community-based healthcare and health education programs.',
                'color' => 'terracotta',
            ],
            [
                'icon' => 'bi-people-fill',
                'title' => 'Youth Empowerment',
                'description' => 'Empowering young people with skills, knowledge, and opportunities for a better future through vocational training.',
                'color' => 'forest',
            ],
            [
                'icon' => 'bi-scale',
                'title' => 'Human Rights',
                'description' => 'Advocating for human rights and social justice for all people, regardless of ethnicity, creed, or gender.',
                'color' => 'gold',
            ],
            [
                'icon' => 'bi-tree',
                'title' => 'Environment',
                'description' => 'Promoting environmental sustainability and climate action through community engagement and awareness.',
                'color' => 'olive',
            ],
            [
                'icon' => 'bi-cash-coin',
                'title' => 'Economic Development',
                'description' => 'Supporting economic empowerment and livelihood opportunities through sustainable agriculture and income-generating activities.',
                'color' => 'earth',
            ],
        ];
    }
}