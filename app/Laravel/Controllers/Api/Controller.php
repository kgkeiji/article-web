<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Controllers\Controller as BaseController;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;

class Controller extends BaseController{

    use ResponseGenerator;
    
    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct(){
        
    }

    protected function respond()
    {
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
