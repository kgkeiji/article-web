<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;

class ContactMessagesController extends Controller
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Contact Messages';
        $this->data['messages'] = ContactMessage::latest()->paginate(15);

        return view('backoffice.cms.messages', $this->data);
    }

    public function show(PageRequest $request, $id)
    {
        $this->data['page_title'] = 'Message Details';
        $this->data['message'] = ContactMessage::findOrFail($id);

        return view('backoffice.cms.messages.show', $this->data);
    }
}
