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
        $data = [
            'page_title' => 'Backoffice Articles',
            'articles' => Article::with('user')->latest()->paginate(15),
        ];

        return view('backoffice.cms.articles', $data);
    }

    public function toggle(Request $request, $id)
    {
        $validated = $request->validate([
            'field' => ['required', Rule::in(['is_active', 'is_featured'])],
            'value' => ['required', 'boolean'],
        ]);

        $article = Article::findOrFail($id);
        $article->{$validated['field']} = $validated['value'];
        $article->save();

        return redirect()->route('backoffice.cms.articles')
            ->with('notification-status', 'success')
            ->with('notification-msg', 'Article status updated.');
    }
}
