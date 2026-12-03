<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\Backoffice\AdminManagementRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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

    public function index(PageRequest $request)
    {
        $admins = Admin::orderBy('updated_at', 'DESC')
            ->paginate($request->input('per_page', 10));

        $this->response = [
            'status' => true,
            'status_code' => 'ADMIN_LIST',
            'msg' => 'Admin list.',
        ];
        $this->response = array_merge($this->response, $this->response_pagination($admins));
        $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
        $this->response_code = 200;

        return $this->respond();
    }

    public function store(AdminManagementRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin;
            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            $admin->password = Hash::make($request->input('password'));
            $admin->save();

            DB::commit();

            $this->response = [
                'status' => true,
                'status_code' => 'ADMIN_CREATED',
                'msg' => 'Admin was successfully created.',
                'data' => $this->transformer->transform($admin, new AdminTransformer, 'item'),
            ];
            $this->response_code = 201;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create admin account.', ['exception' => $e]);
            $this->setServerError();
        }

        return $this->respond();
    }

    public function show(PageRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (! $admin) {
            return $this->notFound('ADMIN_NOT_FOUND', 'Admin not found.');
        }

        $this->response = [
            'status' => true,
            'status_code' => 'ADMIN_DETAIL',
            'msg' => 'Admin detail.',
            'data' => $this->transformer->transform($admin, new AdminTransformer, 'item'),
        ];
        $this->response_code = 200;

        return $this->respond();
    }

    public function update(AdminManagementRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (! $admin) {
            return $this->notFound('ADMIN_NOT_FOUND', 'Admin not found.');
        }

        DB::beginTransaction();

        try {
            $admin->name = $request->input('name');
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = Hash::make($request->input('password'));
            }
            $admin->save();

            DB::commit();

            $this->response = [
                'status' => true,
                'status_code' => 'ADMIN_UPDATED',
                'msg' => 'Admin was successfully updated.',
                'data' => $this->transformer->transform($admin, new AdminTransformer, 'item'),
            ];
            $this->response_code = 200;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update admin account.', ['exception' => $e]);
            $this->setServerError();
        }

        return $this->respond();
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (! $admin) {
            return $this->notFound('ADMIN_NOT_FOUND', 'Admin not found.');
        }

        $admin->delete();

        $this->response = [
            'status' => true,
            'status_code' => 'ADMIN_DELETED',
            'msg' => 'Admin was successfully deleted.',
        ];
        $this->response_code = 200;

        return $this->respond();
    }

    public function deleted(PageRequest $request)
    {
        $admins = Admin::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate($request->input('per_page', 10));

        $this->response = [
            'status' => true,
            'status_code' => 'DELETED_ADMIN_LIST',
            'msg' => 'Deleted admin list.',
        ];
        $this->response = array_merge($this->response, $this->response_pagination($admins));
        $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
        $this->response_code = 200;

        return $this->respond();
    }

    public function restore(PageRequest $request, $id = null)
    {
        $admin = Admin::onlyTrashed()->find($id);

        if (! $admin) {
            return $this->notFound('DELETED_ADMIN_NOT_FOUND', 'Deleted admin not found.');
        }

        $admin->restore();

        $this->response = [
            'status' => true,
            'status_code' => 'ADMIN_RESTORED',
            'msg' => 'Admin was successfully restored.',
            'data' => $this->transformer->transform($admin, new AdminTransformer, 'item'),
        ];
        $this->response_code = 200;

        return $this->respond();
    }

    private function notFound($statusCode, $message)
    {
        $this->response = [
            'status' => false,
            'status_code' => $statusCode,
            'msg' => $message,
        ];
        $this->response_code = 404;

        return $this->respond();
    }

    private function setServerError()
    {
        $this->response = [
            'status' => false,
            'status_code' => 'SERVER_ERROR',
            'msg' => 'Server error. Please try again later.',
        ];
        $this->response_code = 500;
    }

    private function respond()
    {
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
