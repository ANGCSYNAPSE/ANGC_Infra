<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class FrontController extends BaseController
{
    protected $helpers = ['form', 'url'];

    /**
     * Shared payload for the app's own legal pages (the website has none for refunds, cancellation or cookies).
     */
    protected function publicPageData(string $title = 'ANGC Infra'): array
    {
        return [
            'title'    => $title,
            'loggedIn' => $this->session->get('isLoggedIn') ? '0' : '1',
        ];
    }

    /**
     * The public website is a static build in public/ (public/index.html, public/about/index.html, ...). Apache
     * serves those files itself; this covers servers that hand folder URLs to the app, such as `php spark serve`.
     */
    public function site(string ...$segments)
    {
        $path = trim(implode('/', $segments), '/');
        $file = FCPATH . ($path === '' ? '' : $path . '/') . 'index.html';
        if (! preg_match('#^[a-z0-9/-]*$#', $path) || ! is_file($file)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setBody(file_get_contents($file));
    }

    /** Read by public/account.js on the website: Login or Dashboard, and where buying starts. */
    public function authStatus()
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['loggedIn' => (bool) $this->session->get('isLoggedIn'), 'buy' => '/buy']);
    }

    public function cookiePolicy()
    {
        return view('frontend/cookie_policy', $this->publicPageData());
    }

    public function refund()
    {
        return view('frontend/refund', $this->publicPageData());
    }

    public function cancellation()
    {
        return view('frontend/cancellation', $this->publicPageData());
    }
}
