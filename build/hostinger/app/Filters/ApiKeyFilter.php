<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiKeyFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // CRITICAL CORS FIX: Pass through browser preflight checks automatically
        if (strtolower($request->getMethod()) === 'options') {
            return; 
        }

        // Your existing authentication code continues safely below...
        $apiKey = $request->getHeaderLine('X-API-KEY');

        if (empty($apiKey)) {
            return service('response')->setJSON([
                'status'  => 'error',
                'message' => 'API access token missing from request headers.'
            ])->setStatusCode(401);
        }

        // Query database context for validity...
        $db = \Config\Database::connect();
        $client = $db->table('api_clients')
                     ->where('api_key', $apiKey)
                     ->where('is_active', 1)
                     ->get()
                     ->getRow();

        if (!$client) {
            return service('response')->setJSON([
                'status'  => 'error',
                'message' => 'Insecure or invalid API credential signature.'
            ])->setStatusCode(403);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}