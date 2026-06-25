<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'title',
        'description',
        'file_name',
        'file_path',
        'file_size',
        'file_type',
        'downloads',
        'category',
        'status',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
        'description' => 'permit_empty|max_length[500]',
        'category' => 'permit_empty|max_length[100]',
        'status' => 'required|in_list[active,inactive]',
    ];
    
    protected $validationMessages = [
        'title' => [
            'required' => 'Document title is required.',
            'min_length' => 'Title must be at least 3 characters long.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get active documents
     */
    public function getActiveDocuments($limit = null, $offset = 0)
    {
        $builder = $this->where('status', 'active')
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Get documents by category
     */
    public function getDocumentsByCategory($category, $limit = null)
    {
        $builder = $this->where('status', 'active')
            ->where('category', $category)
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get all categories
     */
    public function getCategories()
    {
        return $this->select('category')
            ->distinct()
            ->where('status', 'active')
            ->where('category !=', '')
            ->orderBy('category', 'ASC')
            ->findAll();
    }

    /**
     * Get document statistics
     */
    public function getStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('status', 'active')->countAllResults();
        $inactive = $this->where('status', 'inactive')->countAllResults();
        $totalDownloads = $this->selectSum('downloads')->first()['downloads'] ?? 0;
        $categories = $this->getCategories();
        
        // Get documents by category
        $categoryStats = [];
        foreach ($categories as $cat) {
            $count = $this->where('category', $cat['category'])
                ->where('status', 'active')
                ->countAllResults();
            $categoryStats[] = [
                'category' => $cat['category'],
                'count' => $count,
            ];
        }
        
        // Get recent documents
        $recent = $this->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();
        
        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'total_downloads' => $totalDownloads,
            'categories' => $categoryStats,
            'recent' => $recent,
        ];
    }

    /**
     * Increment download count
     */
    public function incrementDownloads($id)
    {
        return $this->set('downloads', 'downloads + 1', false)
            ->where('id', $id)
            ->update();
    }

    /**
     * Search documents
     */
    public function searchDocuments($keyword, $limit = 20)
    {
        return $this->like('title', $keyword)
            ->orLike('description', $keyword)
            ->orLike('category', $keyword)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get popular documents
     */
    public function getPopularDocuments($limit = 10)
    {
        return $this->where('status', 'active')
            ->orderBy('downloads', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get documents by date range
     */
    public function getDocumentsByDateRange($startDate, $endDate)
    {
        return $this->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Export documents to CSV
     */
    public function exportToCSV()
    {
        $documents = $this->select('title, description, category, file_name, file_size, downloads, status, created_at')
            ->orderBy('created_at', 'DESC')
            ->findAll();
        
        if (empty($documents)) {
            return null;
        }
        
        $csv = "Title,Description,Category,File Name,File Size,Downloads,Status,Date\n";
        
        foreach ($documents as $doc) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s",%d,"%s","%s"' . "\n",
                str_replace('"', '""', $doc['title']),
                str_replace('"', '""', $doc['description'] ?? ''),
                $doc['category'] ?? '',
                $doc['file_name'],
                $doc['file_size'] ?? '',
                $doc['downloads'] ?? 0,
                ucfirst($doc['status']),
                date('Y-m-d H:i', strtotime($doc['created_at']))
            );
        }
        
        return $csv;
    }

    /**
     * Get total file size
     */
    public function getTotalFileSize()
    {
        $documents = $this->findAll();
        $totalSize = 0;
        
        foreach ($documents as $doc) {
            if ($doc['file_path'] && file_exists(WRITEPATH . '../public/' . $doc['file_path'])) {
                $totalSize += filesize(WRITEPATH . '../public/' . $doc['file_path']);
            }
        }
        
        return $this->formatFileSize($totalSize);
    }

    /**
     * Format file size
     */
    public function formatFileSize($bytes)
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
     * Get documents for API
     */
    public function getDocumentsForAPI($limit = 100, $offset = 0)
    {
        return $this->select('id, title, description, file_name, file_path, file_size, file_type, downloads, category, created_at')
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->findAll();
    }

    /**
     * Get file extension
     */
    public function getFileExtension($filename)
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Get file icon class
     */
    public function getFileIcon($filename)
    {
        $ext = $this->getFileExtension($filename);
        
        $icons = [
            'pdf' => 'bi-file-pdf',
            'doc' => 'bi-file-word',
            'docx' => 'bi-file-word',
            'xls' => 'bi-file-excel',
            'xlsx' => 'bi-file-excel',
            'ppt' => 'bi-file-ppt',
            'pptx' => 'bi-file-ppt',
            'jpg' => 'bi-file-image',
            'jpeg' => 'bi-file-image',
            'png' => 'bi-file-image',
            'gif' => 'bi-file-image',
            'svg' => 'bi-file-image',
            'webp' => 'bi-file-image',
            'zip' => 'bi-file-zip',
            'rar' => 'bi-file-zip',
            '7z' => 'bi-file-zip',
            'txt' => 'bi-file-text',
            'csv' => 'bi-file-text',
            'mp4' => 'bi-file-play',
            'mp3' => 'bi-file-music',
            'wav' => 'bi-file-music',
            'html' => 'bi-file-code',
            'css' => 'bi-file-code',
            'js' => 'bi-file-code',
            'json' => 'bi-file-code',
            'xml' => 'bi-file-code',
        ];
        
        return $icons[$ext] ?? 'bi-file-earmark';
    }

    /**
     * Get file color class
     */
    public function getFileColor($filename)
    {
        $ext = $this->getFileExtension($filename);
        
        $colors = [
            'pdf' => 'danger',
            'doc' => 'primary',
            'docx' => 'primary',
            'xls' => 'success',
            'xlsx' => 'success',
            'ppt' => 'warning',
            'pptx' => 'warning',
            'jpg' => 'info',
            'jpeg' => 'info',
            'png' => 'info',
            'gif' => 'info',
            'svg' => 'info',
            'webp' => 'info',
            'zip' => 'secondary',
            'rar' => 'secondary',
            '7z' => 'secondary',
            'txt' => 'secondary',
            'csv' => 'secondary',
            'mp4' => 'danger',
            'mp3' => 'danger',
            'wav' => 'danger',
            'html' => 'secondary',
            'css' => 'secondary',
            'js' => 'secondary',
            'json' => 'secondary',
            'xml' => 'secondary',
        ];
        
        return $colors[$ext] ?? 'secondary';
    }

    /**
     * Get file type category
     */
    public function getFileTypeCategory($filename)
    {
        $ext = $this->getFileExtension($filename);
        
        $categories = [
            'pdf' => 'Document',
            'doc' => 'Document',
            'docx' => 'Document',
            'xls' => 'Spreadsheet',
            'xlsx' => 'Spreadsheet',
            'ppt' => 'Presentation',
            'pptx' => 'Presentation',
            'jpg' => 'Image',
            'jpeg' => 'Image',
            'png' => 'Image',
            'gif' => 'Image',
            'svg' => 'Image',
            'webp' => 'Image',
            'zip' => 'Archive',
            'rar' => 'Archive',
            '7z' => 'Archive',
            'txt' => 'Text',
            'csv' => 'Data',
            'mp4' => 'Video',
            'mp3' => 'Audio',
            'wav' => 'Audio',
            'html' => 'Code',
            'css' => 'Code',
            'js' => 'Code',
            'json' => 'Data',
            'xml' => 'Data',
        ];
        
        return $categories[$ext] ?? 'Other';
    }

    /**
     * Get human readable file type
     */
    public function getHumanFileType($mimeType)
    {
        $types = [
            'application/pdf' => 'PDF Document',
            'application/msword' => 'Word Document',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'Word Document',
            'application/vnd.ms-excel' => 'Excel Spreadsheet',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'Excel Spreadsheet',
            'application/vnd.ms-powerpoint' => 'PowerPoint Presentation',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PowerPoint Presentation',
            'image/jpeg' => 'JPEG Image',
            'image/png' => 'PNG Image',
            'image/gif' => 'GIF Image',
            'image/webp' => 'WEBP Image',
            'application/zip' => 'ZIP Archive',
            'text/plain' => 'Text File',
            'text/csv' => 'CSV File',
            'video/mp4' => 'MP4 Video',
            'audio/mpeg' => 'MP3 Audio',
        ];
        
        return $types[$mimeType] ?? 'Unknown Type';
    }

    /**
     * Check if file is an image
     */
    public function isImage($filename)
    {
        $ext = $this->getFileExtension($filename);
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
    }

    /**
     * Check if file is a document
     */
    public function isDocument($filename)
    {
        $ext = $this->getFileExtension($filename);
        return in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt']);
    }

    /**
     * Check if file is an archive
     */
    public function isArchive($filename)
    {
        $ext = $this->getFileExtension($filename);
        return in_array($ext, ['zip', 'rar', '7z']);
    }

    /**
     * Get file size in bytes
     */
    public function getFileSizeInBytes($filePath)
    {
        if (file_exists($filePath)) {
            return filesize($filePath);
        }
        return 0;
    }

    /**
     * Delete document file
     */
    public function deleteFile($filePath)
    {
        if ($filePath && file_exists(WRITEPATH . '../public/' . $filePath)) {
            return unlink(WRITEPATH . '../public/' . $filePath);
        }
        return true;
    }

    /**
     * Get document by ID with formatted data
     */
    public function getDocumentDetails($id)
    {
        $document = $this->find($id);
        
        if ($document) {
            $document['file_icon'] = $this->getFileIcon($document['file_name']);
            $document['file_color'] = $this->getFileColor($document['file_name']);
            $document['file_type_category'] = $this->getFileTypeCategory($document['file_name']);
            $document['human_file_type'] = $this->getHumanFileType($document['file_type'] ?? '');
            $document['is_image'] = $this->isImage($document['file_name']);
            $document['is_document'] = $this->isDocument($document['file_name']);
            $document['is_archive'] = $this->isArchive($document['file_name']);
        }
        
        return $document;
    }
}