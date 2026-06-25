<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    protected $galleryModel;
    protected $session;

    public function __construct()
    {
        $this->galleryModel = new GalleryModel();
        $this->session = session();
    }

    /**
     * List all gallery items
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;

        $data = [
            'title' => 'Manage Gallery',
            'meta_description' => 'Manage gallery images',
            'items' => $this->galleryModel->orderBy('order', 'ASC')
                ->orderBy('created_at', 'DESC')
                ->paginate($perPage),
            'pager' => $this->galleryModel->pager,
            'total_items' => $this->galleryModel->countAll(),
            'active_items' => $this->galleryModel->countActive(),
            'categories' => $this->galleryModel->getCategories(),
        ];

        return $this->renderAdminView('admin/gallery/index', $data);
    }

    /**
     * Create new gallery item form
     */
    public function create()
    {
        $data = [
            'title' => 'Add Gallery Image',
            'meta_description' => 'Add a new image to the gallery',
            'categories' => $this->galleryModel->getCategories(),
        ];

        return $this->renderAdminView('admin/gallery/create', $data);
    }

    /**
     * Store new gallery item
     */
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'category' => 'permit_empty|max_length[100]',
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

            // Prepare gallery data
            $galleryData = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'image' => $image,
                'category' => $this->request->getPost('category'),
                'order' => $this->galleryModel->getNextOrder(),
                'status' => $this->request->getPost('status'),
            ];

            if (!$this->galleryModel->insert($galleryData)) {
                throw new \Exception('Failed to save gallery item.');
            }

            return redirect()->to('/admin/gallery')
                ->with('success', 'Gallery image added successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Gallery creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add gallery image. Please try again.');
        }
    }

    /**
     * Edit gallery item form
     */
    public function edit($id)
    {
        $item = $this->galleryModel->find($id);
        
        if (!$item) {
            return redirect()->to('/admin/gallery')
                ->with('error', 'Gallery item not found.');
        }

        $data = [
            'title' => 'Edit Gallery Image',
            'meta_description' => 'Edit gallery image details',
            'item' => $item,
            'categories' => $this->galleryModel->getCategories(),
        ];

        return $this->renderAdminView('admin/gallery/edit', $data);
    }

    /**
     * Update gallery item
     */
    public function update($id)
    {
        $item = $this->galleryModel->find($id);
        
        if (!$item) {
            return redirect()->to('/admin/gallery')
                ->with('error', 'Gallery item not found.');
        }

        $rules = [
            'title' => 'required|min_length[2]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'category' => 'permit_empty|max_length[100]',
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
            // Prepare gallery data
            $galleryData = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'category' => $this->request->getPost('category'),
                'status' => $this->request->getPost('status'),
            ];

            // Handle image upload if new image is provided
            $image = $this->handleImageUpload($item['image']);
            if ($image) {
                $galleryData['image'] = $image;
            }

            if (!$this->galleryModel->update($id, $galleryData)) {
                throw new \Exception('Failed to update gallery item.');
            }

            return redirect()->to('/admin/gallery')
                ->with('success', 'Gallery image updated successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Gallery update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update gallery image. Please try again.');
        }
    }

    /**
     * Delete gallery item
     */
    public function delete($id)
    {
        $item = $this->galleryModel->find($id);
        
        if (!$item) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gallery item not found.',
            ]);
        }

        try {
            // Delete image file
            if ($item['image'] && file_exists(WRITEPATH . '../public/' . $item['image'])) {
                unlink(WRITEPATH . '../public/' . $item['image']);
            }

            // Delete item (soft delete)
            if (!$this->galleryModel->delete($id)) {
                throw new \Exception('Failed to delete gallery item.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Gallery image deleted successfully.',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Gallery deletion failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete gallery image.',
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
            $newName = 'gallery_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
            $path = 'assets/uploads/gallery/';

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
            log_message('error', 'Gallery image upload failed: ' . $e->getMessage());
            return $oldImage;
        }
    }

    /**
     * Remove image only (keep gallery item)
     */
    public function removeImage($id)
    {
        $item = $this->galleryModel->find($id);
        
        if (!$item) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gallery item not found.',
            ]);
        }

        try {
            // Delete image file
            if ($item['image'] && file_exists(WRITEPATH . '../public/' . $item['image'])) {
                unlink(WRITEPATH . '../public/' . $item['image']);
            }

            // Update item
            $this->galleryModel->update($id, ['image' => null]);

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
     * Toggle item status
     */
    public function toggleStatus($id)
    {
        $item = $this->galleryModel->find($id);
        
        if (!$item) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gallery item not found.',
            ]);
        }

        $newStatus = $item['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            $this->galleryModel->update($id, ['status' => $newStatus]);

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
     * Bulk upload images
     */
    public function bulkUpload()
    {
        $data = [
            'title' => 'Bulk Upload Images',
            'meta_description' => 'Upload multiple images at once',
            'categories' => $this->galleryModel->getCategories(),
        ];

        return $this->renderAdminView('admin/gallery/bulk_upload', $data);
    }

    /**
     * Process bulk upload
     */
    public function processBulkUpload()
    {
        $rules = [
            'images' => 'uploaded[images]|max_size[images,5120]|is_image[images]',
            'category' => 'permit_empty|max_length[100]',
            'status' => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $files = $this->request->getFileMultiple('images');
        
        if (empty($files) || $files[0]->getError() === 4) {
            return redirect()->back()
                ->with('error', 'Please select at least one image to upload.');
        }

        $uploaded = 0;
        $failed = 0;

        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                try {
                    // Generate unique filename
                    $newName = 'gallery_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file->getExtension();
                    $path = 'assets/uploads/gallery/';

                    // Create directory if not exists
                    if (!is_dir(WRITEPATH . '../public/' . $path)) {
                        mkdir(WRITEPATH . '../public/' . $path, 0777, true);
                    }

                    // Move file
                    $file->move(WRITEPATH . '../public/' . $path, $newName, true);

                    // Save to database
                    $galleryData = [
                        'title' => pathinfo($file->getClientName(), PATHINFO_FILENAME),
                        'image' => '/' . $path . $newName,
                        'category' => $this->request->getPost('category'),
                        'order' => $this->galleryModel->getNextOrder(),
                        'status' => $this->request->getPost('status'),
                    ];

                    if ($this->galleryModel->insert($galleryData)) {
                        $uploaded++;
                    } else {
                        $failed++;
                    }

                } catch (\Exception $e) {
                    $failed++;
                    log_message('error', 'Bulk upload failed: ' . $e->getMessage());
                }
            } else {
                $failed++;
            }
        }

        return redirect()->to('/admin/gallery')
            ->with('success', "{$uploaded} images uploaded successfully. {$failed} failed.");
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

        $this->galleryModel->db->transStart();

        try {
            foreach ($orderData as $id => $order) {
                $this->galleryModel->update($id, ['order' => $order]);
            }

            $this->galleryModel->db->transComplete();

            if ($this->galleryModel->db->transStatus() === false) {
                throw new \Exception('Failed to update order.');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order updated successfully.',
            ]);

        } catch (\Exception $e) {
            $this->galleryModel->db->transRollback();
            log_message('error', 'Order update failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update order.',
            ]);
        }
    }
}