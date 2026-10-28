<?php namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class MaintenanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Get the maintenance mode status from the database
        $db = Database::connect();
        $builder = $db->table('settings');
        $setting = $builder->where('key', 'maintenance_mode')->get()->getRow();

        // Check if maintenance mode is enabled
        if ($setting && $setting->value === 'true') {
            
            $session = \Config\Services::session();
            
            // Check if a user is logged in AND is an admin
            // This assumes you store 'is_admin' or a similar flag in the session
            if ($session->get('isLoggedIn') && $session->get('isAdmin')) {
                // Admin is logged in, so bypass the filter
                return;
            }
            
            // For all other users, redirect to the maintenance page
            return redirect()->to(base_url('maintenance'));
        }
        // Define an environment variable in .env to easily toggle maintenance mode
        // if (env('app.maintenance') === true) {
        //     // Optional: Allow specific IP addresses to bypass maintenance mode
        //     $allowedIPs = ['127.0.0.1', '::1']; 
        //     if (!in_array($request->getIPAddress(), $allowedIPs)) {
        //         return redirect()->to(base_url('maintenance'));
        //     }
        // }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing here
    }
}