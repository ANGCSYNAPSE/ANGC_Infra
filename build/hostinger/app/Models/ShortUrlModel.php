<?php namespace App\Models;

use CodeIgniter\Model;

class ShortUrlModel extends Model
{
    // Define the table name for the model
    protected $table = 'short_urls';

    // Define the primary key for the table
    protected $primaryKey = 'id';

    // Define the fields that are allowed to be mass-assigned
    protected $allowedFields = ['long_url', 'short_code', 'hits'];

    // Define the type of return for queries (object in this case)
    protected $returnType = 'object';

    // Enable timestamps for automatic created_at management
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = ''; // No updated_at for this table

    /**
     * Generates a unique short code.
     *
     * @param int $length The desired length of the short code.
     * @return string A unique short code.
     */
    public function generateUniqueShortCode(int $length = 6): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charLength = strlen($characters);
        $shortCode = '';
        $isUnique = false;

        // Loop until a unique short code is generated
        while (!$isUnique) {
            $shortCode = '';
            for ($i = 0; $i < $length; $i++) {
                $shortCode .= $characters[rand(0, $charLength - 1)];
            }

            // Check if the generated short code already exists in the database
            $existing = $this->where('short_code', $shortCode)->first();
            if (empty($existing)) {
                $isUnique = true;
            }
        }
        return $shortCode;
    }

    /**
     * Return the stable short code for a referral target, creating it when an
     * imported/admin-created account did not receive one at registration.
     *
     * A missing code used to turn a Broker link into just `/br`, which contains
     * no sponsor identity and therefore cannot open the registration form.
     */
    public function findOrCreateForLongUrl(string $longUrl): ?object
    {
        $existing = $this->where('long_url', $longUrl)->orderBy('id', 'ASC')->first();
        if ($existing) {
            return $existing;
        }

        try {
            $this->insert([
                'long_url'   => $longUrl,
                'short_code' => $this->generateUniqueShortCode(),
                'hits'       => 0,
            ]);
        } catch (\Throwable $e) {
            // Another request may have created the same link in the small
            // interval above. Re-read below; never block the user's panel.
            log_message('warning', 'Referral short-code creation failed: ' . $e->getMessage());
        }

        return $this->where('long_url', $longUrl)->orderBy('id', 'ASC')->first();
    }
}
