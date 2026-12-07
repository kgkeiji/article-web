<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Page;
use App\Laravel\Traits\ResponseGenerator;
use League\Fractal\TransformerAbstract;

class PageTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Page $page)
    {
        return [
            'page_section_id' => $page->id ?: 0,
            'section_title' => $page->title ?: "",
            'section_content' => $page->content ?: "",
            'page_type' => $page->page_type ?: "",
            'date_created' => $this->date_response($page->created_at),
            'is_archived' => $page->trashed(),
            'archived_at' => $this->date_response($page->deleted_at),
        ];
    }
}
