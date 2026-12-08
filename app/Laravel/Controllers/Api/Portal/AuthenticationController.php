<?php

namespace App\Laravel\Controllers\Api\Portal;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\Api\AuthenticationRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;
use App\Laravel\Transformers\{UserTransformer, TransformerManager};
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthenticationController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = "api";
        $this->response = array(
            "msg" => "Bad Request.",
            "status" => FALSE,
            'status_code' => "BAD_REQUEST"
        );
        $this->response_code = 400;
    }

    public function login(AuthenticationRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $ip = $request->ip();
        $guard = auth($this->guard);
        $id_key = 'user_login:' . hash('sha256', strtolower($credentials['email']));
        $ip_key = 'user_login_ip:' . hash('sha256', $ip);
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
            RateLimiter::clear($ip_key);

            $user = $guard->user();
            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGIN_SUCCESS';
            if (isset($user->name)) {
                $this->response['msg'] = "Welcome, $user->name!";
            } else {
                $this->response['msg'] = "Welcome, Admin!";
            }
            $this->response['token'] = $token;
            $this->response['token_type'] = 'Bearer';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);

            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Authentication failed unexpectedly', ['exception' => $e->getMessage()]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to check authentication. Please try again later.';

            $this->response_code = 500;

            goto callback;
        }


        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function check_login()
    {
        $user = auth($this->guard)->user();

        try {
            if (!$user) {
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid/Expired token. Do refresh token.';
                $this->response_code = 401;

                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'LOGIN_SUCCESS';
            $this->response['msg'] = "Welcome $user->name!";
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);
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
        $ip = (string)$request->ip();
        $ip_key = 'refresh_token:ip:' . hash('sha256', $ip);
        $user_key = 'refresh_token:user:'
            . hash('sha256', $guard->user()->getAuthIdentifier());

        try {
            if (RateLimiter::tooManyAttempts($ip_key, 30) ||
                RateLimiter::tooManyAttempts($user_key, 5)) {
                $retryAfter = max(RateLimiter::availableIn($ip_key), RateLimiter::availableIn($user_key));

                $this->response['status'] = false;
                $this->response['status_code'] = 'RATE_LIMIT_EXCEEDED';
                $this->response['msg'] = "Rate limit exceeded. Retry after $retryAfter seconds.";
                $this->response_code = 429;

                goto callback;
            }

            RateLimiter::hit($ip_key, $decay);
            RateLimiter::hit($user_key, $decay);

            $token = $guard->refresh();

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
            Log::error('User Logout failed unexpectedly', ['exception' => $e->getMessage()]);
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
