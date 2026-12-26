<?php namespace App\Models;

use CodeIgniter\Model;

class UserDataTableModel extends Model
{
    // The table name we are now working with
    protected $table = 'users';
    
    // Define the columns that are searchable and sortable by DataTables.
    // 'id', 'first_name', 'last_name', 'email', 'mobile', 'status' are good candidates for display.
    protected $column_order = [
        'id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'aadhar',
        'pancard',
        'aadharfimage',
        'aadharbimage',
        'panimage',
        'status',
        'verified',
        'rejection_reason',
        'broker_investor',
        'rank_id',
        'created_at',
    ];
    
    // Define the columns to search against in the `search` input.
    // This allows searching by name, email, and mobile number.
    protected $column_search = [
        'first_name',
        'last_name',
        'email',
        'mobile',
        'aadhar',
        'pancard'
    ];
    
    // Define the default order for the table — newest records first
    protected $order = ['id' => 'desc'];
    
    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * All Active Users submitted for verification
     */
    private function _get_datatables_query()
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table)->where('verified <= "2"')->where('status = "active"')->where('is_ledger_account', 0);
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * The member type the verified-users list is being asked for.
     *
     * One list served Brokers and Investors mixed together, and the only way
     * to tell them apart was a badge on each row. The list now takes an
     * optional `type` (posted by the DataTable, from the page's ?type=), so
     * the same endpoint serves the all / investors / brokers pages without a
     * second copy of the query. Anything but the two known values means
     * "no filter", so an unexpected value degrades to the full list rather
     * than to an empty one.
     *
     * @return string|null 'Broker', 'Investor' (plain), 'SubBroker', or null for everyone
     */
    public function verifiedTypeFilter(): ?string
    {
        $type = strtolower(trim((string) (service('request')->getPost('type') ?? '')));

        return match ($type) {
            'broker', 'brokers'     => 'Broker',
            'investor', 'investors' => 'Investor',
            'subbroker', 'subbrokers', 'sub-broker' => 'SubBroker',
            default                 => null,
        };
    }

    /** Applies the type filter, if one was asked for. */
    private function _applyVerifiedType($builder)
    {
        $type = $this->verifiedTypeFilter();
        // A sub-broker is an Investor row with is_sub_broker = 1; the investor list is plain investors only.
        if ($type === 'SubBroker') {
            $builder->where('users.broker_investor', 'Investor')->where('users.is_sub_broker', 1);
        } elseif ($type === 'Investor') {
            $builder->where('users.broker_investor', 'Investor')->where('users.is_sub_broker', 0);
        } elseif ($type !== null) {
            $builder->where('users.broker_investor', $type);
        }

        return $builder;
    }

    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * Verified Users
     */
    private function _vget_datatables_query()
    {
        $db = \Config\Database::connect();
        // Verified means verified = 3 — a user's active/inactive status is a
        // separate, unrelated flag (e.g. an admin deactivated the login) and
        // must not hide them from the list of verified members. The ranks
        // join is LEFT, not inner: a verified user with no matching rank row
        // (rank_id 0/NULL, or a stale id) used to vanish from this list
        // entirely instead of just showing a blank rank.
        $builder = $db->table($this->table)
                    ->select('users.*, ranks.rank_name')
                    ->where('verified = "3"')
                    ->where('is_ledger_account', 0)
                    ->join('ranks', 'users.rank_id = ranks.rank_id', 'left');
        $this->_applyVerifiedType($builder);
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * Verified Users
     */
    private function _ppget_datatables_query()
    {
        $db = \Config\Database::connect();
        // 'Part' means a partial instalment was already admin-verified (money
        // received) — see PaymentModel::VERIFIED_STATUSES — so it does not
        // belong here. Only these three represent a payment not yet through
        // the verification flow.
        $pendingPaymentUsers = $db->table('payments')
            ->select('id_user')
            ->whereIn('status', ['Pending', 'New', 'AVerified'])
            ->where('id_user IS NOT NULL', null, false);

        $builder = $db->table($this->table)
                    ->select('users.*, ranks.rank_name')
                    ->where('users.is_ledger_account', 0)
                    ->join('ranks', 'users.rank_id = ranks.rank_id', 'left')
                    ->groupStart()
                        ->where('users.verified', 2)
                        ->orWhereIn('users.id', $pendingPaymentUsers)
                    ->groupEnd();
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * Rejected Users
     */
    private function _rget_datatables_query()
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table)->where('verified = "5"')->where('status = "active"');
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * Pending KYC Users
     */
    private function _pget_datatables_query()
    {
        $db = \Config\Database::connect();
        // Show users who are either in the early unverified states (0, 6)
        // OR have progressed past payment but still have missing KYC documents
        // (aadhar/pancard/images are NULL or empty).
        $builder = $db->table($this->table)
                    ->where('role_id !=', 1)   // exclude admin users
                    ->where('is_ledger_account', 0)
                    ->groupStart()
                        ->whereIn('verified', [0, 6])
                        ->orGroupStart()
                            ->whereIn('verified', [1, 2, 3, 11])
                            ->groupStart()
                                ->where('(aadhar IS NULL OR aadhar = "")', null, false)
                                ->orWhere('(pancard IS NULL OR pancard = "")', null, false)
                                ->orWhere('(aadharfimage IS NULL OR aadharfimage = "")', null, false)
                                ->orWhere('(aadharbimage IS NULL OR aadharbimage = "")', null, false)
                                ->orWhere('(panimage IS NULL OR panimage = "")', null, false)
                            ->groupEnd()
                        ->groupEnd()
                    ->groupEnd();
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting.
     * Company Users
     */
    private function _cget_datatables_query()
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table)->where('verified = "7"')->where('status = "active"');
        
        // Get POST data sent from the DataTables AJAX request
        $request = service('request');
        $requestData = $request->getPost();

        // Handle the global search
        if (isset($requestData['search']) && ($requestData['search']['value'] ?? '') != '') {
            $i = 0;
            // Iterate through the searchable columns and create a 'LIKE' query
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $builder->groupStart();
                    $builder->like($item, $requestData['search']['value']);
                } else {
                    $builder->orLike($item, $requestData['search']['value']);
                }
                if (count($this->column_search) - 1 == $i) {
                    $builder->groupEnd();
                }
                $i++;
            }
        }

        // Handle column-specific ordering
        if (isset($requestData['order'])) {
            $builder->orderBy($this->column_order[$requestData['order'][0]['column']], $requestData['order'][0]['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        return $builder;
    }

    /**
     * Fetches the filtered records for DataTables.
     * All Users
     */
    public function get_datatables()
    {
        $builder = $this->_get_datatables_query()->where('verified = "1"')->where('status = "active"');
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table All Users
     */
    public function count_all()
    {
        $builder = $this->db->table($this->table)->where('verified = "1"')->where('status = "active"')->where('is_ledger_account', 0);
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     * All Users
     */
    public function count_filtered()
    {
        $builder = $this->_get_datatables_query()->where('verified = "1"')->where('status = "active"');
        return $builder->countAllResults();
    }

    /**
     * Fetches the filtered records for DataTables.
     * Verified Users
     */
    public function get_vdatatables()
    {
        $builder = $this->_vget_datatables_query()
                        ->where('verified = "3"');
        $request = service('request');
        $requestData = $request->getPost();

        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }

        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table Verified Users
     */
    public function count_vall()
    {
        $builder = $this->db->table($this->table)->where('verified = "3"')->where('is_ledger_account', 0);
        $this->_applyVerifiedType($builder);
        return $builder->countAllResults();
    }

    /**
     * Headline counts across ALL verified members, regardless of paging,
     * search or the type filter.
     *
     * The stat cards used to count the rows on the current page, so
     * "Investors: 4" silently became "Investors: 1" the moment someone
     * searched, and could never exceed the page size.
     *
     * @return array{total:int,investors:int,brokers:int,active_cn:int,partial_pay:int}
     */
    public function verified_stats(): array
    {
        $base = fn () => $this->db->table($this->table)
            ->where('verified = "3"')
            ->where('role_id !=', 1)   // the list itself skips admins
            ->where('is_ledger_account', 0);

        // The membership-wide counts never narrow. The credit-note and
        // partial-pay counts follow the page: on the investor page they count
        // investors, on the broker page brokers, on the all-users page everyone.
        $scoped = fn () => $this->_applyVerifiedType($base());

        return [
            'total'       => $base()->countAllResults(),
            'investors'   => $base()->where('broker_investor', 'Investor')->where('is_sub_broker', 0)->countAllResults(),
            'sub_brokers' => $base()->where('broker_investor', 'Investor')->where('is_sub_broker', 1)->countAllResults(),
            'brokers'     => $base()->where('broker_investor', 'Broker')->countAllResults(),
            'active_cn'   => $scoped()->where('active_credit_note', 0)->countAllResults(),
            'partial_pay' => $scoped()->where('set_partial_payment', 1)->countAllResults(),
        ];
    }
    
    /**
     * Counts the number of filtered records after searching.
     * Verified Users
     */
    public function count_vfiltered()
    {
        $builder = $this->_vget_datatables_query()->where('verified = "3"');
        return $builder->countAllResults();
    }


    /**
     * Fetches the filtered records for DataTables.
     * Verified Users
     */
    public function pp_get_datatables()
    {
        $builder = $this->_ppget_datatables_query()
                        ->where('verified = "2"')
                        ->where('status = "active"');
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table Verified Users
     */
    public function pp_count_all()
    {
        $builder = $this->_ppget_datatables_query();
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     * Verified Users
     */
    public function pp_count_filtered()
    {
        $builder = $this->_ppget_datatables_query();
        return $builder->countAllResults();
    }

    /**
     * Fetches the filtered records for DataTables.
     * Rejected Users
     */
    public function get_rdatatables()
    {
        $builder = $this->_rget_datatables_query()->where('verified = "5"')->where('status = "active"');
        $request = service('request');
        $requestData = $request->getPost();
        // var_dump($builder); exit();
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table Rejected Users
     */
    public function count_rall()
    {
        $builder = $this->db->table($this->table)->where('verified = "5"')->where('status = "active"');
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     * Rejected Users
     */
    public function count_rfiltered()
    {
        $builder = $this->_rget_datatables_query()->where('verified = "5"')->where('status = "active"');
        return $builder->countAllResults();
    }

    /**
     * Fetches the filtered records for DataTables.
     * Pending KYC
     */
    public function get_pdatatables() 
    {
        $builder = $this->_pget_datatables_query();
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table Pending KYC
     */
    public function count_pall()
    {
        $builder = $this->db->table($this->table)
            ->where('role_id !=', 1)
            ->where('is_ledger_account', 0)
            ->groupStart()
                ->whereIn('verified', [0, 6])
                ->orGroupStart()
                    ->whereIn('verified', [1, 2, 3, 11])
                    ->groupStart()
                        ->where('(aadhar IS NULL OR aadhar = "")', null, false)
                        ->orWhere('(pancard IS NULL OR pancard = "")', null, false)
                        ->orWhere('(aadharfimage IS NULL OR aadharfimage = "")', null, false)
                        ->orWhere('(aadharbimage IS NULL OR aadharbimage = "")', null, false)
                        ->orWhere('(panimage IS NULL OR panimage = "")', null, false)
                    ->groupEnd()
                ->groupEnd()
            ->groupEnd();
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     * Pending KYC
     */
    public function count_pfiltered()
    {
        $builder = $this->_pget_datatables_query();
        return $builder->countAllResults();
    }

    /**
     * Fetches the filtered records for DataTables.
     * Pending KYC
     */
    public function get_cdatatables()
    {
        $builder = $this->_cget_datatables_query()->where('verified = "7"')->where('status = "active"');
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table Pending KYC
     */
    public function count_call()
    {
        $builder = $this->db->table($this->table)->where('verified = "7"')->where('status = "active"');
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     * Pending KYC
     */
    public function count_cfiltered()
    {
        $builder = $this->_cget_datatables_query()->where('verified = "7"')->where('status = "active"');
        return $builder->countAllResults();
    }

    /** Counts the complete company list, independent of table paging and search. */
    public function company_stats(): array
    {
        $rows = $this->db->table($this->table)
            ->select('broker_investor, COUNT(*) AS total')
            ->where('verified', 7)
            ->where('status', 'active')
            ->groupBy('broker_investor')
            ->get()->getResultArray();
        $stats = ['total' => 0, 'brokers' => 0, 'investors' => 0];
        foreach ($rows as $row) {
            $count = (int) $row['total'];
            $stats['total'] += $count;
            if ($row['broker_investor'] === 'Broker') $stats['brokers'] += $count;
            if ($row['broker_investor'] === 'Investor') $stats['investors'] += $count;
        }
        return $stats;
    }
}
