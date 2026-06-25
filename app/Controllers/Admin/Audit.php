<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;

class Audit extends BaseController
{
    protected $auditModel;
    protected $session;

    public function __construct()
    {
        $this->auditModel = new AuditLogModel();
        $this->session = session();
    }

    /**
     * List all audit logs
     */
    public function index()
    {
        $perPage = 50;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        $module = $this->request->getGet('module');
        $action = $this->request->getGet('action');
        $date = $this->request->getGet('date');
        $search = $this->request->getGet('search');

        // Build query
        $builder = $this->auditModel->select('audit_logs.*, CONCAT(users.first_name, " ", users.last_name) as user_name')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->orderBy('created_at', 'DESC');

        if ($module) {
            $builder->where('module', $module);
        }

        if ($action) {
            $builder->where('action', $action);
        }

        if ($date) {
            $builder->where('DATE(created_at)', $date);
        }

        if ($search) {
            $builder->like('action', $search)
                ->orLike('module', $search)
                ->orLike('description', $search)
                ->orLike('ip_address', $search);
        }

        $data = [
            'title' => 'Audit Logs',
            'meta_description' => 'View system audit logs',
            'logs' => $builder->paginate($perPage),
            'pager' => $this->auditModel->pager,
            'statistics' => $this->auditModel->getStatistics(),
            'modules' => $this->getModules(),
            'actions' => $this->getActions(),
            'currentModule' => $module,
            'currentAction' => $action,
            'currentDate' => $date,
            'search' => $search,
        ];

        return $this->renderAdminView('admin/audit/index', $data);
    }

    /**
     * View log details
     */
    public function view($id)
    {
        $log = $this->auditModel->select('audit_logs.*, CONCAT(users.first_name, " ", users.last_name) as user_name')
            ->join('users', 'users.id = audit_logs.user_id', 'left')
            ->where('audit_logs.id', $id)
            ->first();
        
        if (!$log) {
            return redirect()->to('/admin/audit')
                ->with('error', 'Log entry not found.');
        }

        // Decode JSON data
        $log['old_data'] = $log['old_data'] ? json_decode($log['old_data'], true) : null;
        $log['new_data'] = $log['new_data'] ? json_decode($log['new_data'], true) : null;

        $data = [
            'title' => 'View Log Details',
            'meta_description' => 'View audit log details',
            'log' => $log,
        ];

        return $this->renderAdminView('admin/audit/view', $data);
    }

    /**
     * Clear old logs
     */
    public function clear()
    {
        $days = $this->request->getPost('days') ?? 90;
        
        if (!$this->request->getPost('confirm')) {
            return redirect()->back()
                ->with('error', 'Please confirm the clear action.');
        }

        try {
            $deleted = $this->auditModel->cleanLogs($days);

            return redirect()->to('/admin/audit')
                ->with('success', "{$deleted} log entries older than {$days} days cleared successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Log clear failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to clear logs. Please try again.');
        }
    }

    /**
     * Export logs to CSV
     */
    public function export()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $csv = $this->auditModel->exportToCSV($startDate, $endDate);
        
        if (!$csv) {
            return redirect()->back()
                ->with('error', 'No logs found to export.');
        }

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="audit_logs_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }

    /**
     * Get all modules with logs
     */
    private function getModules()
    {
        $modules = $this->auditModel->select('module')
            ->distinct()
            ->orderBy('module', 'ASC')
            ->findAll();
        
        return array_column($modules, 'module');
    }

    /**
     * Get all actions with logs
     */
    private function getActions()
    {
        $actions = $this->auditModel->select('action')
            ->distinct()
            ->orderBy('action', 'ASC')
            ->findAll();
        
        return array_column($actions, 'action');
    }

    /**
     * Get audit statistics for dashboard
     */
    public function getStats()
    {
        $stats = $this->auditModel->getStatistics();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get recent logs for dashboard
     */
    public function getRecent()
    {
        $logs = $this->auditModel->getRecentLogs(10);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $logs,
        ]);
    }
}