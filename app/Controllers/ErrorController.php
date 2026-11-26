<?php namespace App\Controllers;

use CodeIgniter\Controller;

class ErrorController extends Controller
{
    public function show404()
    {
        // A visitor who mistypes a website address gets the website's own "Page not found" page.
        $site = FCPATH . '404.html';
        if (! session()->get('isLoggedIn') && is_file($site)) {
            return (string) file_get_contents($site);
        }

        return view('errors/html/error_404');
    }
}