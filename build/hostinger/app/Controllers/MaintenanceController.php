<?php namespace App\Controllers;

use CodeIgniter\Controller;

class MaintenanceController extends Controller
{
    private function isOn(): bool
    {
        $row = \Config\Database::connect()->table('settings')
            ->where('key', 'maintenance_mode')->get()->getRow();

        return $row && $row->value === 'true';
    }

    public function index()
    {
        // Once maintenance is switched off, this page must not keep anyone
        // stuck on it (a refresh or a bookmarked /maintenance used to).
        if (!$this->isOn()) {
            return redirect()->to(site_url(session()->get('isLoggedIn') ? 'dashboard' : 'login'));
        }

        return view('layouts/maintenance_page');
    }

    /** Polled by the maintenance page so an open tab leaves on its own when it ends. */
    public function status()
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['maintenance' => $this->isOn()]);
    }
}
