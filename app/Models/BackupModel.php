<?php

namespace App\Models;

use CodeIgniter\Model;

class BackupModel extends Model
{
    protected $table = 'backups';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'type',
        'file_path',
        'file_size',
        'status',
        'notes',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'type' => 'required|in_list[database,full,file]',
        'file_path' => 'required|max_length[255]',
        'file_size' => 'permit_empty|max_length[50]',
        'status' => 'required|in_list[pending,completed,failed]',
        'notes' => 'permit_empty|max_length[500]',
    ];
    
    protected $validationMessages = [
        'name' => [
            'required' => 'Backup name is required.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get recent backups
     */
    public function getRecentBackups($limit = 10)
    {
        return $this->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get backups by type
     */
    public function getBackupsByType($type, $limit = null)
    {
        $builder = $this->where('type', $type)
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get backup statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $completed = $this->where('status', 'completed')->countAllResults();
        $failed = $this->where('status', 'failed')->countAllResults();
        $pending = $this->where('status', 'pending')->countAllResults();
        
        // Get backup sizes
        $totalSize = $this->selectSum('file_size')->first()['file_size'] ?? 0;
        
        // Get backups by type
        $byType = $this->select('type, COUNT(*) as count')
            ->groupBy('type')
            ->findAll();
        
        return [
            'total' => $total,
            'completed' => $completed,
            'failed' => $failed,
            'pending' => $pending,
            'total_size' => $this->formatFileSize($totalSize),
            'by_type' => $byType,
        ];
    }

    /**
     * Create backup record
     */
    public function createBackup($name, $type, $filePath, $fileSize = null, $notes = null)
    {
        return $this->insert([
            'name' => $name,
            'type' => $type,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'status' => 'completed',
            'notes' => $notes,
        ]);
    }

    /**
     * Mark backup as failed
     */
    public function markFailed($id, $notes = null)
    {
        return $this->update($id, [
            'status' => 'failed',
            'notes' => $notes,
        ]);
    }

    /**
     * Clean old backups
     */
    public function cleanOldBackups($keep = 10)
    {
        // Get IDs to keep
        $keepIds = $this->orderBy('created_at', 'DESC')
            ->limit($keep)
            ->findColumn('id');
        
        if (empty($keepIds)) {
            return 0;
        }
        
        // Delete backups not in keep list
        return $this->whereNotIn('id', $keepIds)->delete();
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
     * Delete backup file and record
     */
    public function deleteBackup($id)
    {
        $backup = $this->find($id);
        
        if (!$backup) {
            return false;
        }
        
        // Delete file
        if (file_exists($backup['file_path'])) {
            unlink($backup['file_path']);
        }
        
        // Delete record
        return $this->delete($id);
    }
}