<?php namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table      = 'settings';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType     = 'array';

    protected $allowedFields = ['key', 'value'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Retrieves a setting value by its key.
     * * @param string $key The setting key (e.g., 'maintenance_mode')
     * @return string|null The setting value or null if not found.
     */
    public function getSetting(string $key): ?string
    {
        // Read on almost every request; invalidated automatically when `settings` is written.
        return \App\Libraries\DataCache::remember(
            'setting:' . $key,
            ['settings'],
            function () use ($key): ?string {
                $setting = $this->where('key', $key)->first();
                return $setting['value'] ?? null;
            }
        );
    }

    /**
     * Get App Status
     */
    public function getAppStatus(){

        return $this->where('key', 'app_status')->first();
    }

    /**
     * Updates an existing setting or inserts a new one if the key does not exist.
     * * @param string $key The setting key.
     * @param string $value The new setting value.
     * @return bool True on success, false on failure.
     */
    public function setSetting(string $key, string $value): bool
    {
        $existing = $this->where('key', $key)->first();

        if ($existing) {
            // Update existing setting
            return $this->update($existing['id'], ['value' => $value]);
        } else {
            // Insert new setting
            return (bool)$this->insert(['key' => $key, 'value' => $value]);
        }
    }
}