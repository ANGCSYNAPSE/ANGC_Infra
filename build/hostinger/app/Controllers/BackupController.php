<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class BackupController extends Controller
{
    /**
     * Creates a database backup and forces a download.
     */
    public function backup()
    {
        // Get the database connection using the helper function.
        $db = Database::connect();

        // Get the database utility class from the connection.
        // It's a public property, not a method, so we use $db->utility without parentheses.
        $util = $db->utility;

        // Backup the database as a SQL string.
        $backup = $util->backup([
            'add_drop'   => TRUE,  // Adds a DROP TABLE statement to the SQL
            'add_insert' => TRUE,  // Adds INSERT data to the SQL
            'foreign_key_checks' => FALSE, // Disable foreign key checks for easier restoration
        ]);

        // Get the current date and time to create a unique filename.
        $timestamp = date('Y-m-d_H-i-s');
        $fileName = "db_backup_{$timestamp}.sql";

        // Load the CodeIgniter Download Helper
        helper('download');

        // Force the download to the user's browser.
        return $this->response->download($fileName, $backup);
    }
}