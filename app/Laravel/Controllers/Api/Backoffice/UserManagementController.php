<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\Backoffice\UserManagementRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;
use App\Laravel\Transformers\UserTransformer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserManagementController extends Controller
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
        $users = User::orderBy('updated_at', 'DESC')
            ->paginate($request->input('per_page', 10));

        $this->response = [
            'status' => true,
            'status_code' => 'USER_LIST',
            'msg' => 'User list.',
        ];
        $this->response = array_merge($this->response, $this->response_pagination($users));
        $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
        $this->response_code = 200;

        return $this->respond();
    }

    public function store(UserManagementRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User;
            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            $user->password = Hash::make($request->input('password'));
            $user->save();

            DB::commit();

            $this->response = [
                'status' => true,
                'status_code' => 'USER_CREATED',
                'msg' => 'User was successfully created.',
                'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
            ];
            $this->response_code = 201;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create user account.', ['exception' => $e]);
            $this->setServerError();
        }

        return $this->respond();
    }

    public function show(PageRequest $request, $id = null)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound('USER_NOT_FOUND', 'User not found.');
        }

        $this->response = [
            'status' => true,
            'status_code' => 'USER_DETAIL',
            'msg' => 'User detail.',
            'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
        ];
        $this->response_code = 200;

        return $this->respond();
    }

    public function update(UserManagementRequest $request, $id = null)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound('USER_NOT_FOUND', 'User not found.');
        }

        DB::beginTransaction();

        try {
            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();

            DB::commit();

            $this->response = [
                'status' => true,
                'status_code' => 'USER_UPDATED',
                'msg' => 'User was successfully updated.',
                'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
            ];
            $this->response_code = 200;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update user account.', ['exception' => $e]);
            $this->setServerError();
        }

        return $this->respond();
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->notFound('USER_NOT_FOUND', 'User not found.');
        }

        $user->delete();

        $this->response = [
            'status' => true,
            'status_code' => 'USER_DELETED',
            'msg' => 'User was successfully deleted.',
        ];
        $this->response_code = 200;

        return $this->respond();
    }

    public function deleted(PageRequest $request)
    {
        $users = User::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate($request->input('per_page', 10));

        $this->response = [
            'status' => true,
            'status_code' => 'DELETED_USER_LIST',
            'msg' => 'Deleted user list.',
        ];
        $this->response = array_merge($this->response, $this->response_pagination($users));
        $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
        $this->response_code = 200;

        return $this->respond();
    }

    public function restore(PageRequest $request, $id = null)
    {
        $user = User::onlyTrashed()->find($id);

        if (! $user) {
            return $this->notFound('DELETED_USER_NOT_FOUND', 'Deleted user not found.');
        }

        $user->restore();

        $this->response = [
            'status' => true,
            'status_code' => 'USER_RESTORED',
            'msg' => 'User was successfully restored.',
            'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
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
