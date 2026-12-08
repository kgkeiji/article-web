<?php

namespace App\Laravel\Controllers\Api\Backoffice;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\Backoffice\UserManagementDeletedRequest;
use App\Laravel\Requests\Api\Backoffice\UserManagementIndexRequest;
use App\Laravel\Requests\Api\Backoffice\UserManagementRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;
use App\Laravel\Transformers\UserTransformer;
use Illuminate\Support\Facades\DB;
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

    public function index(UserManagementIndexRequest $request)
    {
        try {
            $users = User::latest('updated_at')
                ->paginate($request->input('per_page', 10));

            if ($users->total() === 0) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'USER_LIST';
                $this->response['msg'] = 'User list is empty.';
                $this->response = array_merge($this->response, $this->response_pagination($users));
                $this->response['data'] = [];
                $this->response_code = 200;

                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_LIST';
            $this->response['msg'] = 'User list.';
            $this->response = array_merge($this->response, $this->response_pagination($users));
            $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');

            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('User list failed unexpectedly', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch users. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function store(UserManagementRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User;
            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            $user->password = $request->input('password');
            $user->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_CREATED';
            $this->response['msg'] = 'User was successfully created.';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);
            $this->response_code = 201;

            goto callback;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create user account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to create user. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function show($id = null)
    {
        $user = User::withoutTrashed()->find($id);

        try {
            if (!$user) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'USER_NOT_FOUND';
                $this->response['msg'] = 'User not found.';
                $this->response_code = 404;
                goto callback;
            }

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_FOUND';
            $this->response['msg'] = 'User retrieved successfully.';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to fetch user account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch user. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function update(UserManagementRequest $request, $id = null)
    {
        $user = User::withoutTrashed()->find($id);
        if (!$user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'USER_NOT_FOUND';
            $this->response['msg'] = 'User not found.';
            $this->response_code = 404;
            goto callback;
        }

        DB::beginTransaction();
        try {
            $user->name = $request->input('name');
            $user->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }
            $user->save();

            DB::commit();
            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_UPDATED';
            $this->response['msg'] = "User $user->id was successfully updated.";
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);

            $this->response_code = 200;
            goto callback;
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Failed to update user account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to update user. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function destroy($id = null)
    {
        $user = User::withoutTrashed()->find($id);

        if (!$user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'USER_NOT_FOUND';
            $this->response['msg'] = 'User not found.';
            $this->response_code = 404;
            goto callback;
        }

        try {
            $user->delete();
            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_DELETED';
            $this->response['msg'] = "User $user->id was successfully deleted.";
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);
            $this->response_code = 200;
            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to delete user account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to delete user. Please try again later.';
            $this->response_code = 500;
            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function deleted(UserManagementDeletedRequest $request)
    {
        try {
            $users = User::onlyTrashed()
                ->latest('deleted_at')
                ->paginate($request->input('per_page', 10));

            $this->response['status'] = true;
            $this->response['status_code'] = 'DELETED_USER_LIST';
            $this->response['msg'] = 'Archived User list.';
            $this->response = array_merge($this->response, $this->response_pagination($users));
            $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to fetch deleted user list.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to fetch users. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }

    public function restore($id = null)
    {
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'DELETED_USER_NOT_FOUND';
            $this->response['msg'] = 'Deleted user not found.';
            $this->response_code = 404;
            goto callback;
        }

        try {
            $user->restore();

            $this->response['status'] = true;
            $this->response['status_code'] = 'USER_RESTORED';
            $this->response['msg'] = 'User was successfully restored.';
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer);
            $this->response_code = 200;

            goto callback;
        } catch (Throwable $e) {
            Log::error('Failed to restore user account.', ['exception' => $e]);
            $this->response['status'] = false;
            $this->response['status_code'] = 'INTERNAL_SERVER_ERROR';
            $this->response['msg'] = 'Unable to restore user. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }
        callback:
        return $this->respond($this->response, $this->response_code);
    }
}
