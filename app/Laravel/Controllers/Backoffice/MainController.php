<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Backoffice Dashboard';
        $this->data['published_articles'] = Article::count();
        $this->data['featured_articles'] = Article::where('is_featured', true)->count();
        $this->data['active_articles'] = Article::where('is_active', true)->count();
        $this->data['inactive_articles'] = Article::where('is_active', false)->count();
        $this->data['total_views'] = (int) Article::sum('view');

        return view('backoffice.dashboard', $this->data);
    }
}
