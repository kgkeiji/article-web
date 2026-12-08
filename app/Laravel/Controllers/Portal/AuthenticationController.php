<?php

namespace App\Laravel\Controllers\Portal;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\RateLimiter;
use PhpParser\Node\Stmt\TryCatch;
use App\Laravel\Models\User;
use App\Laravel\Requests\Portal\UserAccountRequest;
use DB;


class AuthenticationController extends Controller
{
    public function __construct()
    {
    }

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = "Login Page";
        return view('portal.auth.login', $this->data);
    }

    public function authenticate(PageRequest $request)
    {
        $credentials = $request->only("email", "password");
        $ip_key = 'user_login_ip:' . hash('sha256', $request->ip());
        $id_key = 'user_login:' . hash('sha256', strtolower($credentials['email']));
        $decay = 60;

        if (RateLimiter::tooManyAttempts($ip_key, 5) ||
            RateLimiter::tooManyAttempts($id_key, 5)) {
            $retry_attempts = max(RateLimiter::availableIn($ip_key), RateLimiter::availableIn($id_key));
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Rate Limit Exceeded. Try again in $retry_attempts seconds.");
            return redirect()->back();
        }

        if (!auth('user')->attempt($credentials)) {
            RateLimiter::hit($id_key, $decay);
            RateLimiter::hit($ip_key, $decay);
            
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Invalid credentials. Please try again.");
            return redirect()->back()->withInput(['email']);
        }

        RateLimiter::clear($id_key);
        RateLimiter::clear($ip_key);
        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "Successfully logged in. Welcome back!");
        return redirect()->route('portal.profile.show');
    }

    public function logout(PageRequest $request)
    {
        Auth('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "You have been signed out.");
        return redirect()->route('portal.auth.login');
    }
}
