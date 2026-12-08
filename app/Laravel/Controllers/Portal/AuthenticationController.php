<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\AuthenticationRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class AuthenticationController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login(PageRequest $request)
    {
        try {
            $this->data['page_title'] = 'Login Page';

            return view('portal.auth.login', $this->data);
        } catch (Throwable $e) {
            Log::error('Failed to load user login page.', ['exception' => $e]);
            throw $e;
        }
    }

    public function authenticate(AuthenticationRequest $request)
    {
        try {
            $credentials = $request->only('email', 'password');
            $ip_key = 'user_login_ip:' . hash('sha256', $request->ip());
            $id_key = 'user_login:' . hash('sha256', strtolower($credentials['email']));
            $decay = 60;

            if (RateLimiter::tooManyAttempts($ip_key, 5) ||
                RateLimiter::tooManyAttempts($id_key, 5)) {
                $retry_attempts = max(RateLimiter::availableIn($ip_key), RateLimiter::availableIn($id_key));
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', "Rate Limit Exceeded. Try again in $retry_attempts seconds.");
                return redirect()->back();
            }

            if (!auth('user')->attempt($credentials, $request->boolean('remember_me'))) {
                RateLimiter::hit($id_key, $decay);
                RateLimiter::hit($ip_key, $decay);

                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'Invalid credentials. Please try again.');
                return redirect()->back()->withInput($request->only('email'));
            }

            RateLimiter::clear($id_key);
            RateLimiter::clear($ip_key);
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully logged in. Welcome back!');
            return redirect()->route('portal.profile.show');
        } catch (Throwable $e) {
            Log::error('Failed to authenticate user.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back()->withInput($request->only('email'));
        }
    }

    public function logout(PageRequest $request)
    {
        try {
            auth('user')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'You have been signed out.');
            return redirect()->route('portal.auth.login');
        } catch (Throwable $e) {
            Log::error('Failed to log out user.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('portal.home');
        }
    }
}
