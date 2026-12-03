<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Http\Controllers\Controller;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;

class ContactMessagesController extends Controller
{
    public function index(PageRequest $request)
    {
        $data = [
            'page_title' => 'Contact Messages',
            'messages' => ContactMessage::latest()->paginate(15),
        ];

        return view('backoffice.cms.messages', $data);
    }
}
