<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BackupModel;

class Backup extends BaseController
{
    protected $backupModel;
    protected $session;

    public function __construct()
    {
        $this->backupModel = new BackupModel();
        $this->session = session();
    }

    /**
     * Backup dashboard
     */
    public function index()
    {
        $data = [
            'title' => 'Backup Manager',
            'meta_description' => 'Manage database and file backups',
            'backups' => $this->backupModel->getRecentBackups(20),
            'statistics' => $this->backupModel->getStatistics(),
        ];

        return $this->renderAdminView('admin/backup/index', $data);
    }

    /**
     * Create database backup
     */
    public function createDatabase()
    {
        try {
            // Set time limit
            set_time_limit(300);
            
            // Generate backup filename
            $filename = 'backup_db_' . date('Y-m-d_H-i-s') . '.sql';
            $backupPath = WRITEPATH . 'backups/';
            
            // Create backup directory if not exists
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0777, true);
            }
            
            $filePath = $backupPath . $filename;
            
            // Get database configuration
            $db = \Config\Database::connect();
            $dbConfig = $db->getDatabase();
            
            // Export database
            $this->exportDatabase($dbConfig, $filePath);
            
            // Get file size
            $fileSize = filesize($filePath);
            
            // Save backup record
            $this->backupModel->createBackup(
                'Database Backup - ' . date('Y-m-d H:i:s'),
                'database',
                $filePath,
                $this->formatFileSize($fileSize),
                'Database backup created successfully'
            );

            return redirect()->to('/admin/backup')
                ->with('success', 'Database backup created successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Database backup failed: ' . $e->getMessage());
            
            return redirect()->to('/admin/backup')
                ->with('error', 'Failed to create database backup: ' . $e->getMessage());
        }
    }

    /**
     * Create full backup (database + files)
     */
    public function createFull()
    {
        try {
            // Set time limit
            set_time_limit(600);
            
            // Generate backup filename
            $filename = 'backup_full_' . date('Y-m-d_H-i-s') . '.zip';
            $backupPath = WRITEPATH . 'backups/';
            
            // Create backup directory if not exists
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0777, true);
            }
            
            $filePath = $backupPath . $filename;
            
            // Create temporary directory
            $tempDir = $backupPath . 'temp_' . time() . '/';
            mkdir($tempDir, 0777, true);
            
            // Export database
            $db = \Config\Database::connect();
            $dbConfig = $db->getDatabase();
            $sqlFile = $tempDir . 'database.sql';
            $this->exportDatabase($dbConfig, $sqlFile);
            
            // Copy important files
            $this->copyDirectory(ROOTPATH . 'app', $tempDir . 'app');
            $this->copyDirectory(ROOTPATH . 'public', $tempDir . 'public');
            $this->copyDirectory(ROOTPATH . 'writable', $tempDir . 'writable');
            
            // Copy .env file
            if (file_exists(ROOTPATH . '.env')) {
                copy(ROOTPATH . '.env', $tempDir . '.env');
            }
            
            // Create zip
            $this->createZip($tempDir, $filePath);
            
            // Clean up temp directory
            $this->deleteDirectory($tempDir);
            
            // Get file size
            $fileSize = filesize($filePath);
            
            // Save backup record
            $this->backupModel->createBackup(
                'Full Backup - ' . date('Y-m-d H:i:s'),
                'full',
                $filePath,
                $this->formatFileSize($fileSize),
                'Full backup created successfully'
            );

            return redirect()->to('/admin/backup')
                ->with('success', 'Full backup created successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Full backup failed: ' . $e->getMessage());
            
            return redirect()->to('/admin/backup')
                ->with('error', 'Failed to create full backup: ' . $e->getMessage());
        }
    }

    /**
     * Export database
     */
    private function exportDatabase($dbConfig, $filePath)
    {
        // Get database tables
        $db = \Config\Database::connect();
        $tables = $db->listTables();
        
        $output = "-- Database: {$dbConfig['database']}\n";
        $output .= "-- Backup Date: " . date('Y-m-d H:i:s') . "\n\n";
        
        // For each table
        foreach ($tables as $table) {
            // Get create table statement
            $query = $db->query("SHOW CREATE TABLE `{$table}`");
            $row = $query->getRowArray();
            $output .= "-- Table: {$table}\n";
            $output .= $row['Create Table'] . ";\n\n";
            
            // Get data
            $query = $db->query("SELECT * FROM `{$table}`");
            $rows = $query->getResultArray();
            
            if (!empty($rows)) {
                $columns = array_keys($rows[0]);
                $values = [];
                
                foreach ($rows as $row) {
                    $rowValues = [];
                    foreach ($columns as $col) {
                        if ($row[$col] === null) {
                            $rowValues[] = 'NULL';
                        } else {
                            $rowValues[] = "'" . addslashes($row[$col]) . "'";
                        }
                    }
                    $values[] = "(" . implode(", ", $rowValues) . ")";
                }
                
                $output .= "INSERT INTO `{$table}` (`" . implode("`, `", $columns) . "`) VALUES \n";
                $output .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        file_put_contents($filePath, $output);
    }

    /**
     * Copy directory recursively
     */
    private function copyDirectory($source, $destination)
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0777, true);
        }
        
        $dir = opendir($source);
        while (($file = readdir($dir)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $src = $source . '/' . $file;
                $dst = $destination . '/' . $file;
                
                if (is_dir($src)) {
                    $this->copyDirectory($src, $dst);
                } else {
                    copy($src, $dst);
                }
            }
        }
        closedir($dir);
    }

    /**
     * Delete directory recursively
     */
    private function deleteDirectory($directory)
    {
        if (!is_dir($directory)) {
            return;
        }
        
        $files = array_diff(scandir($directory), ['.', '..']);
        foreach ($files as $file) {
            $path = $directory . '/' . $file;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } else {
                unlink($path);
            }
        }
        rmdir($directory);
    }

    /**
     * Create zip archive
     */
    private function createZip($source, $destination)
    {
        $zip = new \ZipArchive();
        
        if ($zip->open($destination, \ZipArchive::CREATE) !== true) {
            throw new \Exception('Cannot create zip file.');
        }
        
        $source = realpath($source);
        
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($source) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
        
        $zip->close();
    }

    /**
     * Download backup file
     */
    public function download($id)
    {
        $backup = $this->backupModel->find($id);
        
        if (!$backup) {
            return redirect()->to('/admin/backup')
                ->with('error', 'Backup not found.');
        }
        
        if (!file_exists($backup['file_path'])) {
            return redirect()->to('/admin/backup')
                ->with('error', 'Backup file not found.');
        }
        
        return $this->response->download($backup['file_path'], null);
    }

    /**
     * Delete backup
     */
    public function delete($id)
    {
        $backup = $this->backupModel->find($id);
        
        if (!$backup) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Backup not found.',
            ]);
        }

        try {
            if ($this->backupModel->deleteBackup($id)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Backup deleted successfully.',
                ]);
            } else {
                throw new \Exception('Failed to delete backup.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Backup deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete backup.',
            ]);
        }
    }

    /**
     * Clean old backups
     */
    public function clean()
    {
        $keep = $this->request->getPost('keep') ?? 10;
        
        if (!$this->request->getPost('confirm')) {
            return redirect()->back()
                ->with('error', 'Please confirm the clean action.');
        }

        try {
            // Get backups to delete
            $backups = $this->backupModel->orderBy('created_at', 'DESC')
                ->offset($keep)
                ->findAll();
            
            $deleted = 0;
            foreach ($backups as $backup) {
                if ($this->backupModel->deleteBackup($backup['id'])) {
                    $deleted++;
                }
            }

            return redirect()->to('/admin/backup')
                ->with('success', "{$deleted} old backups cleaned successfully.");

        } catch (\Exception $e) {
            log_message('error', 'Backup clean failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to clean backups. Please try again.');
        }
    }

    /**
     * Format file size
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Restore from backup
     */
    public function restore($id)
    {
        $backup = $this->backupModel->find($id);
        
        if (!$backup) {
            return redirect()->to('/admin/backup')
                ->with('error', 'Backup not found.');
        }
        
        if (!file_exists($backup['file_path'])) {
            return redirect()->to('/admin/backup')
                ->with('error', 'Backup file not found.');
        }

        try {
            if ($backup['type'] === 'database') {
                // Restore database
                $this->restoreDatabase($backup['file_path']);
            } elseif ($backup['type'] === 'full') {
                // Restore full backup
                $this->restoreFull($backup['file_path']);
            }

            return redirect()->to('/admin/backup')
                ->with('success', 'Backup restored successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Backup restore failed: ' . $e->getMessage());
            
            return redirect()->to('/admin/backup')
                ->with('error', 'Failed to restore backup: ' . $e->getMessage());
        }
    }

    /**
     * Restore database from SQL file
     */
    private function restoreDatabase($filePath)
    {
        $db = \Config\Database::connect();
        $sql = file_get_contents($filePath);
        
        // Split SQL into individual statements
        $statements = explode(";\n", $sql);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $db->query($statement);
            }
        }
    }

    /**
     * Restore full backup from zip
     */
    private function restoreFull($filePath)
    {
        // Extract zip to temporary directory
        $tempDir = WRITEPATH . 'restore_temp/';
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }
        
        $zip = new \ZipArchive();
        $zip->open($filePath);
        $zip->extractTo($tempDir);
        $zip->close();
        
        // Restore database
        $sqlFile = $tempDir . 'database.sql';
        if (file_exists($sqlFile)) {
            $this->restoreDatabase($sqlFile);
        }
        
        // Restore files
        if (is_dir($tempDir . 'app')) {
            $this->copyDirectory($tempDir . 'app', ROOTPATH . 'app');
        }
        if (is_dir($tempDir . 'public')) {
            $this->copyDirectory($tempDir . 'public', ROOTPATH . 'public');
        }
        if (is_dir($tempDir . 'writable')) {
            $this->copyDirectory($tempDir . 'writable', ROOTPATH . 'writable');
        }
        if (file_exists($tempDir . '.env')) {
            copy($tempDir . '.env', ROOTPATH . '.env');
        }
        
        // Clean up
        $this->deleteDirectory($tempDir);
    }
}