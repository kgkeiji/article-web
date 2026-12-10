<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Http\Controllers\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticlesController extends Controller
{
    public function index(PageRequest $request)
    {
        $validated = $request->validate([
            'filter' => ['sometimes', Rule::in(['all', 'active', 'inactive', 'featured'])],
        ]);
        $filter = $validated['filter'] ?? 'all';

        $articles = Article::with('user')->latest();

        if ($filter === 'active') {
            $articles->where('is_active', true);
        } elseif ($filter === 'inactive') {
            $articles->where('is_active', false);
        } elseif ($filter === 'featured') {
            $articles->where('is_featured', true);
        }

        $data = [
            'page_title' => 'Backoffice Articles',
            'articles' => $articles->paginate(10)->withQueryString(),
            'filter' => $filter,
        ];

        return view('backoffice.cms.articles', $data);
    }

    public function show($id = null)
    {
        $data = [
            'page_title' => 'Article Details',
            'article' => Article::with('user')->find($id),
        ];

        if (!$data['article']) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'That article does not exist or was removed.');
            return redirect()->route('backoffice.cms.articles');
        }

        return view('backoffice.cms.articles.show', $data);
    }

    public function toggle(Request $request, $id)
    {
        $validated = $request->validate([
            'field' => ['required', Rule::in(['is_active', 'is_featured'])],
            'value' => ['required', 'boolean'],
            'return_to' => ['sometimes', Rule::in(['show'])],
        ]);

        $article = Article::findOrFail($id);
        $article->{$validated['field']} = $validated['value'];
        $article->save();

        $redirect = ($validated['return_to'] ?? null) === 'show'
            ? redirect()->route('backoffice.cms.articles.show', $article->id)
            : redirect()->route('backoffice.cms.articles');

        return $redirect
            ->with('notification-status', 'success')
            ->with('notification-msg', 'Article status updated.');
    }
}
