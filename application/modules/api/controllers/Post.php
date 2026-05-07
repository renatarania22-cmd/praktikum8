<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';
require APPPATH . 'libraries/Format.php';

use chriskacerguis\RestServer\RestController;

class Post extends RestController {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Post_model');
    }

    /**
     * Get all posts or a single post
     */
    public function index_get($id = null)
    {
        if ($id === null) {
            $posts = $this->Post_model->get_all();
            $this->response([
                'status' => true,
                'data' => $posts
            ], RestController::HTTP_OK);
        } else {
            $post = $this->Post_model->get_by_id($id);
            if ($post) {
                $this->response([
                    'status' => true,
                    'data' => $post
                ], RestController::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Post not found'
                ], RestController::HTTP_NOT_FOUND);
            }
        }
    }

    /**
     * Create new post
     */
    public function index_post()
    {
        $data = [
            'title' => $this->post('title'),
            'author' => $this->post('author'),
            'article' => $this->post('article'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if (empty($data['title']) || empty($data['author']) || empty($data['article'])) {
            $this->response([
                'status' => false,
                'message' => 'Provide complete post info.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $upload_result = $this->_upload_image();
            
            if ($upload_result['status']) {
                $data['image'] = $upload_result['file_name'];
            } else {
                $this->response([
                    'status' => false,
                    'message' => $upload_result['error']
                ], RestController::HTTP_BAD_REQUEST);
                return;
            }
        }

        $id = $this->Post_model->insert($data);

        if ($id) {
            $this->response([
                'status' => true,
                'message' => 'Post created successfully.',
                'data' => ['id' => $id]
            ], RestController::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Failed to create post.'
            ], RestController::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Private method to handle image upload
     */
    private function _upload_image()
    {
        $this->load->library('upload');
        $upload_path = './uploads/posts/';
        
        // Create directory if not exists
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        // Sanitize filename
        $original_name = $_FILES['image']['name'];
        $sanitized_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name = time() . '_' . $sanitized_name;

        $config['upload_path']      = $upload_path;
        $config['allowed_types']    = 'jpg|jpeg|png';
        $config['max_size']         = 2048; // 2MB
        $config['file_name']        = $file_name;
        $config['overwrite']        = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            return array(
                'status' => TRUE,
                'file_name' => $upload_data['file_name']
            );
        } else {
            return array(
                'status' => FALSE,
                'error' => $this->upload->display_errors('', '')
            );
        }
    }

    /**
     * Update post
     */
    public function index_put($id)
    {
        if (empty($id)) {
            $this->response([
                'status' => false,
                'message' => 'Provide post ID.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        if (!$this->Post_model->exists($id)) {
            $this->response([
                'status' => false,
                'message' => 'Post not found.'
            ], RestController::HTTP_NOT_FOUND);
            return;
        }

        $data = [
            'title' => $this->put('title'),
            'author' => $this->put('author'),
            'article' => $this->put('article'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Filter out null values
        $data = array_filter($data, function($value) { return !is_null($value); });

        if (empty($data)) {
            $this->response([
                'status' => false,
                'message' => 'Provide at least one field to update.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $result = $this->Post_model->update($id, $data);

        if ($result) {
            $this->response([
                'status' => true,
                'message' => 'Post updated successfully.'
            ], RestController::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Failed to update post.'
            ], RestController::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Delete post
     */
    public function index_delete($id)
    {
        if (empty($id)) {
            $this->response([
                'status' => false,
                'message' => 'Provide post ID.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $post = $this->Post_model->get_by_id($id);
        
        if (!$post) {
            $this->response([
                'status' => false,
                'message' => 'Post not found.'
            ], RestController::HTTP_NOT_FOUND);
            return;
        }

        // Delete physical image file if exists
        if (!empty($post->image)) {
            $img_name = str_replace('posts/', '', $post->image);
            $image_path = './uploads/posts/' . $img_name;
            if (file_exists($image_path)) {
                @unlink($image_path);
            }
        }

        $result = $this->Post_model->delete($id);

        if ($result) {
            $this->response([
                'status' => true,
                'message' => 'Post deleted successfully.'
            ], RestController::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Failed to delete post.'
            ], RestController::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
