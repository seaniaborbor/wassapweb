<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'key',
        'value',
        'group',
        'type',
        'is_public',
    ];
    
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'key' => 'required|max_length[100]|is_unique[settings.key,id,{id}]',
        'value' => 'permit_empty',
        'group' => 'required|max_length[50]',
        'type' => 'required|max_length[20]',
        'is_public' => 'required|in_list[0,1]',
    ];
    
    protected $validationMessages = [
        'key' => [
            'is_unique' => 'This setting key already exists.',
        ],
    ];
    
    protected $skipValidation = false;

    /**
     * Get all settings
     */
    public function getAllSettings()
    {
        return $this->findAll();
    }

    /**
     * Get settings by group
     */
    public function getSettingsByGroup($group)
    {
        return $this->where('group', $group)->findAll();
    }

    /**
     * Get setting value by key
     */
    public function getSetting($key, $default = null)
    {
        $setting = $this->where('key', $key)->first();
        return $setting ? $setting['value'] : $default;
    }

    /**
     * Set setting value
     */
    public function setSetting($key, $value, $group = 'general', $type = 'text', $isPublic = false)
    {
        $existing = $this->where('key', $key)->first();
        
        if ($existing) {
            return $this->update($existing['id'], [
                'value' => $value,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        
        return $this->insert([
            'key' => $key,
            'value' => $value,
            'group' => $group,
            'type' => $type,
            'is_public' => $isPublic,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Delete setting by key
     */
    public function deleteSetting($key)
    {
        return $this->where('key', $key)->delete();
    }

    /**
     * Get all settings as key-value array
     */
    public function getSettingsArray()
    {
        $settings = $this->findAll();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting['key']] = $setting['value'];
        }
        
        return $result;
    }
}