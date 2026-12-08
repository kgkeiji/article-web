<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\Api\AuthenticationRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use Throwable;

class AuthenticationController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->guard = 'admin_api';
        $this->transformer = new TransformerManager;
        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];
    }

    public function login(AuthenticationRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $ip = $request->ip();
        $guard = auth($this->guard);
        $id_key = 'admin_login:' . hash('sha256', strtolower($credentials['email']));
        $ip_key = 'admin_login_ip:' . hash('sha256', $ip);
        $decay = 60;

        try {

            if (RateLimiter::tooManyAttempts($id_key, 5) ||
                RateLimiter::tooManyAttempts($ip_key, 5)) {

                $retry_after = max(
                    RateLimiter::availableIn($id_key),
                    RateLimiter::availableIn($ip_key)
                );

                $this->response['status_code'] = 'RATE_LIMIT_EXCEEDED';
                $this->response['msg'] = "Rate limit exceeded. Retry after $retry_after seconds.";
                $this->response_code = 429;

                goto callback;
            }


            if (!$token = $guard->attempt($credentials)) {
                RateLimiter::hit($ip_key, $decay);
                RateLimiter::hit($id_key, $decay);

                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid account credentials.';
                $this->response_code = 401;

                goto callback;
            }

            RateLimiter::clear($id_key);

            $admin = $guard->user();
            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGIN_SUCCESS';
            if (isset($admin->name)) {
                $this->response['msg'] = "Welcome, $admin->name!";
            } else {
                $this->response['msg'] = "Welcome, Admin!";
            }
            $this->response['token'] = $token;
            $this->response['token_type'] = 'Bearer';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Authentication failed unexpectedly', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to login. Please try again later.';

            $this->response_code = 500;

            goto callback;
        }


        callback:
        return $this->respond($this->response, $this->response_code);

    }

    public function check_login()
    {
        $admin = auth($this->guard)->user();

        try {
            if (!$admin) {
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired token. Please refresh your token or log in again.';
                $this->response_code = 401;

                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGIN_SUCCESS';
            $this->response['msg'] = "Welcome $admin->name!";
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Check login failed unexpectedly', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to check authentication. Please try again later.';

            $this->response_code = 500;

            goto callback;
        }


        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function refresh_token(PageRequest $request)
    {
        $guard = auth($this->guard);
        $decay = 60;
        $ip_key = 'refresh_token:ip:' . hash('sha256', (string) $request->ip());

        if (!$request->bearerToken()) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'TOKEN_NOT_PROVIDED';
            $this->response['msg'] = 'Token not provided.';
            $this->response_code = 401;

            return $this->respond($this->response, $this->response_code);
        }

        try {
            if (RateLimiter::tooManyAttempts($ip_key, 30)) {
                $retryAfter = RateLimiter::availableIn($ip_key);

                $this->response['status'] = false;
                $this->response['status_code'] = 'RATE_LIMIT_EXCEEDED';
                $this->response['msg'] = "Rate limit exceeded. Retry after $retryAfter seconds.";
                $this->response_code = 429;

                goto callback;
            }

            RateLimiter::hit($ip_key, $decay);

            $guard->setToken($request->bearerToken());
            $token = $guard->refresh();
            $guard->setToken($token);
            $guard->forgetUser();

            if (!$guard->user()) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Session is no longer valid. Please log in again.';
                $this->response_code = 401;

                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
            $this->response['msg'] = 'New access token assigned.';
            $this->response['token'] = $token;
            $this->response['token_type'] = 'Bearer';

            $this->response_code = 200;

        } catch (JWTException $e) {
            Log::error('Session is no longer valid. Please log in again.', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'UNAUTHORIZED';
            $this->response['msg'] = 'Session is no longer valid. Please log in again.';

            $this->response_code = 401;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Refresh token failed unexpectedly', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to refresh session. Please try again later.';

            $this->response_code = 500;

            goto callback;
        }

        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function logout()
    {
        try {
            if (!auth($this->guard)->user()) {
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'No session found.';
                $this->response_code = 401;

                goto callback;
            }

            auth($this->guard)->logout();

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGOUT_SUCCESS';
            $this->response['msg'] = 'Session closed.';
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Admin Logout failed unexpectedly', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to refresh session. Please try again later.';

            $this->response_code = 500;

            goto callback;
        }

        callback:
        return $this->respond($this->response, $this->response_code);
    }
}
