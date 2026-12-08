<?php

namespace App\Laravel\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\Portal\ArticleRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;

class ArticlesController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Portal Articles Page';
        $this->data['articles'] = Article::where('user_id', $request->user('user')->id)
            ->latest()
            ->paginate(5)
            ->withQueryString();
        $this->data['deleted_articles'] = Article::onlyTrashed()
            ->where('user_id', $request->user('user')->id)
            ->orderByDesc('deleted_at')
            ->paginate(5, ['*'], 'deleted_page')
            ->withQueryString();

        return view('portal.articles.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        $this->data['page_title'] = 'Create Article';

        return view('portal.articles.create', $this->data);
    }

    public function store(ArticleRequest $request)
    {

        $article = new Article();
        $article->user_id = $request->user('user')->id;
        $article->name = $request->input('name');
        $article->description = $request->input('description');

        if ($request->hasFile('image')) {
            $this->setArticleImage($article, $request);
        }

        $article->save();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article published successfully.');

        return redirect()->route('portal.articles.index');
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Edit Article';
        $this->data['article'] = Article::where('user_id', $request->user('user')->id)->findOrFail($id);

        return view('portal.articles.edit', $this->data);
    }

    public function update(ArticleRequest $request, $id = null)
    {

        $article = Article::where('user_id', $request->user('user')->id)->findOrFail($id);
        $article->name = $request->input('name');
        $article->description = $request->input('description');

        if ($request->hasFile('image')) {
            $this->setArticleImage($article, $request);
        }

        $article->save();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article updated successfully.');

        return redirect()->route('portal.articles.index');
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Article Details';
        $this->data['article'] = Article::where('user_id', $request->user('user')->id)->findOrFail($id);

        return view('portal.articles.show', $this->data);
    }

    public function delete(PageRequest $request, $id = null)
    {
        $article = Article::where('user_id', $request->user('user')->id)->findOrFail($id);
        $article->delete();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article deleted successfully.');

        return redirect()->route('portal.articles.index');
    }

    public function restore(PageRequest $request, $id = null)
    {
        $article = Article::onlyTrashed()
            ->where('user_id', $request->user('user')->id)
            ->findOrFail($id);
        $article->restore();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article restored successfully.');

        return redirect()->route('portal.articles.index');
    }

    private function setArticleImage(Article $article, ArticleRequest $request): void
    {
        $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');
        $article->path = $image['path'];
        $article->directory = $image['directory'];
        $article->filename = $image['filename'];
        $article->source = $image['source'];
    }
}
