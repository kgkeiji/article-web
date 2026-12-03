<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct() {}


    public function index(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Home Page';
        $this->data['homeSections'] = Home::all()->keyBy('section');
        return view('web.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'About Page';
        $this->data['aboutSections'] = About::all()->keyBy('section');

        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Contact Page';
        $this->data['contactSections'] = Contact::whereIn('section', ['conversation', 'help', 'closing'])
            ->get()
            ->keyBy('section');

        return view('web.contact', $this->data);
    }

    public function articles(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Articles Page';
        $this->data['articles'] = auth('user')->check()
            ? Article::where('user_id', auth('user')->id())->latest()->get()
            : collect();

        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request, $id = null)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Article Page';
        $this->data['article'] = null;

        if ($id !== null) {
            abort_unless(auth('user')->check(), 404);
            $this->data['article'] = Article::where('user_id', auth('user')->id())->findOrFail($id);
        }

        return view('web.article', $this->data);
    }
}
