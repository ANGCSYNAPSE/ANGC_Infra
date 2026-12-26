<?php // app/Models/UserBankModel.php

namespace App\Models;

use CodeIgniter\Model;

class UserBankModel extends Model
{
    protected $table = 'userbank';
    protected $primaryKey = 'id_bank';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'id_user', 'default', 'bankname', 'bankbranch', 'bankifsc',
        'accountname', 'accountnumber', 'token', 'is_disabled'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Callbacks for token generation and default flag management
    protected $beforeInsert = ['generateToken', 'handleDefaultFlagOnInsert'];
    protected $beforeUpdate = ['handleDefaultFlagOnUpdate'];

    // Validation rules
    protected $validationRules = [
        'id_user' => 'required|integer',
        'bankname' => 'required|max_length[150]',
        'bankbranch' => 'required|max_length[200]',
        'bankifsc' => 'required|max_length[15]',
        'accountname' => 'required|max_length[100]',
        'accountnumber' => 'required|max_length[20]|numeric',
        'default' => 'required|in_list[0,1]',
    ];

    protected $validationMessages = [
        'accountnumber' => [
            'numeric' => 'The Account Number field must contain only numbers.'
        ],
        'bankifsc' => [
            'required' => 'The Bank IFSC field is required.',
        ],
    ];

    /**
     * Generates a unique token before inserting a new record.
     */
    protected function generateToken(array $data)
    {
        $data['data']['token'] = bin2hex(random_bytes(16)); // Generates a 32-char hex string
        return $data;
    }

    /**
     * Handles the 'default' flag when a new bank account is inserted.
     * If the new account is set as default, existing default accounts for that user are unset.
     */
    protected function handleDefaultFlagOnInsert(array $data)
    {
        if (isset($data['data']['default']) && $data['data']['default'] == 0) { // 0=DEFAULT
            $userId = $data['data']['id_user'];
            // Unset any existing default bank accounts for this user
            $this->where('id_user', $userId)
                 ->set(['default' => 1]) // 1=OTHERS
                 ->update();
        } else {
            // If not explicitly set as default (or if 1=OTHERS), ensure it's not the default
            $data['data']['default'] = 1;
        }
        return $data;
    }

    /**
     * Handles the 'default' flag when an existing bank account is updated.
     * If the updated account is set as default, existing default accounts for that user are unset.
     */
    protected function handleDefaultFlagOnUpdate(array $data)
    {
        if (isset($data['data']['default']) && $data['data']['default'] == 0) { // 0=DEFAULT
            $userId = $data['data']['id_user'];
            $idBank = $data['id'][0]; // Get the primary key from update operation

            // Unset any existing default bank accounts for this user, excluding the current one
            $this->where('id_user', $userId)
                 ->where('id_bank !=', $idBank)
                 ->set(['default' => 1]) // 1=OTHERS
                 ->update();
        }
        return $data;
    }

    /**
     * Get bank accounts for a specific user, optionally including role name.
     * @param int $userId
     * @return array
     */
    public function getUserBankAccounts(int $userId): array
    {
        return $this->where('id_user', $userId)->findAll();
    }

    /**
     * The member's accounts that have passed online (penny-drop) verification,
     * default first — the only ones a withdrawal may be paid into.
     *
     * NOTE on `default`: in this schema 0 means "is the default" (every other
     * lookup in the app filters `default = '0'`). Kept as-is; documented here
     * so nobody "fixes" it into the opposite.
     */
    public function verifiedAccountsFor(int $userId): array
    {
        return $this->where('id_user', $userId)
                    ->where('is_verified', 1)
                    ->where('is_disabled', 0)
                    ->orderBy('`default`', 'ASC')     // 0 (default) first
                    ->orderBy('id_bank', 'ASC')
                    ->findAll();
    }

    /**
     * Active accounts for the withdrawal form: default first, then verified
     * before unverified. Disabled accounts stay visible on the bank page for
     * audit, but cannot be selected for a new payout.
     */
    public function accountsForWithdrawalChoice(int $userId): array
    {
        return $this->where('id_user', $userId)
                    ->where('is_disabled', 0)
                    ->orderBy('`default`', 'ASC')       // 0 = default, first
                    ->orderBy('is_verified', 'DESC')
                    ->orderBy('id_bank', 'ASC')
                    ->findAll();
    }

    /**
     * The account a withdrawal pays into.
     *
     * The request's own recorded account first (bank_id, captured when the
     * member submitted). Only requests made before accounts were recorded
     * fall back to the member's current default — the behaviour every payout
     * screen had before, which paid whatever the default happened to be on
     * the day the admin processed it.
     */
    public function accountForWithdrawal(array $withdrawal): ?array
    {
        $userId = (int) ($withdrawal['user_id'] ?? 0);
        $bankId = (int) ($withdrawal['bank_id'] ?? 0);

        if ($bankId > 0) {
            $row = $this->where('id_bank', $bankId)->where('id_user', $userId)->first();
            if ($row) {
                return $row;
            }
            // The chosen account was deleted since. The snapshot on the
            // request is still what the member asked for; surface that.
            if (!empty($withdrawal['bankaccount'])) {
                return [
                    'id_bank'       => $bankId,
                    'bankname'      => (string) ($withdrawal['bankname'] ?? ''),
                    'accountnumber' => (string) $withdrawal['bankaccount'],
                    'bankifsc'      => '',
                    'accountname'   => '',
                    'is_verified'   => 0,
                    'deleted'       => true,
                ];
            }
        }

        return $this->where('id_user', $userId)
            ->where('default', '0')
            ->where('is_disabled', 0)
            ->first();
    }

    /**
     * Get a single bank account by its ID, ensuring it belongs to the specified user.
     * @param int $idBank
     * @param int $userId
     * @return array|null
     */
    public function getBankAccountByIdAndUser(int $idBank, int $userId): ?array
    {
        return $this->where('id_bank', $idBank)
                    ->where('id_user', $userId)
                    ->first();
    }

    /**
     * Get bank accounts for a specific user, optionally including role name.
     * @param int $userId
     * @return array
     */
    public function updBankDefault(array $data)
    {
        if (isset($data['data']['default']) && $data['data']['default'] == 0) { // 0=DEFAULT
            $userId = $data['data']['id_user'];
            $idBank = $data['id'][0]; // Get the primary key from update operation

            // Unset any existing default bank accounts for this user, excluding the current one
            $this->where('id_user', $userId)
                 ->where('id_bank !=', $idBank)
                 ->set(['default' => 1]) // 1=OTHERS
                 ->update();
        }
        return $data;
    }

    /**
     * Sets a specific user bank as default (0) and unsets all others (1).
     * This operation is wrapped in a transaction to ensure atomicity.
     *
     * @param int $idBank The ID of the user bank to set as default.
     * @param int $idUser The ID of the user to whom the bank belongs.
     * @return bool True on success, false on failure.
     */
    public function setDefaultUserBank(int $idBank, int $idUser): bool
    {
        // Get the database connection
        $db = \Config\Database::connect();

        // Start a database transaction to ensure atomicity
        $db->transStart();

        try {
            // A disabled account can remain on record for audit purposes, but
            // it must never become the member's active payout account.
            $candidate = $this->builder()
                ->where('id_bank', $idBank)
                ->where('id_user', $idUser)
                ->where('is_disabled', 0)
                ->get()
                ->getRowArray();
            if (! $candidate) {
                $db->transRollback();
                return false;
            }

            // Step 1: Set all other banks for this user to '1' (OTHERS)
            $this->builder()
                 ->where('id_user', $idUser)
                 ->where('id_bank !=', $idBank)
                 ->set('default', 1) // 1 means OTHERS
                 ->update();

            // Step 2: Set the specified bank's 'default' column to '0' (DEFAULT)
            $this->builder()
                 ->where('id_bank', $idBank)
                 ->where('id_user', $idUser) // Ensure we update for the correct user
                 ->set('default', 0) // 0 means DEFAULT
                 ->update();

            // Commit the transaction if all operations were successful
            $db->transComplete();

            // Check if the transaction was successful
            return $db->transStatus();

        } catch (\Exception $e) {
            // If an error occurs, roll back the transaction
            $db->transRollback();
            log_message('error', 'Error setting default user bank: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Count User Banks
     */
    public function getUserBanks(int $userId, int $usertype) {
        // $usertype = $this->session->get('role_id');
        $totalRows = 0;
        if ($usertype == '4'){
            $allrows = $this->findAll();
            $totalRows = $this->countAll();
        } else {
            $allrows = $this->where('id_user', $userId)
                                ->where('default', '0')
                                ->get()
                                ->getRow();
            $totalRows = $this->where('id_user', $userId)
                                ->countAllResults();
        }
        // var_dump($totalRows);exit();
        return [
            'allrows' => $allrows,
            'count' => $totalRows,
        ];
    }

    /**
     * Counts the total number of bank accounts saved by a specific user.
     *
     * @param int $userId
     * @return int
     */
    public function getBankAccountCount(int $userId): int
    {
        return $this->where('id_user', $userId)->countAllResults();
    }
}
