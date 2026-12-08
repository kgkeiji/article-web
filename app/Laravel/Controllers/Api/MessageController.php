<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\Api\ArticleRequest;
use App\Laravel\Requests\Api\MessageRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{MessageTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = "api";
    }

    public function store(MessageRequest $request)
    {

        DB::beginTransaction();
        try {

            $message = new ContactMessage();
            $message->name = $request->input('name');
            $message->email = $request->input('email');
            $message->subject = $request->input('subject');
            $message->message = $request->input('message');

            $message->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "MESSAGE_SUBMITTED";
            $this->response['msg'] = "Message was successfully submitted.";
            $this->response['data'] = $this->transformer->transform($message, new MessageTransformer, 'item');
            $this->response_code = 201;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info("ERROR: ", array($e));

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
