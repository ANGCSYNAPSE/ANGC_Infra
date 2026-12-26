<?php namespace App\Controllers;

use App\Models\ShortUrlModel;
use CodeIgniter\Controller;

class ShortUrlController extends Controller
{
    protected $shortUrlModel;

    public function __construct()
    {
        $this->shortUrlModel = new ShortUrlModel();
        helper(['form', 'url']);
    }

    /**
     * Displays the URL shortening form.
     *
     * @return string
     */
    public function index(string $referral_code)
    {
        // Load the header, URL shortening form, and footer
        echo view('templates/header', ['title' => 'URL Shortener']);
        echo view('shorturls/create');
        echo view('templates/footer');
    }

    /**
     * Handles the URL shortening request.
     * Generates a short code and saves the URL.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function shorten(): \CodeIgniter\HTTP\RedirectResponse|string
    {
        // Define validation rules for the long_url
        $rules = [
            'long_url' => 'required|valid_url|max_length[2048]'
        ];

        // Validate the incoming request data
        if (! $this->validate($rules)) {
            // If validation fails, redirect back to the form with input and errors
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $longUrl = $this->request->getPost('long_url');

        // Check if the URL already exists to avoid duplicate short codes for the same long URL
        $existingUrl = $this->shortUrlModel->where('long_url', $longUrl)->first();

        if ($existingUrl) {
            // If it exists, return the existing short URL
            $shortUrl = site_url($existingUrl->short_code);
            return view('templates/header', ['title' => 'URL Shortened']) .
                   view('shorturls/create', ['shortUrl' => $shortUrl, 'longUrl' => $longUrl, 'message' => 'This URL was already shortened.']) .
                   view('templates/footer');
        }

        // Generate a unique short code
        $shortCode = $this->shortUrlModel->generateUniqueShortCode();

        $data = [
            'long_url'   => $longUrl,
            'short_code' => $shortCode,
            'hits'       => 0,
        ];

        // Save the URL and short code to the database
        if ($this->shortUrlModel->insert($data)) {
            $shortUrl = site_url($shortCode);
            // Pass the generated short URL to the view
            return view('templates/header', ['title' => 'URL Shortened']) .
                   view('shorturls/create', ['shortUrl' => $shortUrl, 'longUrl' => $longUrl, 'message' => 'Your URL has been shortened successfully!']) .
                   view('templates/footer');
        } else {
            // Handle database insertion failure
            return redirect()->back()->withInput()->with('error', 'Failed to shorten URL. Please try again.');
        }
    }

    /**
     * Redirects to the long URL based on the short code.
     * Also increments the hit counter.
     *
     * @param string $shortCode The short code to redirect from.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function redirect(string $shortCode): \CodeIgniter\HTTP\RedirectResponse
    {
        // Find the URL record by short code
        $urlRecord = $this->shortUrlModel->where('short_code', $shortCode)->first();

        if ($urlRecord) {
            // Increment the hit counter
            $this->shortUrlModel->update($urlRecord->id, ['hits' => $urlRecord->hits + 1]);

            // Redirect to the original long URL
            return redirect()->to($urlRecord->long_url);
        } else {
            // If short code not found, redirect to homepage or a 404 page
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}