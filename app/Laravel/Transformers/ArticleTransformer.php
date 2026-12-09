<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Article;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class ArticleTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Article $article)
    {
        return [
            'author' => $article->user->name,
            'id' => $article->id ?: 0,
            'name' => $article->name ?: "",
            'description' => $article->description ?: "",
            'views' => $article->view ?: 0,
            'date_created' => $this->date_response($article->created_at),
            'date_modified' => $this->date_response($article->updated_at),
            'image' => $this->image_response($article->directory, $article->filename)
        ];
    }
}
