<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';
require APPPATH . 'libraries/Format.php';

use chriskacerguis\RestServer\RestController;

class Auth extends RestController {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    /**
     * Register new user
     */
    public function register_post()
    {
        $name = $this->post('name');
        $email = $this->post('email');
        $password = $this->post('password');

        if (empty($name) || empty($email) || empty($password)) {
            $this->response([
                'status' => false,
                'message' => 'Provide complete user info to register.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        if ($this->User_model->email_exists($email)) {
            $this->response([
                'status' => false,
                'message' => 'Email already exists.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $id = $this->User_model->insert($data);

        if ($id) {
            $this->response([
                'status' => true,
                'message' => 'User registered successfully.',
                'data' => ['id' => $id]
            ], RestController::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Failed to register user.'
            ], RestController::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Login user
     */
    public function login_post()
    {
        $email = $this->post('email');
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            $this->response([
                'status' => false,
                'message' => 'Provide email and password.'
            ], RestController::HTTP_BAD_REQUEST);
            return;
        }

        $user = $this->User_model->get_by_email($email);

        if ($user && password_verify($password, $user->password)) {
            // Generate a simple token (in a real app, use JWT)
            $token = base64_encode(random_bytes(32));
            
            // Update user with token (if needed) or just return it
            // For this example, we'll just return it
            
            $this->response([
                'status' => true,
                'message' => 'User logged in successfully.',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ], RestController::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Invalid email or password.'
            ], RestController::HTTP_UNAUTHORIZED);
        }
    }

    /**
     * Logout user
     */
    public function logout_post()
    {
        // In a stateless REST API, logout is usually handled on the client side 
        // by destroying the token. But we can return a success message.
        $this->response([
            'status' => true,
            'message' => 'User logged out successfully.'
        ], RestController::HTTP_OK);
    }

    /**
     * Get current user info
     */
    public function me_get()
    {
        // This would typically check the Bearer token
        $header = $this->input->get_request_header('Authorization');
        
        if (empty($header)) {
            $this->response([
                'status' => false,
                'message' => 'Unauthorized'
            ], RestController::HTTP_UNAUTHORIZED);
            return;
        }

        // Simulating user retrieval from token
        $this->response([
            'status' => true,
            'data' => [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com'
            ]
        ], RestController::HTTP_OK);
    }
}
