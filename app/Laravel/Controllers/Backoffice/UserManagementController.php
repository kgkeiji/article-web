<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\UserManagementRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Account Management';
    }

    public function index(PageRequest $request)
    {
        try {
            $this->data['records'] = User::orderBy('updated_at', 'DESC')->paginate(10);
            $this->data['deleted_records'] = User::onlyTrashed()
                ->orderBy('deleted_at', 'DESC')
                ->paginate(10, ['*'], 'deleted_page');

            return view('backoffice.user-management.index', $this->data);
        } catch (Throwable $e) {
            Log::error('Failed to load user accounts.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.dashboard');
        }
    }

    public function create(PageRequest $request)
    {
        try {
            return view('backoffice.user-management.create', $this->data);
        } catch (Throwable $e) {
            Log::error('Failed to load user account form.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.user-management.index');
        }
    }

    public function show(PageRequest $request, $id = null)
    {
        try {
            $this->data['record'] = User::findOrFail($id);

            return view('backoffice.user-management.show', $this->data);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Failed to load user account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.user-management.index');
        }
    }

    public function store(UserManagementRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = new User();
            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            $user->password = $request->input('password');
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully registered account.');
            return redirect()->route('backoffice.user-management.index');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create user account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        try {
            $this->data['record'] = User::findOrFail($id);

            return view('backoffice.user-management.edit', $this->data);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Failed to load user account form.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.user-management.index');
        }
    }

    public function update(UserManagementRequest $request, $id = null)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'User account not found.');
                return redirect()->back()->withInput();
            }

            DB::beginTransaction();

            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully updated.');
            return redirect()->route('backoffice.user-management.index');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update user account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function delete(PageRequest $request, $id = null)
    {
        try {
            $user = User::find($id);
            if (!$user) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'User account not found.');
                return redirect()->back();
            }

            $user->delete();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User account successfully deleted.');
            return redirect()->route('backoffice.user-management.index');
        } catch (Throwable $e) {
            Log::error('Failed to delete user account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id = null)
    {
        try {
            $user = User::onlyTrashed()->find($id);
            if (!$user) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'User account not found.');
                return redirect()->back();
            }

            $user->restore();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'User account successfully restored.');
            return redirect()->route('backoffice.user-management.index');
        } catch (Throwable $e) {
            Log::error('Failed to restore user account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
