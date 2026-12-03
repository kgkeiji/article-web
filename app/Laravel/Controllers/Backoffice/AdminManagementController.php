<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\Backoffice\AccountUpdateRequest;
use App\Laravel\Requests\Backoffice\AdminAccountRequest;
use App\Laravel\Requests\PageRequest;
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
        $this->data['records'] = Admin::paginate(10);
        $this->data['deleted_records'] = Admin::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate(10, ['*'], 'deleted_page');

        return view('backoffice.admin-management.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.admin-management.create', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::findOrFail($id);

        return view('backoffice.admin-management.show', $this->data);
    }

    public function store(AdminAccountRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin();
            $admin->name = strtoupper($request->input('name'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = bcrypt($request->input('password'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully registered admin account.');
            return redirect()->route('backoffice.admin-management.index');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create admin account.', ['exception' => $e]);
            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::findOrFail($id);

        return view('backoffice.admin-management.edit', $this->data);
    }

    public function update(AccountUpdateRequest $request, $id = null)
    {
        $admin = Admin::findOrFail($id);
        DB::beginTransaction();

        try {
            $admin->name = strtoupper($request->input('name'));
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = bcrypt($request->input('password'));
            }
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully updated admin account.');
            return redirect()->route('backoffice.admin-management.index');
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
        $admin = Admin::findOrFail($id);
        $admin->delete();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Admin account successfully deleted.');
        return redirect()->route('backoffice.admin-management.index');
    }

    public function restore(PageRequest $request, $id = null)
    {
        $admin = Admin::onlyTrashed()->findOrFail($id);
        $admin->restore();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Admin account successfully restored.');
        return redirect()->route('backoffice.admin-management.index');
    }
}
