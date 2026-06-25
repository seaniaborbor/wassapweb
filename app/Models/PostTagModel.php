<?php

namespace App\Models;

use CodeIgniter\Model;

class PostTagModel extends Model
{
    protected $table = 'post_tags';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'post_id',
        'tag_id',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    protected $validationRules = [
        'post_id' => 'required|is_not_unique[posts.id]',
        'tag_id' => 'required|is_not_unique[tags.id]',
    ];
    
    protected $skipValidation = false;
}