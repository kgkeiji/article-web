<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

class CMSController extends Controller
{
    use ResponseGenerator;

    public function home(PageRequest $request)
    {
        return $this->show_page(Home::class, 'home');
    }

    public function about(PageRequest $request)
    {
        return $this->show_page(About::class, 'about');
    }

    public function contact(PageRequest $request)
    {
        return $this->show_page(Contact::class, 'contact');
    }

    private function show_page(string $modelClass, string $page, ?array $sections = null)
    {
        $this->data = [
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($page),
            'msg' => ucfirst($page) . ' page content.',
            'data' => $modelClass::latestActiveBySection($sections),
        ];

        return response()->json($this->api_response($this->data));
    }
}
