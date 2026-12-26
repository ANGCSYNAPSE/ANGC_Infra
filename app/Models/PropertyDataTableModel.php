<?php namespace App\Models;

use CodeIgniter\Model;

class PropertyDataTableModel extends Model
{
    // The table name we are now working with
    protected $table = 'properties';
    
    // Define the columns that are searchable and sortable by DataTables.
    protected $column_order = [
        'id',
        'name',
        'location',
        'area_per_unit',
        'status',
        'created_at',
    ];
    
    // Define the columns to search against in the `search` input.
    // This allows searching by name, area, and status.
    protected $column_search = [
        'name',
        'area',
        'status'
    ];
    
    // Define the default order for the table
    protected $order = ['id' => 'asc'];
    
    /**
     * Builds the base query for DataTables.
     * This method handles searching, ordering, and limiting for unsold properties
     */
    private function _get_datatables_query()
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table)->where('status = "available"');
        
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
     * This method handles searching, ordering, and limiting for Sold Properties
     */
    private function _sget_datatables_query()
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table)->where('status = "sold"');
        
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
     */
    public function get_datatables()
    {
        $builder = $this->_get_datatables_query()->where('status = "available"');
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table.
     */
    public function count_all()
    {
        $builder = $this->db->table($this->table)->where('status = "available"');
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     */
    public function count_filtered()
    {
        $builder = $this->_get_datatables_query()->where('status = "available"');
        return $builder->countAllResults();
    }

    /**
     * Fetches the filtered records for DataTables.
     */
    public function get_solddatatables()
    {
        $builder = $this->_sget_datatables_query()->where('status = "sold"');
        $request = service('request');
        $requestData = $request->getPost();
        
        // Handle pagination
        if (($requestData['length'] ?? 10) != -1) {
            $builder->limit((int) ($requestData['length'] ?? 10), (int) ($requestData['start'] ?? 0));
        }
        
        return $builder->get()->getResult();
    }

    /**
     * Counts all records in the table.
     */
    public function count_soldall()
    {
        $builder = $this->db->table($this->table)->where('status = "sold"');
        return $builder->countAllResults();
    }
    
    /**
     * Counts the number of filtered records after searching.
     */
    public function count_soldfiltered()
    {
        $builder = $this->_sget_datatables_query()->where('status = "sold"');
        return $builder->countAllResults();
    }
}