<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;

class AuthenticationController extends Controller
{
    use ResponseGenerator;

    protected $guard = 'admin-api';

    protected $response;

    protected $response_code = 400;

    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];
    }

    public function login(PageRequest $request)
    {
        $credentials = [
            'email' => strtolower((string) $request->input('email')),
            'password' => $request->input('password'),
        ];

        if (! $token = auth($this->guard)->attempt($credentials)) {
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid account credentials.';
            $this->response_code = 401;

            return $this->respond();
        }

        $admin = auth($this->guard)->user();
        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Hi {$admin->name}!";
        $this->response['token'] = $token;
        $this->response['token_type'] = 'Bearer';
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        return $this->respond();
    }

    public function check_login(PageRequest $request)
    {
        $admin = auth($this->guard)->user();

        if (! $admin) {
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Invalid/Expired token. Do refresh token.';
            $this->response_code = 401;

            return $this->respond();
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGIN_SUCCESS';
        $this->response['msg'] = "Welcome {$admin->name}!";
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        return $this->respond();
    }

    public function refresh_token(PageRequest $request)
    {
        $token = auth($this->guard)->refresh();

        $this->response['status'] = true;
        $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
        $this->response['msg'] = 'New access token assigned.';
        $this->response['token'] = $token;
        $this->response['token_type'] = 'Bearer';
        $this->response_code = 200;

        return $this->respond();
    }

    public function logout(PageRequest $request)
    {
        if (! auth($this->guard)->user()) {
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'No session found.';
            $this->response_code = 401;

            return $this->respond();
        }

        auth($this->guard)->logout(true);

        $this->response['status'] = true;
        $this->response['status_code'] = 'LOGOUT_SUCCESS';
        $this->response['msg'] = 'Session closed.';
        $this->response_code = 200;

        return $this->respond();
    }

    private function respond()
    {
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
