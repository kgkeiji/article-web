<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function __construct() {}


    public function index(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Home Page';
        $this->data['homeSections'] = Home::latestActiveBySection();
        $this->data['featuredArticles'] = Article::with('user')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();
        return view('web.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'About Page';
        $this->data['aboutSections'] = About::latestActiveBySection();

        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Contact Page';
        $this->data['contactSections'] = Contact::latestActiveBySection(['conversation', 'help', 'closing']);

        return view('web.contact', $this->data);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        ContactMessage::create($validated);

        return redirect()->route('web.contact')
            ->with('notification-status', 'success')
            ->with('notification-msg', 'Your message has been sent.');
    }

    public function articles(PageRequest $request)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Articles Page';
        $filter = $request->validate([
            'filter' => ['sometimes', 'in:all,featured,recent'],
        ])['filter'] ?? 'all';

        $articles = Article::with('user')
            ->where('is_active', true)
            ->when($filter === 'featured', fn ($query) => $query->where('is_featured', true))
            ->when($filter === 'recent', fn ($query) => $query->where('is_featured', false))
            ->latest();

        $this->data['articles'] = $articles->paginate(10)->withQueryString();
        $this->data['featuredArticles'] = Article::with('user')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->get();
        $this->data['articleFilter'] = $filter;

        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request, $id = null)
    {
        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Article Page';
        $this->data['article'] = null;

        if ($id !== null) {
            $this->data['article'] = Article::with('user')
                ->where('is_active', true)
                ->findOrFail($id);
        }

        return view('web.article', $this->data);
    }
}
