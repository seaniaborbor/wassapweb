<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CarouselModel;

class Carousel extends BaseController
{
    protected $carouselModel;
    protected $session;

    public function __construct()
    {
        $this->carouselModel = new CarouselModel();
        $this->session = session();
    }

    /**
     * List all carousel slides
     */
    public function index()
    {
        $data = [
            'title' => 'Manage Carousel',
            'meta_description' => 'Manage homepage carousel slides',
            'slides' => $this->carouselModel->orderBy('order', 'ASC')->findAll(),
            'total_slides' => $this->carouselModel->countAll(),
            'active_slides' => $this->carouselModel->countActive(),
        ];

        return $this->renderAdminView('admin/carousel/index', $data);
    }

    /**
     * Create new slide form
     */
    public function create()
    {
        $data = [
            'title' => 'Add Carousel Slide',
            'meta_description' => 'Add a new slide to the homepage carousel',
        ];

        return $this->renderAdminView('admin/carousel/create', $data);
    }

    /**
     * Store new slide
     */
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'subtitle' => 'permit_empty|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'button_text' => 'permit_empty|max_length[100]',
            'button_link' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[active,inactive]',
            'image' => 'uploaded[image]|max_size[image,5120]|is_image[image]',
        ];

        $messages = [
            'image' => [
                'uploaded' => 'Please select an image to upload.',
                'max_size' => 'Image size cannot exceed 5MB.',
                'is_image' => 'Please upload a valid image file (JPG, PNG, GIF, WEBP).',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Handle image upload
            $image = $this->handleImageUpload();
            if (!$image) {
                throw new \Exception('Failed to upload image.');
            }

            // Prepare slide data
            $slideData = [
                'title' => $this->request->getPost('title'),
                'subtitle' => $this->request->getPost('subtitle'),
                'description' => $this->request->getPost('description'),
                'image' => $image,
                'button_text' => $this->request->getPost('button_text'),
                'button_link' => $this->request->getPost('button_link'),
                'order' => $this->carouselModel->getNextOrder(),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->carouselModel->insert($slideData)) {
                throw new \Exception('Failed to save slide.');
            }

            return redirect()->to('/admin/carousel')
                ->with('success', 'Carousel slide added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Carousel creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add slide. Please try again.');
        }
    }

    /**
     * Edit slide form
     */
    public function edit($id)
    {
        $slide = $this->carouselModel->find($id);
        
        if (!$slide) {
            return redirect()->to('/admin/carousel')
                ->with('error', 'Slide not found.');
        }

        $data = [
            'title' => 'Edit Carousel Slide',
            'meta_description' => 'Edit carousel slide details',
            'slide' => $slide,
        ];

        return $this->renderAdminView('admin/carousel/edit', $data);
    }

    /**
     * Update slide
     */
    public function update($id)
    {
        $slide = $this->carouselModel->find($id);
        
        if (!$slide) {
            return redirect()->to('/admin/carousel')
                ->with('error', 'Slide not found.');
        }

        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'subtitle' => 'permit_empty|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'button_text' => 'permit_empty|max_length[100]',
            'button_link' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[active,inactive]',
        ];

        // Add image validation if a new image is uploaded
        if ($this->request->getFile('image')->isValid()) {
            $rules['image'] = 'max_size[image,5120]|is_image[image]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare slide data
            $slideData = [
                'title' => $this->request->getPost('title'),
                'subtitle' => $this->request->getPost('subtitle'),
                'description' => $this->request->getPost('description'),
                'button_text' => $this->request->getPost('button_text'),
                'button_link' => $this->request->getPost('button_link'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle image upload if new image is provided
            $image = $this->handleImageUpload($slide['image']);
            if ($image) {
                $slideData['image'] = $image;
            }

            if (!$this->carouselModel->update($id, $slideData)) {
                throw new \Exception('Failed to update slide.');
            }

            return redirect()->to('/admin/carousel')
                ->with('success', 'Carousel slide updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Carousel update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update slide. Please try again.');
        }
    }

    /**
     * Delete slide
     */
    public function delete($id)
    {
        $slide = $this->carouselModel->find($id);
        
        if (!$slide) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Slide not found.',
            ]);
        }

        try {
            // Delete image file
            if ($slide['image'] && file_exists(WRITEPATH . '../public/' . $slide['image'])) {
                unlink(WRITEPATH . '../public/' . $slide['image']);
            }

            // Delete slide (soft delete)
            if (!$this->carouselModel->delete($id)) {
                throw new \Exception('Failed to delete slide.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Slide deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Carousel deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete slide.',
            ]);
        }
    }

    /**
     * Handle image upload
     */
    private function handleImageUpload($oldImage = null)
    {
        $file = $this->request->getFile('image');
        
        if (!$file || !$file->isValid()) {
            return $oldImage;
        }

        // Validate file
        $maxSize = 5 * 1024 * 1024; // 5MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if ($file->getSize() > $maxSize) {
            return $oldImage;
        }

        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $oldImage;
        }

        try {
            // Generate unique filename
            $newName = 'carousel_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/carousel/';

            // Create directory if not exists
            if (!is_dir(WRITEPATH . '../public/' . $path)) {
                mkdir(WRITEPATH . '../public/' . $path, 0777, true);
            }

            // Move file
            $file->move(WRITEPATH . '../public/' . $path, $newName, true);

            // Delete old image if exists
            if ($oldImage && file_exists(WRITEPATH . '../public/' . $oldImage)) {
                unlink(WRITEPATH . '../public/' . $oldImage);
            }

            return '/' . $path . $newName;

        } catch (\Exception $e) {
            log_message('error', 'Carousel image upload failed: ' . $e->getMessage());
            return $oldImage;
        }
    }

    /**
     * Remove image only (keep slide)
     */
    public function removeImage($id)
    {
        $slide = $this->carouselModel->find($id);
        
        if (!$slide) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Slide not found.',
            ]);
        }

        try {
            // Delete image file
            if ($slide['image'] && file_exists(WRITEPATH . '../public/' . $slide['image'])) {
                unlink(WRITEPATH . '../public/' . $slide['image']);
            }

            // Update slide
            $this->carouselModel->update($id, ['image' => null]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image removed successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Image removal failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to remove image.',
            ]);
        }
    }

    /**
     * Toggle slide status
     */
    public function toggleStatus($id)
    {
        $slide = $this->carouselModel->find($id);
        
        if (!$slide) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Slide not found.',
            ]);
        }

        $newStatus = $slide['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->carouselModel->update($id, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status' => $newStatus,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Status toggle failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update status.',
            ]);
        }
    }

    /**
     * Update order (AJAX)
     */
    public function updateOrder()
    {
        $orderData = $this->request->getPost('order');
        
        if (empty($orderData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No order data provided.',
            ]);
        }

        $result = $this->carouselModel->reorder($orderData);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order updated successfully.',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update order.',
        ]);
    }

    /**
     * Preview carousel on frontend
     */
    public function preview()
    {
        $data = [
            'title' => 'Carousel Preview',
            'slides' => $this->carouselModel->getActiveSlides(),
        ];

        return view('admin/carousel/preview', $data);
    }
}