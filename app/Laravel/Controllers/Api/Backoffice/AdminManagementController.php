<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\Backoffice\AdminManagementDeletedRequest;
use App\Laravel\Requests\Api\Backoffice\AdminManagementIndexRequest;
use App\Laravel\Requests\Api\Backoffice\AdminManagementRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminManagementController extends Controller
{
    use ResponseGenerator;

    protected $transformer;

    protected $response;

    protected $response_code;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
    }

    public function index(AdminManagementIndexRequest $request)
    {
        try {
            $admins = Admin::latest('updated_at')
                ->paginate($request->input('per_page', 10));

            if ($admins->total() === 0) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'ADMIN_LIST';
                $this->response['msg'] = 'Admin list is empty.';
                $this->response = array_merge($this->response, $this->response_pagination($admins));
                $this->response['data'] = [];
                $this->response_code = 200;

                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_LIST';
            $this->response['msg'] = 'Administrator list.';
            $this->response = array_merge($this->response, $this->response_pagination($admins));
            $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');

            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Admin list failed unexpectedly', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch admins. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function store(AdminManagementRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin;
            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            $admin->password = $request->input('password');
            $admin->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_CREATED';
            $this->response['msg'] = 'Admin was successfully created.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 201;

            goto callback;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create admin account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to create admin. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function show($id = null)
    {
        $admin = Admin::withoutTrashed()->find($id);

        try {
            if (!$admin) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'ADMIN_NOT_FOUND';
                $this->response['msg'] = 'Admin not found.';
                $this->response_code = 404;
                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_FOUND';
            $this->response['msg'] = 'Admin retrieved successfully.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to fetch admin account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch admin. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function update(AdminManagementRequest $request, $id = null)
    {
        $admin = Admin::withoutTrashed()->find($id);
        if (!$admin) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ADMIN_NOT_FOUND';
            $this->response['msg'] = 'Admin not found.';
            $this->response_code = 404;
            goto callback;
        }

        DB::beginTransaction();
        try {
            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = $request->input('password');
            }
            $admin->save();

            DB::commit();
            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_UPDATED';
            $this->response['msg'] = "Admin $admin->id was successfully updated.";
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);

            $this->response_code = 200;
            goto callback;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update admin account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to update admin. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function destroy($id = null)
    {
        $admin = Admin::withoutTrashed()->find($id);

        if (!$admin) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ADMIN_NOT_FOUND';
            $this->response['msg'] = 'Admin not found.';
            $this->response_code = 404;
            goto callback;
        }

        if (Admin::withoutTrashed()->count() <= 1) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'LAST_ADMIN_ACCOUNT';
            $this->response['msg'] = 'The last admin account cannot be deleted.';
            $this->response_code = 409;
            goto callback;
        }

        if ((int)auth('admin_api')->id() === (int)$admin->getKey()) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CANNOT_DELETE_SELF';
            $this->response['msg'] = 'You cannot delete your own account.';
            $this->response_code = 409;
            goto callback;
        }

        try {
            $admin->delete();
            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_DELETED';
            $this->response['msg'] = "Admin $admin->id was successfully deleted.";
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 200;
            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to delete admin account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to delete admin. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function deleted(AdminManagementDeletedRequest $request)
    {
        try {
            $admins = Admin::onlyTrashed()
                ->latest('deleted_at')
                ->paginate($request->input('per_page', 10));

            $this->response['status'] = true;
            $this->response['status_code'] = 'DELETED_ADMIN_LIST';
            $this->response['msg'] = 'Archived Admin list.';
            $this->response = array_merge($this->response, $this->response_pagination($admins));
            $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to fetch deleted admin list.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch admins. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function restore($id = null)
    {
        $admin = Admin::onlyTrashed()->find($id);

        if (!$admin) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'DELETED_ADMIN_NOT_FOUND';
            $this->response['msg'] = 'Deleted admin not found.';
            $this->response_code = 404;
            goto callback;
        }

        try {
            $admin->restore();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ADMIN_RESTORED';
            $this->response['msg'] = 'Admin was successfully restored.';
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to restore admin account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to restore admin. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }
}
