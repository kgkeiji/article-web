<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\Backoffice\AdminManagementRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Admin Management';
    }

    public function index(PageRequest $request)
    {
        try {
            $this->data['records'] = Admin::orderBy('updated_at', 'DESC')->paginate(10);
            $this->data['deleted_records'] = Admin::onlyTrashed()
                ->orderBy('deleted_at', 'DESC')
                ->paginate(10, ['*'], 'deleted_page');

            return view('backoffice.admin-management.index', $this->data);
        } catch (Throwable $e) {
            Log::error('Failed to load admin accounts.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.dashboard');
        }
    }

    public function create(PageRequest $request)
    {
        try {
            return view('backoffice.admin-management.create', $this->data);
        } catch (Throwable $e) {
            Log::error('Failed to load admin account form.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.admin-management.index');
        }
    }

    public function show(PageRequest $request, $id = null)
    {
        try {
            $this->data['record'] = Admin::findOrFail($id);

            return view('backoffice.admin-management.show', $this->data);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Failed to load admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.admin-management.index');
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        try {
            $this->data['record'] = Admin::findOrFail($id);

            return view('backoffice.admin-management.edit', $this->data);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Failed to load admin account form.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->route('backoffice.admin-management.index');
        }
    }

    public function store(AdminManagementRequest $request)
    {
        try {
            DB::beginTransaction();

            $admin = new Admin();
            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            $admin->password = $request->input('password');
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully registered admin account.');
            return redirect()->route('backoffice.admin_management.index');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function update(AdminManagementRequest $request, $id = null)
    {
        try {
            $admin = Admin::find($id);
            if (!$admin) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'Admin account not found.');
                return redirect()->back()->withInput();
            }

            DB::beginTransaction();

            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = $request->input('password');
            }
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully updated admin account.');
            return redirect()->route('backoffice.admin_management.index');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function delete(PageRequest $request, $id = null)
    {
        try {
            $admin = Admin::find($id);
            if (!$admin) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'Admin account not found.');
                return redirect()->back();
            }

            if (Admin::withoutTrashed()->count() <= 1) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'The last admin account cannot be deleted.');
                return redirect()->back();
            }

            if ((int) auth('admin')->id() === (int) $admin->getKey()) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'You cannot delete your own account.');
                return redirect()->back();
            }

            $admin->delete();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Admin account successfully deleted.');
            return redirect()->route('backoffice.admin-management.index');
        } catch (Throwable $e) {
            Log::error('Failed to delete admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id = null)
    {
        try {
            $admin = Admin::onlyTrashed()->find($id);
            if (!$admin) {
                session()->flash('notification-status', 'failed');
                session()->flash('notification-msg', 'Admin account not found.');
                return redirect()->back();
            }

            $admin->restore();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Admin account successfully restored.');
            return redirect()->route('backoffice.admin-management.index');
        } catch (Throwable $e) {
            Log::error('Failed to restore admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
