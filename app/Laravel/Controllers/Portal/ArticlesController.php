<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\Portal\ArticleRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Facades\DB;

class ArticlesController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Articles';
    }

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

    public function show(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Article Details';
        $this->data['article'] = Article::where('user_id', $request->user('user')->id)->find($id);

        if (!$this->data['article']) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'That article does not exist or was removed.');
            return redirect()->route('portal.articles.index');
        }

        return view('portal.articles.show', $this->data);
    }

    public function store(ArticleRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article();
            $article->user_id =  $request->user('user')->id;
            $article->name =  $request->input('name');
            $article->description = $request->input('description');

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), "uploads/articles/images");
                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }
            $article->view = rand(100, 1000);
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article Successfully added.');
            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Edit Article';
        $this->data['article'] = Article::where('user_id', $request->user('user')->id)->find($id);

        if (!$this->data['article']) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'That article does not exist or was removed.');
            return redirect()->route('portal.articles.index');
        }

        return view('portal.articles.edit', $this->data);
    }

    public function update(ArticleRequest $request, $id = null)
    {
        $article = Article::where('user_id', $request->user('user')->id)->find($id);

        if (!$article) {
            return view('errors.404');
        }

        DB::beginTransaction();

        try {
            $article->name =  $request->input('name');
            $article->description = $request->input('description');

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), "uploads/articles/images");
                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article details successfully updated!');
            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function delete(PageRequest $request, $id = null)
    {
        $article = Article::where('user_id', $request->user('user')->id)->find($id);

        if (!$article) {
            return view('errors.404');
        }

        DB::beginTransaction();

        try {
            $article->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article successfully deleted!');
            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function restore(PageRequest $request, $id = null)
    {
        $article = Article::onlyTrashed()->where('user_id', $request->user('user')->id)->find($id);

        if (!$article) {
            return view('errors.404');
        }

        DB::beginTransaction();

        try {
            $article->restore();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article successfully restored!');
            return redirect()->route('portal.articles.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
