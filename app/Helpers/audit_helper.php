<?php

if (!function_exists('log_activity')) {
    /**
     * Log user activity
     */
    function log_activity($action, $module, $description = null, $oldData = null, $newData = null)
    {
        $auditModel = model('App\Models\AuditLogModel');
        $userId = session()->get('userId') ?? null;
        
        return $auditModel->log($userId, $action, $module, $description, $oldData, $newData);
    }
}

if (!function_exists('log_auth')) {
    /**
     * Log authentication events
     */
    function log_auth($action, $description = null)
    {
        return log_activity($action, 'authentication', $description);
    }
}

if (!function_exists('log_user')) {
    /**
     * Log user management events
     */
    function log_user($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'users', $description, $oldData, $newData);
    }
}

if (!function_exists('log_content')) {
    /**
     * Log content management events
     */
    function log_content($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'content', $description, $oldData, $newData);
    }
}

if (!function_exists('log_settings')) {
    /**
     * Log settings management events
     */
    function log_settings($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'settings', $description, $oldData, $newData);
    }
}

if (!function_exists('log_membership')) {
    /**
     * Log membership management events
     */
    function log_membership($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'membership', $description, $oldData, $newData);
    }
}

if (!function_exists('log_donation')) {
    /**
     * Log donation management events
     */
    function log_donation($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'donations', $description, $oldData, $newData);
    }
}

if (!function_exists('log_security')) {
    /**
     * Log security events
     */
    function log_security($action, $description = null, $oldData = null, $newData = null)
    {
        return log_activity($action, 'security', $description, $oldData, $newData);
    }
}

if (!function_exists('get_audit_modules')) {
    /**
     * Get all audit modules
     */
    function get_audit_modules()
    {
        return [
            'authentication' => 'Authentication',
            'users' => 'Users',
            'roles' => 'Roles & Permissions',
            'content' => 'Content',
            'settings' => 'Settings',
            'membership' => 'Membership',
            'donations' => 'Donations',
            'security' => 'Security',
            'system' => 'System',
        ];
    }
}

if (!function_exists('get_audit_actions')) {
    /**
     * Get all audit actions
     */
    function get_audit_actions()
    {
        return [
            'login' => 'Login',
            'logout' => 'Logout',
            'create' => 'Create',
            'update' => 'Update',
            'delete' => 'Delete',
            'view' => 'View',
            'download' => 'Download',
            'upload' => 'Upload',
            'verify' => 'Verify',
            'reject' => 'Reject',
            'approve' => 'Approve',
            'assign' => 'Assign',
            'remove' => 'Remove',
            'toggle' => 'Toggle',
            'export' => 'Export',
            'import' => 'Import',
            'reset' => 'Reset',
            'clear' => 'Clear',
            'backup' => 'Backup',
            'restore' => 'Restore',
        ];
    }
}

if (!function_exists('get_audit_color')) {
    /**
     * Get color for audit action
     */
    function get_audit_color($action)
    {
        $colors = [
            'login' => 'success',
            'logout' => 'secondary',
            'create' => 'primary',
            'update' => 'info',
            'delete' => 'danger',
            'view' => 'secondary',
            'download' => 'primary',
            'upload' => 'success',
            'verify' => 'success',
            'reject' => 'danger',
            'approve' => 'success',
            'assign' => 'warning',
            'remove' => 'danger',
            'toggle' => 'warning',
            'export' => 'success',
            'import' => 'info',
            'reset' => 'danger',
            'clear' => 'danger',
            'backup' => 'info',
            'restore' => 'success',
        ];
        
        return $colors[$action] ?? 'secondary';
    }
}

if (!function_exists('get_audit_icon')) {
    /**
     * Get icon for audit action
     */
    function get_audit_icon($action)
    {
        $icons = [
            'login' => 'bi-box-arrow-in-right',
            'logout' => 'bi-box-arrow-left',
            'create' => 'bi-plus-circle',
            'update' => 'bi-pencil',
            'delete' => 'bi-trash',
            'view' => 'bi-eye',
            'download' => 'bi-download',
            'upload' => 'bi-upload',
            'verify' => 'bi-check-circle',
            'reject' => 'bi-x-circle',
            'approve' => 'bi-check-circle',
            'assign' => 'bi-person-plus',
            'remove' => 'bi-person-dash',
            'toggle' => 'bi-arrow-repeat',
            'export' => 'bi-file-earmark-excel',
            'import' => 'bi-file-earmark-arrow-up',
            'reset' => 'bi-arrow-counterclockwise',
            'clear' => 'bi-eraser',
            'backup' => 'bi-archive',
            'restore' => 'bi-arrow-counterclockwise',
        ];
        
        return $icons[$action] ?? 'bi-info-circle';
    }
}