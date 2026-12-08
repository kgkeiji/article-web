<?php

namespace App\Laravel\Action;

use App\Laravel\Models\Article;

class IncrementArticleViewsAction
{
    /**
     * Create a new class instance.
     */
    public function __invoke(Article $article): void
    {
        $article->increment('view', 1);
    }
}
