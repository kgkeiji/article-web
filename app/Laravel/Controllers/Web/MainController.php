<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Action\IncrementArticleViewsAction;
use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\MessageRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function submit_contact(MessageRequest $request)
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

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Message successfully submitted.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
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
            ->when($filter === 'featured', fn($query) => $query->where('is_featured', true))
            ->when($filter === 'recent', fn($query) => $query->where('is_featured', false))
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

    public function article(PageRequest $request, IncrementArticleViewsAction $incrementViews, $id = null)
    {
        $this->data['article'] = Article::with('user')
            ->where('is_active', true)
            ->find($id);

        if (!$this->data['article']) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'That article does not exist or was removed.');
            return redirect()->route('web.articles');
        }

        $incrementViews($this->data['article']);

        $this->data['record'] = auth('user')->user();
        $this->data['page_title'] = 'Article Page';

        return view('web.article', $this->data);
    }
}
