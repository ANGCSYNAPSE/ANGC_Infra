<?php namespace App\Controllers;

use App\Models\BannerModel;
use CodeIgniter\Files\File;
use CodeIgniter\Exceptions\PageNotFoundException;

class BannerController extends BaseController
{
    protected $bannerModel;

    public function __construct()
    {
        $this->bannerModel = new BannerModel();
    }

    /**
     * Display a list of all banners (R - READ).
     */
    public function index()
    {
        $data = [
            'banners' => $this->bannerModel->orderBy('display_order', 'ASC')->findAll(),
            'title'   => 'Banner Management',
            'alerts'  => view('layouts/_alerts'), // Assuming this partial exists
        ];
        return view('banners/index', $data);
    }

    /**
     * Display the create banner form (C - CREATE).
     */
    public function create()
    {
        $data = [
            'title'  => 'Create New Banner',
            'banner' => [],
        ];
        return view('banners/form', $data);
    }

    /**
     * Display the edit banner form (U - UPDATE).
     */
    public function edit($id = null)
    {
        $banner = $this->bannerModel->find($id);

        if (!$banner) {
            throw PageNotFoundException::forPageNotFound('Banner not found: ' . $id);
        }

        $data = [
            'title'  => 'Edit Banner: ' . $banner['title'],
            'banner' => $banner,
        ];
        return view('banners/form', $data);
    }

    /**
     * Handle the POST request for storing or updating a banner.
     */
    public function store()
    {
        $id = $this->request->getPost('id');
        $isUpdate = !empty($id);

        $rules = [
            'title'         => 'required|max_length[255]',
            'heading'       => 'permit_empty|max_length[50]', // VALIDATION UPDATED TO 50
            'content'       => 'permit_empty|max_length[150]', // VALIDATION UPDATED TO 150
            'link_url'      => 'permit_empty|valid_url|max_length[255]',
            'display_order' => 'required|integer',
            'is_active'     => 'required|in_list[0,1]',
        ];

        // Add image rule only on creation or if a new file is uploaded
        if (!$isUpdate || $this->request->getFile('image_file')?->isValid()) {
             $rules['image_file'] = 'uploaded[image_file]|max_size[image_file,2048]|is_image[image_file]|mime_in[image_file,image/jpg,image/jpeg,image/png]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $postData = $this->request->getPost();
        
        // Handle File Upload and RESIZING
        $file = $this->request->getFile('image_file');
        $imagePath = $isUpdate ? $this->bannerModel->find($id)['image_path'] : null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            
            // FCPATH is the real web root (ROOTPATH.'public/' is not on every
            // host), and uploads/ is not in git, so the folder may not exist
            // on a fresh deploy — the image library then fails to save.
            $uploadPath = FCPATH . 'uploads/banners/';
            if (!is_dir($uploadPath) && !@mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                return redirect()->back()->withInput()->with('error',
                    'Could not create the banner upload folder (public/uploads/banners). Please check its permissions on the server.');
            }
            if (!is_writable($uploadPath)) {
                return redirect()->back()->withInput()->with('error',
                    'The banner upload folder (public/uploads/banners) is not writable. Please set its permissions to 755 on the server.');
            }
            $newName = $file->getRandomName();
            $targetFile = $uploadPath . $newName;

            // Delete old file if updating and a new file is uploaded
            if ($isUpdate && $imagePath && is_file(FCPATH . ltrim($imagePath, '/'))) {
                @unlink(FCPATH . ltrim($imagePath, '/'));
            }
            
            // --- IMAGE MANIPULATION: Resize and Fit to 1600x250 ---
            try {
                \Config\Services::image()
                    ->withFile($file->getTempName())
                    // fit() crops the image to fill the exact dimensions (1600x250)
                    ->fit(1600, 250, 'center') 
                    ->save($targetFile); // Save the manipulated image to the final destination

                $imagePath = '/uploads/banners/' . $newName; // Set the public path
            } catch (\Exception $e) {
                // Log or handle image manipulation error
                return redirect()->back()->withInput()->with('error', 'Image processing failed: ' . $e->getMessage());
            }
            // --- END IMAGE MANIPULATION ---
        }

        $data = [
            'title'         => $postData['title'],
            'heading'       => $postData['heading'],
            'content'       => $postData['content'],
            'link_url'      => $postData['link_url'],
            'display_order' => $postData['display_order'],
            'is_active'     => $postData['is_active'],
            'image_path'    => $imagePath, // Save the path to the DB
        ];

        if ($isUpdate) {
            $this->bannerModel->update($id, $data);
            $message = 'Banner updated successfully.';
        } else {
            $this->bannerModel->save($data);
            $message = 'Banner created successfully.';
        }

        return redirect()->to('/banners')->with('success', $message);
    }

    /**
     * Handle banner deletion (D - DELETE).
     */
    public function delete($id = null)
    {
        $banner = $this->bannerModel->find($id);

        if (!$banner) {
            return redirect()->to('/banners')->with('error', 'Banner not found.');
        }

        // Delete the associated file from the server
        if ($banner['image_path'] && is_file(FCPATH . ltrim($banner['image_path'], '/'))) {
            @unlink(FCPATH . ltrim($banner['image_path'], '/'));
        }

        $this->bannerModel->delete($id);

        return redirect()->to('/banners')->with('success', 'Banner deleted successfully.');
    }
}